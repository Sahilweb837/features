# ToolsWallet

ToolsWallet is a Laravel directory of browser and server powered utilities for SEO, images, PDFs, video processing, calculations, and everyday work. The homepage groups tools by task, and dedicated guide pages explain supported workflows.

## Local setup

Requirements: PHP and Composer, Node.js and npm, and a database supported by Laravel.

```powershell
Copy-Item .env.example .env
composer install
php artisan key:generate
npm ci
```

Set `APP_URL`, database settings, and a private admin email/password in `.env` before seeding. The admin password must be at least 12 characters and include upper and lowercase letters, a number, and a symbol. If no `ADMIN_PASSWORD` is set, the seeder does not create a default administrator.

```powershell
php artisan migrate --seed
npm run build
php artisan serve
```

Open `/` for the tool directory and `/login` for account access. Admin accounts use the email configured by `ADMIN_EMAIL`; there is no shared default admin password. To promote an existing account or rotate its credentials, run `php artisan admin:password person@example.com`; the command prompts for the password without echoing it and confirms it before saving.

## SEO and site content

The site includes a page audit, sitemap generator, robots.txt builder, metadata studio, HTTP inspector, structured data tools, and step-by-step guides. The sitemap index is served at `/sitemap.xml`; canonical, robots, and page metadata are rendered by the shared Blade layout. Audit results are observations from a fetched page and do not predict or guarantee search rankings.

The Website SEO Audit runs Google PageSpeed Insights for mobile or desktop Lighthouse results and shows category scores, lab metrics, opportunities, and the returned screenshot when available. The API can run without a key for occasional use; for a deployed site, create a restricted PageSpeed Insights API key and set `PAGESPEED_INSIGHTS_API_KEY` in the server environment. Never put the key in frontend JavaScript.

Use the admin dashboard to review recorded page views, five-minute distinct sessions, top pages, referrer hosts, device categories, tool runs, and video jobs. Page analytics store the referring host rather than the full referrer URL.

## Video processing

Uploads are processed by the configured FFmpeg service and returned through temporary, session-owned download links. Configure FFmpeg and the video upload limits for your server. URL-based media access is limited to media you own, have permission to use, or that is public domain; supported platform APIs require their own credentials. Do not treat a third-party “free download API” as authorization to bypass platform controls.

If `VIDEO_QUEUE_MODE=queue` is enabled, run a Laravel queue worker. Set a short temporary-file lifetime and schedule cleanup for production deployments.
