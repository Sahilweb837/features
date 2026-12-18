<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function showLogin(): View
    {
        return view('auth.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'email' => ['required', 'string', 'max:255'],
            'password' => ['required', 'string'],
        ]);

        $loginIdentifier = strtolower(trim($data['email']));

        $credentials = [
            'email' => $loginIdentifier === 'admin' ? config('auth.admin_email') : $loginIdentifier,
            'password' => $data['password'],
        ];
        if ($loginIdentifier === 'admin') {
            $credentials['role'] = 'admin';
        }

        $throttleKey = 'login:' . $credentials['email'] . '|' . $request->ip();

        if (RateLimiter::tooManyAttempts($throttleKey, 5)) {
            $seconds = RateLimiter::availableIn($throttleKey);
            return back()->withErrors([
                'email' => "Too many login attempts. Please try again in {$seconds} seconds.",
            ])->onlyInput('email');
        }

        if (! Auth::attempt($credentials, $request->boolean('remember'))) {
            RateLimiter::hit($throttleKey, 60);
            return back()->withErrors([
                'email' => 'The provided credentials do not match our records.',
            ])->onlyInput('email');
        }

        RateLimiter::clear($throttleKey);
        $request->session()->regenerate();

        $user = Auth::user();
        if (! $user->isActive()) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();
            return back()->withErrors(['email' => 'Your account has been suspended.']);
        }

        $user->forceFill([
            'last_active_at' => now(),
            'last_login_ip' => $request->ip(),
        ])->saveQuietly();

        return redirect()->intended($user->isAdmin() ? route('admin.dashboard') : route('dashboard'));
    }

    public function showRegister(): View
    {
        return view('auth.register');
    }

    public function register(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:80'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'confirmed', Password::min(8)->mixedCase()->numbers()],
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => strtolower($validated['email']),
            'password' => Hash::make($validated['password']),
        ]);

        $user->forceFill([
            'role' => 'user',
            'status' => 'active',
            'last_active_at' => now(),
            'last_login_ip' => $request->ip(),
        ])->saveQuietly();

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('dashboard');
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }

    public function dashboard(Request $request): View
    {
        $user = $request->user();
        $recentLogs = $user->usageLogs()->with('tool')->latest('created_at')->limit(15)->get();
        $recentAudits = $user->seoAudits()->latest('created_at')->limit(10)->get();
        $recentTyping = $user->typingResults()->latest('created_at')->limit(10)->get();
        $hostedSites = \Illuminate\Support\Facades\Schema::hasTable('hosted_sites')
            ? $user->hostedSites()->latest()->limit(6)->get()
            : collect();

        $catalogTools = collect(\App\Services\ToolCatalogService::all())
            ->values()
            ->map(fn (array $item, int $index) => new \App\Models\Tool([
                'slug' => $item['slug'],
                'name' => $item['name'],
                'category' => $item['category'],
                'description' => $item['description'],
                'route_name' => $item['route_name'],
                'is_active' => true,
                'is_featured' => $item['is_featured'],
                'usage_count' => 0,
                'sort_order' => $index + 1,
            ]));

        $dbTools = \App\Models\Tool::where('is_active', true)->orderBy('sort_order')->get();
        $mergedTools = $dbTools->count() >= $catalogTools->count()
            ? $dbTools
            : $catalogTools->map(fn ($item) => $dbTools->firstWhere('slug', $item->slug) ?? $item);

        $toolGroups = $mergedTools->groupBy('category');

        return view('dashboard', compact('user', 'recentLogs', 'recentAudits', 'recentTyping', 'hostedSites', 'toolGroups'));
    }

    public function showSettings(Request $request): View
    {
        return view('dashboard-settings', [
            'user' => $request->user(),
        ]);
    }

    public function updateSettings(Request $request): RedirectResponse
    {
        $user = $request->user();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:80'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email,' . $user->id],
            'current_password' => ['nullable', 'string'],
            'password' => ['nullable', 'confirmed', Password::min(8)->mixedCase()->numbers()],
        ]);

        if (! empty($validated['password'])) {
            if (empty($validated['current_password']) || ! Hash::check($validated['current_password'], $user->password)) {
                return back()->withErrors(['current_password' => 'Your current password is incorrect.']);
            }
            $user->password = Hash::make($validated['password']);
        }

        $user->name = $validated['name'];
        $user->email = strtolower($validated['email']);
        $user->save();

        return redirect()->route('dashboard.settings')->with('status', 'Account settings updated.');
    }
}
