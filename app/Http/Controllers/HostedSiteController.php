<?php

namespace App\Http\Controllers;

use App\Models\HostedSite;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;
use ZipArchive;

class HostedSiteController extends Controller
{
    private const ALLOWED_EXTENSIONS = [
        'html', 'htm', 'css', 'js', 'json', 'svg', 'png', 'jpg', 'jpeg', 'webp', 'gif', 'ico', 'txt', 'xml', 'woff', 'woff2',
    ];

    private const RESERVED_SLUGS = [
        'admin', 'api', 'www', 'app', 'mail', 'login', 'register', 'dashboard', 'sites', 'tools', 'public', 'storage',
    ];

    public function index(Request $request): View
    {
        $this->ensureHostedSitesTable();
        $sites = Schema::hasTable('hosted_sites')
            ? $request->user()->hostedSites()->latest()->get()
            : collect();

        return view('dashboard-host', [
            'user' => $request->user(),
            'sites' => $sites,
        ]);
    }

    private function ensureHostedSitesTable(): void
    {
        try {
            if (! Schema::hasTable('hosted_sites')) {
                Schema::create('hosted_sites', function (Blueprint $table) {
                    $table->id();
                    $table->foreignId('user_id')->constrained()->cascadeOnDelete();
                    $table->string('name', 100);
                    $table->string('slug', 64)->unique();
                    $table->string('entry_file', 100)->default('index.html');
                    $table->unsignedInteger('file_count')->default(0);
                    $table->unsignedBigInteger('total_bytes')->default(0);
                    $table->unsignedBigInteger('views_count')->default(0);
                    $table->boolean('is_active')->default(true);
                    $table->timestamps();
                });
            }
        } catch (\Throwable $e) {
            report($e);
        }
    }

    public function store(Request $request): RedirectResponse
    {
        $this->ensureHostedSitesTable();

        $rawSlug = trim((string) $request->input('slug', ''));
        $baseSlug = Str::slug($rawSlug !== '' ? $rawSlug : (string) $request->input('name', ''));
        if ($baseSlug === '' || strlen($baseSlug) < 2) {
            $baseSlug = 'site-' . Str::lower(Str::random(5));
        }
        $baseSlug = substr($baseSlug, 0, 40);

        $finalSlug = $baseSlug;
        while (
            in_array($finalSlug, self::RESERVED_SLUGS, true)
            || HostedSite::where('slug', $finalSlug)->exists()
        ) {
            $finalSlug = substr($baseSlug, 0, 35) . '-' . Str::lower(Str::random(4));
        }

        $request->merge(['slug' => $finalSlug]);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'slug' => [
                'required',
                'string',
                'min:2',
                'max:48',
                'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/',
                'unique:hosted_sites,slug',
            ],
            'mode' => ['required', 'in:editor,zip,files'],
            'html_code' => ['nullable', 'string', 'max:500000'],
            'css_code' => ['nullable', 'string', 'max:300000'],
            'js_code' => ['nullable', 'string', 'max:300000'],
            'project_zip' => ['nullable', 'file', 'mimes:zip', 'max:10240'],
            'project_files.*' => ['nullable', 'file', 'max:2048'],
        ]);

        $site = HostedSite::create([
            'user_id' => $request->user()->id,
            'name' => $data['name'],
            'slug' => $data['slug'],
            'entry_file' => 'index.html',
        ]);

        try {
            $stats = $this->deployFiles($request, $site, $data);
            $site->update($stats);
        } catch (\Throwable $e) {
            Storage::disk('local')->deleteDirectory($site->storageRelativeDir());
            $site->delete();

            return back()->withInput()->withErrors(['host' => $e->getMessage()]);
        }

        return redirect()->route('host.index')
            ->with('status', "Site deployed! Live at {$site->displayDomain()} ({$site->liveUrl()}).");
    }

    public function update(Request $request, HostedSite $site): RedirectResponse
    {
        abort_if($site->user_id !== $request->user()->id, 403);

        $data = $request->validate([
            'mode' => ['required', 'in:editor,zip,files'],
            'html_code' => ['nullable', 'string', 'max:500000'],
            'css_code' => ['nullable', 'string', 'max:300000'],
            'js_code' => ['nullable', 'string', 'max:300000'],
            'project_zip' => ['nullable', 'file', 'mimes:zip', 'max:10240'],
            'project_files.*' => ['nullable', 'file', 'max:2048'],
        ]);

        $stats = $this->deployFiles($request, $site, $data);
        $site->update($stats);

        return redirect()->route('host.index')
            ->with('status', "Updated {$site->displayDomain()} ({$stats['file_count']} files deployed).");
    }

    public function destroy(Request $request, HostedSite $site): RedirectResponse
    {
        abort_if($site->user_id !== $request->user()->id, 403);

        Storage::disk('local')->deleteDirectory($site->storageRelativeDir());
        $domain = $site->displayDomain();
        $site->delete();

        return redirect()->route('host.index')->with('status', "Deleted hosted site {$domain}.");
    }

    public function serve(Request $request, string $slug, ?string $path = null): Response|StreamedResponse
    {
        $site = HostedSite::where('slug', $slug)->where('is_active', true)->firstOrFail();
        $disk = Storage::disk('local');
        $baseDir = $site->storageRelativeDir();

        $requested = ltrim((string) $path, '/');
        if ($requested === '') {
            $requested = $site->entry_file ?: 'index.html';
            $site->increment('views_count');
        }

        // Block path traversal
        $requested = str_replace('\\', '/', $requested);
        if (str_contains($requested, '..') || str_contains($requested, "\0")) {
            abort(403);
        }

        $fullRelPath = $baseDir . '/' . $requested;
        if (! $disk->exists($fullRelPath) && $requested !== 'index.html' && ! str_contains(basename($requested), '.')) {
            $fullRelPath = $baseDir . '/' . rtrim($requested, '/') . '/index.html';
        }

        abort_if(! $disk->exists($fullRelPath), 404);

        $ext = strtolower(pathinfo($fullRelPath, PATHINFO_EXTENSION));
        abort_if(! in_array($ext, self::ALLOWED_EXTENSIONS, true), 403);

        $mime = match ($ext) {
            'html', 'htm' => 'text/html; charset=UTF-8',
            'css' => 'text/css; charset=UTF-8',
            'js' => 'application/javascript; charset=UTF-8',
            'json' => 'application/json; charset=UTF-8',
            'svg' => 'image/svg+xml',
            'png' => 'image/png',
            'jpg', 'jpeg' => 'image/jpeg',
            'webp' => 'image/webp',
            'gif' => 'image/gif',
            'ico' => 'image/x-icon',
            'xml' => 'application/xml; charset=UTF-8',
            'woff' => 'font/woff',
            'woff2' => 'font/woff2',
            default => 'text/plain; charset=UTF-8',
        };

        return response($disk->get($fullRelPath), 200, [
            'Content-Type' => $mime,
            'X-Content-Type-Options' => 'nosniff',
            'Cache-Control' => 'public, max-age=120',
        ]);
    }

    /**
     * @param  array<string, mixed>  $data
     * @return array{entry_file: string, file_count: int, total_bytes: int}
     */
    private function deployFiles(Request $request, HostedSite $site, array $data): array
    {
        $disk = Storage::disk('local');
        $baseDir = $site->storageRelativeDir();
        $disk->deleteDirectory($baseDir);
        $disk->makeDirectory($baseDir);

        $fileCount = 0;
        $totalBytes = 0;
        $entryFile = 'index.html';

        if ($data['mode'] === 'editor') {
            $html = (string) ($data['html_code'] ?? '');
            $css = (string) ($data['css_code'] ?? '');
            $js = (string) ($data['js_code'] ?? '');

            if (trim($html) === '') {
                throw new \RuntimeException('HTML content cannot be empty.');
            }

            $disk->put("{$baseDir}/index.html", $html);
            $fileCount++;
            $totalBytes += strlen($html);

            if (trim($css) !== '') {
                $disk->put("{$baseDir}/styles.css", $css);
                $fileCount++;
                $totalBytes += strlen($css);
            }
            if (trim($js) !== '') {
                $disk->put("{$baseDir}/script.js", $js);
                $fileCount++;
                $totalBytes += strlen($js);
            }
        } elseif ($data['mode'] === 'zip') {
            $zipFile = $request->file('project_zip');
            if (! $zipFile) {
                throw new \RuntimeException('Please upload a .zip project archive.');
            }
            if (! class_exists(ZipArchive::class)) {
                throw new \RuntimeException('ZIP extraction (ext-zip) is not enabled in PHP.');
            }

            $zip = new ZipArchive();
            if ($zip->open($zipFile->getRealPath()) !== true) {
                throw new \RuntimeException('Could not open the uploaded ZIP archive.');
            }

            $entries = [];
            for ($i = 0; $i < $zip->numFiles; $i++) {
                $stat = $zip->statIndex($i);
                $rawName = str_replace('\\', '/', (string) ($stat['name'] ?? ''));
                if ($rawName === '' || str_ends_with($rawName, '/') || str_contains($rawName, '__MACOSX')) {
                    continue;
                }
                if (str_contains($rawName, '..') || str_starts_with($rawName, '/')) {
                    continue;
                }
                $entries[] = ['index' => $i, 'name' => ltrim($rawName, '/')];
            }

            // Strip common single root folder if all files share one (e.g. my-site/index.html)
            $topDirs = collect($entries)->map(fn ($e) => explode('/', $e['name'])[0])->unique();
            $hasSingleWrapper = $topDirs->count() === 1 && collect($entries)->every(fn ($e) => str_contains($e['name'], '/'));
            $prefixLen = $hasSingleWrapper ? strlen((string) $topDirs->first()) + 1 : 0;

            foreach ($entries as $entry) {
                $relPath = $prefixLen > 0 ? substr($entry['name'], $prefixLen) : $entry['name'];
                $ext = strtolower(pathinfo($relPath, PATHINFO_EXTENSION));
                if (! in_array($ext, self::ALLOWED_EXTENSIONS, true)) {
                    continue;
                }
                $content = $zip->getFromIndex($entry['index']);
                if ($content === false) {
                    continue;
                }
                $disk->put("{$baseDir}/{$relPath}", $content);
                $fileCount++;
                $totalBytes += strlen($content);
            }
            $zip->close();

            if ($fileCount === 0) {
                throw new \RuntimeException('No valid HTML, CSS, JS, or static asset files were found in the ZIP.');
            }
        } elseif ($data['mode'] === 'files') {
            $uploaded = $request->file('project_files', []);
            if (empty($uploaded)) {
                throw new \RuntimeException('Please select at least one HTML, CSS, or JS file.');
            }

            foreach ($uploaded as $file) {
                $orig = basename((string) $file->getClientOriginalName());
                $ext = strtolower(pathinfo($orig, PATHINFO_EXTENSION));
                if (! in_array($ext, self::ALLOWED_EXTENSIONS, true)) {
                    continue;
                }
                $content = file_get_contents($file->getRealPath());
                if ($content === false) {
                    continue;
                }
                $disk->put("{$baseDir}/{$orig}", $content);
                $fileCount++;
                $totalBytes += strlen($content);
            }

            if ($fileCount === 0) {
                throw new \RuntimeException('No allowed static web files (.html, .css, .js, images) were uploaded.');
            }
        }

        if (! $disk->exists("{$baseDir}/index.html")) {
            $firstHtml = collect($disk->allFiles($baseDir))
                ->first(fn ($f) => in_array(strtolower(pathinfo($f, PATHINFO_EXTENSION)), ['html', 'htm'], true));
            if ($firstHtml) {
                $entryFile = ltrim(substr($firstHtml, strlen($baseDir)), '/');
            }
        }

        return [
            'entry_file' => $entryFile,
            'file_count' => $fileCount,
            'total_bytes' => $totalBytes,
        ];
    }
}
