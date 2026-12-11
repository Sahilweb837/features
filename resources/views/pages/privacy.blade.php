@extends('layouts.app')

@section('title', 'Privacy Policy — ToolsWallet')
@section('meta_description', 'Learn what ToolsWallet collects, how browser and server tools process data, and how long temporary video files are kept.')
@section('breadcrumb', 'Privacy Policy')
@section('robots', 'index, follow')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-10 sm:py-14">
    <div class="mb-8 sm:mb-10">
        <p class="font-mono text-xs uppercase tracking-[0.16em] text-coco-500">Privacy &amp; data use</p>
        <h1 class="mt-2 font-serif text-4xl sm:text-5xl text-obsidian dark:text-alabaster">Privacy Policy</h1>
        <p class="mt-3 text-sm text-coco-600 dark:text-coco-300">Last updated: December 12, 2026</p>
    </div>

    <div class="studio-card rounded-2xl border border-coco-200/70 dark:border-obsidian-border p-5 sm:p-8 space-y-8 text-base leading-relaxed text-coco-700 dark:text-coco-200">
        <p>This policy describes data handled by the ToolsWallet application. Different tools process information in different ways. Review the notes below before submitting a file, URL, or other information.</p>

        <section>
            <h2 class="font-serif text-2xl text-obsidian dark:text-alabaster mb-2">Information the app stores</h2>
            <ul class="list-disc pl-5 space-y-2">
                <li><strong>Accounts:</strong> name, email address, a password hash, account status and role, recent activity time, and the IP address recorded at sign-in.</li>
                <li><strong>Visits and tool use:</strong> page path, referrer host, device category, session identifier, user agent, a keyed IP hash, tool result status, run time, and tool-specific metadata. These records support usage reporting, troubleshooting, and rate limits.</li>
                <li><strong>Saved results:</strong> an SEO audit may store the submitted URL, domain, score, and report. Typing tests may store language, mode, speed, accuracy, elapsed time, and error count.</li>
                <li><strong>Video jobs:</strong> server-processed video work can store the source URL, filename, job status, processing metadata, and the request IP address. Temporary input/output files are scheduled for cleanup using the configured expiry time (60 minutes by default). Job records may remain after those files are removed.</li>
            </ul>
        </section>

        <section>
            <h2 class="font-serif text-2xl text-obsidian dark:text-alabaster mb-2">Browser and server processing</h2>
            <p>Some tools run in your browser; others send an input to this application or a configured external service for processing. The app does not currently provide a tool-by-tool guarantee that submitted data stays on your device. Check the specific tool before using it with confidential information. SEO audits retrieve the URL you request from the server, and video processing may retrieve an eligible media URL or process an uploaded file. The live PageSpeed option sends the requested public URL to Google PageSpeed Insights for a Lighthouse run.</p>
        </section>

        <section>
            <h2 class="font-serif text-2xl text-obsidian dark:text-alabaster mb-2">Analytics and external services</h2>
            <p>The site includes Google Tag Manager and Google AdSense scripts. Those services may receive browser and device information when their scripts load, subject to your browser settings and the vendors’ own policies. Homepage photos load on demand in WebP format from the Unsplash image CDN; the browser sends the CDN ordinary connection information such as its IP address, while the image requests suppress the referrer header. Some tools can also connect to third-party platforms when their integrations are configured. The app’s visit records do not constitute a complete count of every visitor; browser blocking, consent settings, and network conditions can affect measurement.</p>
        </section>

        <section>
            <h2 class="font-serif text-2xl text-obsidian dark:text-alabaster mb-2">Retention and security</h2>
            <p>Temporary video files use the configured expiry and cleanup process. The application does not currently define one global retention period for account, visit, tool-use, SEO-audit, or video-job database records. Access controls, request validation, rate limits, session protections, and security headers are present in the app, but no website can promise absolute security. Deployment operators should set and publish retention periods that match their hosting, backups, and legal obligations.</p>
        </section>

        <section>
            <h2 class="font-serif text-2xl text-obsidian dark:text-alabaster mb-2">Contact form</h2>
            <p>The contact form validates a name, email address, subject, and message. In the current implementation, only the name, email address, and subject are written to the application log; the message body is not stored by that handler and the form does not send email. Avoid including sensitive information in the form.</p>
        </section>

        <section>
            <h2 class="font-serif text-2xl text-obsidian dark:text-alabaster mb-2">Questions and requests</h2>
            <p>Use the <a href="{{ route('pages.contact') }}" class="underline text-coco-800 dark:text-coco-100">Contact page</a> for privacy questions. Because the form currently does not deliver messages, it cannot reliably receive or fulfill access or deletion requests. The site operator should publish a monitored contact address and configure a working request process before launch.</p>
        </section>
    </div>
</div>
@endsection
