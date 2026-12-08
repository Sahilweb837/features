<?php

namespace App\Services;

class ProgrammaticSeoService
{
    /**
     * Cached catalog of all programmatic SEO landing pages (1,000+ pages).
     *
     * @var array<string, array<string, mixed>>|null
     */
    private static ?array $cache = null;

    /**
     * Return all programmatic landing pages keyed by slug.
     *
     * @return array<string, array<string, mixed>>
     */
    public static function all(): array
    {
        if (self::$cache !== null) {
            return self::$cache;
        }

        $pages = [];

        foreach (self::buildImageCompressionPages() as $page) {
            $pages[$page['slug']] = $page;
        }
        foreach (self::buildImagePresetPages() as $page) {
            $pages[$page['slug']] = $page;
        }
        foreach (self::buildImageConversionPages() as $page) {
            $pages[$page['slug']] = $page;
        }
        foreach (self::buildPdfDocumentPages() as $page) {
            $pages[$page['slug']] = $page;
        }
        foreach (self::buildFinanceCalculatorPages() as $page) {
            $pages[$page['slug']] = $page;
        }
        foreach (self::buildUnitConversionPages() as $page) {
            $pages[$page['slug']] = $page;
        }
        foreach (self::buildSeoWebmasterPages() as $page) {
            $pages[$page['slug']] = $page;
        }
        foreach (self::buildUtilityDevPages() as $page) {
            $pages[$page['slug']] = $page;
        }
        foreach (self::buildTypingHealthStudentPages() as $page) {
            $pages[$page['slug']] = $page;
        }
        foreach (self::buildExtraFinanceAndImagePages() as $page) {
            $pages[$page['slug']] = $page;
        }
        foreach (self::buildVideoMediaPages() as $page) {
            $pages[$page['slug']] = $page;
        }

        self::$cache = $pages;

        return self::$cache;
    }

    public static function find(string $slug): ?array
    {
        return self::all()[$slug] ?? null;
    }

    public static function count(): int
    {
        return count(self::all());
    }

    /**
     * Return paginated slices for XML sitemaps and directory pages.
     *
     * @return array<int, array<string, mixed>>
     */
    public static function paginate(int $page = 1, int $perPage = 500): array
    {
        $all = array_values(self::all());
        $offset = max(0, ($page - 1) * $perPage);

        return array_slice($all, $offset, $perPage);
    }

    public static function totalSitemapPages(int $perPage = 500): int
    {
        return (int) ceil(self::count() / $perPage);
    }

    /**
     * Return grouped clusters for the HTML directory page.
     *
     * @return array<string, array<int, array<string, mixed>>>
     */
    public static function groupedByCluster(): array
    {
        $grouped = [];
        foreach (self::all() as $page) {
            $grouped[$page['cluster']][] = $page;
        }

        return $grouped;
    }

    /**
     * Return sibling pages from the same cluster for internal linking.
     *
     * @return array<int, array<string, mixed>>
     */
    public static function related(array $current, int $limit = 8): array
    {
        $all = self::all();
        $matches = [];
        foreach ($all as $item) {
            if ($item['slug'] !== $current['slug'] && $item['cluster'] === $current['cluster']) {
                $matches[] = $item;
                if (count($matches) >= $limit) {
                    break;
                }
            }
        }

        return $matches;
    }

    /**
     * Cluster 1: Image Compression & Target KB Reduction (~110 pages)
     */
    private static function buildImageCompressionPages(): array
    {
        $pages = [];
        $formats = [
            'jpg' => ['label' => 'JPG', 'mime' => 'image/jpeg', 'desc' => 'lossy photographic compression with smart chroma subsampling'],
            'jpeg' => ['label' => 'JPEG', 'mime' => 'image/jpeg', 'desc' => 'high-compatibility JPEG optimization with stripped EXIF metadata'],
            'png' => ['label' => 'PNG', 'mime' => 'image/png', 'desc' => 'palette-aware PNG compression preserving crisp edges and transparency'],
            'webp' => ['label' => 'WebP', 'mime' => 'image/webp', 'desc' => 'next-gen WebP compression for Core Web Vitals and fast web delivery'],
            'image' => ['label' => 'Image', 'mime' => 'image/jpeg,image/png,image/webp', 'desc' => 'universal image compression across JPG, PNG, and WebP'],
            'photo' => ['label' => 'Photo', 'mime' => 'image/jpeg,image/png,image/webp', 'desc' => 'camera and smartphone photo compression without visible blur'],
            'signature' => ['label' => 'Signature', 'mime' => 'image/jpeg,image/png', 'desc' => 'clean scanned signature compression keeping ink strokes sharp'],
            'document-scan' => ['label' => 'Document Scan', 'mime' => 'image/jpeg,image/png', 'desc' => 'legible ID card and document scan compression for portal uploads'],
        ];

        $sizes = [
            '10kb' => ['kb' => 10, 'label' => '10KB', 'use' => 'strict signature uploads and tiny portal thumbnails'],
            '20kb' => ['kb' => 20, 'label' => '20KB', 'use' => 'government exam signatures, SSC/UPSC forms, and PAN applications'],
            '30kb' => ['kb' => 30, 'label' => '30KB', 'use' => 'admit card photographs and banking KYC forms'],
            '50kb' => ['kb' => 50, 'label' => '50KB', 'use' => 'passport-size photos, scholarship portals, and job applications'],
            '100kb' => ['kb' => 100, 'label' => '100KB', 'use' => 'e-commerce product thumbnails, resumes, and Aadhaar/PAN uploads'],
            '150kb' => ['kb' => 150, 'label' => '150KB', 'use' => 'blog hero images, fast WordPress media, and web banners'],
            '200kb' => ['kb' => 200, 'label' => '200KB', 'use' => 'high-clarity documents, Shopify product photos, and visa uploads'],
            '300kb' => ['kb' => 300, 'label' => '300KB', 'use' => 'portfolio photography and email-ready attachments'],
            '500kb' => ['kb' => 500, 'label' => '500KB', 'use' => 'high-resolution web graphics under strict CMS upload caps'],
            '1mb' => ['kb' => 1024, 'label' => '1MB', 'use' => 'print-ready digital photos and multi-page scan attachments'],
            '2mb' => ['kb' => 2048, 'label' => '2MB', 'use' => 'DSLR/iPhone photos exceeding 2MB portal upload limits'],
        ];

        foreach ($formats as $fKey => $f) {
            foreach ($sizes as $sKey => $s) {
                $slug = "compress-{$fKey}-to-{$sKey}";
                $name = "Compress {$f['label']} to {$s['label']}";
                $pages[] = [
                    'slug' => $slug,
                    'cluster' => 'Image Compression & Size Reduction',
                    'category' => 'image',
                    'tool_route' => 'tools.image.reduce',
                    'tool_name' => 'Reduce Image Size in KB',
                    'widget' => 'image_reduce',
                    'preset_kb' => $s['kb'],
                    'preset_format' => $fKey,
                    'title' => "Compress {$f['label']} to {$s['label']} Online Free (No Quality Loss) | ToolsWallet",
                    'meta_description' => "✓ Compress {$f['label']} to {$s['label']} in seconds. Free online {$f['label']} size reducer for {$s['use']}. No watermark, EXIF stripped, 100% private.",
                    'h1' => "Compress {$f['label']} to {$s['label']} Online",
                    'intro' => "Reduce any {$f['label']} file to an exact {$s['label']} target ({$s['kb']} KB) using {$f['desc']}. Ideal for {$s['use']} without blurry artifacts or watermarks.",
                    'specs' => [
                        ['Target File Size', "≤ {$s['label']} ({$s['kb']} KB)"],
                        ['Supported Input', 'JPG, JPEG, PNG, WebP'],
                        ['Best Use Case', ucfirst($s['use'])],
                        ['Privacy & EXIF', 'EXIF/GPS metadata automatically stripped'],
                        ['Cost & Limits', '100% Free, No Signup, No Watermark'],
                    ],
                    'steps' => [
                        "Upload your {$f['label']} file using the {$s['label']} compressor box above.",
                        "Confirm the target size is set to {$s['kb']} KB (or fine-tune as needed).",
                        "Click Reduce Image Size — ToolsWallet iteratively optimizes quality to hit ≤ {$s['label']}.",
                        "Inspect the before/after KB savings and download your ready-to-upload {$f['label']}.",
                    ],
                    'faqs' => [
                        ['q' => "How do I compress a {$f['label']} to {$s['label']} without losing quality?", 'a' => "Upload your {$f['label']} above with target set to {$s['kb']} KB. Our adaptive encoder finds the highest visual quality that fits strictly under {$s['label']}."],
                        ['q' => "Is this {$s['label']} {$f['label']} compressor safe for IDs and personal photos?", 'a' => "Yes. ToolsWallet strips EXIF camera and GPS metadata automatically and does not store your uploaded files permanently."],
                        ['q' => "What if my {$f['label']} is currently 5MB or larger?", 'a' => "You can upload images up to the server limit and our iterative quality + dimension scaler will bring them cleanly under {$s['label']}."],
                        ['q' => "Does it add any watermark to the compressed {$f['label']}?", 'a' => "Never. Every compressed {$f['label']} is 100% clean and ready for official portals, websites, or social media."],
                    ],
                ];
            }

            // Quality-based & lossless compression pages per format
            foreach (['online-free', 'without-losing-quality', 'for-web', 'bulk-batch'] as $mode) {
                $modeLabel = match ($mode) {
                    'online-free' => 'Online Free',
                    'without-losing-quality' => 'Without Losing Quality',
                    'for-web' => 'for Web & Core Web Vitals',
                    'bulk-batch' => 'in Bulk (Batch)',
                };
                $slug = "compress-{$fKey}-{$mode}";
                $route = $mode === 'bulk-batch' ? 'tools.image.batch' : 'tools.image.compress';
                $widget = $mode === 'bulk-batch' ? 'link_only' : 'image_compress';
                $pages[] = [
                    'slug' => $slug,
                    'cluster' => 'Image Compression & Size Reduction',
                    'category' => 'image',
                    'tool_route' => $route,
                    'tool_name' => $mode === 'bulk-batch' ? 'Batch Image Compressor' : 'Image Compressor',
                    'widget' => $widget,
                    'preset_kb' => 100,
                    'preset_format' => $fKey,
                    'title' => "Compress {$f['label']} {$modeLabel} (2026) — Fast & Private | ToolsWallet",
                    'meta_description' => "✓ Compress {$f['label']} {$modeLabel} up to 80% smaller. Uses {$f['desc']}. Instant download, zero watermarks, no signup.",
                    'h1' => "Compress {$f['label']} {$modeLabel}",
                    'intro' => "Optimize {$f['label']} files {$modeLabel} with {$f['desc']}. Cut page load times, pass Core Web Vitals, and save storage space in seconds.",
                    'specs' => [
                        ['Optimization Mode', ucfirst($modeLabel)],
                        ['Format Focus', $f['label']],
                        ['Average Savings', '45% – 82% smaller file size'],
                        ['Metadata Handling', 'EXIF stripped for privacy'],
                        ['Watermark', 'None — 100% clean output'],
                    ],
                    'steps' => [
                        "Select your {$f['label']} file(s) in the compressor above.",
                        'Adjust the compression quality slider (70–85% is ideal for crisp web photos).',
                        'Run compression to shrink file size while preserving visual clarity.',
                        'Download your optimized file immediately.',
                    ],
                    'faqs' => [
                        ['q' => "How much can I compress a {$f['label']} {$modeLabel}?", 'a' => "Most {$f['label']} files shrink by 50% to 80% at 75–80% quality with virtually zero noticeable difference."],
                        ['q' => "Will compressing {$f['label']} improve Google PageSpeed?", 'a' => "Yes. Smaller {$f['label']} assets directly improve Largest Contentful Paint (LCP) and overall SEO rankings."],
                        ['q' => "Do I need to install software or create an account?", 'a' => "No. Everything runs directly in your browser/web studio with zero registration."],
                        ['q' => "Are my {$f['label']} files kept private?", 'a' => "Yes. EXIF metadata is stripped and files are never shared with third parties."],
                    ],
                ];
            }
        }

        return $pages;
    }

    /**
     * Cluster 2: Exam, Visa & Platform Image Presets (~96 pages)
     */
    private static function buildImagePresetPages(): array
    {
        $pages = [];
        $portals = [
            'upsc' => ['name' => 'UPSC CSE / IAS', 'photo_kb' => 50, 'sig_kb' => 20, 'dim' => '350×350 px to 1000×1000 px', 'region' => 'India'],
            'ssc-cgl' => ['name' => 'SSC CGL', 'photo_kb' => 50, 'sig_kb' => 20, 'dim' => '3.5 cm × 4.5 cm (JPG)', 'region' => 'India'],
            'ssc-chsl' => ['name' => 'SSC CHSL', 'photo_kb' => 50, 'sig_kb' => 20, 'dim' => '3.5 cm × 4.5 cm (JPG)', 'region' => 'India'],
            'ibps-po' => ['name' => 'IBPS PO / Clerk', 'photo_kb' => 50, 'sig_kb' => 20, 'dim' => '200×230 px (20–50 KB)', 'region' => 'India'],
            'sbi-po' => ['name' => 'SBI PO / Clerk', 'photo_kb' => 50, 'sig_kb' => 20, 'dim' => '200×230 px (20–50 KB)', 'region' => 'India'],
            'rrb-ntpc' => ['name' => 'RRB NTPC / Railway', 'photo_kb' => 50, 'sig_kb' => 20, 'dim' => '35×45 mm (JPG)', 'region' => 'India'],
            'neet-ug' => ['name' => 'NEET UG (NTA)', 'photo_kb' => 200, 'sig_kb' => 30, 'dim' => 'Passport & Postcard JPG', 'region' => 'India'],
            'jee-main' => ['name' => 'JEE Main (NTA)', 'photo_kb' => 200, 'sig_kb' => 30, 'dim' => '10–200 KB JPG', 'region' => 'India'],
            'gate' => ['name' => 'GATE Exam', 'photo_kb' => 200, 'sig_kb' => 150, 'dim' => '480×640 px max', 'region' => 'India'],
            'cuet' => ['name' => 'CUET UG/PG', 'photo_kb' => 200, 'sig_kb' => 30, 'dim' => '10–200 KB JPG', 'region' => 'India'],
            'pan-card-nsdl' => ['name' => 'PAN Card (NSDL / UTIITSL)', 'photo_kb' => 50, 'sig_kb' => 50, 'dim' => '213×213 px (300 DPI)', 'region' => 'India'],
            'aadhaar-update' => ['name' => 'Aadhaar Portal', 'photo_kb' => 200, 'sig_kb' => 50, 'dim' => 'JPG/PNG under 2MB/200KB', 'region' => 'India'],
            'passport-india' => ['name' => 'Indian Passport Seva', 'photo_kb' => 100, 'sig_kb' => 20, 'dim' => '2×2 inch / 35×45 mm', 'region' => 'India'],
            'us-visa-ds160' => ['name' => 'US Visa DS-160', 'photo_kb' => 240, 'sig_kb' => 50, 'dim' => '600×600 px to 1200×1200 px', 'region' => 'USA'],
            'uk-visa' => ['name' => 'UK Visa Application', 'photo_kb' => 200, 'sig_kb' => 50, 'dim' => '600×750 px minimum', 'region' => 'Global'],
            'canada-ircc' => ['name' => 'Canada IRCC Visa', 'photo_kb' => 200, 'sig_kb' => 50, 'dim' => '420×540 px minimum', 'region' => 'Global'],
            'instagram' => ['name' => 'Instagram', 'photo_kb' => 300, 'sig_kb' => 100, 'dim' => '1080×1080 / 1080×1350 px', 'region' => 'Global'],
            'linkedin' => ['name' => 'LinkedIn', 'photo_kb' => 200, 'sig_kb' => 100, 'dim' => '400×400 px / 1584×396 px', 'region' => 'Global'],
            'whatsapp-dp' => ['name' => 'WhatsApp DP', 'photo_kb' => 100, 'sig_kb' => 50, 'dim' => '500×500 px square', 'region' => 'Global'],
            'shopify' => ['name' => 'Shopify Store', 'photo_kb' => 150, 'sig_kb' => 100, 'dim' => '2048×2048 px WebP/JPG', 'region' => 'Global'],
            'wordpress' => ['name' => 'WordPress Blog', 'photo_kb' => 120, 'sig_kb' => 80, 'dim' => '1200×630 px WebP/JPG', 'region' => 'Global'],
            'amazon-seller' => ['name' => 'Amazon Seller Central', 'photo_kb' => 250, 'sig_kb' => 100, 'dim' => '1000×1000 px+ white bg', 'region' => 'Global'],
            'etsy-listing' => ['name' => 'Etsy Product Listing', 'photo_kb' => 250, 'sig_kb' => 100, 'dim' => '2000 px wide JPG/PNG', 'region' => 'Global'],
            'gmail-attachment' => ['name' => 'Gmail & Email', 'photo_kb' => 300, 'sig_kb' => 50, 'dim' => 'Fast email-ready JPG', 'region' => 'Global'],
        ];

        $assets = [
            'photo' => ['label' => 'Photo', 'kb_key' => 'photo_kb'],
            'signature' => ['label' => 'Signature', 'kb_key' => 'sig_kb'],
            'image' => ['label' => 'Image', 'kb_key' => 'photo_kb'],
            'document' => ['label' => 'Document', 'kb_key' => 'photo_kb'],
        ];

        foreach ($portals as $pKey => $p) {
            foreach ($assets as $aKey => $a) {
                $targetKb = $p[$a['kb_key']];
                $slug = "compress-{$aKey}-for-{$pKey}";
                $pages[] = [
                    'slug' => $slug,
                    'cluster' => 'Exam, Visa & Platform Image Presets',
                    'category' => 'image',
                    'tool_route' => 'tools.image.reduce',
                    'tool_name' => 'Reduce Image Size in KB',
                    'widget' => 'image_reduce',
                    'preset_kb' => $targetKb,
                    'preset_format' => 'jpg',
                    'title' => "Compress {$a['label']} for {$p['name']} ({$targetKb}KB Free Tool) | ToolsWallet",
                    'meta_description' => "✓ Resize & compress {$a['label']} for {$p['name']} to {$targetKb} KB ({$p['dim']}). Instant, free, no watermark — built for {$p['region']} portals.",
                    'h1' => "Compress {$a['label']} for {$p['name']} (Under {$targetKb} KB)",
                    'intro' => "Prepare your {$a['label']} for {$p['name']} in seconds. Automatically hit the {$targetKb} KB limit ({$p['dim']}) without rejection errors or blurry text.",
                    'specs' => [
                        ['Portal / Platform', $p['name']],
                        ['Recommended Max Size', "{$targetKb} KB"],
                        ['Typical Dimensions', $p['dim']],
                        ['Accepted Format', 'JPG / JPEG (EXIF stripped)'],
                        ['Region', $p['region']],
                    ],
                    'steps' => [
                        "Select your {$a['label']} file in the tool above.",
                        "Keep the target KB at {$targetKb} KB (pre-configured for {$p['name']}).",
                        'Click Reduce Image Size to compress cleanly.',
                        "Download and upload directly to the {$p['name']} portal.",
                    ],
                    'faqs' => [
                        ['q' => "What is the {$a['label']} size limit for {$p['name']}?", 'a' => "Most {$p['name']} uploads require files under {$targetKb} KB ({$p['dim']}). Always double-check the latest official notification."],
                        ['q' => "Will my {$p['name']} {$a['label']} stay clear after compression?", 'a' => "Yes. Our iterative optimizer preserves facial features, signatures, and text legibility while staying strictly under {$targetKb} KB."],
                        ['q' => "Is it safe to upload official {$p['name']} documents here?", 'a' => "Yes. EXIF metadata is stripped automatically and no files are published or shared."],
                        ['q' => "Can I use this on my phone before submitting the {$p['name']} form?", 'a' => "Yes. It works on Android, iPhone, Windows, and Mac browsers with zero app installation."],
                    ],
                ];
            }
        }

        return $pages;
    }

    /**
     * Cluster 3: Image Format Conversions (~42 pages)
     */
    private static function buildImageConversionPages(): array
    {
        $pages = [];
        $formats = ['jpg', 'png', 'webp', 'jpeg', 'gif', 'bmp', 'avif'];

        foreach ($formats as $from) {
            foreach ($formats as $to) {
                if ($from === $to) {
                    continue;
                }
                $fromU = strtoupper($from);
                $toU = strtoupper($to);
                $slug = "convert-{$from}-to-{$to}";
                $pages[] = [
                    'slug' => $slug,
                    'cluster' => 'Image Format Converters',
                    'category' => 'image',
                    'tool_route' => 'tools.image.convert',
                    'tool_name' => 'Image Format Converter',
                    'widget' => 'image_convert',
                    'preset_format' => $to,
                    'title' => "Convert {$fromU} to {$toU} Online Free (2026) — Instant | ToolsWallet",
                    'meta_description' => "✓ Convert {$fromU} to {$toU} online free with zero quality loss. Fast, private, no watermark & instant download on ToolsWallet.",
                    'h1' => "Convert {$fromU} to {$toU} Online Free",
                    'intro' => "Transform {$fromU} images into clean {$toU} files in one click. Preserves sharp details, strips tracking EXIF metadata, and works on any device.",
                    'specs' => [
                        ['Source Format', $fromU],
                        ['Output Format', $toU],
                        ['Quality Preservation', 'High-fidelity color & sharpness'],
                        ['Privacy', 'EXIF metadata stripped'],
                        ['Account Required', 'None — 100% free'],
                    ],
                    'steps' => [
                        "Upload your {$fromU} image using the converter above.",
                        "Select {$toU} as the target output format.",
                        'Click Convert Image to process.',
                        "Download your new {$toU} file immediately.",
                    ],
                    'faqs' => [
                        ['q' => "Why convert {$fromU} to {$toU}?", 'a' => "{$toU} offers specific compatibility or compression advantages depending on whether you are uploading to web, print, or portals."],
                        ['q' => "Does converting {$fromU} to {$toU} reduce image quality?", 'a' => "ToolsWallet uses high-quality encoding settings so your {$toU} output remains crisp and faithful to the original {$fromU}."],
                        ['q' => "Are there any daily limits on {$fromU} to {$toU} conversions?", 'a' => "No signup is needed and you can convert images freely for personal or commercial projects."],
                        ['q' => "Does it work on mobile phones?", 'a' => "Yes. Upload from your iPhone or Android gallery and download the {$toU} directly."],
                    ],
                ];
            }
        }

        return $pages;
    }

    /**
     * Cluster 4: PDF & Document Tools (~72 pages)
     */
    private static function buildPdfDocumentPages(): array
    {
        $pages = [];
        $pdfSources = [
            'jpg-to-pdf' => ['JPG to PDF', 'tools.pdf.images', 'Merge one or multiple JPG photos into a single print-ready PDF document.'],
            'png-to-pdf' => ['PNG to PDF', 'tools.pdf.images', 'Combine PNG screenshots or graphics into a clean PDF file.'],
            'webp-to-pdf' => ['WebP to PDF', 'tools.pdf.images', 'Convert modern WebP images into universally accepted PDF documents.'],
            'photos-to-pdf' => ['Photos to PDF', 'tools.pdf.images', 'Turn mobile camera photos and ID scans into a single PDF.'],
            'screenshots-to-pdf' => ['Screenshots to PDF', 'tools.pdf.images', 'Bundle multiple screenshots into an organized PDF report.'],
            'receipts-to-pdf' => ['Receipts to PDF', 'tools.pdf.images', 'Combine expense receipts into one PDF for reimbursement or tax filing.'],
            'notes-to-pdf' => ['Notes to PDF', 'tools.pdf.text', 'Convert plain text study notes or drafts into a formatted PDF.'],
            'text-to-pdf' => ['Text to PDF', 'tools.pdf.text', 'Generate a clean downloadable PDF from any text or essay.'],
            'resume-text-to-pdf' => ['Resume Text to PDF', 'tools.pdf.text', 'Export clean text resumes into a portable PDF file.'],
            'markdown-to-pdf' => ['Markdown to PDF', 'tools.pdf.text', 'Turn Markdown notes into a shareable PDF document.'],
        ];

        $contexts = ['online-free', 'for-email', 'for-whatsapp', 'for-job-application', 'for-students', 'no-watermark'];
        foreach ($pdfSources as $sKey => [$sLabel, $route, $sDesc]) {
            foreach ($contexts as $ctx) {
                $ctxLabel = ucwords(str_replace('-', ' ', $ctx));
                $slug = "{$sKey}-{$ctx}";
                $pages[] = [
                    'slug' => $slug,
                    'cluster' => 'PDF & Document Studio',
                    'category' => 'image',
                    'tool_route' => $route,
                    'tool_name' => $sLabel,
                    'widget' => 'link_only',
                    'title' => "{$sLabel} {$ctxLabel} (2026) — Fast & Private | ToolsWallet",
                    'meta_description' => "✓ {$sLabel} {$ctxLabel}. {$sDesc} 100% browser-based, zero watermarks, instant PDF download.",
                    'h1' => "{$sLabel} {$ctxLabel}",
                    'intro' => "{$sDesc} Built for {$ctxLabel} workflows with instant client-side processing and zero watermarks.",
                    'specs' => [
                        ['Conversion Type', $sLabel],
                        ['Workflow Focus', $ctxLabel],
                        ['Processing', '100% Client-Side in Browser'],
                        ['Watermark', 'None'],
                        ['Cost', 'Free Forever'],
                    ],
                    'steps' => [
                        "Open the {$sLabel} tool using the button above.",
                        'Add your files or text in the desired order.',
                        'Adjust page orientation or margins if needed.',
                        'Click Generate PDF and save your file immediately.',
                    ],
                    'faqs' => [
                        ['q' => "Is {$sLabel} {$ctxLabel} really free without watermarks?", 'a' => "Yes. ToolsWallet never stamps watermarks or locks pages behind a paywall."],
                        ['q' => "Are my documents uploaded to a server?", 'a' => "No. PDF generation runs locally in your browser for maximum privacy."],
                        ['q' => "Can I combine multiple pages into one PDF?", 'a' => "Yes. Add as many images or text blocks as needed and export a single PDF."],
                        ['q' => "Does the PDF open on iPhone, Android, and Windows?", 'a' => "Yes. Standard PDF files work across every device and PDF reader."],
                    ],
                ];
            }
        }

        // Invoice generator niches (12 pages)
        $invoiceNiches = [
            'freelancer', 'web-developer', 'graphic-designer', 'consultant', 'photographer',
            'contractor', 'tutor', 'digital-marketer', 'gst-india', 'usa-llc', 'plumber', 'videographer',
        ];
        foreach ($invoiceNiches as $niche) {
            $nLabel = ucwords(str_replace('-', ' ', $niche));
            $pages[] = [
                'slug' => "invoice-generator-for-{$niche}",
                'cluster' => 'PDF & Document Studio',
                'category' => 'documents',
                'tool_route' => 'tools.studio',
                'tool_params' => ['slug' => 'invoice-generator'],
                'tool_name' => 'Invoice Generator',
                'widget' => 'link_only',
                'title' => "Free Invoice Generator for {$nLabel} (2026) | ToolsWallet",
                'meta_description' => "✓ Create & download professional PDF invoices for {$nLabel}s. Add tax/GST, line items, and totals free — no signup required.",
                'h1' => "Free Invoice Generator for {$nLabel}",
                'intro' => "Build clean, itemized PDF invoices tailored for {$nLabel} billing. Calculate subtotals, tax/GST, and discounts automatically with zero signup.",
                'specs' => [
                    ['Designed For', $nLabel],
                    ['Output Format', 'Print & PDF Ready'],
                    ['Tax Support', 'GST / VAT / Sales Tax'],
                    ['Branding', 'Custom business & client details'],
                    ['Price', '100% Free'],
                ],
                'steps' => [
                    'Launch the Invoice Generator above.',
                    "Enter your {$nLabel} business name, client info, and invoice number.",
                    'Add billable line items, quantities, rates, and applicable tax.',
                    'Print or save as PDF to send to your client.',
                ],
                'faqs' => [
                    ['q' => "Can a {$nLabel} include tax or GST on this invoice?", 'a' => "Yes. You can add custom tax percentages and notes for GST, VAT, or US sales tax."],
                    ['q' => "Do I need an account to download my invoice?", 'a' => "No. Generate and export unlimited invoices without signing up."],
                    ['q' => "Is my client billing data stored?", 'a' => "No. Everything is generated in your browser session."],
                    ['q' => "Can I customize currency symbols?", 'a' => "Yes, format amounts for USD ($), INR (₹), EUR (€), GBP (£), and more."],
                ],
            ];
        }

        return $pages;
    }

    /**
     * Cluster 5: Finance, EMI, SIP, GST & Age Calculators (~250 pages)
     */
    private static function buildFinanceCalculatorPages(): array
    {
        $pages = [];

        // EMI Loan Calculators: 6 loan types × 16 amounts = 96 pages
        $loanTypes = [
            'home-loan' => ['Home Loan', '8.5% – 9.5%', '15–30 years'],
            'car-loan' => ['Car Loan', '8.75% – 11%', '3–7 years'],
            'personal-loan' => ['Personal Loan', '10.5% – 16%', '1–5 years'],
            'education-loan' => ['Education Loan', '8.5% – 11.5%', '5–15 years'],
            'business-loan' => ['Business Loan', '11% – 18%', '1–5 years'],
            'bike-loan' => ['Two-Wheeler / Bike Loan', '10% – 15%', '1–4 years'],
        ];
        $amounts = [
            '1-lakh' => '1 Lakh (₹1,00,000)',
            '2-lakh' => '2 Lakh (₹2,00,000)',
            '3-lakh' => '3 Lakh (₹3,00,000)',
            '5-lakh' => '5 Lakh (₹5,00,000)',
            '10-lakh' => '10 Lakh (₹10,00,000)',
            '15-lakh' => '15 Lakh (₹15,00,000)',
            '20-lakh' => '20 Lakh (₹20,00,000)',
            '25-lakh' => '25 Lakh (₹25,00,000)',
            '30-lakh' => '30 Lakh (₹30,00,000)',
            '40-lakh' => '40 Lakh (₹40,00,000)',
            '50-lakh' => '50 Lakh (₹50,00,000)',
            '75-lakh' => '75 Lakh (₹75,00,000)',
            '1-crore' => '1 Crore (₹1,00,00,000)',
            '2-crore' => '2 Crore (₹2,00,00,000)',
            '50k-usd' => '$50,000 USD',
            '250k-usd' => '$250,000 USD',
        ];

        foreach ($loanTypes as $lKey => [$lName, $rateRange, $tenureRange]) {
            foreach ($amounts as $aKey => $aLabel) {
                $slug = "{$lKey}-emi-calculator-{$aKey}";
                $pages[] = [
                    'slug' => $slug,
                    'cluster' => 'Finance, Loan EMI & Tax Calculators',
                    'category' => 'calculator',
                    'tool_route' => 'tools.calc.emi',
                    'tool_name' => 'EMI Calculator',
                    'widget' => 'link_only',
                    'title' => "{$aLabel} {$lName} EMI Calculator (2026) — Monthly EMI | ToolsWallet",
                    'meta_description' => "✓ Calculate monthly EMI, total interest & amortization for a {$aLabel} {$lName}. Typical rates {$rateRange}, tenure {$tenureRange}. Free & instant.",
                    'h1' => "{$aLabel} {$lName} EMI Calculator",
                    'intro' => "Plan your {$aLabel} {$lName} repayments accurately. Check monthly EMI, total interest payable, and principal-to-interest breakdown across {$tenureRange}.",
                    'specs' => [
                        ['Loan Type', $lName],
                        ['Principal Amount', $aLabel],
                        ['Typical Interest Rate', $rateRange],
                        ['Common Tenure', $tenureRange],
                        ['Formula Used', 'Reducing Balance Monthly EMI'],
                    ],
                    'steps' => [
                        'Open the EMI Calculator using the button above.',
                        "Enter {$aLabel} as your loan principal amount.",
                        "Set your bank's interest rate (typically {$rateRange}) and loan tenure.",
                        'Review your monthly EMI and total interest cost immediately.',
                    ],
                    'faqs' => [
                        ['q' => "How is EMI calculated for a {$aLabel} {$lName}?", 'a' => "EMI uses the reducing-balance formula: P × r × (1+r)^n / ((1+r)^n - 1), where P is {$aLabel} and r is monthly interest."],
                        ['q' => "How can I reduce interest on a {$lName}?", 'a' => "Choosing a shorter tenure or making annual principal prepayments significantly lowers total interest."],
                        ['q' => "Does this EMI calculator work for both fixed and floating rates?", 'a' => "Yes. You can test multiple interest rates to see how rate changes affect your monthly EMI."],
                        ['q' => "Is any personal financial data saved?", 'a' => "No. All EMI calculations run privately in your browser."],
                    ],
                ];
            }
        }

        // SIP Calculators: 8 amounts × 7 tenures = 56 pages
        $sipAmounts = ['500', '1000', '2000', '3000', '5000', '10000', '15000', '25000'];
        $sipTenures = ['3-years', '5-years', '7-years', '10-years', '15-years', '20-years', '25-years'];
        foreach ($sipAmounts as $amt) {
            foreach ($sipTenures as $ten) {
                $tenLabel = str_replace('-', ' ', $ten);
                $slug = "sip-calculator-{$amt}-per-month-for-{$ten}";
                $pages[] = [
                    'slug' => $slug,
                    'cluster' => 'Finance, Loan EMI & Tax Calculators',
                    'category' => 'calculator',
                    'tool_route' => 'tools.calc.sip',
                    'tool_name' => 'SIP & Mutual Fund Calculator',
                    'widget' => 'link_only',
                    'title' => "₹{$amt} Monthly SIP Calculator for {$tenLabel} (2026) | ToolsWallet",
                    'meta_description' => "✓ Calculate wealth & returns for a ₹{$amt}/month SIP over {$tenLabel} at 10%, 12% or 15% expected CAGR. Free Mutual Fund SIP tool.",
                    'h1' => "₹{$amt} Per Month SIP Calculator for {$tenLabel}",
                    'intro' => "Estimate your mutual fund corpus if you invest ₹{$amt} every month for {$tenLabel}. Compare invested capital vs. compounded wealth gains.",
                    'specs' => [
                        ['Monthly SIP', "₹{$amt}"],
                        ['Investment Horizon', ucwords($tenLabel)],
                        ['Typical Equity CAGR', '12% – 15% p.a.'],
                        ['Compounding', 'Monthly Compounding'],
                        ['Tool Access', 'Free & Instant'],
                    ],
                    'steps' => [
                        'Open the SIP Calculator above.',
                        "Enter ₹{$amt} as your monthly investment amount.",
                        "Set duration to {$tenLabel} and expected annual return (e.g. 12%).",
                        'View your total invested amount, estimated returns, and maturity value.',
                    ],
                    'faqs' => [
                        ['q' => "How much will ₹{$amt} per month grow in {$tenLabel}?", 'a' => "Your final corpus depends on the annual return rate (CAGR). Use the calculator above to test 10%, 12%, and 15% scenarios."],
                        ['q' => "Does SIP compounding accelerate over {$tenLabel}?", 'a' => "Yes. Longer horizons like 10–25 years allow returns to compound on previous returns exponentially."],
                        ['q' => "Can I step up my ₹{$amt} SIP later?", 'a' => "Yes, increasing your SIP annually as income grows boosts your final corpus substantially."],
                        ['q' => "Is this SIP calculator free?", 'a' => "Yes, 100% free with zero signup."],
                    ],
                ];
            }
        }

        // GST Calculators: 4 rates × 10 sectors = 40 pages
        $gstRates = ['5', '12', '18', '28'];
        $gstSectors = [
            'electronics', 'clothing', 'restaurants', 'software-saas', 'freelance-services',
            'furniture', 'automobiles', 'gold-jewelry', 'ecommerce', 'construction',
        ];
        foreach ($gstRates as $rate) {
            foreach ($gstSectors as $sector) {
                $secLabel = ucwords(str_replace('-', ' ', $sector));
                $slug = "gst-calculator-{$rate}-percent-for-{$sector}";
                $pages[] = [
                    'slug' => $slug,
                    'cluster' => 'Finance, Loan EMI & Tax Calculators',
                    'category' => 'calculator',
                    'tool_route' => 'tools.calc.gst',
                    'tool_name' => 'GST Calculator',
                    'widget' => 'link_only',
                    'title' => "{$rate}% GST Calculator for {$secLabel} (Inclusive & Exclusive) | ToolsWallet",
                    'meta_description' => "✓ Calculate {$rate}% GST (CGST + SGST / IGST) for {$secLabel} invoices. Instant GST inclusive & exclusive breakdown.",
                    'h1' => "{$rate}% GST Calculator for {$secLabel}",
                    'intro' => "Compute accurate {$rate}% GST for {$secLabel} billing. Split tax into CGST (" . ($rate / 2) . "%) + SGST (" . ($rate / 2) . "%) or IGST ({$rate}%) in one click.",
                    'specs' => [
                        ['GST Slab', "{$rate}%"],
                        ['CGST + SGST Split', ($rate / 2) . '% + ' . ($rate / 2) . '%'],
                        ['Industry', $secLabel],
                        ['Modes', 'GST Inclusive & GST Exclusive'],
                        ['Accuracy', 'Exact 2-decimal invoice rounding'],
                    ],
                    'steps' => [
                        'Launch the GST Calculator above.',
                        'Enter your base price or GST-inclusive invoice total.',
                        "Select the {$rate}% GST slab.",
                        'Copy the net amount, CGST, SGST, and gross total.',
                    ],
                    'faqs' => [
                        ['q' => "How is {$rate}% GST split between CGST and SGST?", 'a' => "For intra-state {$secLabel} supply, {$rate}% GST splits equally into " . ($rate / 2) . "% CGST and " . ($rate / 2) . "% SGST."],
                        ['q' => "How do I reverse-calculate {$rate}% GST from a total?", 'a' => "Switch to GST Inclusive mode in the calculator to extract the base price and {$rate}% tax component."],
                        ['q' => "Is this suitable for GST invoice preparation?", 'a' => "Yes, it provides exact figures ready for tax invoices and GSTR filing."],
                        ['q' => "Is it free to use?", 'a' => "Yes, completely free with no login."],
                    ],
                ];
            }
        }

        // Age Calculators for Exams & Milestones (~30 pages)
        $ageMilestones = [
            'upsc-cse-2026', 'ssc-cgl-2026', 'ssc-chsl-2026', 'ibps-po-2026', 'sbi-po-2026',
            'nda-2026', 'cds-2026', 'neet-ug-2026', 'jee-main-2026', 'clat-2026',
            'rbi-grade-b-2026', 'rrb-ntpc-2026', 'agniveer-2026', 'gate-2026', 'cat-2026',
            'school-admission-2026', 'indian-passport', 'us-visa', 'retirement-60', 'senior-citizen-india',
            'driving-license-india', 'voting-eligibility', 'marriage-eligibility', 'ugc-net-2026', 'ctet-2026',
            'cuet-2026', 'lic-aao-2026', 'nabard-2026', 'afcat-2026', 'state-psc-2026',
        ];
        foreach ($ageMilestones as $m) {
            $mLabel = strtoupper(str_replace('-', ' ', $m));
            $pages[] = [
                'slug' => "age-calculator-for-{$m}",
                'cluster' => 'Finance, Loan EMI & Tax Calculators',
                'category' => 'calculator',
                'tool_route' => 'tools.calc.age',
                'tool_name' => 'Age Calculator',
                'widget' => 'link_only',
                'title' => "Age Calculator for {$mLabel} — Exact Years, Months, Days | ToolsWallet",
                'meta_description' => "✓ Check exact age eligibility for {$mLabel} by cutoff date. Instant years, months, days & next birthday breakdown.",
                'h1' => "Age Calculator for {$mLabel}",
                'intro' => "Verify your exact age as of the {$mLabel} cutoff date. Get precise years, months, and days to confirm exam or application eligibility.",
                'specs' => [
                    ['Target Milestone', $mLabel],
                    ['Output Precision', 'Years, Months, Days & Total Days'],
                    ['Custom Cutoff Date', 'Supported'],
                    ['Privacy', 'DOB is never stored'],
                    ['Access', 'Free Online'],
                ],
                'steps' => [
                    'Open the Age Calculator above.',
                    'Enter your Date of Birth (DOB).',
                    "Set the target/as-on cutoff date required by {$mLabel}.",
                    'Read your exact age in years, months, and days.',
                ],
                'faqs' => [
                    ['q' => "How do I check {$mLabel} age eligibility on a specific cutoff date?", 'a' => "Enter your DOB and change the 'Age at the Date of' field to the official {$mLabel} cutoff date."],
                    ['q' => "Does it account for leap years?", 'a' => "Yes. All calendar months and leap years (Feb 29) are calculated accurately."],
                    ['q' => "Is my date of birth saved anywhere?", 'a' => "No. All calculations happen locally in your browser."],
                    ['q' => "Can I use it on mobile?", 'a' => "Yes, works cleanly on any smartphone or desktop."],
                ],
            ];
        }

        return $pages;
    }

    /**
     * Cluster 6: Unit & Measurement Converters (~100 pages)
     */
    private static function buildUnitConversionPages(): array
    {
        $pages = [];
        $pairs = [
            ['kg', 'lbs', 'Kilograms to Pounds', '1 kg = 2.20462 lbs'],
            ['lbs', 'kg', 'Pounds to Kilograms', '1 lb = 0.453592 kg'],
            ['cm', 'inches', 'Centimeters to Inches', '1 cm = 0.393701 in'],
            ['inches', 'cm', 'Inches to Centimeters', '1 in = 2.54 cm'],
            ['feet', 'meters', 'Feet to Meters', '1 ft = 0.3048 m'],
            ['meters', 'feet', 'Meters to Feet', '1 m = 3.28084 ft'],
            ['km', 'miles', 'Kilometers to Miles', '1 km = 0.621371 mi'],
            ['miles', 'km', 'Miles to Kilometers', '1 mi = 1.60934 km'],
            ['sqft', 'sqm', 'Square Feet to Square Meters', '1 sq ft = 0.092903 sq m'],
            ['sqm', 'sqft', 'Square Meters to Square Feet', '1 sq m = 10.7639 sq ft'],
            ['acre', 'hectare', 'Acres to Hectares', '1 acre = 0.404686 ha'],
            ['hectare', 'acre', 'Hectares to Acres', '1 ha = 2.47105 acres'],
            ['celsius', 'fahrenheit', 'Celsius to Fahrenheit', '(°C × 9/5) + 32 = °F'],
            ['fahrenheit', 'celsius', 'Fahrenheit to Celsius', '(°F − 32) × 5/9 = °C'],
            ['liter', 'gallon', 'Liters to US Gallons', '1 L = 0.264172 gal'],
            ['gallon', 'liter', 'US Gallons to Liters', '1 gal = 3.78541 L'],
            ['mb', 'gb', 'Megabytes to Gigabytes', '1 GB = 1024 MB (binary) / 1000 MB (decimal)'],
            ['gb', 'tb', 'Gigabytes to Terabytes', '1 TB = 1024 GB'],
            ['kb', 'mb', 'Kilobytes to Megabytes', '1 MB = 1024 KB'],
            ['grams', 'ounces', 'Grams to Ounces', '1 g = 0.035274 oz'],
            ['ounces', 'grams', 'Ounces to Grams', '1 oz = 28.3495 g'],
            ['ml', 'oz', 'Milliliters to Fluid Ounces', '1 ml = 0.033814 fl oz'],
            ['oz', 'ml', 'Fluid Ounces to Milliliters', '1 fl oz = 29.5735 ml'],
            ['kmh', 'mph', 'KM/H to MPH', '1 km/h = 0.621371 mph'],
            ['mph', 'kmh', 'MPH to KM/H', '1 mph = 1.60934 km/h'],
            ['mm', 'inches', 'Millimeters to Inches', '1 mm = 0.0393701 in'],
            ['inches', 'mm', 'Inches to Millimeters', '1 in = 25.4 mm'],
            ['yards', 'meters', 'Yards to Meters', '1 yd = 0.9144 m'],
            ['meters', 'yards', 'Meters to Yards', '1 m = 1.09361 yd'],
            ['ton', 'kg', 'Metric Tons to Kilograms', '1 ton = 1000 kg'],
        ];

        $contexts = ['online', 'formula-and-chart', 'calculator'];
        foreach ($pairs as [$from, $to, $label, $formula]) {
            foreach ($contexts as $ctx) {
                $ctxLabel = ucwords(str_replace('-', ' ', $ctx));
                $slug = "convert-{$from}-to-{$to}-{$ctx}";
                $pages[] = [
                    'slug' => $slug,
                    'cluster' => 'Unit & Measurement Converters',
                    'category' => 'calculator',
                    'tool_route' => 'tools.calc.units',
                    'tool_name' => 'Unit Converter',
                    'widget' => 'link_only',
                    'title' => "{$label} ({$ctxLabel}) — Instant Converter | ToolsWallet",
                    'meta_description' => "✓ Convert {$label} instantly. Formula: {$formula}. Free, accurate {$ctxLabel} tool for school, engineering & daily use.",
                    'h1' => "{$label} — {$ctxLabel}",
                    'intro' => "Convert {$label} with precision using the standard factor ({$formula}). Ideal for engineering, cooking, travel, real estate, and homework.",
                    'specs' => [
                        ['Conversion', $label],
                        ['Standard Formula', $formula],
                        ['Precision', 'Up to 6 decimal places'],
                        ['Reverse Conversion', 'Supported in 1 click'],
                        ['Cost', 'Free Online'],
                    ],
                    'steps' => [
                        'Open the Unit Converter above.',
                        "Select {$from} as input and {$to} as output.",
                        'Type your value — conversion updates live as you type.',
                        'Copy the exact result with one click.',
                    ],
                    'faqs' => [
                        ['q' => "What is the exact formula for {$label}?", 'a' => "The standard conversion rule is: {$formula}."],
                        ['q' => "Can I convert {$to} back to {$from}?", 'a' => "Yes, swap the units inside the converter to reverse the calculation instantly."],
                        ['q' => "How accurate is this {$label} converter?", 'a' => "It uses IEEE double-precision constants for engineering and academic accuracy."],
                        ['q' => "Does it work offline or on mobile?", 'a' => "Yes, it runs completely in your browser on any device."],
                    ],
                ];
            }
        }

        return $pages;
    }

    /**
     * Cluster 7: SEO, Webmaster & Marketing Guides (~120 pages)
     */
    private static function buildSeoWebmasterPages(): array
    {
        $pages = [];
        $seoTools = [
            'seo-audit' => ['Website SEO Audit', 'tools.seo.audit'],
            'sitemap-generator' => ['XML Sitemap Generator', 'tools.seo.sitemap'],
            'robots-txt' => ['Robots.txt Generator', 'tools.seo.robots'],
            'meta-tags' => ['Meta & Open Graph Studio', 'tools.seo.meta'],
            'http-inspector' => ['HTTP Header & Link Checker', 'tools.seo.inspector'],
            'schema-jsonld' => ['Schema JSON-LD Generator', 'tools.studio', ['slug' => 'schema-jsonld']],
            'serp-preview' => ['SERP Snippet Preview', 'tools.studio', ['slug' => 'serp-preview']],
            'keyword-density' => ['Keyword Density Checker', 'tools.studio', ['slug' => 'keyword-density']],
            'utm-builder' => ['UTM Campaign Link Builder', 'tools.studio', ['slug' => 'utm-builder']],
            'canonical-checker' => ['Canonical Tag Builder', 'tools.studio', ['slug' => 'canonical-tag-generator']],
        ];

        $platforms = [
            'wordpress', 'shopify', 'nextjs', 'laravel', 'webflow', 'wix',
            'ecommerce', 'saas-landing-page', 'local-business', 'blog', 'portfolio', 'news-site',
        ];

        foreach ($seoTools as $tKey => $tInfo) {
            $tName = $tInfo[0];
            $tRoute = $tInfo[1];
            $tParams = $tInfo[2] ?? [];
            foreach ($platforms as $plat) {
                $pLabel = ucwords(str_replace('-', ' ', $plat));
                $slug = "{$tKey}-for-{$plat}";
                $pages[] = [
                    'slug' => $slug,
                    'cluster' => 'SEO, Webmaster & CTR Optimization',
                    'category' => 'seo',
                    'tool_route' => $tRoute,
                    'tool_params' => $tParams,
                    'tool_name' => $tName,
                    'widget' => 'link_only',
                    'title' => "{$tName} for {$pLabel} (2026) — Boost Rankings & CTR | ToolsWallet",
                    'meta_description' => "✓ Free {$tName} tailored for {$pLabel}. Fix technical SEO, improve Google Search Console indexing, and increase organic CTR.",
                    'h1' => "{$tName} for {$pLabel}",
                    'intro' => "Optimize your {$pLabel} website with our free {$tName}. Catch indexing blockers, strengthen on-page signals, and boost click-through rate in Google Search.",
                    'specs' => [
                        ['Target Stack', $pLabel],
                        ['SEO Focus', $tName],
                        ['Primary Benefit', 'Higher Indexing & Organic CTR'],
                        ['Signup Required', 'None'],
                        ['Cost', '100% Free'],
                    ],
                    'steps' => [
                        "Launch {$tName} above.",
                        "Enter your {$pLabel} URL, copy, or configuration.",
                        'Run the check or generate clean SEO code/tags.',
                        "Apply the recommendations to your {$pLabel} site and re-submit in Search Console.",
                    ],
                    'faqs' => [
                        ['q' => "How does {$tName} help a {$pLabel} site rank better?", 'a' => "It ensures clean crawlability, valid metadata, and strong relevance signals that Googlebot and users expect."],
                        ['q' => "Can this help fix 'Crawled - currently not indexed' in GSC?", 'a' => "Yes. Combining strong canonicals, clean sitemaps, and unique on-page content directly improves indexation."],
                        ['q' => "Is it safe for live {$pLabel} sites?", 'a' => "Yes. All checks are read-only and non-intrusive."],
                        ['q' => "Do I need an SEO agency subscription?", 'a' => "No, ToolsWallet provides these webmaster tools 100% free."],
                    ],
                ];
            }
        }

        return $pages;
    }

    /**
     * Cluster 8: Developer, Security, QR & Text Utilities (~160 pages)
     */
    private static function buildUtilityDevPages(): array
    {
        $pages = [];

        // QR Code Generator use cases (40 pages)
        $qrCases = [
            'wifi', 'upi-payment', 'whatsapp', 'instagram', 'youtube', 'vcard-contact',
            'restaurant-menu', 'google-review', 'event-ticket', 'pdf-download',
            'zoom-meeting', 'website-url', 'app-store', 'email-mailto', 'sms-message',
            'wedding-invitation', 'business-card', 'real-estate-sign', 'classroom-notes', 'shopify-product',
        ];
        foreach ($qrCases as $qr) {
            $qLabel = ucwords(str_replace('-', ' ', $qr));
            foreach (['free', 'high-resolution-png'] as $variant) {
                $vLabel = $variant === 'free' ? 'Free Online' : 'High-Resolution PNG';
                $slug = "qr-code-generator-for-{$qr}-{$variant}";
                $pages[] = [
                    'slug' => $slug,
                    'cluster' => 'QR Code, Developer & Text Utilities',
                    'category' => 'developer',
                    'tool_route' => 'tools.utility.qr',
                    'tool_name' => 'QR Code Generator',
                    'widget' => 'link_only',
                    'title' => "QR Code Generator for {$qLabel} ({$vLabel}) | ToolsWallet",
                    'meta_description' => "✓ Create a scannable {$qLabel} QR code ({$vLabel}). No expiration, no tracking redirects, instant PNG/SVG download.",
                    'h1' => "QR Code Generator for {$qLabel} ({$vLabel})",
                    'intro' => "Generate a permanent, watermark-free QR code for {$qLabel}. Direct static encoding means your QR code never expires.",
                    'specs' => [
                        ['QR Use Case', $qLabel],
                        ['Output Quality', $vLabel],
                        ['Expiration', 'Never expires (static QR)'],
                        ['Watermark', 'None'],
                        ['Signup', 'Not required'],
                    ],
                    'steps' => [
                        'Open the QR Code Generator above.',
                        "Paste your {$qLabel} link, text, or details.",
                        'Customize size and error correction if needed.',
                        'Download the crisp QR code ready for print or digital sharing.',
                    ],
                    'faqs' => [
                        ['q' => "Will my {$qLabel} QR code ever expire?", 'a' => "No. ToolsWallet generates direct static QR codes with no middleman redirect links."],
                        ['q' => "Can I print this {$qLabel} QR code on flyers or packaging?", 'a' => "Yes. High-resolution output scans cleanly on both iOS and Android cameras."],
                        ['q' => "Is there a scan limit?", 'a' => "No. Unlimited scans forever."],
                        ['q' => "Is it free for commercial use?", 'a' => "Yes, 100% free."],
                    ],
                ];
            }
        }

        // Dev & Text utilities across use cases (~120 pages)
        $devTools = [
            'json-formatter' => ['JSON Formatter & Validator', 'tools.utility.json', ['api-response', 'config-files', 'webpack-package', 'postman-payload', 'rest-api', 'graphql', 'geojson', 'schema-debug']],
            'base64-encoder' => ['Base64 Encoder & Decoder', 'tools.utility.base64', ['jwt-tokens', 'basic-auth', 'data-uri', 'email-attachments', 'api-keys', 'utf8-strings', 'svg-inline', 'css-background']],
            'password-hash' => ['Password & Hash Generator', 'tools.utility.password', ['bcrypt-laravel', 'sha256-checksum', 'sha512-security', 'md5-verification', 'api-secret', 'database-seed', 'hmac-signing', 'strong-passwords']],
            'word-counter' => ['Word & Character Counter', 'tools.utility.words', ['seo-articles', 'meta-descriptions', 'essays', 'twitter-x-posts', 'linkedin-posts', 'youtube-titles', 'cover-letters', 'academic-papers']],
            'case-converter' => ['Text Case Converter', 'tools.utility.case', ['title-case-headlines', 'snake-case-code', 'camel-case-js', 'kebab-case-urls', 'uppercase-headings', 'sentence-case', 'sql-keywords', 'csv-headers']],
            'lorem-ipsum' => ['Lorem Ipsum Generator', 'tools.utility.lorem', ['figma-mockups', 'tailwind-cards', 'email-templates', 'landing-pages', 'blog-wireframes', 'mobile-ui', 'print-layouts', 'react-components']],
        ];

        foreach ($devTools as $dKey => [$dName, $dRoute, $cases]) {
            foreach ($cases as $c) {
                $cLabel = ucwords(str_replace('-', ' ', $c));
                foreach (['online', 'free-tool'] as $suffix) {
                    $sLabel = $suffix === 'online' ? 'Online' : 'Free Tool';
                    $slug = "{$dKey}-for-{$c}-{$suffix}";
                    $pages[] = [
                        'slug' => $slug,
                        'cluster' => 'QR Code, Developer & Text Utilities',
                        'category' => 'developer',
                        'tool_route' => $dRoute,
                        'tool_name' => $dName,
                        'widget' => 'link_only',
                        'title' => "{$dName} for {$cLabel} ({$sLabel}) | ToolsWallet",
                        'meta_description' => "✓ Fast {$dName} for {$cLabel}. Client-side processing, instant copy/export, zero tracking on ToolsWallet.",
                        'h1' => "{$dName} for {$cLabel}",
                        'intro' => "Use our {$dName} tailored for {$cLabel}. Runs locally in your browser with instant formatting, validation, and one-click copy.",
                        'specs' => [
                            ['Utility', $dName],
                            ['Use Case', $cLabel],
                            ['Execution', '100% Client-Side'],
                            ['Data Retention', 'Zero — never logged'],
                            ['Access', $sLabel],
                        ],
                        'steps' => [
                            "Open {$dName} above.",
                            "Paste your {$cLabel} input into the editor.",
                            'Inspect the instant output or validation feedback.',
                            'Copy or download the clean result.',
                        ],
                        'faqs' => [
                            ['q' => "Is {$dName} safe for sensitive {$cLabel} data?", 'a' => "Yes. Processing happens locally inside your browser without sending payloads to third parties."],
                            ['q' => "Does it support large inputs?", 'a' => "Yes, it handles large blocks of text or JSON smoothly."],
                            ['q' => "Can I copy the result in one click?", 'a' => "Yes, a dedicated Copy button is built right in."],
                            ['q' => "Is any login needed?", 'a' => "No, use it freely anytime."],
                        ],
                    ];
                }
            }
        }

        return $pages;
    }

    /**
     * Cluster 9: Typing Tests, Health & Student Tools (~120 pages)
     */
    private static function buildTypingHealthStudentPages(): array
    {
        $pages = [];

        // Typing tests (30 pages)
        $typingCases = [
            'ssc-chsl', 'ssc-cgl', 'rrb-ntpc', 'cpct-mp', 'ibps-clerk', 'high-court-clerk',
            '1-minute-test', '2-minute-test', '3-minute-test', '5-minute-test', '10-minute-test',
            'beginners', 'programmers', 'data-entry', 'transcription',
        ];
        foreach ($typingCases as $tc) {
            $tLabel = strtoupper(str_replace('-', ' ', $tc));
            foreach (['english' => ['English Typing Test', 'tools.typing.english'], 'hindi' => ['Hindi Typing Test (Mangal/Inscript)', 'tools.typing.hindi']] as $lang => [$lName, $route]) {
                $slug = "{$lang}-typing-test-for-{$tc}";
                $pages[] = [
                    'slug' => $slug,
                    'cluster' => 'Typing Speed, Health & Student Tools',
                    'category' => 'typing',
                    'tool_route' => $route,
                    'tool_name' => $lName,
                    'widget' => 'link_only',
                    'title' => "{$lName} for {$tLabel} (WPM & Accuracy) | ToolsWallet",
                    'meta_description' => "✓ Practice {$lName} for {$tLabel} with live WPM, CPM & accuracy tracking. Free online exam-ready typing practice.",
                    'h1' => "{$lName} for {$tLabel}",
                    'intro' => "Sharpen your speed and accuracy for {$tLabel} using our {$lName}. Track real-time WPM, error rate, and keystroke consistency.",
                    'specs' => [
                        ['Language', ucfirst($lang)],
                        ['Exam / Mode', $tLabel],
                        ['Metrics Tracked', 'WPM, Net WPM, Accuracy %'],
                        ['Ads / Popups', 'Zero distractions'],
                        ['Cost', 'Free Online'],
                    ],
                    'steps' => [
                        "Open the {$lName} above.",
                        'Select your test duration and start typing the passage.',
                        'Monitor live WPM and accuracy percentage.',
                        'Review mistakes and repeat to beat your personal best.',
                    ],
                    'faqs' => [
                        ['q' => "What WPM is required for {$tLabel}?", 'a' => "Most government and data-entry exams require 30–35 WPM in English or 25–30 WPM in Hindi with ≥95% accuracy."],
                        ['q' => "Does it calculate net WPM after errors?", 'a' => "Yes, both gross WPM and accuracy-adjusted net WPM are displayed."],
                        ['q' => "Can I practice daily for free?", 'a' => "Yes, unlimited practice sessions with zero signup."],
                        ['q' => "Does it work on external USB keyboards?", 'a' => "Yes, works on desktop, laptop, and OTG keyboards."],
                    ],
                ];
            }
        }

        // Health BMI & Student CGPA/GPA (~50 pages)
        $bmiGroups = [
            'men', 'women', 'teenagers', 'athletes', 'seniors', 'indian-adults', 'us-adults',
            'runners', 'gym-beginners', 'weight-loss',
        ];
        foreach ($bmiGroups as $bg) {
            $bLabel = ucwords(str_replace('-', ' ', $bg));
            foreach (['metric-cm-kg', 'imperial-ft-lbs'] as $unit) {
                $uLabel = $unit === 'metric-cm-kg' ? 'CM & KG' : 'Feet/Inches & Lbs';
                $slug = "bmi-calculator-for-{$bg}-{$unit}";
                $pages[] = [
                    'slug' => $slug,
                    'cluster' => 'Typing Speed, Health & Student Tools',
                    'category' => 'health',
                    'tool_route' => 'tools.calc.bmi',
                    'tool_name' => 'BMI Calculator',
                    'widget' => 'link_only',
                    'title' => "BMI Calculator for {$bLabel} ({$uLabel}) — Instant Health Check | ToolsWallet",
                    'meta_description' => "✓ Calculate Body Mass Index (BMI) for {$bLabel} using {$uLabel}. See healthy weight range & WHO category free.",
                    'h1' => "BMI Calculator for {$bLabel} ({$uLabel})",
                    'intro' => "Check your Body Mass Index for {$bLabel} in {$uLabel}. Instantly see whether your weight falls in underweight, normal, overweight, or obese ranges.",
                    'specs' => [
                        ['Target Group', $bLabel],
                        ['Units', $uLabel],
                        ['Reference Standard', 'WHO & Asian BMI Cutoffs'],
                        ['Output', 'BMI Score + Healthy Weight Range'],
                        ['Privacy', '100% Private'],
                    ],
                    'steps' => [
                        'Open the BMI Calculator above.',
                        "Enter height and weight in {$uLabel}.",
                        'View your BMI score and category instantly.',
                        'Compare against your ideal healthy weight range.',
                    ],
                    'faqs' => [
                        ['q' => "What is a healthy BMI for {$bLabel}?", 'a' => "Standard WHO healthy BMI is 18.5 to 24.9 (or 18.5 to 22.9 under Asian-Indian guidelines)."],
                        ['q' => "Can I switch between {$uLabel} and other units?", 'a' => "Yes, both metric and imperial units are supported."],
                        ['q' => "Is BMI accurate for muscular athletes?", 'a' => "BMI is a screening metric; high muscle mass can elevate BMI without excess body fat."],
                        ['q' => "Is my health data stored?", 'a' => "No, nothing is saved on our servers."],
                    ],
                ];
            }
        }

        // Student CGPA / GPA converters (25 pages)
        $universities = [
            'cbse-class-10', 'cbse-class-12', 'vtu', 'mumbai-university', 'anna-university',
            'aktu-uptu', 'gtu', 'sppu-pune', 'delhi-university', 'calcutta-university',
            'makaut', 'rgpv', 'jntu', 'kerala-university', 'osmania-university',
            'bput', 'ipu-delhi', 'rtu-kota', 'usa-4-point-gpa', 'uk-degree-classification',
            'engineering-btech', 'mba-pgdm', 'bsc-degree', 'mca-bca', 'canada-gpa',
        ];
        foreach ($universities as $uni) {
            $uLabel = strtoupper(str_replace('-', ' ', $uni));
            $slug = "cgpa-to-percentage-calculator-{$uni}";
            $pages[] = [
                'slug' => $slug,
                'cluster' => 'Typing Speed, Health & Student Tools',
                'category' => 'student',
                'tool_route' => 'tools.studio',
                'tool_params' => ['slug' => 'cgpa-to-percentage'],
                'tool_name' => 'CGPA to Percentage Calculator',
                'widget' => 'link_only',
                'title' => "CGPA to Percentage Calculator for {$uLabel} (2026) | ToolsWallet",
                'meta_description' => "✓ Convert {$uLabel} CGPA to exact percentage free. Instant 10-point & 4-point scale conversion for resumes & admissions.",
                'h1' => "CGPA to Percentage Calculator ({$uLabel})",
                'intro' => "Convert your {$uLabel} CGPA into an accurate percentage score for job applications, college admissions, and scholarship forms.",
                'specs' => [
                    ['Board / University', $uLabel],
                    ['Scale', '10-Point / 4-Point CGPA'],
                    ['Common Multiplier', '9.5× or University Specific'],
                    ['Use Case', 'Resumes, Gate, Abroad Admissions'],
                    ['Cost', 'Free Online'],
                ],
                'steps' => [
                    'Open the CGPA to Percentage Calculator above.',
                    'Enter your cumulative CGPA.',
                    'Select your grading scale or multiplier.',
                    'Copy your converted percentage immediately.',
                ],
                'faqs' => [
                    ['q' => "How is {$uLabel} CGPA converted to percentage?", 'a' => "Most Indian boards multiply CGPA by 9.5 (CBSE) or 10 (some engineering universities). Always check your marksheet back-side formula."],
                    ['q' => "Can I convert percentage back to CGPA?", 'a' => "Yes, divide by the applicable factor or use the reverse mode."],
                    ['q' => "Is this accepted for job portals?", 'a' => "Use the exact university formula on your transcript for official forms."],
                    ['q' => "Is it free?", 'a' => "Yes, 100% free with no signup."],
                ],
            ];
        }

        return $pages;
    }

    /**
     * Cluster 10: Extra Image Pixel/Dimension & Percentage/Tax Guides (~70 pages)
     */
    private static function buildExtraFinanceAndImagePages(): array
    {
        $pages = [];

        // Image compression/resizing by common pixel dimensions (30 pages)
        $dimensions = [
            '1920x1080' => 'Full HD Wallpaper & YouTube Thumbnail',
            '1280x720' => 'HD Video & Blog Cover',
            '1200x630' => 'Open Graph / Social Share Preview',
            '1080x1080' => 'Instagram Square Post',
            '1080x1350' => 'Instagram Portrait Post',
            '1080x1920' => 'Instagram Story / Reels / Shorts',
            '1584x396' => 'LinkedIn Profile Banner',
            '800x800' => 'E-Commerce Product Square',
            '512x512' => 'App Icon & Favicon Large',
            '300x300' => 'Avatar & Profile Thumbnail',
            '200x230' => 'Government Exam Passport Photo',
            '140x60' => 'Exam Signature Box',
            '600x600' => 'US Visa DS-160 Square Photo',
            '2560x1440' => 'YouTube Channel Art / QHD',
            '1600x900' => 'Presentation 16:9 Slide Image',
        ];
        foreach ($dimensions as $dim => $use) {
            foreach (['compress', 'optimize'] as $action) {
                $aLabel = ucfirst($action);
                $slug = "{$action}-{$dim}-image-online";
                $pages[] = [
                    'slug' => $slug,
                    'cluster' => 'Image Compression & Size Reduction',
                    'category' => 'image',
                    'tool_route' => 'tools.image.compress',
                    'tool_name' => 'Image Compressor',
                    'widget' => 'image_compress',
                    'preset_kb' => 150,
                    'preset_format' => 'jpg',
                    'title' => "{$aLabel} {$dim} Image Online Free ({$use}) | ToolsWallet",
                    'meta_description' => "✓ {$aLabel} {$dim} px images for {$use} without losing sharpness. Free JPG, PNG & WebP compressor — EXIF stripped.",
                    'h1' => "{$aLabel} {$dim} Image Online",
                    'intro' => "Shrink {$dim} px images built for {$use}. Reduce payload size by up to 80% while keeping crisp detail and exact aspect ratio.",
                    'specs' => [
                        ['Target Dimensions', "{$dim} px"],
                        ['Primary Use', $use],
                        ['Supported Formats', 'JPG, PNG, WebP'],
                        ['EXIF Privacy', 'Stripped automatically'],
                        ['Cost', 'Free Online'],
                    ],
                    'steps' => [
                        "Upload your {$dim} image in the compressor above.",
                        'Choose your preferred quality level (75–85% recommended).',
                        'Click Compress Image to reduce file weight.',
                        'Download the clean, optimized image.',
                    ],
                    'faqs' => [
                        ['q' => "Does compressing a {$dim} image change its pixel dimensions?", 'a' => "Our Image Compressor preserves your {$dim} px dimensions while optimizing file size."],
                        ['q' => "What file size should a {$dim} {$use} image be?", 'a' => "For web use, aim for under 100–200 KB for fast loading and Core Web Vitals."],
                        ['q' => "Is it free and watermark-free?", 'a' => "Yes, 100% free with zero watermarks."],
                        ['q' => "Are my files private?", 'a' => "Yes, EXIF metadata is stripped and nothing is shared."],
                    ],
                ];
            }
        }

        // Percentage calculators (40 pages)
        $pctCases = [
            'marks-to-percentage', 'discount-calculator', 'salary-hike-percentage', 'profit-margin',
            'loss-percentage', 'gst-percentage', 'attendance-percentage', 'exam-score-percentage',
            'percentage-increase', 'percentage-decrease', 'sales-tax-percentage', 'tip-calculator',
            'commission-percentage', 'growth-rate-cagr', 'body-fat-percentage-change', 'year-over-year-growth',
            'conversion-rate-ctr', 'bounce-rate-change', 'roi-percentage', 'savings-rate-percentage',
        ];
        foreach ($pctCases as $pc) {
            $pLabel = ucwords(str_replace('-', ' ', $pc));
            foreach (['calculator', 'formula-and-examples'] as $v) {
                $vLabel = ucwords(str_replace('-', ' ', $v));
                $slug = "{$pc}-{$v}";
                $pages[] = [
                    'slug' => $slug,
                    'cluster' => 'Finance, Loan EMI & Tax Calculators',
                    'category' => 'calculator',
                    'tool_route' => 'tools.calc.percentage',
                    'tool_name' => 'Percentage Calculator',
                    'widget' => 'link_only',
                    'title' => "{$pLabel} ({$vLabel}) — Instant Free Tool | ToolsWallet",
                    'meta_description' => "✓ Calculate {$pLabel} accurately in seconds. Free online {$vLabel} for students, finance & business.",
                    'h1' => "{$pLabel} — {$vLabel}",
                    'intro' => "Compute {$pLabel} effortlessly without manual math errors. Enter your numbers to get instant percentage values and differences.",
                    'specs' => [
                        ['Calculation Type', $pLabel],
                        ['Mode', $vLabel],
                        ['Precision', 'Exact decimal output'],
                        ['Signup', 'None required'],
                        ['Price', 'Free'],
                    ],
                    'steps' => [
                        'Open the Percentage Calculator above.',
                        'Enter your base value and target/obtained value.',
                        'View the exact percentage result immediately.',
                        'Copy or reset for your next calculation.',
                    ],
                    'faqs' => [
                        ['q' => "How do I calculate {$pLabel}?", 'a' => "Divide the part or change by the original base value and multiply by 100."],
                        ['q' => "Can I calculate reverse percentages?", 'a' => "Yes, the calculator handles X% of Y, X is what % of Y, and % change."],
                        ['q' => "Is it accurate for academic and financial use?", 'a' => "Yes, it uses full floating-point precision."],
                        ['q' => "Is it free on mobile?", 'a' => "Yes, works on any phone or desktop browser."],
                    ],
                ];
            }
        }

        return $pages;
    }

    /**
     * Cluster 11: Video Metadata, Authorized Media & FFmpeg MP4/MP3 Conversion (~64 pages)
     */
    private static function buildVideoMediaPages(): array
    {
        $pages = [];

        $ytTopics = [
            'youtube-video-metadata-checker' => ['YouTube Video Metadata Checker', 'Inspect official title, channel, duration, thumbnail & view count via YouTube Data API v3.'],
            'youtube-thumbnail-and-title-inspector' => ['YouTube Thumbnail & Title Inspector', 'Preview high-resolution YouTube video thumbnails and SEO titles in one click.'],
            'youtube-shorts-metadata-checker' => ['YouTube Shorts Metadata Checker', 'Validate YouTube Shorts URLs, extract 11-char IDs, and inspect duration and channel data.'],
            'youtube-duration-and-views-checker' => ['YouTube Duration & Views Checker', 'Check exact formatted duration, view count, and publish details for any public YouTube video.'],
            'youtube-studio-own-video-download-guide' => ['YouTube Studio Own Video Download Guide', 'Jump straight to YouTube Studio for downloading your own uploaded videos cleanly.'],
            'youtube-video-id-extractor-online' => ['YouTube Video ID Extractor Online', 'Extract canonical 11-character video IDs from watch, youtu.be, shorts, and embed URLs.'],
        ];

        foreach ($ytTopics as $slug => [$h1, $desc]) {
            $pages[] = [
                'slug' => $slug,
                'cluster' => 'Video & Media Studio',
                'category' => 'video',
                'tool_route' => 'tools.video.youtube',
                'tool_name' => 'YouTube Video Tool',
                'widget' => 'link_only',
                'title' => "{$h1} (2026 Free Official API Tool) | ToolsWallet",
                'meta_description' => "✓ {$h1}: {$desc} Fast, SSRF-safe, zero signup on ToolsWallet.",
                'h1' => $h1,
                'intro' => "{$desc} Powered by official YouTube Data API v3 with strict URL validation and direct YouTube Studio links for your own uploads.",
                'specs' => [
                    ['Platform', 'YouTube (Official Data API v3)'],
                    ['Supported URLs', 'watch?v=, youtu.be, /shorts/, /embed/'],
                    ['Security', 'SSRF-safe host allowlist'],
                    ['Own Video Downloads', 'Direct link to YouTube Studio'],
                    ['Cost', '100% Free'],
                ],
                'steps' => [
                    'Open the YouTube Video Tool above.',
                    'Paste your YouTube Watch, Shorts, or youtu.be URL.',
                    'Click Fetch Metadata to load official title, thumbnail, channel & duration.',
                    'Use the YouTube Studio button for your own uploads or upload a video below to convert to MP4/MP3.',
                ],
                'faqs' => [
                    ['q' => "Does {$h1} use the official YouTube Data API?", 'a' => 'Yes. It queries YouTube Data API v3 for verified public metadata without scraping.'],
                    ['q' => 'Can I download my own uploaded YouTube videos?', 'a' => 'Yes — click the YouTube Studio link generated for your video ID to download your own uploads officially.'],
                    ['q' => 'Can I convert my own video files to MP4 or MP3?', 'a' => 'Yes. Upload your authorized video file in section 2 of the tool for background FFmpeg processing.'],
                    ['q' => 'Is it free and safe?', 'a' => 'Yes, 100% free with strict URL validation and no exposed API keys.'],
                ],
            ];
        }

        $igTopics = [
            'instagram-reel-metadata-inspector' => ['Instagram Reel Metadata Inspector', 'Inspect authorized Instagram Reel metadata and previews via official Meta Graph API OAuth.'],
            'instagram-professional-media-downloader' => ['Instagram Professional Media Downloader', 'Access and download your own authorized Instagram Professional media when permitted by Meta Graph API.'],
            'instagram-post-caption-and-preview-tool' => ['Instagram Post Caption & Preview Tool', 'View captions, media types, and thumbnails for your connected Instagram Business/Creator account.'],
            'instagram-shortcode-validator-online' => ['Instagram Shortcode & URL Validator', 'Validate official Instagram Reel, Post (/p/), and TV URLs safely without SSRF risk.'],
        ];

        foreach ($igTopics as $slug => [$h1, $desc]) {
            $pages[] = [
                'slug' => $slug,
                'cluster' => 'Video & Media Studio',
                'category' => 'video',
                'tool_route' => 'tools.video.instagram',
                'tool_name' => 'Instagram Video Tool',
                'widget' => 'link_only',
                'title' => "{$h1} (Meta Graph OAuth 2026) | ToolsWallet",
                'meta_description' => "✓ {$h1}: {$desc} Official Meta OAuth integration on ToolsWallet.",
                'h1' => $h1,
                'intro' => "{$desc} Connects securely via Meta Graph API OAuth and only enables downloads when explicitly authorized by the API.",
                'specs' => [
                    ['Platform', 'Instagram (Meta Graph API OAuth)'],
                    ['Account Type', 'Instagram Professional / Business'],
                    ['Token Storage', 'Encrypted per-user/session'],
                    ['Supported URLs', 'instagram.com/reel/ & /p/'],
                    ['Cost', '100% Free'],
                ],
                'steps' => [
                    'Open the Instagram Video Tool above.',
                    'Click Connect Instagram (OAuth) to authorize your Professional account.',
                    'Paste your Instagram Reel or Post URL and click Inspect Media.',
                    'Queue an authorized download if permitted, or upload your own video to convert to MP4/MP3.',
                ],
                'faqs' => [
                    ['q' => 'Why do I need to connect Meta Graph API OAuth?', 'a' => 'Meta only permits accessing and downloading media belonging to your own authorized Professional account.'],
                    ['q' => 'Are my OAuth tokens kept secure?', 'a' => 'Yes. Tokens are encrypted at rest and never exposed in client-side responses.'],
                    ['q' => 'Can I convert my own Reel videos to MP4 or MP3?', 'a' => 'Yes. Use the User-Owned Video Converter section to process your uploaded files via FFmpeg.'],
                    ['q' => 'Does it work on mobile?', 'a' => 'Yes, responsive mobile-first design works on iOS and Android browsers.'],
                ],
            ];
        }

        $videoFormats = ['mp4', 'mov', 'webm', 'mkv', 'avi', 'm4v'];
        $targets = [
            'mp4-1080p' => ['MP4 (1080p Full HD)', 'tools.video.youtube'],
            'mp4-720p' => ['MP4 (720p HD)', 'tools.video.youtube'],
            'mp4-480p' => ['MP4 (480p SD)', 'tools.video.youtube'],
            'mp4-360p' => ['MP4 (360p Compact)', 'tools.video.youtube'],
            'mp3-192kbps' => ['MP3 Audio (192 kbps)', 'tools.video.youtube'],
            'instagram-mp4' => ['Instagram-Ready MP4', 'tools.video.instagram'],
            'instagram-mp3' => ['MP3 Audio from Reel/Video', 'tools.video.instagram'],
        ];

        foreach ($videoFormats as $vf) {
            $vfU = strtoupper($vf);
            foreach ($targets as $tKey => [$tLabel, $tRoute]) {
                $slug = "convert-{$vf}-to-{$tKey}-online";
                $pages[] = [
                    'slug' => $slug,
                    'cluster' => 'Video & Media Studio',
                    'category' => 'video',
                    'tool_route' => $tRoute,
                    'tool_name' => $tRoute === 'tools.video.instagram' ? 'Instagram Video Tool' : 'YouTube Video Tool',
                    'widget' => 'link_only',
                    'title' => "Convert {$vfU} to {$tLabel} Online Free (FFmpeg 2026) | ToolsWallet",
                    'meta_description' => "✓ Convert {$vfU} to {$tLabel} online with background FFmpeg queue processing, live progress tracking & automatic temp file cleanup.",
                    'h1' => "Convert {$vfU} to {$tLabel} Online",
                    'intro' => "Transcode your own {$vfU} video files into {$tLabel} using our background FFmpeg studio. Track live conversion progress and download cleanly before temporary files auto-expire.",
                    'specs' => [
                        ['Source Format', $vfU],
                        ['Output Target', $tLabel],
                        ['Processing Engine', 'FFmpeg Background Queue'],
                        ['Progress Tracking', 'Live % Status Polling'],
                        ['Temp Cleanup', 'Auto-deleted after TTL'],
                    ],
                    'steps' => [
                        'Open the Video Converter tool above.',
                        "Upload your authorized {$vfU} video file.",
                        "Select {$tLabel} as your output format/resolution.",
                        'Track live FFmpeg progress and download your finished file.',
                    ],
                    'faqs' => [
                        ['q' => "How long does converting {$vfU} to {$tLabel} take?", 'a' => 'Jobs run in the background via Laravel Queues and FFmpeg, with live progress updates every 2 seconds.'],
                        ['q' => 'Are uploaded videos deleted after conversion?', 'a' => 'Yes. Raw uploads are removed immediately after processing and outputs auto-expire after the configured TTL.'],
                        ['q' => 'Is there a file size limit?', 'a' => 'The maximum upload size is configurable by the site administrator (default 100MB).'],
                        ['q' => 'Does it add any watermark?', 'a' => 'Never. Your converted video or MP3 audio is 100% clean.'],
                    ],
                ];
            }
        }

        return $pages;
    }
}
