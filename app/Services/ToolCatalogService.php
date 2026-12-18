<?php

namespace App\Services;

use Illuminate\Support\Facades\Route;

class ToolCatalogService
{
    public static function categories(): array
    {
        return [
            'seo' => 'SEO & Webmaster',
            'image' => 'Image & PDF Studio',
            'video' => 'Video & Media Studio',
            'data' => 'CSV & Data',
            'developer' => 'Developer & Code',
            'security' => 'Security & Crypto',
            'text' => 'Text & Writing',
            'calculator' => 'Finance & Calculators',
            'government' => 'Government Schemes',
            'health' => 'Health & Personal',
            'student' => 'Student & Education',
            'documents' => 'Documents & Invoices',
            'maths' => 'Maths Calculators',
            'india' => 'India Utilities',
            'usa' => 'USA Utilities & Tax',
            'typing' => 'Typing & Productivity',
        ];
    }

    /**
     * Complete 100+ tool registry.
     * Specialized tools point to their dedicated named route;
     * Studio tools resolve cleanly via route('tools.studio', ['slug' => $slug]).
     */
    public static function all(): array
    {
        return [
            // ================= VIDEO & MEDIA STUDIO (6) =================
            self::dedicated('video-audio-downloader', 'Video & Audio Downloader', 'video', 'Download permitted public-domain or authorized media into MP4 (1080p-360p) or MP3 (192kbps) via yt-dlp & FFmpeg.', 'tools.video.downloader', true, 15),
            self::dedicated('youtube-video-tool', 'YouTube Video Tool', 'video', 'Inspect YouTube Data API metadata, open YouTube Studio for your uploads, and convert authorized videos to MP4/MP3.', 'tools.video.youtube', true, 15),
            self::dedicated('instagram-video-tool', 'Instagram Video Tool', 'video', 'Connect Instagram Professional accounts via Meta Graph OAuth, inspect Reel/Post metadata, and convert authorized videos.', 'tools.video.instagram', true, 15),
            self::studio('youtube-thumbnail-downloader', 'YouTube Thumbnail Downloader', 'video', 'Extract and preview 4K/MaxRes, HD, SD, and HQ YouTube video thumbnails from any video URL or ID.', 'media_suite', 'yt_thumb', true),
            self::studio('youtube-seo-optimizer', 'YouTube SEO Title & Tag Optimizer', 'video', 'Check YouTube title length, generate SEO tags & hashtags, and format keyword-rich descriptions.', 'seo_suite', 'yt_seo', true),
            self::studio('youtube-timestamp-generator', 'YouTube Chapter & Timestamp Maker', 'video', 'Create clean 00:00 YouTube video chapters with automatic formatting and rule validation.', 'seo_suite', 'yt_chapters'),

            // ================= SEO & WEBMASTER (15) =================
            self::dedicated('seo-audit', 'Website SEO Audit', 'seo', 'Deep on-page SEO health check: meta tags, headings, alt tags, canonical, OG tags, speed & fixes.', 'tools.seo.audit', true, 15),
            self::dedicated('sitemap-generator', 'XML Sitemap Generator', 'seo', 'Crawl same-origin links safely and generate a search-engine-ready sitemap.xml file.', 'tools.seo.sitemap', true, 10),
            self::dedicated('robots-txt', 'Robots.txt Generator', 'seo', 'Build and validate crawler rules for Googlebot, Bingbot, GPTBot, and custom paths.', 'tools.seo.robots', false, 60),
            self::dedicated('meta-tags', 'Meta & Open Graph Studio', 'seo', 'Generate SEO meta tags, Open Graph, and Twitter Cards with live Google SERP preview.', 'tools.seo.meta', false, 120),
            self::dedicated('http-inspector', 'HTTP Header & Link Checker', 'seo', 'Inspect live HTTP status codes, redirect chains, server headers, and broken links safely.', 'tools.seo.inspector', true, 20),
            self::studio('serp-preview', 'SERP Snippet Preview', 'seo', 'Preview how your title, URL, and meta description appear on desktop and mobile Google.', 'seo_suite', 'serp'),
            self::studio('keyword-density', 'Keyword Density Checker', 'seo', 'Analyze 1-word, 2-word, and 3-word phrase frequency and keyword density in any copy.', 'seo_suite', 'keyword_density'),
            self::studio('utm-builder', 'UTM Campaign Link Builder', 'seo', 'Build clean Google Analytics UTM tracking URLs for ads, newsletters, and social posts.', 'seo_suite', 'utm'),
            self::studio('schema-jsonld', 'Schema JSON-LD Generator', 'seo', 'Generate valid Article, FAQ, Organization, and Product structured data JSON-LD.', 'seo_suite', 'schema'),
            self::studio('canonical-tag', 'Canonical Tag Generator', 'seo', 'Create clean rel="canonical" HTML tags to prevent duplicate content penalties.', 'seo_suite', 'canonical'),
            self::studio('hreflang-generator', 'Hreflang Tag Generator', 'seo', 'Generate multilingual hreflang link annotations for international SEO targeting.', 'seo_suite', 'hreflang'),
            self::studio('twitter-card', 'Twitter / X Card Generator', 'seo', 'Generate summary and large-image Twitter Card meta tags for social sharing.', 'seo_suite', 'twitter'),
            self::studio('url-parser', 'Domain & URL Parser', 'seo', 'Break down any URL into protocol, host, subdomain, path, query params, and hash.', 'seo_suite', 'url_parser'),
            self::studio('adsense-calc', 'AdSense Revenue Estimator', 'seo', 'Estimate daily, monthly, and yearly publisher earnings from pageviews, CTR, and CPC.', 'seo_suite', 'adsense'),
            self::studio('roas-ctr-calc', 'CTR, CPC & ROAS Calculator', 'seo', 'Calculate ad click-through rate, cost per click, and return on ad spend.', 'seo_suite', 'roas'),
            self::studio('og-tag-generator', 'Open Graph Meta Tag Generator', 'seo', 'Generate Facebook, LinkedIn, and WhatsApp Open Graph meta tags with live preview.', 'seo_suite', 'og_tags', true),
            self::studio('faq-schema-generator', 'FAQPage JSON-LD Schema Generator', 'seo', 'Build Google Rich Results FAQPage structured data JSON-LD from Q&A pairs.', 'seo_suite', 'faq_schema', true),
            self::studio('local-business-schema', 'LocalBusiness Schema Generator', 'seo', 'Create USA & India LocalBusiness JSON-LD structured data for Google Maps & local SEO.', 'seo_suite', 'local_schema'),
            self::studio('breadcrumb-schema', 'BreadcrumbList Schema Generator', 'seo', 'Generate BreadcrumbList JSON-LD structured data for cleaner Google SERP breadcrumbs.', 'seo_suite', 'breadcrumb_schema'),
            self::studio('heading-analyzer', 'H1-H6 Heading Structure Analyzer', 'seo', 'Audit HTML heading hierarchy (H1-H6) to catch skipped levels and multiple H1 tags.', 'seo_suite', 'heading_audit'),
            self::studio('readability-checker', 'Flesch-Kincaid Readability Checker', 'seo', 'Measure Flesch Reading Ease, grade level, and sentence length for US & global SEO.', 'seo_suite', 'readability', true),
            self::studio('redirect-generator', '301 Redirect Generator (.htaccess & Nginx)', 'seo', 'Generate clean Apache .htaccess and Nginx 301 permanent redirect rules without loops.', 'seo_suite', 'redirect_301'),
            self::studio('robots-meta-generator', 'Robots Meta & X-Robots-Tag Generator', 'seo', 'Build index/noindex, follow/nofollow, max-snippet, and X-Robots-Tag directives for search crawlers.', 'seo_suite', 'robots_meta', true),
            self::studio('seo-slug-optimizer', 'SEO Slug & URL Optimizer', 'seo', 'Convert page titles into clean, stop-word-filtered, Google-friendly URL slugs with length checks.', 'seo_suite', 'slug_optimizer', true),
            self::studio('anchor-link-analyzer', 'HTML Link & Anchor Text Analyzer', 'seo', 'Inspect HTML markup to count internal/external links, rel="nofollow" attributes, and missing anchors.', 'seo_suite', 'link_analyzer'),
            self::studio('xml-sitemap-validator', 'XML Sitemap URL Extractor & Checker', 'seo', 'Parse XML sitemap content to count URLs, validate <loc> tags, and export a clean URL list.', 'seo_suite', 'sitemap_check'),

            // ================= IMAGE & PDF STUDIO (12) =================
            self::dedicated('image-batch-compress', 'Batch 100-Image Compressor', 'image', 'Compress up to 100 JPG, PNG, or WebP images at once in-browser with instant ZIP/file download.', 'tools.image.batch', true, 30),
            self::dedicated('image-compress', 'Image Compressor (Server)', 'image', 'Reduce JPG, PNG, and WebP file sizes with adjustable quality and instant size comparison.', 'tools.image.compress', true, 25),
            self::dedicated('image-reduce-kb', 'Image Target-KB Reducer', 'image', 'Compress images to an exact target KB size (20KB, 50KB, 100KB) for forms and portals.', 'tools.image.reduce', true, 25),
            self::dedicated('image-convert', 'Image Format Converter', 'image', 'Convert cleanly between JPG, PNG, and WebP with automatic EXIF metadata stripping.', 'tools.image.convert', false, 25),
            self::dedicated('images-to-pdf', 'Images to PDF Converter', 'image', 'Combine multiple JPG, PNG, or WebP images into a clean, printable multi-page PDF document.', 'tools.pdf.images', true, 40),
            self::dedicated('text-to-pdf', 'Markdown & Text to PDF', 'image', 'Convert formatted notes, documentation, or markdown into a clean Coco-styled PDF.', 'tools.pdf.text', false, 60),
            self::studio('image-resizer', 'Image Resizer & Cropper', 'image', 'Resize images to exact pixel dimensions or aspect ratios with instant download.', 'media_suite', 'resizer'),
            self::studio('image-grayscale', 'Image Grayscale & Filter', 'image', 'Apply grayscale, sepia, contrast, or brightness adjustments to images locally.', 'media_suite', 'filter'),
            self::studio('image-to-base64', 'Image to Base64 Data URI', 'image', 'Convert any PNG, JPG, or SVG image into an embeddable Base64 Data URI string.', 'media_suite', 'img_base64'),
            self::studio('base64-to-image', 'Base64 to Image Preview', 'image', 'Decode a Base64 Data URI back into a downloadable PNG or JPG image.', 'media_suite', 'base64_img'),
            self::studio('svg-optimizer', 'SVG Cleaner & Previewer', 'image', 'Strip comments, metadata, and redundant whitespace from inline SVG files.', 'media_suite', 'svg_clean'),
            self::studio('favicon-preview', 'Favicon & App Icon Preview', 'image', 'Preview how your logo or icon looks at 16px, 32px, 64px, and 180px browser tab sizes.', 'media_suite', 'favicon'),
            self::studio('image-webp-converter', 'JPG / PNG to WebP Optimizer', 'image', 'Convert JPG and PNG images to lightweight WebP in-browser for faster Core Web Vitals.', 'media_suite', 'webp_convert', true),
            self::studio('image-exif-stripper', 'EXIF & Metadata Privacy Stripper', 'image', 'Remove GPS location, camera model, and EXIF metadata from photos locally in your browser.', 'media_suite', 'exif_strip'),
            self::studio('image-watermark', 'Image Text Watermark Studio', 'image', 'Stamp custom text watermarks onto photos locally with adjustable opacity and position.', 'media_suite', 'watermark'),
            self::studio('image-rotate-flip', 'Image Rotate & Flip Studio', 'image', 'Rotate images 90, 180, or 270 degrees or flip horizontally/vertically in-browser.', 'media_suite', 'rotate_flip'),
            self::studio('passport-photo-resizer', 'Passport & Visa Photo Resizer (IN/US)', 'image', 'Resize photos to India 35x45mm (413x531px) or US 2x2 inch (600x600px) passport specs.', 'media_suite', 'passport_photo', true),
            self::studio('pdf-page-estimator', 'PDF & Print Page Size Estimator', 'image', 'Estimate A4, US Letter, and Legal PDF page counts and word density before exporting.', 'media_suite', 'pdf_estimator'),

            // ================= CSV & DATA (10) =================
            self::dedicated('csv-viewer', 'CSV & TSV File Viewer', 'data', 'Open, search, sort, and inspect CSV/TSV text files in an interactive table.', 'tools.data.csv', true, 60),
            self::studio('csv-to-json', 'CSV to JSON Converter', 'data', 'Convert comma-separated spreadsheet rows into structured JSON arrays.', 'data_suite', 'csv_json'),
            self::studio('json-to-csv', 'JSON to CSV Exporter', 'data', 'Flatten JSON object arrays into downloadable CSV spreadsheet files.', 'data_suite', 'json_csv'),
            self::studio('csv-to-markdown', 'CSV to Markdown Table', 'data', 'Convert CSV data into clean GitHub-flavored Markdown tables.', 'data_suite', 'csv_md'),
            self::studio('csv-to-sql', 'CSV to SQL INSERT Builder', 'data', 'Generate parameterized-style SQL INSERT statements from CSV spreadsheet rows.', 'data_suite', 'csv_sql'),
            self::studio('tsv-to-csv', 'TSV to CSV Converter', 'data', 'Convert tab-separated Excel clipboard pastes into standard quoted CSV.', 'data_suite', 'tsv_csv'),
            self::studio('xml-formatter', 'XML Formatter & Validator', 'data', 'Pretty-print, indent, and validate XML documents and RSS/Atom feeds.', 'data_suite', 'xml_format'),
            self::studio('json-to-yaml', 'JSON to YAML Converter', 'data', 'Convert JSON configuration objects into clean YAML indentation.', 'data_suite', 'json_yaml'),
            self::studio('yaml-to-json', 'YAML to JSON Converter', 'data', 'Parse simple YAML key-value configs into valid JSON output.', 'data_suite', 'yaml_json'),
            self::studio('env-to-json', '.env to JSON Converter', 'data', 'Transform dotenv environment variable files into JSON key-value maps.', 'data_suite', 'env_json'),

            // ================= DEVELOPER & CODE (22) =================
            self::dedicated('json-formatter', 'JSON Formatter & Validator', 'developer', 'Prettify, minify, validate syntax, and inspect JSON payloads cleanly.', 'tools.utility.json', true, 120),
            self::dedicated('base64-codec', 'Base64 & URL Encoder', 'developer', 'UTF-8 safe Base64 and URL encode/decode studio with instant clipboard copy.', 'tools.utility.base64', false, 120),
            self::studio('json-minifier', 'JSON Minifier', 'developer', 'Strip whitespace and newlines from JSON payloads for production APIs.', 'dev_suite', 'json_minify'),
            self::studio('url-codec', 'URL Percent Encoder / Decoder', 'developer', 'Safely encode and decode query parameters and full URIs.', 'dev_suite', 'url_codec'),
            self::studio('html-entities', 'HTML Entity Encoder / Decoder', 'developer', 'Escape or unescape <, >, &, and special characters for safe HTML rendering.', 'dev_suite', 'html_entities'),
            self::studio('jwt-decoder', 'JWT Token Decoder', 'developer', 'Inspect JWT header, payload claims, and expiration timestamps locally without network calls.', 'dev_suite', 'jwt'),
            self::studio('regex-tester', 'Regex Pattern Tester', 'developer', 'Test JavaScript regular expressions with flags and live match highlighting.', 'dev_suite', 'regex'),
            self::studio('cron-explainer', 'Cron Expression Builder', 'developer', 'Build and decode 5-field cron schedules into human-readable intervals.', 'dev_suite', 'cron'),
            self::studio('uuid-generator', 'UUID v4 Batch Generator', 'developer', 'Generate cryptographically random RFC 4122 UUID v4 identifiers in bulk.', 'dev_suite', 'uuid'),
            self::studio('epoch-converter', 'Unix Timestamp Converter', 'developer', 'Convert Unix epoch seconds/milliseconds to ISO 8601 and local dates.', 'dev_suite', 'epoch'),
            self::studio('sql-formatter', 'SQL Query Formatter', 'developer', 'Format raw SQL SELECT, JOIN, WHERE, and GROUP BY queries for readability.', 'dev_suite', 'sql_format'),
            self::studio('sql-create-table', 'SQL CREATE TABLE Builder', 'developer', 'Generate validated CREATE TABLE statements for MySQL, PostgreSQL, or SQLite from readable column definitions.', 'dev_suite', 'sql_create'),
            self::studio('css-minifier', 'CSS Minifier & Cleaner', 'developer', 'Remove comments and whitespace from stylesheets to reduce bundle size.', 'dev_suite', 'css_minify'),
            self::studio('js-minifier', 'JS Comment & Space Stripper', 'developer', 'Compact simple JavaScript snippets by stripping comments and extra whitespace.', 'dev_suite', 'js_minify'),
            self::studio('html-minifier', 'HTML Minifier', 'developer', 'Collapse redundant whitespace and comments from HTML templates.', 'dev_suite', 'html_minify'),
            self::studio('color-converter', 'Color Converter (HEX/RGB/HSL)', 'developer', 'Convert colors between HEX, RGB, and HSL with live swatch preview.', 'dev_suite', 'color'),
            self::studio('contrast-checker', 'WCAG Color Contrast Checker', 'developer', 'Verify AA and AAA accessibility contrast ratios between foreground and background.', 'dev_suite', 'contrast'),
            self::studio('color-palette-generator', 'Color Palette Generator', 'developer', 'Generate analogous, complementary, triadic, or monochromatic palettes from a base color.', 'dev_suite', 'palette', true),
            self::studio('color-mixer', 'Color Mixer & Blend Tool', 'developer', 'Mix two colors with an adjustable blend ratio and copy the resulting HEX, RGB, and HSL values.', 'dev_suite', 'color_mix'),
            self::studio('color-picker', 'Color Picker', 'developer', 'Pick a color visually and get its HEX, RGB, and HSL values instantly.', 'dev_suite', 'color_pick'),
            self::studio('http-status-lookup', 'HTTP Status Code Reference', 'developer', 'Searchable reference for 1xx–5xx HTTP status codes and meanings.', 'dev_suite', 'http_status'),
            self::studio('chmod-calculator', 'Linux Chmod Calculator', 'developer', 'Compute octal (e.g. 755, 644) and symbolic rwxr-xr-x file permissions.', 'dev_suite', 'chmod'),
            self::studio('cidr-calculator', 'IPv4 Subnet & CIDR Calculator', 'developer', 'Calculate network address, broadcast, usable hosts, and subnet mask from CIDR.', 'dev_suite', 'cidr'),
            self::studio('user-agent-parser', 'User-Agent Inspector', 'developer', 'Inspect your current or pasted browser User-Agent string, OS, and engine.', 'dev_suite', 'ua_parser'),
            self::studio('query-string-json', 'Query String to JSON', 'developer', 'Parse URL query parameters into a clean JSON key-value object.', 'dev_suite', 'qs_json'),
            self::studio('px-rem-converter', 'PX to REM / EM Converter', 'developer', 'Convert pixel values to responsive REM and EM units based on root font size.', 'dev_suite', 'px_rem'),

            // ================= SECURITY & CRYPTO (10) =================
            self::dedicated('password-hash', 'Password & Hash Studio', 'security', 'Cryptographic password generator plus SHA-256, SHA-512, MD5, and Bcrypt hash tools.', 'tools.utility.password', true, 60),
            self::studio('passphrase-gen', 'Diceware Passphrase Generator', 'security', 'Generate memorable multi-word passphrases with high entropy.', 'crypto_suite', 'passphrase'),
            self::studio('api-token-gen', 'API Key & Secret Generator', 'security', 'Generate hex, base64url, and prefixed API tokens using Web Crypto.', 'crypto_suite', 'api_token'),
            self::studio('password-strength', 'Password Strength Analyzer', 'security', 'Evaluate password entropy, character classes, and estimated crack resistance.', 'crypto_suite', 'pw_strength'),
            self::studio('sha256-client', 'WebCrypto SHA-256 / SHA-512', 'security', 'Hash text locally in your browser using native SubtleCrypto SHA-256/384/512.', 'crypto_suite', 'web_hash'),
            self::studio('hmac-generator', 'HMAC-SHA256 Signer', 'security', 'Generate HMAC-SHA256 webhook signatures from a message and secret key.', 'crypto_suite', 'hmac'),
            self::studio('sri-hash', 'SRI Integrity Hash Generator', 'security', 'Generate Subresource Integrity (sha384/sha256) hashes for script & link tags.', 'crypto_suite', 'sri'),
            self::studio('rot13-caesar', 'ROT13 & Caesar Cipher', 'security', 'Encode and decode text using classic ROT13 or custom shift Caesar ciphers.', 'crypto_suite', 'caesar'),
            self::studio('checksum-compare', 'Hash & Checksum Comparer', 'security', 'Compare two SHA-256 or MD5 checksums safely with exact match verification.', 'crypto_suite', 'checksum'),
            self::studio('pin-generator', 'Secure PIN Batch Generator', 'security', 'Generate 4-digit, 6-digit, or 8-digit cryptographic numeric PINs.', 'crypto_suite', 'pin_gen'),

            // ================= TEXT & WRITING (18) =================
            self::dedicated('word-counter', 'Word & Text Analyzer', 'text', 'Real-time word count, character count, sentence density, and reading time estimator.', 'tools.utility.words', true, 120),
            self::studio('speech-timer', 'Speech Time Estimator', 'text', 'Estimate the length of a script at your speaking pace in words per minute.', 'text_suite', 'speech_time'),
            self::studio('sentence-length', 'Sentence Length Checker', 'text', 'Count words in each sentence and find long passages to revise.', 'text_suite', 'sentence_length'),
            self::dedicated('lorem-generator', 'Lorem Ipsum Generator', 'text', 'Generate clean placeholder paragraphs, sentences, or HTML blocks for UI mockups.', 'tools.utility.lorem', false, 120),
            self::dedicated('case-converter', 'Case Converter & Cleaner', 'text', 'Transform text to Title Case, camelCase, snake_case, kebab-case, and strip duplicates.', 'tools.utility.case', false, 120),
            self::studio('line-sorter', 'Alphabetical Line Sorter', 'text', 'Sort lines A–Z, Z–A, numerically, or by line length.', 'text_suite', 'sort_lines'),
            self::studio('dedupe-lines', 'Duplicate Line Remover', 'text', 'Remove duplicate lines from lists while preserving original order.', 'text_suite', 'dedupe'),
            self::studio('find-replace', 'Bulk Find & Replace', 'text', 'Replace exact words or regex patterns across large text blocks.', 'text_suite', 'find_replace'),
            self::studio('text-diff', 'Text Diff Checker', 'text', 'Compare two text blocks line-by-line to spot additions and removals.', 'text_suite', 'diff'),
            self::studio('slug-generator', 'SEO URL Slug Generator', 'text', 'Convert article titles into clean lowercase hyphenated URL slugs.', 'text_suite', 'slug'),
            self::studio('reverse-text', 'Reverse Text & Words', 'text', 'Flip text character-by-character, word-by-word, or line-by-line.', 'text_suite', 'reverse'),
            self::studio('remove-line-breaks', 'Remove Line Breaks', 'text', 'Join wrapped PDF or email paragraphs into clean single-line text.', 'text_suite', 'unwrap'),
            self::studio('extract-emails', 'Email Address Extractor', 'text', 'Extract all unique email addresses from raw text, logs, or documents.', 'text_suite', 'extract_emails'),
            self::studio('extract-urls', 'URL & Link Extractor', 'text', 'Pull all HTTP/HTTPS links from messy HTML or plain text.', 'text_suite', 'extract_urls'),
            self::studio('char-frequency', 'Character Frequency Counter', 'text', 'Inspect exact character distribution and whitespace counts in text.', 'text_suite', 'char_freq'),
            self::studio('markdown-preview', 'Live Markdown Previewer', 'text', 'Write Markdown and preview clean rendered HTML output side-by-side.', 'text_suite', 'markdown'),
            self::studio('html-to-text', 'HTML Tag Stripper', 'text', 'Strip HTML tags cleanly to extract plain readable copy.', 'text_suite', 'strip_html'),
            self::studio('binary-text', 'Text to Binary / Hex Converter', 'text', 'Convert UTF-8 text into 8-bit binary or hexadecimal byte sequences.', 'text_suite', 'binary'),
            self::studio('morse-code', 'Morse Code Translator', 'text', 'Translate plain text into international Morse code and back.', 'text_suite', 'morse'),
            self::studio('add-prefix-suffix', 'Line Prefix & Suffix Tool', 'text', 'Prepend or append custom characters, quotes, or commas to every line.', 'text_suite', 'prefix_suffix'),

            // ================= CALCULATORS & FINANCE (16) =================
            self::dedicated('calc-age', 'Age Calculator', 'calculator', 'Exact age in years, months, days, total hours, and next birthday countdown.', 'tools.calc.age', true, 120),
            self::dedicated('calc-emi', 'EMI & Loan Calculator', 'calculator', 'Calculate monthly loan EMI, total interest payable, and principal breakdown.', 'tools.calc.emi', true, 120),
            self::dedicated('calc-gst', 'GST & Tax Calculator', 'calculator', 'Compute inclusive or exclusive GST with instant CGST + SGST split.', 'tools.calc.gst', false, 120),
            self::dedicated('calc-sip', 'SIP & Wealth Calculator', 'calculator', 'Project mutual fund SIP returns, invested capital, and compounded wealth.', 'tools.calc.sip', false, 120),
            self::dedicated('calc-bmi', 'BMI & BMR Health Calculator', 'calculator', 'Check Body Mass Index, healthy weight range, and daily BMR calories.', 'tools.calc.bmi', false, 120),
            self::dedicated('calc-percentage', 'Percentage Calculator', 'calculator', 'Solve percentage of values, percentage change, and reverse ratios.', 'tools.calc.percentage', false, 120),
            self::dedicated('calc-units', 'Unit & Data Converter', 'calculator', 'Convert length, weight, temperature, speed, and digital storage.', 'tools.calc.units', false, 120),
            self::dedicated('calc-suite', 'All-in-One Calculators', 'calculator', 'Combined multi-tab workspace for EMI, GST, SIP, Percentage, BMI, and Units.', 'tools.calc.suite', false, 120),
            self::studio('discount-calc', 'Discount & Sale Price Calculator', 'calculator', 'Calculate final price after single or stacked percentage discounts.', 'calc_suite', 'discount'),
            self::studio('margin-markup', 'Profit Margin & Markup Calculator', 'calculator', 'Compute gross margin %, markup %, and net profit from cost and revenue.', 'calc_suite', 'margin'),
            self::studio('compound-interest', 'Compound Interest Calculator', 'calculator', 'Calculate compound growth across daily, monthly, quarterly, or annual rests.', 'calc_suite', 'compound'),
            self::studio('fd-calculator', 'Fixed Deposit (FD) Calculator', 'calculator', 'Estimate FD maturity amount and interest earned across quarterly compounding.', 'calc_suite', 'fd'),
            self::studio('tip-splitter', 'Bill & Tip Split Calculator', 'calculator', 'Split restaurant or group bills evenly with custom tip percentages.', 'calc_suite', 'tip'),
            self::studio('date-diff', 'Date Difference Calculator', 'calculator', 'Count exact days, weeks, and business days between any two dates.', 'calc_suite', 'date_diff'),
            self::studio('aspect-ratio', 'Aspect Ratio & Screen Calculator', 'calculator', 'Calculate proportional 16:9, 4:3, or custom video/image dimensions.', 'calc_suite', 'aspect'),
            self::studio('land-area-converter', 'Land Area Converter (Bigha/Acre)', 'calculator', 'Convert land between bigha, gaj, guntha, cent, acre, hectare, and sq ft.', 'calc_suite', 'land_area'),
            self::studio('number-to-words', 'Number to Words (Indian & Intl)', 'calculator', 'Write any number or rupee amount in words: lakh/crore and million/billion.', 'calc_suite', 'num_words'),

            // ================= GOVERNMENT SCHEMES (4) =================
            self::studio('ppf-calculator', 'PPF Calculator (Public Provident Fund)', 'government', 'Calculate 15-year PPF maturity amount, total deposit, and tax-free interest.', 'govt_suite', 'ppf', true),
            self::studio('nsc-calculator', 'NSC Calculator', 'government', 'Calculate National Savings Certificate 5-year maturity and compounded interest.', 'govt_suite', 'nsc'),
            self::studio('time-deposit', 'Post Office Time Deposit', 'government', 'Calculate maturity for 1, 2, 3, or 5-year Post Office TD accounts.', 'govt_suite', 'potd'),
            self::studio('kisan-vikas-patra', 'Kisan Vikas Patra (KVP)', 'government', 'Calculate when your Kisan Vikas Patra investment doubles at current rates.', 'govt_suite', 'kvp'),
            self::studio('ssy-calculator', 'Sukanya Samriddhi Yojana (SSY) Calculator', 'government', 'Project 21-year SSY maturity corpus and annual tax-free interest for girl child savings.', 'govt_suite', 'ssy', true),
            self::studio('epf-calculator', 'EPF (Employee Provident Fund) Calculator', 'government', 'Estimate EPF retirement corpus from basic salary, employee/employer share, and interest.', 'govt_suite', 'epf'),
            self::studio('nps-calculator', 'NPS Retirement & Pension Calculator', 'government', 'Calculate National Pension System corpus, 60% lump sum, and monthly annuity.', 'govt_suite', 'nps'),

            // ================= HEALTH & PERSONAL (5) =================
            self::studio('calorie-calculator', 'Daily Calorie (TDEE) Calculator', 'health', 'Calculate daily calorie needs based on age, gender, height, weight, and activity.', 'health_suite', 'calorie'),
            self::studio('body-fat-calculator', 'Body Fat % (US Navy Method)', 'health', 'Estimate body fat percentage using waist, neck, hip, and height measurements.', 'health_suite', 'body_fat'),
            self::studio('ideal-weight-calculator', 'Ideal Body Weight Calculator', 'health', 'Find your ideal body weight range using Devine and Robinson formulas.', 'health_suite', 'ideal_weight'),
            self::studio('water-intake', 'Daily Water Intake Calculator', 'health', 'Calculate recommended daily water intake in litres based on weight and exercise.', 'health_suite', 'water'),
            self::studio('pregnancy-due-date', 'Pregnancy Due Date Calculator', 'health', 'Estimate due date and current trimester from last menstrual period (LMP).', 'health_suite', 'due_date'),

            // ================= STUDENT & EDUCATION (3) =================
            self::studio('cgpa-to-percentage', 'CGPA to Percentage Converter', 'student', 'Convert 10-point CGPA to percentage for CBSE, VTU, Anna, and Mumbai Univ.', 'student_suite', 'cgpa', true),
            self::studio('gpa-calculator', 'Semester GPA Calculator', 'student', 'Calculate weighted GPA from course grades and credit hours.', 'student_suite', 'gpa'),
            self::studio('exam-countdown', 'Exam Countdown Planner', 'student', 'Track days and weeks remaining until your upcoming exam date.', 'student_suite', 'exam_cd'),

            // ================= DOCUMENTS & INVOICES (4) =================
            self::studio('gst-invoice-generator', 'GST Tax Invoice Generator', 'documents', 'Create GST tax invoices with CGST/SGST or IGST worked out cleanly.', 'doc_suite', 'gst_invoice', true),
            self::studio('quotation-generator', 'Quotation & Estimate Builder', 'documents', 'Build clean client quotations and proforma estimates with tax.', 'doc_suite', 'quotation'),
            self::studio('delivery-challan-generator', 'Delivery Challan Generator', 'documents', 'Generate GST delivery challans for job work, approval, or stock transfers.', 'doc_suite', 'challan'),
            self::studio('rent-receipt-generator', 'HRA Rent Receipt Generator', 'documents', 'Generate monthly/quarterly HRA rent receipts with landlord PAN details.', 'doc_suite', 'rent_receipt'),

            // ================= MATHS CALCULATORS (4) =================
            self::studio('scientific-calc', 'Expression & Math Evaluator', 'maths', 'Evaluate arithmetic, powers, roots, and trig expressions cleanly.', 'calc_suite', 'math_eval'),
            self::studio('statistics-calculator', 'Statistics Calculator (Mean/SD)', 'maths', 'Compute mean, median, mode, variance, and standard deviation for any dataset.', 'maths_suite', 'stats'),
            self::studio('fraction-calculator', 'Fraction & Simplifier Calculator', 'maths', 'Add, subtract, multiply, divide, and simplify fractions with decimal output.', 'maths_suite', 'fraction'),
            self::studio('quadratic-equation-solver', 'Quadratic Equation Solver', 'maths', 'Solve ax² + bx + c = 0 with discriminant, nature of roots, and exact roots.', 'maths_suite', 'quadratic'),

            // ================= INDIA UTILITIES (4) =================
            self::studio('pan-validator', 'PAN Format & Holder Decoder', 'india', 'Check PAN format and decode holder type from the 4th letter (format only).', 'india_suite', 'pan', true),
            self::studio('gstin-validator', 'GSTIN Format & State Decoder', 'india', 'Validate GSTIN format, check digit, state code, and embedded PAN.', 'india_suite', 'gstin', true),
            self::studio('aadhaar-validator', 'Aadhaar Verhoeff Format Checker', 'india', 'Verify 12-digit Aadhaar format and Verhoeff check digit with masked output.', 'india_suite', 'aadhaar'),
            self::studio('ifsc-code-validator', 'IFSC Format & Bank Code Parser', 'india', 'Validate 11-character RBI IFSC format and decode bank & branch codes.', 'india_suite', 'ifsc'),
            self::studio('indian-income-tax-calculator', 'India Income Tax Calculator (New vs Old)', 'india', 'Compare FY 2025-26 / AY 2026-27 New Tax Regime vs Old Regime with 87A rebate & cess.', 'india_suite', 'in_tax', true),
            self::studio('hra-exemption-calculator', 'HRA Tax Exemption Calculator (Sec 10(13A))', 'india', 'Calculate House Rent Allowance tax exemption for Metro and Non-Metro cities in India.', 'india_suite', 'hra_calc'),
            self::studio('gratuity-calculator', 'India Gratuity Calculator (15/26 Formula)', 'india', 'Estimate tax-exempt gratuity payout based on last drawn basic+DA and years of service.', 'india_suite', 'gratuity'),
            self::studio('upi-qr-generator', 'UPI Payment Link & QR Code Generator', 'india', 'Create BHIM / GPay / PhonePe UPI deep links (upi://pay) with instant QR preview.', 'india_suite', 'upi_qr', true),
            self::studio('pincode-state-decoder', 'India PIN Code Zone & State Decoder', 'india', 'Decode 6-digit Indian PIN codes into postal zone, circle, and state/UT region.', 'india_suite', 'pincode'),

            // ================= USA UTILITIES & TAX (6) =================
            self::studio('us-sales-tax-calculator', 'US Sales Tax Calculator', 'usa', 'Calculate US state and local sales tax, pre-tax subtotal, and total checkout price.', 'usa_suite', 'us_sales_tax', true),
            self::studio('us-salary-hourly-converter', 'US Salary to Hourly Wage Calculator', 'usa', 'Convert annual US salary to hourly, weekly, biweekly, and monthly gross pay.', 'usa_suite', 'us_salary', true),
            self::studio('us-mortgage-calculator', 'US Mortgage & PITI Calculator', 'usa', 'Estimate monthly US home mortgage payment including principal, interest, property tax, and HOA.', 'usa_suite', 'us_mortgage'),
            self::studio('us-401k-calculator', 'US 401(k) Retirement Calculator', 'usa', 'Project 401(k) retirement balance with employee contributions, employer match, and compounding.', 'usa_suite', 'us_401k'),
            self::studio('us-freelance-1099-tax', 'US 1099 Self-Employment Tax Estimator', 'usa', 'Estimate 15.3% Social Security & Medicare SE tax and quarterly IRS estimated payments.', 'usa_suite', 'us_1099'),
            self::studio('us-zip-state-lookup', 'US State & ZIP Code Prefix Reference', 'usa', 'Look up USPS 2-letter state abbreviations, ZIP code prefix ranges, and primary timezones.', 'usa_suite', 'us_zip'),

            // ================= TYPING & PRODUCTIVITY (10) =================
            self::dedicated('typing-english', 'English Typing Test', 'typing', 'Real-time WPM, Raw WPM, accuracy tracking, and global SQL leaderboard.', 'tools.typing.english', true, 60),
            self::dedicated('typing-hindi', 'Hindi Typing Test (हिन्दी)', 'typing', 'Practice Devanagari Unicode Hindi typing with live WPM, accuracy, and error highlighting.', 'tools.typing.hindi', true, 60),
            self::dedicated('typing-game', 'Typing Speed Arcade Game', 'typing', 'Fast-paced English & Hindi word-sprint typing game with live combo multipliers and streak score.', 'tools.typing.game', true, 60),
            self::dedicated('digital-alarm', 'Digital Alarm & Clock Studio', 'typing', 'Full-featured digital clock with multiple custom alarms, snooze, and Web Audio chimes.', 'tools.utility.alarm', true, 120),
            self::dedicated('qr-generator', 'QR Code Studio', 'typing', 'Generate crisp SVG QR codes for URLs, Wi-Fi, or text with custom Coco palettes.', 'tools.utility.qr', true, 60),
            self::studio('pomodoro-timer', 'Pomodoro Focus Timer', 'typing', 'Distraction-free 25/5 minute focus timer with session counter.', 'prod_suite', 'pomodoro'),
            self::studio('stopwatch-timer', 'Stopwatch & Lap Timer', 'typing', 'Millisecond-accurate stopwatch with lap recording and CSV export.', 'prod_suite', 'stopwatch'),
            self::studio('countdown-timer', 'Custom Countdown Timer', 'typing', 'Set any minutes/seconds countdown with visual progress bar.', 'prod_suite', 'countdown'),
            self::studio('random-picker', 'Random Name & Number Picker', 'typing', 'Pick random winners from a list, roll dice, or generate random ranges.', 'prod_suite', 'random'),
            self::studio('scratchpad-notes', 'Local Markdown Scratchpad', 'typing', 'Auto-saved browser scratchpad for quick notes, snippets, and checklists.', 'prod_suite', 'scratchpad'),
            self::studio('invoice-builder', 'Quick Invoice & Receipt Builder', 'typing', 'Create a clean printable invoice with line items, GST/tax, and PDF print.', 'prod_suite', 'invoice'),
            self::studio('world-clock', 'World Timezone Converter', 'typing', 'Compare current times across IST, UTC, EST, PST, GMT, and JST.', 'prod_suite', 'world_clock'),
        ];
    }

    public static function findBySlug(string $slug): ?array
    {
        foreach (self::all() as $tool) {
            if ($tool['slug'] === $slug) {
                return $tool;
            }
        }
        return null;
    }

    public static function findByRouteName(?string $routeName, ?string $slug = null): ?array
    {
        if ($routeName === 'tools.studio' && $slug) {
            return self::findBySlug($slug);
        }
        if (!$routeName) {
            return null;
        }
        foreach (self::all() as $tool) {
            if ($tool['route_name'] === $routeName) {
                return $tool;
            }
        }
        return null;
    }

    public static function urlForSlug(string $slug): string
    {
        $tool = self::findBySlug($slug);
        if (! $tool) {
            return route('home');
        }

        if ($tool['route_name'] === 'tools.studio') {
            return route('tools.studio', ['slug' => $tool['slug']]);
        }

        return Route::has($tool['route_name']) ? route($tool['route_name']) : route('home');
    }

    public static function seoMeta(array $meta, string $categoryLabel): array
    {
        $name = $meta['name'];
        $cat = $meta['category'];
        $descRaw = rtrim($meta['description'], '.');
        if (in_array($meta['slug'], ['seo-audit', 'csv-viewer'], true)) {
            $isAudit = $meta['slug'] === 'seo-audit';
            return [
                'title' => $isAudit ? 'Website SEO Audit Tool: Check On-Page Issues | ToolsWallet' : 'Free CSV and TSV Viewer: Search and Sort Rows | ToolsWallet',
                'description' => $isAudit
                    ? 'Review a public webpage for titles, headings, canonical URL, robots directives, links, images, and other detectable on-page SEO signals.'
                    : 'Open a CSV or TSV text file or paste data, then search rows, sort columns, and export filtered results as CSV or JSON.',
                'keywords' => $isAudit
                    ? 'website seo audit, on page seo checker, technical seo audit, meta tag checker, canonical checker, webmaster audit'
                    : 'csv viewer online, tsv viewer, csv file reader, search csv rows, sort csv data, csv to json viewer',
                'faqs' => $isAudit ? [
                    ['q' => 'What does this website SEO audit check?', 'a' => 'It fetches a public page and reports detectable on-page signals such as title and description tags, headings, canonical, robots directives, links, images, and performance data when available. Results depend on what the page exposes to the audit.'],
                    ['q' => 'Does an audit score guarantee better rankings?', 'a' => 'No. The audit can help you find issues to review, but it does not predict rankings or guarantee changes in search traffic.'],
                    ['q' => 'Does it replace Google Search Console or a paid SEO suite?', 'a' => 'No. Use Google Search Console for site-specific Google indexing and search performance data. This audit does not include a keyword-volume database, rank tracking, or a backlink index.'],
                    ['q' => 'Can I run the audit on a phone?', 'a' => 'Yes. The page is designed to work in current mobile and desktop browsers.'],
                ] : [
                    ['q' => 'Which file types does the CSV viewer accept?', 'a' => 'The file picker accepts CSV, TSV, and TXT text files. It does not open native Excel XLS or XLSX workbooks.'],
                    ['q' => 'How can I search and sort spreadsheet rows?', 'a' => 'Load or paste delimited text, type in Search Rows to filter, and select a column heading to sort its values. You can export the visible rows as CSV or JSON.'],
                    ['q' => 'Does the viewer upload my file?', 'a' => 'This page reads the selected text file with the browser FileReader API. Review the privacy policy before entering sensitive data.'],
                    ['q' => 'Can I use it on mobile?', 'a' => 'Yes. You can load or paste data on a mobile browser; wide tables can be scrolled horizontally.'],
                ],
                'steps' => $isAudit
                    ? ['Enter a publicly accessible page URL.', 'Run the audit and review each reported signal.', 'Check the page source or webmaster tools to confirm findings.', 'Prioritize fixes based on user impact and your site context.']
                    : ['Choose a CSV or TSV text file, or paste delimited rows.', 'Search rows or select a column heading to sort.', 'Review the displayed row and column counts.', 'Download the filtered rows as CSV or JSON.'],
                'region' => 'global',
            ];
        }
        $region = match ($cat) {
            'india', 'government' => 'India',
            'usa' => 'USA',
            default => 'USA & Global',
        };

        $title = match (true) {
            str_contains($meta['slug'], 'compress') || str_contains($meta['slug'], 'reduce') =>
                "{$name} Online Free — Shrink Up to 80% (No Quality Loss 2026) | ToolsWallet",
            str_contains($meta['slug'], 'convert') =>
                "{$name} Online Free — Fast, Lossless & Private (2026) | ToolsWallet",
            $cat === 'seo' =>
                "{$name} Free Online — SEO & Webmaster Check | ToolsWallet",
            $cat === 'calculator' || $cat === 'india' || $cat === 'usa' =>
                "{$name} (2026) — Free Instant Online Calculator | ToolsWallet",
            mb_strlen($name) <= 28 =>
                "{$name} — Free Online Tool (Fast & Private 2026) | ToolsWallet",
            default =>
                "{$name} Online Free (2026) | ToolsWallet",
        };

        $description = "{$name} online: {$descRaw}. Check the tool page for supported inputs, processing details, and any limits before use.";

        $catKeywords = match ($cat) {
            'seo' => ['seo audit tool', 'technical seo checker', 'google search console', 'increase organic ctr', 'meta tag generator', 'schema markup'],
            'image' => ['compress image online', 'reduce image size in kb', 'image compressor no watermark', 'jpg png webp optimizer', 'pdf converter free', 'strip exif metadata'],
            'video' => [
                'youtube video metadata checker no api key',
                'youtube thumbnail title inspector',
                'youtube studio own video download',
                'instagram reel metadata viewer',
                'meta graph api oauth downloader',
                'convert video to mp4 1080p 720p',
                'extract mp3 audio from video ffmpeg',
                'compress video online free',
                'ffprobe video info',
            ],
            'data' => ['csv viewer online', 'data converter', 'spreadsheet parser', 'json csv tool'],
            'developer' => ['developer utilities', 'code formatter online', 'json validator', 'regex tester', 'base64 encoder'],
            'security' => ['password generator', 'hash generator', 'sha256 bcrypt', 'client side security tools'],
            'text' => ['word counter online', 'character counter', 'case converter', 'text formatter free'],
            'calculator' => ['financial calculator', 'emi calculator', 'sip calculator', 'gst calculator', 'percentage calculator'],
            'government' => ['india govt scheme calculator', 'ppf ssy epf calculator', 'nps pension calculator'],
            'health' => ['bmi calculator', 'calorie calculator', 'bmr fitness tool'],
            'student' => ['cgpa to percentage', 'gpa calculator', 'student study tools'],
            'documents' => ['free invoice generator', 'pdf document maker', 'business receipt builder'],
            'maths' => ['math calculator online', 'algebra geometry solver', 'fraction percentage tool'],
            'india' => ['india tax calculator', 'gst hra income tax 2026', 'upi qr generator'],
            'usa' => ['usa tax calculator 2026', 'us mortgage paycheck calculator', '401k roi tool'],
            'typing' => ['typing speed test wpm', 'english typing test', 'hindi typing test mangal', 'ssc typing practice'],
            default => [],
        };

        $keywords = implode(', ', array_unique(array_filter(array_merge([
            strtolower($name),
            strtolower("{$name} online"),
            strtolower("free {$name}"),
            strtolower("{$name} free tool"),
            strtolower("how to use {$name}"),
            strtolower($categoryLabel),
            'toolswallet',
        ], $catKeywords))));

        $steps = match ($cat) {
            'image' => [
                "Upload your image or document into {$name} (supports JPG, PNG, WebP, or PDF).",
                'Select your desired compression quality, target KB size, or output format.',
                'Click Process to optimize with automatic EXIF metadata stripping.',
                'Preview the size savings and download your clean file with zero watermarks.',
            ],
            'video' => [
                "Paste an official platform URL or upload your own authorized video file into {$name}.",
                'Inspect verified API metadata (or connect Meta Graph OAuth for Instagram Professional media).',
                'For uploaded videos, choose MP4 (with 1080p/720p/480p/360p scaling) or MP3 audio extraction.',
                'Track live FFmpeg background progress and download your authorized output file.',
            ],
            'seo' => [
                "Enter your webpage URL, copy, or configuration into {$name}.",
                'Run the instant analysis or generator to inspect technical SEO signals.',
                'Review actionable fixes for titles, meta tags, canonicals, or schema.',
                'Copy the result and verify important changes in your own site and webmaster tools.',
            ],
            'calculator', 'india', 'usa', 'government', 'maths', 'health', 'student' => [
                "Enter your input values into {$name} (amounts, rates, dates, or measurements).",
                'Adjust optional parameters such as tenure, tax slab, or unit system.',
                'Review the instant, formula-verified breakdown and summary metrics.',
                'Copy or save your results for planning, filing, or academic reference.',
            ],
            default => [
                "Paste or upload your input into {$name} above.",
                'Configure any formatting, encoding, or output options.',
                'Click Run / Refresh to process locally in your browser.',
                'Copy to clipboard or download the clean output in one click.',
            ],
        };

        $categorySpecificFaq = match ($cat) {
            'image' => [
                'q' => "Does {$name} reduce image quality or add watermarks?",
                'a' => "No watermarks are ever added. {$name} uses smart encoding and strips EXIF metadata so your files stay sharp, lightweight, and privacy-safe.",
            ],
            'video' => [
                'q' => "How does {$name} handle authorized downloads and video conversion?",
                'a' => "{$name} uses official platform APIs (YouTube Data API v3 / Meta Graph OAuth) for authorized metadata and media, plus FFmpeg background queues for your own uploaded MP4/MP3 conversions.",
            ],
            'seo' => [
                'q' => "What can {$name} help me review?",
                'a' => "It can surface technical signals to review, but it does not predict or guarantee changes in search rankings or click-through rates.",
            ],
            'calculator', 'india', 'usa', 'government' => [
                'q' => "How accurate are the calculations in {$name}?",
                'a' => "{$name} uses standard 2026 financial, tax, and mathematical formulas with full precision so you can plan reliably.",
            ],
            default => [
                'q' => "What formats or inputs does {$name} support?",
                'a' => "{$name} handles standard text, code, and structured inputs directly in your browser with instant copy and export.",
            ],
        };

        $faqs = [
            $categorySpecificFaq,
            [
                'q' => "Is {$name} completely free to use on ToolsWallet?",
                'a' => "{$name} is available at no charge on this site. Availability and limits can depend on the tool and its required services.",
            ],
            [
                'q' => "Does {$name} keep my files and data private?",
                'a' => "Processing varies by tool. Review the privacy policy and the tool's on-page information before entering personal or confidential data.",
            ],
            [
                'q' => "Can I use {$name} on mobile and desktop?",
                'a' => "Yes. ToolsWallet is fully responsive and works smoothly on iOS, Android, Windows, and macOS browsers.",
            ],
        ];

        return compact('title', 'description', 'keywords', 'faqs', 'steps', 'region');
    }

    private static function dedicated(
        string $slug,
        string $name,
        string $category,
        string $description,
        string $routeName,
        bool $featured = false,
        int $rateLimit = 60
    ): array {
        return [
            'slug' => $slug,
            'name' => $name,
            'category' => $category,
            'description' => $description,
            'route_name' => $routeName,
            'route_params' => [],
            'is_featured' => $featured,
            'rate_limit_per_min' => $rateLimit,
            'engine' => null,
            'engine_mode' => null,
        ];
    }

    private static function studio(
        string $slug,
        string $name,
        string $category,
        string $description,
        string $engine,
        string $mode,
        bool $featured = false
    ): array {
        return [
            'slug' => $slug,
            'name' => $name,
            'category' => $category,
            'description' => $description,
            'route_name' => 'tools.studio',
            'route_params' => ['slug' => $slug],
            'is_featured' => $featured,
            'rate_limit_per_min' => 120,
            'engine' => $engine,
            'engine_mode' => $mode,
        ];
    }
}
