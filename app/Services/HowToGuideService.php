<?php

namespace App\Services;

class HowToGuideService
{
    /**
     * @var array<string, array<string, mixed>>|null
     */
    private static ?array $cache = null;

    /**
     * Build all direct .html How-To SEO pages (all 167+ core tools + flagship compression/SEO guides).
     *
     * @return array<string, array<string, mixed>>
     */
    public static function all(): array
    {
        if (self::$cache !== null) {
            return self::$cache;
        }

        $pages = [];
        $categories = ToolCatalogService::categories();

        // 1. Flagship Image Compression & Optimization .html Guides
        foreach (self::flagshipGuides() as $guide) {
            $pages[$guide['slug']] = $guide;
        }

        // 2. Dedicated How-To .html Guide for EVERY tool in ToolCatalogService::all()
        foreach (ToolCatalogService::all() as $tool) {
            $slug = 'how-to-' . $tool['slug'];
            if (isset($pages[$slug])) {
                continue;
            }

            $cat = $tool['category'];
            $catLabel = $categories[$cat] ?? ucfirst($cat);
            $seo = ToolCatalogService::seoMeta($tool, $catLabel);
            $name = $tool['name'];
            $desc = rtrim($tool['description'], '.');

            $toolUrl = $tool['route_name'] === 'tools.studio'
                ? route('tools.studio', ['slug' => $tool['slug']])
                : route($tool['route_name']);

            $widget = match ($tool['slug']) {
                'image-compress' => 'image_compress',
                'image-reduce-kb' => 'image_reduce',
                'image-convert' => 'image_convert',
                default => 'link_only',
            };

            $proTips = match ($cat) {
                'image' => [
                    'Use WebP for web pages to cut image payload by 25–35% compared to JPG.',
                    'Keep quality between 75% and 85% for the best balance of sharpness and file size.',
                    'Always strip EXIF metadata before uploading personal photos to public websites.',
                ],
                'seo' => [
                    'Keep title tags between 50–60 characters with your primary keyword near the start.',
                    'Include concrete numbers, year (2026), or action words in meta descriptions to lift CTR.',
                    'Validate structured data and submit updated sitemaps in Google Search Console.',
                ],
                'calculator', 'india', 'usa', 'government' => [
                    'Test multiple scenarios (e.g., shorter vs. longer tenure) to compare total interest or tax.',
                    'Double-check whether rates or slabs apply to the 2026 financial/assessment year.',
                    'Export or note your figures before submitting official applications.',
                ],
                default => [
                    "Bookmark this {$name} guide for instant one-click access whenever you need it.",
                    'Verify your formatted or converted output with the built-in preview before exporting.',
                    'All client-side steps run locally in your browser for maximum speed and privacy.',
                ],
            };

            $mistakes = match ($cat) {
                'image' => [
                    'Uploading multi-megabyte raw camera photos directly to websites (hurts Core Web Vitals & LCP).',
                    'Re-compressing an already low-quality JPG multiple times instead of starting from the original.',
                ],
                'seo' => [
                    'Adding FAQPage JSON-LD without rendering the same questions visibly on the page.',
                    'Leaving thin boilerplate pages in the XML sitemap without unique, helpful content.',
                ],
                default => [
                    'Using ad-heavy or login-walled tools that store your inputs on third-party servers.',
                    'Skipping a quick check of units, formats, or edge cases before using the output.',
                ],
            };

            $pages[$slug] = [
                'slug' => $slug,
                'tool_slug' => $tool['slug'],
                'tool_name' => $name,
                'tool_url' => $toolUrl,
                'category' => $cat,
                'category_label' => $catLabel,
                'widget' => $widget,
                'title' => "How to Use {$name} Online Free (Step-by-Step 2026 Guide) | ToolsWallet",
                'meta_description' => "✓ Learn how to use {$name} free online: {$desc}. Step-by-step tutorial, pro tips & instant tool access with zero signup.",
                'keywords' => $seo['keywords'] . ', ' . strtolower("how to {$name}, {$name} tutorial, {$name} guide 2026"),
                'h1' => "How to Use {$name} Online",
                'intro' => "Complete 2026 guide to {$name} on ToolsWallet. {$desc}. Follow the quick steps below or launch the live tool directly with zero signup or watermarks.",
                'why_it_matters' => "{$name} solves everyday {$catLabel} tasks in seconds without installing desktop software or paying for subscriptions. ToolsWallet executes workflows cleanly with privacy-first defaults.",
                'steps' => $seo['steps'],
                'pro_tips' => $proTips,
                'mistakes' => $mistakes,
                'faqs' => $seo['faqs'],
            ];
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
     * Find the .html How-To slug for a given core tool slug.
     */
    public static function forToolSlug(string $toolSlug): ?string
    {
        $candidate = 'how-to-' . $toolSlug;

        return isset(self::all()[$candidate]) ? $candidate : null;
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public static function related(array $current, int $limit = 6): array
    {
        $matches = [];
        foreach (self::all() as $item) {
            if ($item['slug'] !== $current['slug'] && $item['category'] === $current['category']) {
                $matches[] = $item;
                if (count($matches) >= $limit) {
                    break;
                }
            }
        }

        return $matches;
    }

    /**
     * Flagship Image Compression & SEO .html Guides
     */
    private static function flagshipGuides(): array
    {
        return [
            [
                'slug' => 'how-to-compress-image-online',
                'tool_slug' => 'image-compress',
                'tool_name' => 'Image Compressor',
                'tool_url' => route('tools.image.compress'),
                'category' => 'image',
                'category_label' => 'Image & PDF Studio',
                'widget' => 'image_compress',
                'title' => 'How to Compress Image Online Free (Up to 80% Smaller, No Quality Loss) | ToolsWallet',
                'meta_description' => '✓ Step-by-step guide: How to compress JPG, PNG & WebP images online free without losing quality. Instant tool included — no watermark, EXIF stripped.',
                'keywords' => 'how to compress image online, compress image without losing quality, free online image compressor, reduce image file size, jpg png webp compression, toolswallet',
                'h1' => 'How to Compress Image Online Free Without Losing Quality',
                'intro' => 'Large, unoptimized images slow down websites, fail portal upload limits, and waste storage. Use the interactive compressor below or follow our 4-step guide to shrink JPG, PNG, and WebP files by up to 80% in seconds.',
                'why_it_matters' => 'Google Core Web Vitals (especially Largest Contentful Paint) directly reward lightweight images. Compressing a 2.4 MB photo down to 180 KB cuts mobile load time dramatically while keeping visuals crisp.',
                'steps' => [
                    'Select your JPG, PNG, or WebP image in the compressor box below.',
                    'Set Compression Quality to 75–82% for web photos (or 85–90% for crisp product shots).',
                    'Click Compress Image — ToolsWallet strips hidden EXIF/GPS metadata and optimizes encoding.',
                    'Check the KB/percentage savings and download your watermark-free image.',
                ],
                'pro_tips' => [
                    'Convert hero banners and blog thumbnails to WebP for 25–35% extra savings over JPG.',
                    'For government exam portals with strict KB caps (e.g. 20KB or 50KB), use Reduce Image Size in KB.',
                    'Batch-compress up to 100 images at once using our Batch Image Compressor.',
                ],
                'mistakes' => [
                    'Setting quality below 40% on text-heavy screenshots (causes visible compression artifacts).',
                    'Forgetting to strip EXIF camera location data before sharing images publicly.',
                ],
                'faqs' => [
                    ['q' => 'What is the best quality percentage for compressing images online?', 'a' => '75% to 82% is the sweet spot for JPG and WebP — it typically cuts file size by 60–80% with virtually zero visible difference.'],
                    ['q' => 'How do I compress an image to an exact KB like 20KB or 50KB?', 'a' => 'Use our Reduce Image Size in KB tool, enter 20 or 50, and ToolsWallet automatically iterates quality to fit strictly under your target.'],
                    ['q' => 'Does ToolsWallet add watermarks or store my photos?', 'a' => 'Never. All outputs are 100% watermark-free and EXIF metadata is stripped automatically for privacy.'],
                    ['q' => 'Which image formats are supported?', 'a' => 'JPG, JPEG, PNG, and WebP are all supported for instant compression and conversion.'],
                ],
            ],
            [
                'slug' => 'how-to-compress-jpg-without-losing-quality',
                'tool_slug' => 'image-compress',
                'tool_name' => 'Image Compressor',
                'tool_url' => route('tools.image.compress'),
                'category' => 'image',
                'category_label' => 'Image & PDF Studio',
                'widget' => 'image_compress',
                'title' => 'How to Compress JPG Without Losing Quality (2026 Free Guide) | ToolsWallet',
                'meta_description' => '✓ Compress JPG/JPEG photos up to 80% smaller while keeping sharp detail. Free online JPG optimizer with EXIF stripping & instant download.',
                'keywords' => 'how to compress jpg without losing quality, jpg compressor online, shrink jpeg file size, optimize jpg for web, free jpg reducer',
                'h1' => 'How to Compress JPG Without Losing Quality',
                'intro' => 'JPEG/JPG files from phones and DSLRs often carry unnecessary metadata and high bitrates. Learn how to shrink JPGs cleanly while preserving natural colors and sharp edges.',
                'why_it_matters' => 'Smart chroma subsampling and metadata removal can cut a 3 MB smartphone JPG down to 350 KB with zero perceptible loss on Retina or 4K screens.',
                'steps' => [
                    'Upload your JPG/JPEG file using the interactive tool below.',
                    'Keep the quality slider between 75% and 85%.',
                    'Click Compress Image to strip EXIF tags and re-encode.',
                    'Download your lightweight JPG immediately.',
                ],
                'pro_tips' => [
                    'Always compress from your original high-res JPG rather than re-compressing a WhatsApp-compressed copy.',
                    'If you need an exact file size like 50KB or 100KB, use our target-KB reducer.',
                ],
                'mistakes' => [
                    'Using PNG for photographs — JPG or WebP is 3–5× smaller for camera photos.',
                    'Leaving 100% quality selected when uploading to blogs or e-commerce stores.',
                ],
                'faqs' => [
                    ['q' => 'Can I compress a 5MB JPG down to 200KB?', 'a' => 'Yes. Either lower the quality slider or use our Reduce Image Size in KB tool with target_kb set to 200.'],
                    ['q' => 'Is EXIF GPS data removed from my JPG?', 'a' => 'Yes, ToolsWallet automatically strips EXIF camera and GPS metadata during compression.'],
                    ['q' => 'Is this JPG compressor free?', 'a' => 'Yes, 100% free with no signup or daily limits.'],
                ],
            ],
            [
                'slug' => 'how-to-reduce-image-size-in-kb-for-exams',
                'tool_slug' => 'image-reduce-kb',
                'tool_name' => 'Reduce Image Size in KB',
                'tool_url' => route('tools.image.reduce'),
                'category' => 'image',
                'category_label' => 'Image & PDF Studio',
                'widget' => 'image_reduce',
                'title' => 'How to Reduce Image Size in KB for UPSC, SSC, PAN & Visa Forms | ToolsWallet',
                'meta_description' => '✓ Hit exact 20KB, 50KB, 100KB or 200KB limits for UPSC, SSC, IBPS, NEET, PAN Card & US Visa photos. Free online KB reducer.',
                'keywords' => 'how to reduce image size in kb, compress photo to 50kb, compress signature to 20kb, upsc photo resize, ssc cgl photo compressor',
                'h1' => 'How to Reduce Image Size in KB for Exams & Official Portals',
                'intro' => 'Government exam portals (UPSC, SSC, IBPS, NEET, JEE) and visa applications reject uploads that exceed 20KB, 50KB, or 100KB. Use our exact-KB reducer below to hit the required limit on your first try.',
                'why_it_matters' => 'Manual trial-and-error in desktop editors wastes time and often blurs signatures. Iterative KB targeting guarantees your file is strictly under the portal cap while staying legible.',
                'steps' => [
                    'Upload your passport photo, signature, or ID scan below.',
                    'Enter the exact portal limit in KB (e.g. 20 for signature, 50 for photo, 200 for documents).',
                    'Click Reduce Image Size to automatically optimize quality and dimensions.',
                    'Download and upload directly to the application portal.',
                ],
                'pro_tips' => [
                    'Crop tightly around your face or signature before compressing so more pixels go to the subject.',
                    'Keep signatures on a clean white background with dark ink for crisp legibility at 10–20 KB.',
                ],
                'mistakes' => [
                    'Uploading PNGs when the portal strictly requires JPG/JPEG.',
                    'Compressing a tiny screenshot instead of a clean camera scan.',
                ],
                'faqs' => [
                    ['q' => 'What KB size do UPSC and SSC require for photos and signatures?', 'a' => 'Most SSC/UPSC/IBPS portals require photos between 20–50 KB and signatures between 10–20 KB in JPG format.'],
                    ['q' => 'Will my signature remain readable at 20KB?', 'a' => 'Yes. ToolsWallet preserves stroke contrast while bringing the file cleanly under 20 KB.'],
                    ['q' => 'Are my ID documents safe?', 'a' => 'Yes. EXIF metadata is stripped and no personal documents are stored permanently.'],
                ],
            ],
            [
                'slug' => 'how-to-convert-images-to-webp-for-seo',
                'tool_slug' => 'image-convert',
                'tool_name' => 'Image Format Converter',
                'tool_url' => route('tools.image.convert'),
                'category' => 'image',
                'category_label' => 'Image & PDF Studio',
                'widget' => 'image_convert',
                'title' => 'How to Convert JPG & PNG to WebP for Faster SEO & Core Web Vitals | ToolsWallet',
                'meta_description' => '✓ Convert JPG and PNG images to next-gen WebP online free. Cut image weight 30%+, pass Google PageSpeed Insights & boost SEO.',
                'keywords' => 'how to convert jpg to webp, png to webp converter, webp for seo, core web vitals image optimization, free webp converter',
                'h1' => 'How to Convert JPG & PNG to WebP for Better SEO',
                'intro' => 'Google PageSpeed Insights recommends serving next-gen WebP images to reduce Largest Contentful Paint (LCP). Convert your JPG and PNG assets to lightweight WebP in one click below.',
                'why_it_matters' => 'WebP delivers 25–35% smaller files than JPG and up to 70% smaller files than PNG with full transparency support — directly improving mobile rankings and crawl efficiency.',
                'steps' => [
                    'Upload your JPG or PNG image in the converter below.',
                    'Choose WebP as the output format.',
                    'Click Convert Image to generate your optimized WebP file.',
                    'Download and replace heavy PNG/JPG assets on your website.',
                ],
                'pro_tips' => [
                    'Use Batch Image Compressor to convert up to 100 site images to WebP and download them as a single ZIP.',
                    'Keep descriptive filenames (e.g. compress-jpg-50kb.webp) and alt attributes for Google Image Search.',
                ],
                'mistakes' => [
                    'Leaving unoptimized 2MB PNG screenshots on landing pages.',
                    'Forgetting width/height attributes, which causes Cumulative Layout Shift (CLS).',
                ],
                'faqs' => [
                    ['q' => 'Do all modern browsers support WebP?', 'a' => 'Yes. Chrome, Safari, Firefox, Edge, iOS, and Android all natively support WebP.'],
                    ['q' => 'Does WebP support transparent backgrounds like PNG?', 'a' => 'Yes. WebP supports alpha transparency at a fraction of PNG file size.'],
                    ['q' => 'Is there any watermark?', 'a' => 'Never. Every conversion is 100% clean and free.'],
                ],
            ],
        ];
    }
}
