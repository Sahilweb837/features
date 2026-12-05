<?php

namespace App\Services;

class ToolCatalogService
{
    public static function categories(): array
    {
        return [
            'seo' => 'SEO & Webmaster',
            'image' => 'Image & PDF Studio',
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

            // ================= CSV & DATA (10) =================
            self::dedicated('csv-viewer', 'CSV & Excel Sheet Viewer', 'data', 'Open, search, sort, and inspect CSV/TSV spreadsheets in a clean interactive table.', 'tools.data.csv', true, 60),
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
            self::studio('css-minifier', 'CSS Minifier & Cleaner', 'developer', 'Remove comments and whitespace from stylesheets to reduce bundle size.', 'dev_suite', 'css_minify'),
            self::studio('js-minifier', 'JS Comment & Space Stripper', 'developer', 'Compact simple JavaScript snippets by stripping comments and extra whitespace.', 'dev_suite', 'js_minify'),
            self::studio('html-minifier', 'HTML Minifier', 'developer', 'Collapse redundant whitespace and comments from HTML templates.', 'dev_suite', 'html_minify'),
            self::studio('color-converter', 'Color Converter (HEX/RGB/HSL)', 'developer', 'Convert colors between HEX, RGB, and HSL with live swatch preview.', 'dev_suite', 'color'),
            self::studio('contrast-checker', 'WCAG Color Contrast Checker', 'developer', 'Verify AA and AAA accessibility contrast ratios between foreground and background.', 'dev_suite', 'contrast'),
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
