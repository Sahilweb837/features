window.toolStudioEngine = function (slug, engine, mode, logUrl) {
    return {
        slug,
        engine,
        mode,
        input: '',
        input2: '',
        output: '',
        previewHtml: '',
        downloadUrl: '',
        downloadName: `${slug}.txt`,
        statusText: '',
        error: '',
        copied: false,
        logged: false,
        params: {},
        timerRef: null,
        timerSec: 1500,
        timerRunning: false,
        completedSessions: 0,

        init() {
            this.seedDefaults();
            this.run(false);
        },

        seedDefaults() {
            const defaults = {
                speech_time: { pace: 140 },
                serp: { title: 'ToolsWallet — Precision Digital Utility Studio', url: 'https://toolswallet.local/tools/seo/audit', desc: 'Audit websites for SEO flaws, generate sitemaps, test typing speed, and compress 100 images at once.' },
                utm: { url: 'https://toolswallet.local', source: 'newsletter', medium: 'email', campaign: 'launch_2026' },
                canonical: { url: 'https://toolswallet.local/tools/seo/audit' },
                hreflang: { url: 'https://toolswallet.local', langs: 'en, hi, es' },
                twitter: { card: 'summary_large_image', title: 'ToolsWallet', desc: '100+ precision web utilities.', image: 'https://toolswallet.local/og.png' },
                schema: { type: 'Article', title: 'Complete SEO Audit Guide', author: 'ToolsWallet', url: 'https://toolswallet.local' },
                adsense: { views: 50000, ctr: 1.5, cpc: 0.25 },
                roas: { spend: 10000, revenue: 42000, clicks: 800, impressions: 40000 },
                url_parser: {},
                keyword_density: {},

                resizer: { width: 800, height: 600 },
                filter: { effect: 'grayscale' },
                svg_clean: {},

                csv_sql: { table: 'users' },
                sql_create: {
                    table: 'products',
                    dialect: 'mysql',
                    columns: 'id BIGINT PRIMARY KEY\nname VARCHAR(120) NOT NULL\nprice DECIMAL(10,2) NOT NULL DEFAULT 0\ncreated_at TIMESTAMP NULL',
                },
                regex: { pattern: '\\b[A-Z][a-z]+\\b', flags: 'g' },
                cron: { expr: '*/15 * * * *' },
                uuid: { count: 10 },
                epoch: { ts: Math.floor(Date.now() / 1000) },
                color: { hex: '#2FA4D7' },
                palette: { hex: '#2FA4D7', harmony: 'Complementary', count: 5 },
                color_mix: { first: '#2FA4D7', second: '#E76F2E', ratio: 50 },
                color_pick: { hex: '#2FA4D7' },
                contrast: { fg: '#3E2C23', bg: '#F5E9D8' },
                chmod: { owner: '7', group: '5', public: '5' },
                cidr: { cidr: '192.168.1.0/24' },
                px_rem: { px: 16, base: 16 },
                http_status: { query: '' },

                passphrase: { words: 4, sep: '-' },
                api_token: { prefix: 'tw_live_', bytes: 24 },
                hmac: { secret: 'my-webhook-secret' },
                caesar: { shift: 13 },
                pin_gen: { digits: 6, count: 10 },

                find_replace: { find: 'old', replace: 'new' },
                prefix_suffix: { prefix: '"', suffix: '",' },

                discount: { price: 2499, d1: 20, d2: 10 },
                margin: { cost: 600, price: 950 },
                compound: { principal: 100000, rate: 10, years: 5, freq: 12 },
                fd: { principal: 100000, rate: 7.25, years: 3 },
                tip: { bill: 2400, tip: 10, people: 4 },
                date_diff: { d1: '2026-01-01', d2: '2026-12-31' },
                aspect: { w: 1920, h: 1080, newW: 1280 },
                math_eval: { expr: '(125 * 1.18) + Math.sqrt(144)' },

                pomodoro: { minutes: 25 },
                countdown: { minutes: 5 },
                random: { min: 1, max: 100 },
                invoice: { seller: 'ToolsWallet Studio', client: 'Acme Corp', item: 'SEO & Web Audit', amount: 15000, tax: 18 },

                land_area: { value: 1, from: 'Bigha (Pucca)', to: 'Sq Feet' },
                num_words: { num: 125430 },
                ppf: { yearly: 150000, rate: 7.1, years: 15 },
                nsc: { principal: 100000, rate: 7.7 },
                potd: { principal: 100000, rate: 7.5, years: 5 },
                kvp: { principal: 100000, rate: 7.5 },
                calorie: { age: 27, gender: 'Male', weight: 70, height: 175, activity: '1.55' },
                body_fat: { gender: 'Male', height: 175, waist: 84, neck: 38, hip: 95 },
                ideal_weight: { gender: 'Male', height: 175 },
                water: { weight: 70, exerciseMin: 30 },
                due_date: { lmp: '2026-06-01' },
                cgpa: { cgpa: 8.6, scale: 'CBSE (x9.5)' },
                exam_cd: { exam: 'GATE / University Finals', date: '2027-02-15' },
                gst_invoice: { seller: 'ToolsWallet Services', gstin: '07AABCU9603R1ZM', client: 'Client Corp', item: 'Web Development', amount: 25000, gst: 18, type: 'CGST+SGST' },
                quotation: { seller: 'ToolsWallet Studio', client: 'Acme India', item: 'SEO + Site Revamp', amount: 40000, tax: 18, valid: '15 days' },
                challan: { from: 'ToolsWallet Warehouse', to: 'Branch Office', item: 'Hardware Kit (5 Units)', qty: 5, reason: 'Job Work' },
                rent_receipt: { tenant: 'Rahul Sharma', landlord: 'Suresh Verma', pan: 'ABCPV1234K', rent: 18000, month: 'December 2026', address: 'Sector 14, Gurugram' },
                fraction: { n1: 3, d1: 4, op: '+', n2: 2, d2: 5 },
                quadratic: { a: 1, b: -5, c: 6 },
                pan: { pan: 'ABCDE1234F' },
                gstin: { gstin: '27AABCU9603R1ZM' },
                aadhaar: { aadhaar: '2341 5678 9123' },
                ifsc: { ifsc: 'SBIN0000691' },
                og_tags: { title: 'ToolsWallet — Free Online SEO, Image & Utility Tools', desc: '140+ fast, privacy-first SEO, PDF, Image, USA & India calculators.', url: 'https://toolswallet.local', image: 'https://toolswallet.local/og-cover.png', type: 'website', site: 'ToolsWallet' },
                faq_schema: {},
                local_schema: { name: 'ToolsWallet Studio', type: 'ProfessionalService', street: '1200 Market St', city: 'San Francisco', state: 'CA', postal: '94102', country: 'US', phone: '+1-415-555-0199', url: 'https://toolswallet.local' },
                breadcrumb_schema: {},
                redirect_301: { server: 'Apache (.htaccess)', oldPath: '/old-page', newUrl: 'https://example.com/new-page' },
                robots_meta: { index: 'index', follow: 'follow', snippet: '-1', imagePreview: 'large', archive: 'default' },
                slug_optimizer: { title: '10 Best Free Online SEO Tools for Creators in 2026', removeStopWords: 'Yes' },
                yt_thumb: { url: 'https://www.youtube.com/watch?v=dQw4w9WgXcQ' },
                yt_seo: { title: 'How to Build Fast SEO-Friendly Websites in 2026 (Step-by-Step)', keywords: 'web development, seo audit, page speed, html meta tags, core web vitals', channel: 'ToolsWallet' },
                webp_convert: { quality: 82 },
                exif_strip: { format: 'image/jpeg', quality: 92 },
                watermark: { text: 'ToolsWallet', color: '#FFFFFF', opacity: 0.45, size: 28, position: 'Bottom Right' },
                rotate_flip: { angle: '90', flip: 'None' },
                passport_photo: { preset: 'India Passport (35x45mm @300dpi)' },
                pdf_estimator: { pageSize: 'A4 (210x297mm)', fontSize: 12, spacing: '1.5' },
                ssy: { yearly: 150000, rate: 8.2 },
                epf: { basic: 40000, empPct: 12, erPct: 3.67, years: 20, rate: 8.25 },
                nps: { monthly: 10000, years: 25, rate: 10, annuityPct: 40 },
                in_tax: { income: 1200000, deductions: 150000 },
                hra_calc: { basic: 600000, hraReceived: 240000, rentPaid: 216000, metro: 'Metro (50%)' },
                gratuity: { salary: 55000, years: 7 },
                upi_qr: { vpa: 'merchant@upi', name: 'ToolsWallet Store', amount: 499, note: 'Invoice Payment' },
                pincode: { pin: '110001' },
                us_sales_tax: { amount: 100, rate: 8.25, mode: 'Exclusive (Add Tax)' },
                us_salary: { amount: 85000, basis: 'Annual Salary ($)', hoursPerWeek: 40 },
                us_mortgage: { price: 450000, downPct: 20, rate: 6.5, years: 30, taxYear: 5400, hoa: 150 },
                us_401k: { salary: 95000, contribPct: 8, matchPct: 4, years: 25, returnPct: 7.5, current: 25000 },
                us_1099: { netProfit: 90000, filing: 'Single', fedRate: 15 },
                us_zip: { query: 'CA' },
            };
            this.params = { ...(defaults[this.mode] || {}) };

            const sampleInputs = {
                keyword_density: 'ToolsWallet helps teams audit SEO, compress images, and run fast calculations. Fast SEO audit tools save hours.',
                url_parser: 'https://toolswallet.local/tools/seo/audit?ref=newsletter&utm_source=google#results',
                csv_json: 'name,role,active\nSahil,admin,true\nAarav,user,true',
                json_csv: '[{"name":"Sahil","role":"admin"},{"name":"Aarav","role":"user"}]',
                csv_md: 'Tool,Category,Status\nSEO Audit,SEO,Active\nBatch Image,Image,Active',
                csv_sql: 'name,email\nSahil,sahil@example.com\nAarav,aarav@example.com',
                tsv_csv: "Name\tScore\nSEO Audit\t95\nSitemap\t100",
                xml_format: '<urlset><url><loc>https://toolswallet.local/</loc><priority>1.0</priority></url></urlset>',
                json_yaml: '{"app":"ToolsWallet","theme":"coco","tools":113}',
                yaml_json: "app: ToolsWallet\ntheme: coco\ntools: 113",
                env_json: "APP_NAME=ToolsWallet\nAPP_ENV=production\nDB_CONNECTION=mysql",
                json_minify: '{\n  "app": "ToolsWallet",\n  "status": "ready"\n}',
                url_codec: 'https://toolswallet.local/?q=seo audit & tools',
                html_entities: '<div class="coco">ToolsWallet & Co.</div>',
                jwt: 'eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9.eyJzdWIiOiIxMjM0NTY3ODkwIiwibmFtZSI6IlRvb2xzV2FsbGV0IiwiaWF0IjoxNTE2MjM5MDIyfQ.signature',
                regex: 'ToolsWallet builds Fast SEO and Image Tools in Laravel.',
                sql_format: 'select id, name, category from tools where is_active = 1 order by sort_order asc',
                css_minify: '/* ToolsWallet palette */\n.card {\n  background: #F5E9D8;\n  color: #3E2C23;\n}',
                js_minify: '// Greeting\nfunction hello(name) {\n  return "Hi " + name;\n}',
                html_minify: '<!-- Header -->\n<div class="box">\n  <p>ToolsWallet</p>\n</div>',
                ua_parser: navigator.userAgent,
                qs_json: 'utm_source=google&utm_medium=cpc&campaign=coco_2026',
                pw_strength: 'Coco#Studio2026!Strong',
                web_hash: 'ToolsWallet 2026',
                hmac: 'event=invoice.paid&amount=1500',
                sri: 'console.log("ToolsWallet");',
                caesar: 'ToolsWallet Studio',
                checksum: '5e884898da28047151d0e56f8dc6292773603d0d6aabbdd62a11ef721d1542d8',
                sort_lines: "Zebra\nApple\nMango\nBanana",
                dedupe: "SEO\nImage\nSEO\nTyping\nImage",
                find_replace: 'The old design used old colors.',
                diff: "Line 1: ToolsWallet\nLine 2: Light Mode\nLine 3: 100 Tools",
                slug: '100+ Free SEO & Image Tools in Laravel!',
                reverse: 'ToolsWallet',
                unwrap: "First line\nsecond line\nthird line.",
                extract_emails: 'Reach admin@toolswallet.local or support@example.org for help.',
                extract_urls: 'Visit https://toolswallet.local and https://laravel.com/docs.',
                char_freq: 'ToolsWallet Coco Studio',
                markdown: '# ToolsWallet\n\nCrafted in **Black, White & Coco**.\n\n- 100+ Working Tools\n- Real-time SQL Telemetry',
                strip_html: '<h1>ToolsWallet</h1><p>Clean <strong>plain text</strong> extractor.</p>',
                binary: 'Coco',
                morse: 'SOS TOOLS',
                prefix_suffix: "seo-audit\nsitemap-generator\nrobots-txt",
                svg_clean: '<!-- icon -->\n<svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="#2FA4D7" stroke-width="2"><circle cx="12" cy="12" r="9"/></svg>',
                random: "Alice\nBob\nCharlie\nDiana",
                scratchpad: localStorage.getItem('tw_scratchpad') || 'Quick notes saved automatically in your browser...',
                gpa: "Data Structures, 4, 9\nAlgorithms, 4, 8\nDBMS, 3, 10",
                stats: "12, 18, 22, 18, 25, 30, 18, 40",
                faq_schema: "What is ToolsWallet? | ToolsWallet is a free online suite of SEO, Image, PDF, USA, and India tools.\nAre these tools free? | Yes, all utilities run free with instant copy and export.",
                breadcrumb_schema: "Home | https://toolswallet.local/\nSEO Tools | https://toolswallet.local/category/seo\nMeta Tag Generator | https://toolswallet.local/tools/seo/meta-tags",
                heading_audit: "<h1>Complete Technical SEO Checklist</h1>\n<h2>1. On-Page Meta Tags</h2>\n<h3>Title & Description Length</h3>\n<h2>2. Core Web Vitals & WebP</h2>\n<h4>Image Compression</h4>",
                readability: "Search engines reward clear, helpful writing that answers user intent quickly. Short sentences improve reading ease for both US and global readers. ToolsWallet helps writers verify readability before publishing.",
                pdf_estimator: "ToolsWallet helps teams audit SEO, compress images, and estimate document page counts before exporting to PDF. Clean formatting ensures A4 and US Letter prints look crisp and readable across every device.",
            };
            this.input = sampleInputs[this.mode] || '';
            if (this.mode === 'diff') this.input2 = "Line 1: ToolsWallet\nLine 2: Coco Mode\nLine 3: 100 Tools\nLine 4: PDF Studio";
            if (this.mode === 'checksum') this.input2 = this.input;
        },

        needsFile() { return ['resizer', 'filter', 'img_base64', 'favicon', 'webp_convert', 'exif_strip', 'watermark', 'rotate_flip', 'passport_photo'].includes(this.mode); },
        fileLabel() { return 'Select Image File'; },
        fileAccept() { return 'image/*'; },
        needsTextInput() {
            return !['serp', 'utm', 'canonical', 'hreflang', 'twitter', 'schema', 'adsense', 'roas',
                'resizer', 'filter', 'img_base64', 'favicon', 'uuid', 'epoch', 'color', 'palette', 'color_mix', 'color_pick', 'contrast',
                'chmod', 'cidr', 'px_rem', 'passphrase', 'api_token', 'pin_gen', 'discount', 'margin',
                'compound', 'fd', 'tip', 'date_diff', 'aspect', 'math_eval', 'pomodoro', 'stopwatch',
                'countdown', 'invoice', 'world_clock', 'land_area', 'num_words', 'ppf', 'nsc', 'potd',
                'kvp', 'calorie', 'body_fat', 'ideal_weight', 'water', 'due_date', 'cgpa', 'exam_cd',
                'gst_invoice', 'quotation', 'challan', 'rent_receipt', 'fraction', 'quadratic', 'pan',
                'gstin', 'aadhaar', 'ifsc', 'og_tags', 'local_schema', 'redirect_301', 'robots_meta', 'slug_optimizer', 'yt_thumb', 'yt_seo', 'webp_convert',
                'exif_strip', 'watermark', 'rotate_flip', 'passport_photo', 'ssy', 'epf', 'nps',
                'in_tax', 'hra_calc', 'gratuity', 'upi_qr', 'pincode', 'us_sales_tax', 'us_salary',
                'us_mortgage', 'us_401k', 'us_1099', 'us_zip', 'sql_create'].includes(this.mode);
        },
        needsSecondInput() { return ['diff', 'checksum'].includes(this.mode); },
        inputLabel() { return this.mode === 'checksum' ? 'Hash A' : (this.mode === 'diff' ? 'Original Text' : 'Input'); },
        secondLabel() { return this.mode === 'checksum' ? 'Hash B' : 'Modified Text'; },
        inputPlaceholder() { return 'Enter input...'; },
        secondPlaceholder() { return 'Enter second input...'; },

        controls() {
            const map = {
                speech_time: [{ key: 'pace', label: 'Speaking pace (words per minute)', type: 'number' }],
                serp: [
                    { key: 'title', label: 'Title', type: 'text' },
                    { key: 'url', label: 'URL', type: 'text' },
                    { key: 'desc', label: 'Meta Description', type: 'text' },
                ],
                utm: [
                    { key: 'url', label: 'Website URL', type: 'text' },
                    { key: 'source', label: 'utm_source', type: 'text' },
                    { key: 'medium', label: 'utm_medium', type: 'text' },
                    { key: 'campaign', label: 'utm_campaign', type: 'text' },
                ],
                canonical: [{ key: 'url', label: 'Canonical URL', type: 'text' }],
                hreflang: [{ key: 'url', label: 'Base URL', type: 'text' }, { key: 'langs', label: 'Languages (comma)', type: 'text' }],
                twitter: [{ key: 'card', label: 'Card Type', type: 'select', options: ['summary_large_image', 'summary'] }, { key: 'title', label: 'Title', type: 'text' }, { key: 'desc', label: 'Description', type: 'text' }],
                schema: [{ key: 'type', label: 'Schema Type', type: 'select', options: ['Article', 'FAQPage', 'Organization', 'Product'] }, { key: 'title', label: 'Name / Headline', type: 'text' }, { key: 'url', label: 'URL', type: 'text' }],
                adsense: [{ key: 'views', label: 'Monthly Pageviews', type: 'number' }, { key: 'ctr', label: 'CTR (%)', type: 'number' }, { key: 'cpc', label: 'CPC ($)', type: 'number' }],
                roas: [{ key: 'spend', label: 'Ad Spend', type: 'number' }, { key: 'revenue', label: 'Revenue', type: 'number' }, { key: 'clicks', label: 'Clicks', type: 'number' }],
                resizer: [{ key: 'width', label: 'Width (px)', type: 'number' }, { key: 'height', label: 'Height (px)', type: 'number' }],
                filter: [{ key: 'effect', label: 'Filter', type: 'select', options: ['grayscale', 'sepia', 'invert', 'contrast'] }],
                csv_sql: [{ key: 'table', label: 'Table Name', type: 'text' }],
                sql_create: [
                    { key: 'table', label: 'Table name', type: 'text', placeholder: 'products' },
                    { key: 'dialect', label: 'SQL dialect', type: 'select', options: ['mysql', 'postgresql', 'sqlite'] },
                    { key: 'columns', label: 'Columns (one per line)', type: 'textarea', placeholder: 'id BIGINT PRIMARY KEY\nname VARCHAR(120) NOT NULL' },
                ],
                color: [{ key: 'hex', label: 'HEX color', type: 'color' }],
                palette: [
                    { key: 'hex', label: 'Base color', type: 'color' },
                    { key: 'harmony', label: 'Palette style', type: 'select', options: ['Complementary', 'Analogous', 'Triadic', 'Monochromatic'] },
                    { key: 'count', label: 'Colors (3–8)', type: 'number' },
                ],
                color_mix: [
                    { key: 'first', label: 'First color', type: 'color' },
                    { key: 'second', label: 'Second color', type: 'color' },
                    { key: 'ratio', label: 'Second color blend (%)', type: 'number' },
                ],
                color_pick: [{ key: 'hex', label: 'Choose a color', type: 'color' }],
                contrast: [
                    { key: 'fg', label: 'Text color', type: 'color' },
                    { key: 'bg', label: 'Background color', type: 'color' },
                ],
                pomodoro: [{ key: 'minutes', label: 'Focus length (minutes)', type: 'number' }],
                countdown: [{ key: 'minutes', label: 'Countdown length (minutes)', type: 'number' }],
                regex: [{ key: 'pattern', label: 'Regex Pattern', type: 'text' }, { key: 'flags', label: 'Flags', type: 'text' }],
                cron: [{ key: 'expr', label: 'Cron (5 fields)', type: 'text' }],
                uuid: [{ key: 'count', label: 'Quantity', type: 'number' }],
                epoch: [{ key: 'ts', label: 'Unix Timestamp (s)', type: 'number' }],
                color: [{ key: 'hex', label: 'HEX Color', type: 'text' }],
                contrast: [{ key: 'fg', label: 'Foreground HEX', type: 'text' }, { key: 'bg', label: 'Background HEX', type: 'text' }],
                chmod: [{ key: 'owner', label: 'Owner (0-7)', type: 'number' }, { key: 'group', label: 'Group (0-7)', type: 'number' }, { key: 'public', label: 'Public (0-7)', type: 'number' }],
                cidr: [{ key: 'cidr', label: 'IPv4 CIDR', type: 'text' }],
                px_rem: [{ key: 'px', label: 'Pixels (px)', type: 'number' }, { key: 'base', label: 'Root Base (px)', type: 'number' }],
                http_status: [{ key: 'query', label: 'Filter Code (e.g. 404)', type: 'text' }],
                passphrase: [{ key: 'words', label: 'Word Count', type: 'number' }, { key: 'sep', label: 'Separator', type: 'text' }],
                api_token: [{ key: 'prefix', label: 'Prefix', type: 'text' }, { key: 'bytes', label: 'Byte Length', type: 'number' }],
                hmac: [{ key: 'secret', label: 'Secret Key', type: 'text' }],
                caesar: [{ key: 'shift', label: 'Shift (0-25)', type: 'number' }],
                pin_gen: [{ key: 'digits', label: 'Digits', type: 'select', options: [4, 6, 8] }, { key: 'count', label: 'Count', type: 'number' }],
                find_replace: [{ key: 'find', label: 'Find', type: 'text' }, { key: 'replace', label: 'Replace With', type: 'text' }],
                prefix_suffix: [{ key: 'prefix', label: 'Prefix', type: 'text' }, { key: 'suffix', label: 'Suffix', type: 'text' }],
                discount: [{ key: 'price', label: 'Original Price', type: 'number' }, { key: 'd1', label: 'Discount 1 (%)', type: 'number' }, { key: 'd2', label: 'Extra Discount (%)', type: 'number' }],
                margin: [{ key: 'cost', label: 'Cost Price', type: 'number' }, { key: 'price', label: 'Selling Price', type: 'number' }],
                compound: [{ key: 'principal', label: 'Principal', type: 'number' }, { key: 'rate', label: 'Annual Rate (%)', type: 'number' }, { key: 'years', label: 'Years', type: 'number' }],
                fd: [{ key: 'principal', label: 'Deposit', type: 'number' }, { key: 'rate', label: 'FD Rate (%)', type: 'number' }, { key: 'years', label: 'Years', type: 'number' }],
                tip: [{ key: 'bill', label: 'Bill Amount', type: 'number' }, { key: 'tip', label: 'Tip (%)', type: 'number' }, { key: 'people', label: 'People', type: 'number' }],
                date_diff: [{ key: 'd1', label: 'Start Date', type: 'date' }, { key: 'd2', label: 'End Date', type: 'date' }],
                aspect: [{ key: 'w', label: 'Original Width', type: 'number' }, { key: 'h', label: 'Original Height', type: 'number' }, { key: 'newW', label: 'Target Width', type: 'number' }],
                math_eval: [{ key: 'expr', label: 'Math Expression', type: 'text' }],
                random: [{ key: 'min', label: 'Min Number', type: 'number' }, { key: 'max', label: 'Max Number', type: 'number' }],
                invoice: [{ key: 'seller', label: 'From', type: 'text' }, { key: 'client', label: 'Bill To', type: 'text' }, { key: 'item', label: 'Service / Item', type: 'text' }, { key: 'amount', label: 'Amount', type: 'number' }, { key: 'tax', label: 'Tax %', type: 'number' }],
                land_area: [{ key: 'value', label: 'Area Value', type: 'number' }, { key: 'from', label: 'From Unit', type: 'select', options: ['Bigha (Pucca)', 'Gaj / Sq Yard', 'Guntha', 'Cent', 'Acre', 'Hectare', 'Sq Feet', 'Sq Meter'] }, { key: 'to', label: 'To Unit', type: 'select', options: ['Sq Feet', 'Bigha (Pucca)', 'Gaj / Sq Yard', 'Guntha', 'Cent', 'Acre', 'Hectare', 'Sq Meter'] }],
                num_words: [{ key: 'num', label: 'Number / Amount', type: 'number' }],
                ppf: [{ key: 'yearly', label: 'Yearly Deposit (₹)', type: 'number' }, { key: 'rate', label: 'Interest Rate (%)', type: 'number' }, { key: 'years', label: 'Tenure (Years)', type: 'number' }],
                nsc: [{ key: 'principal', label: 'Investment (₹)', type: 'number' }, { key: 'rate', label: 'NSC Rate (%)', type: 'number' }],
                potd: [{ key: 'principal', label: 'Deposit (₹)', type: 'number' }, { key: 'rate', label: 'Rate (%)', type: 'number' }, { key: 'years', label: 'Term (Years)', type: 'select', options: [1, 2, 3, 5] }],
                kvp: [{ key: 'principal', label: 'Investment (₹)', type: 'number' }, { key: 'rate', label: 'KVP Rate (%)', type: 'number' }],
                calorie: [{ key: 'age', label: 'Age', type: 'number' }, { key: 'gender', label: 'Gender', type: 'select', options: ['Male', 'Female'] }, { key: 'weight', label: 'Weight (kg)', type: 'number' }, { key: 'height', label: 'Height (cm)', type: 'number' }, { key: 'activity', label: 'Activity Factor', type: 'select', options: ['1.2', '1.375', '1.55', '1.725', '1.9'] }],
                body_fat: [{ key: 'gender', label: 'Gender', type: 'select', options: ['Male', 'Female'] }, { key: 'height', label: 'Height (cm)', type: 'number' }, { key: 'waist', label: 'Waist (cm)', type: 'number' }, { key: 'neck', label: 'Neck (cm)', type: 'number' }, { key: 'hip', label: 'Hip (cm, Female)', type: 'number' }],
                ideal_weight: [{ key: 'gender', label: 'Gender', type: 'select', options: ['Male', 'Female'] }, { key: 'height', label: 'Height (cm)', type: 'number' }],
                water: [{ key: 'weight', label: 'Weight (kg)', type: 'number' }, { key: 'exerciseMin', label: 'Daily Exercise (min)', type: 'number' }],
                due_date: [{ key: 'lmp', label: 'First Day of Last Period', type: 'date' }],
                cgpa: [{ key: 'cgpa', label: 'CGPA (0 - 10)', type: 'number' }, { key: 'scale', label: 'University Formula', type: 'select', options: ['CBSE (x9.5)', 'VTU ((CGPA-0.75)x10)', 'Mumbai Univ (7.1xCGPA+11)', 'Direct (x10)'] }],
                exam_cd: [{ key: 'exam', label: 'Exam Name', type: 'text' }, { key: 'date', label: 'Exam Date', type: 'date' }],
                gst_invoice: [{ key: 'seller', label: 'Seller', type: 'text' }, { key: 'gstin', label: 'Seller GSTIN', type: 'text' }, { key: 'client', label: 'Buyer', type: 'text' }, { key: 'item', label: 'Item', type: 'text' }, { key: 'amount', label: 'Taxable Value (₹)', type: 'number' }, { key: 'gst', label: 'GST %', type: 'select', options: [5, 12, 18, 28] }, { key: 'type', label: 'Tax Type', type: 'select', options: ['CGST+SGST', 'IGST'] }],
                quotation: [{ key: 'seller', label: 'From', type: 'text' }, { key: 'client', label: 'To', type: 'text' }, { key: 'item', label: 'Scope / Item', type: 'text' }, { key: 'amount', label: 'Amount (₹)', type: 'number' }, { key: 'tax', label: 'Tax %', type: 'number' }, { key: 'valid', label: 'Valid For', type: 'text' }],
                challan: [{ key: 'from', label: 'Consignor', type: 'text' }, { key: 'to', label: 'Consignee', type: 'text' }, { key: 'item', label: 'Goods Description', type: 'text' }, { key: 'qty', label: 'Quantity', type: 'number' }, { key: 'reason', label: 'Reason', type: 'select', options: ['Job Work', 'Supply on Approval', 'Stock Transfer'] }],
                rent_receipt: [{ key: 'tenant', label: 'Tenant Name', type: 'text' }, { key: 'landlord', label: 'Landlord Name', type: 'text' }, { key: 'pan', label: 'Landlord PAN', type: 'text' }, { key: 'rent', label: 'Monthly Rent (₹)', type: 'number' }, { key: 'month', label: 'Period', type: 'text' }, { key: 'address', label: 'Property Address', type: 'text' }],
                fraction: [{ key: 'n1', label: 'Numerator 1', type: 'number' }, { key: 'd1', label: 'Denominator 1', type: 'number' }, { key: 'op', label: 'Operator', type: 'select', options: ['+', '-', '*', '/'] }, { key: 'n2', label: 'Numerator 2', type: 'number' }, { key: 'd2', label: 'Denominator 2', type: 'number' }],
                quadratic: [{ key: 'a', label: 'a (x²)', type: 'number' }, { key: 'b', label: 'b (x)', type: 'number' }, { key: 'c', label: 'c (const)', type: 'number' }],
                pan: [{ key: 'pan', label: 'PAN Number (10 chars)', type: 'text' }],
                gstin: [{ key: 'gstin', label: 'GSTIN (15 chars)', type: 'text' }],
                aadhaar: [{ key: 'aadhaar', label: 'Aadhaar (12 digits)', type: 'text' }],
                ifsc: [{ key: 'ifsc', label: 'IFSC Code (11 chars)', type: 'text' }],
                og_tags: [
                    { key: 'title', label: 'OG Title', type: 'text' },
                    { key: 'desc', label: 'OG Description', type: 'text' },
                    { key: 'url', label: 'Canonical URL', type: 'text' },
                    { key: 'image', label: 'OG Image URL (1200x630)', type: 'text' },
                    { key: 'type', label: 'OG Type', type: 'select', options: ['website', 'article', 'product'] },
                    { key: 'site', label: 'Site Name', type: 'text' },
                ],
                local_schema: [
                    { key: 'name', label: 'Business Name', type: 'text' },
                    { key: 'type', label: 'Schema Type', type: 'select', options: ['LocalBusiness', 'ProfessionalService', 'Restaurant', 'Store', 'MedicalClinic'] },
                    { key: 'street', label: 'Street Address', type: 'text' },
                    { key: 'city', label: 'City', type: 'text' },
                    { key: 'state', label: 'State / Province', type: 'text' },
                    { key: 'postal', label: 'ZIP / PIN Code', type: 'text' },
                    { key: 'country', label: 'Country (US / IN)', type: 'select', options: ['US', 'IN', 'GB', 'CA', 'AU'] },
                    { key: 'phone', label: 'Phone', type: 'text' },
                    { key: 'url', label: 'Website URL', type: 'text' },
                ],
                redirect_301: [
                    { key: 'server', label: 'Server Format', type: 'select', options: ['Apache (.htaccess)', 'Nginx'] },
                    { key: 'oldPath', label: 'Old Path (e.g. /old-page)', type: 'text' },
                    { key: 'newUrl', label: 'New Target URL', type: 'text' },
                ],
                robots_meta: [
                    { key: 'index', label: 'Indexing', type: 'select', options: ['index', 'noindex'] },
                    { key: 'follow', label: 'Link Following', type: 'select', options: ['follow', 'nofollow'] },
                    { key: 'snippet', label: 'Max Snippet (-1 = unlimited)', type: 'select', options: ['-1', '160', '120', '0'] },
                    { key: 'imagePreview', label: 'Max Image Preview', type: 'select', options: ['large', 'standard', 'none'] },
                    { key: 'archive', label: 'Archive', type: 'select', options: ['default', 'noarchive'] },
                ],
                slug_optimizer: [
                    { key: 'title', label: 'Page Title or Headline', type: 'text' },
                    { key: 'removeStopWords', label: 'Remove Common Stop Words', type: 'select', options: ['Yes', 'No'] },
                ],
                yt_thumb: [
                    { key: 'url', label: 'YouTube Video URL or 11-Character ID', type: 'text' },
                ],
                yt_seo: [
                    { key: 'title', label: 'YouTube Video Title', type: 'text' },
                    { key: 'keywords', label: 'Topic Keywords (comma-separated)', type: 'text' },
                    { key: 'channel', label: 'Channel / Brand Name', type: 'text' },
                ],
                webp_convert: [{ key: 'quality', label: 'WebP Quality (1-100)', type: 'number' }],
                exif_strip: [{ key: 'format', label: 'Output Format', type: 'select', options: ['image/jpeg', 'image/png', 'image/webp'] }, { key: 'quality', label: 'Quality (1-100)', type: 'number' }],
                watermark: [{ key: 'text', label: 'Watermark Text', type: 'text' }, { key: 'color', label: 'Text color', type: 'color' }, { key: 'size', label: 'Font Size (px)', type: 'number' }, { key: 'opacity', label: 'Opacity (0.1-1)', type: 'number' }, { key: 'position', label: 'Position', type: 'select', options: ['Bottom Right', 'Center', 'Bottom Left', 'Top Right'] }],
                rotate_flip: [{ key: 'angle', label: 'Rotate Angle', type: 'select', options: ['0', '90', '180', '270'] }, { key: 'flip', label: 'Flip', type: 'select', options: ['None', 'Horizontal', 'Vertical'] }],
                passport_photo: [{ key: 'preset', label: 'Photo Standard', type: 'select', options: ['India Passport (35x45mm @300dpi)', 'US Passport (2x2 in @300dpi)', 'PAN Card (25x35mm @300dpi)'] }],
                pdf_estimator: [{ key: 'pageSize', label: 'Paper Size', type: 'select', options: ['A4 (210x297mm)', 'US Letter (8.5x11in)', 'Legal (8.5x14in)'] }, { key: 'fontSize', label: 'Font Size (pt)', type: 'number' }, { key: 'spacing', label: 'Line Spacing', type: 'select', options: ['1.0', '1.15', '1.5', '2.0'] }],
                ssy: [{ key: 'yearly', label: 'Yearly Deposit (₹)', type: 'number' }, { key: 'rate', label: 'SSY Rate (%)', type: 'number' }],
                epf: [{ key: 'basic', label: 'Monthly Basic+DA (₹)', type: 'number' }, { key: 'empPct', label: 'Employee %', type: 'number' }, { key: 'erPct', label: 'Employer EPF %', type: 'number' }, { key: 'years', label: 'Service Years', type: 'number' }, { key: 'rate', label: 'EPF Rate (%)', type: 'number' }],
                nps: [{ key: 'monthly', label: 'Monthly Contribution (₹)', type: 'number' }, { key: 'years', label: 'Investment Years', type: 'number' }, { key: 'rate', label: 'Expected Return (%)', type: 'number' }, { key: 'annuityPct', label: 'Annuity % (min 40)', type: 'number' }],
                in_tax: [{ key: 'income', label: 'Annual Gross Income (₹)', type: 'number' }, { key: 'deductions', label: 'Old Regime Deductions (80C/80D)', type: 'number' }],
                hra_calc: [{ key: 'basic', label: 'Annual Basic + DA (₹)', type: 'number' }, { key: 'hraReceived', label: 'Annual HRA Received (₹)', type: 'number' }, { key: 'rentPaid', label: 'Annual Rent Paid (₹)', type: 'number' }, { key: 'metro', label: 'City Type', type: 'select', options: ['Metro (50%)', 'Non-Metro (40%)'] }],
                gratuity: [{ key: 'salary', label: 'Last Basic + DA (₹)', type: 'number' }, { key: 'years', label: 'Completed Years', type: 'number' }],
                upi_qr: [{ key: 'vpa', label: 'UPI ID (VPA)', type: 'text' }, { key: 'name', label: 'Payee Name', type: 'text' }, { key: 'amount', label: 'Amount (₹)', type: 'number' }, { key: 'note', label: 'Transaction Note', type: 'text' }],
                pincode: [{ key: 'pin', label: '6-Digit Indian PIN Code', type: 'text' }],
                us_sales_tax: [{ key: 'amount', label: 'Amount ($)', type: 'number' }, { key: 'rate', label: 'Sales Tax Rate (%)', type: 'number' }, { key: 'mode', label: 'Mode', type: 'select', options: ['Exclusive (Add Tax)', 'Inclusive (Extract Tax)'] }],
                us_salary: [{ key: 'amount', label: 'Pay Amount ($)', type: 'number' }, { key: 'basis', label: 'Input Basis', type: 'select', options: ['Annual Salary ($)', 'Hourly Wage ($)'] }, { key: 'hoursPerWeek', label: 'Hours / Week', type: 'number' }],
                us_mortgage: [{ key: 'price', label: 'Home Price ($)', type: 'number' }, { key: 'downPct', label: 'Down Payment (%)', type: 'number' }, { key: 'rate', label: 'Interest Rate (%)', type: 'number' }, { key: 'years', label: 'Term (Years)', type: 'select', options: [15, 20, 30] }, { key: 'taxYear', label: 'Property Tax / Yr ($)', type: 'number' }, { key: 'hoa', label: 'Monthly HOA ($)', type: 'number' }],
                us_401k: [{ key: 'salary', label: 'Annual Salary ($)', type: 'number' }, { key: 'contribPct', label: 'Your Contribution (%)', type: 'number' }, { key: 'matchPct', label: 'Employer Match (%)', type: 'number' }, { key: 'years', label: 'Years to Grow', type: 'number' }, { key: 'returnPct', label: 'Annual Return (%)', type: 'number' }, { key: 'current', label: 'Current Balance ($)', type: 'number' }],
                us_1099: [{ key: 'netProfit', label: 'Annual 1099 Net Profit ($)', type: 'number' }, { key: 'filing', label: 'Filing Status', type: 'select', options: ['Single', 'Married Filing Jointly'] }, { key: 'fedRate', label: 'Est. Effective Federal %', type: 'number' }],
                us_zip: [{ key: 'query', label: 'State Code or Name (e.g. CA, NY)', type: 'text' }],
            };
            return map[this.mode] || [];
        },

        onFile(e) {
            const file = e.target.files[0];
            if (!file) return;
            this.imageFile = file;
            const reader = new FileReader();
            reader.onload = (ev) => {
                if (this.mode === 'img_base64') {
                    this.output = ev.target.result;
                    this.statusText = `${Math.round(file.size / 1024)} KB`;
                } else if (this.mode === 'favicon') {
                    this.previewHtml = `<div class="flex items-center gap-6 justify-center py-4">
                        <div class="text-center"><img src="${ev.target.result}" class="w-4 h-4 mx-auto"><div class="text-[10px] font-mono mt-1">16px</div></div>
                        <div class="text-center"><img src="${ev.target.result}" class="w-8 h-8 mx-auto"><div class="text-[10px] font-mono mt-1">32px</div></div>
                        <div class="text-center"><img src="${ev.target.result}" class="w-16 h-16 mx-auto rounded"><div class="text-[10px] font-mono mt-1">64px</div></div>
                    </div>`;
                } else {
                    const img = new Image();
                    img.onload = () => {
                        const c = document.createElement('canvas');
                        let targetW = img.width;
                        let targetH = img.height;
                        if (this.mode === 'resizer') {
                            targetW = Number(this.params.width) || img.width;
                            targetH = Number(this.params.height) || img.height;
                        } else if (this.mode === 'passport_photo') {
                            const preset = this.params.preset || '';
                            if (preset.includes('US Passport')) { targetW = 600; targetH = 600; }
                            else if (preset.includes('PAN Card')) { targetW = 295; targetH = 413; }
                            else { targetW = 413; targetH = 531; }
                        } else if (this.mode === 'rotate_flip' && (this.params.angle === '90' || this.params.angle === '270')) {
                            targetW = img.height;
                            targetH = img.width;
                        }
                        c.width = targetW;
                        c.height = targetH;
                        const ctx = c.getContext('2d');
                        if (this.mode === 'filter') {
                            const fMap = { grayscale: 'grayscale(100%)', sepia: 'sepia(100%)', invert: 'invert(100%)', contrast: 'contrast(160%)' };
                            ctx.filter = fMap[this.params.effect] || 'none';
                        }
                        if (this.mode === 'rotate_flip') {
                            ctx.save();
                            ctx.translate(c.width / 2, c.height / 2);
                            ctx.rotate((Number(this.params.angle) || 0) * Math.PI / 180);
                            if (this.params.flip === 'Horizontal') ctx.scale(-1, 1);
                            if (this.params.flip === 'Vertical') ctx.scale(1, -1);
                            ctx.drawImage(img, -img.width / 2, -img.height / 2);
                            ctx.restore();
                        } else {
                            ctx.drawImage(img, 0, 0, c.width, c.height);
                        }
                        if (this.mode === 'watermark' && this.params.text) {
                            const fs = Number(this.params.size) || 28;
                            ctx.save();
                            ctx.globalAlpha = Math.min(1, Math.max(0.05, Number(this.params.opacity) || 0.45));
                            ctx.font = `bold ${fs}px sans-serif`;
                            ctx.fillStyle = /^#[\da-f]{6}$/i.test(this.params.color || '') ? this.params.color : '#FFFFFF';
                            ctx.strokeStyle = 'rgba(0,0,0,0.45)';
                            ctx.lineWidth = 2;
                            const pos = this.params.position || 'Bottom Right';
                            let x = c.width - 24, y = c.height - 24;
                            ctx.textAlign = 'right';
                            if (pos === 'Center') { x = c.width / 2; y = c.height / 2; ctx.textAlign = 'center'; }
                            else if (pos === 'Bottom Left') { x = 24; y = c.height - 24; ctx.textAlign = 'left'; }
                            else if (pos === 'Top Right') { x = c.width - 24; y = fs + 20; ctx.textAlign = 'right'; }
                            ctx.strokeText(this.params.text, x, y);
                            ctx.fillText(this.params.text, x, y);
                            ctx.restore();
                        }
                        const outMime = this.mode === 'webp_convert' ? 'image/webp' : (this.mode === 'exif_strip' ? (this.params.format || 'image/jpeg') : 'image/png');
                        const q = Math.min(1, Math.max(0.1, (Number(this.params.quality) || 85) / 100));
                        const ext = outMime === 'image/webp' ? 'webp' : (outMime === 'image/jpeg' ? 'jpg' : 'png');
                        this.downloadUrl = c.toDataURL(outMime, q);
                        this.downloadName = `${this.slug}.${ext}`;
                        this.statusText = `${c.width}×${c.height}px • ${ext.toUpperCase()} ready`;
                    };
                    img.src = ev.target.result;
                }
            };
            reader.onerror = () => { this.error = 'The image could not be read. Try another image file.'; };
            reader.readAsDataURL(file);
        },

        async run(recordLog = false) {
            this.error = '';
            this.previewHtml = '';
            const m = this.mode;
            const p = this.params;
            const parseColor = (value) => {
                let hex = String(value || '').trim().replace(/^#/, '');
                if (/^[\da-f]{3}$/i.test(hex)) hex = [...hex].map((part) => part + part).join('');
                if (!/^[\da-f]{6}$/i.test(hex)) throw new Error('Choose a valid six-digit HEX color.');
                hex = hex.toUpperCase();
                return { hex: `#${hex}`, rgb: [0, 2, 4].map((i) => parseInt(hex.slice(i, i + 2), 16)) };
            };
            const rgbToHsl = ([r8, g8, b8]) => {
                const [r, g, b] = [r8, g8, b8].map((v) => v / 255);
                const max = Math.max(r, g, b), min = Math.min(r, g, b), delta = max - min;
                let h = 0, s = 0;
                const l = (max + min) / 2;
                if (delta) {
                    s = delta / (1 - Math.abs(2 * l - 1));
                    if (max === r) h = ((g - b) / delta) % 6;
                    else if (max === g) h = (b - r) / delta + 2;
                    else h = (r - g) / delta + 4;
                    h *= 60;
                    if (h < 0) h += 360;
                }
                return [Math.round(h), Math.round(s * 100), Math.round(l * 100)];
            };
            const hslToRgb = (h, s, l) => {
                h = ((h % 360) + 360) % 360;
                s /= 100; l /= 100;
                const c = (1 - Math.abs(2 * l - 1)) * s;
                const x = c * (1 - Math.abs((h / 60) % 2 - 1));
                const m0 = l - c / 2;
                const sector = h < 60 ? [c, x, 0] : h < 120 ? [x, c, 0] : h < 180 ? [0, c, x] : h < 240 ? [0, x, c] : h < 300 ? [x, 0, c] : [c, 0, x];
                return sector.map((v) => Math.round((v + m0) * 255));
            };
            const formatColor = (rgb) => {
                const hex = `#${rgb.map((v) => Math.max(0, Math.min(255, v)).toString(16).padStart(2, '0')).join('').toUpperCase()}`;
                const hsl = rgbToHsl(rgb);
                return { hex, rgb, hsl, rgbText: `rgb(${rgb.join(', ')})`, hslText: `hsl(${hsl[0]} ${hsl[1]}% ${hsl[2]}%)` };
            };

            try {
                if (this.imageFile && ['resizer', 'filter', 'img_base64', 'favicon', 'webp_convert', 'exif_strip', 'watermark', 'rotate_flip', 'passport_photo'].includes(m)) {
                    this.onFile({ target: { files: [this.imageFile] } });
                } else if (m === 'serp') {
                    this.previewHtml = `<div class="max-w-xl"><div class="text-xs text-coco-500 font-mono">${this.esc(p.url)}</div><div class="text-lg font-semibold text-[#1a0dab]">${this.esc(p.title)}</div><div class="text-xs text-coco-700 mt-1">${this.esc(p.desc)}</div></div>`;
                    this.output = `Title (${(p.title || '').length}/60): ${p.title}\nDescription (${(p.desc || '').length}/160): ${p.desc}`;
                } else if (m === 'utm') {
                    const u = new URL(p.url || 'https://toolswallet.local');
                    if (p.source) u.searchParams.set('utm_source', p.source);
                    if (p.medium) u.searchParams.set('utm_medium', p.medium);
                    if (p.campaign) u.searchParams.set('utm_campaign', p.campaign);
                    this.output = u.toString();
                } else if (m === 'canonical') {
                    this.output = `<link rel="canonical" href="${this.esc(p.url)}" />`;
                } else if (m === 'hreflang') {
                    this.output = (p.langs || 'en').split(',').map(l => l.trim()).filter(Boolean)
                        .map(l => `<link rel="alternate" hreflang="${l}" href="${p.url}/${l}" />`).join('\n');
                } else if (m === 'twitter') {
                    this.output = `<meta name="twitter:card" content="${p.card}">\n<meta name="twitter:title" content="${this.esc(p.title)}">\n<meta name="twitter:description" content="${this.esc(p.desc)}">`;
                } else if (m === 'schema') {
                    this.output = `<script type="application/ld+json">\n${JSON.stringify({ '@context': 'https://schema.org', '@type': p.type, name: p.title, url: p.url }, null, 2)}\n<\/script>`;
                } else if (m === 'adsense') {
                    const clicks = (Number(p.views) || 0) * ((Number(p.ctr) || 0) / 100);
                    const mo = clicks * (Number(p.cpc) || 0);
                    this.output = `Estimated Monthly Clicks: ${Math.round(clicks)}\nMonthly Revenue: $${mo.toFixed(2)}\nAnnual Revenue: $${(mo * 12).toFixed(2)}`;
                } else if (m === 'roas') {
                    const roas = p.spend > 0 ? (p.revenue / p.spend).toFixed(2) : '0.00';
                    const cpc = p.clicks > 0 ? (p.spend / p.clicks).toFixed(2) : '0.00';
                    this.output = `ROAS: ${roas}x\nCPC: ${cpc}\nNet Return: ${p.revenue - p.spend}`;
                } else if (m === 'url_parser') {
                    const u = new URL(this.input.trim());
                    this.output = JSON.stringify({ protocol: u.protocol, host: u.host, pathname: u.pathname, search: Object.fromEntries(u.searchParams), hash: u.hash }, null, 2);
                } else if (m === 'keyword_density') {
                    const words = (this.input.toLowerCase().match(/\b[a-z0-9]{2,}\b/g) || []);
                    const counts = {};
                    words.forEach(w => counts[w] = (counts[w] || 0) + 1);
                    const sorted = Object.entries(counts).sort((a, b) => b[1] - a[1]).slice(0, 15);
                    this.output = sorted.map(([w, c]) => `${w.padEnd(20)} ${c} (${((c / Math.max(1, words.length)) * 100).toFixed(1)}%)`).join('\n');
                } else if (m === 'svg_clean') {
                    this.previewHtml = this.input;
                    this.output = this.input.replace(/<!--[\s\S]*?-->/g, '').replace(/>\s+</g, '><').trim();
                } else if (m === 'base64_img') {
                    this.downloadUrl = this.input.trim();
                    this.output = 'Decoded Data URI ready for preview.';
                } else if (m === 'csv_json') {
                    const lines = this.input.trim().split(/\r?\n/);
                    const hdr = lines[0].split(',').map(s => s.trim());
                    this.output = JSON.stringify(lines.slice(1).map(l => Object.fromEntries(hdr.map((h, i) => [h, (l.split(',')[i] || '').trim()]))), null, 2);
                } else if (m === 'json_csv') {
                    const arr = JSON.parse(this.input);
                    const keys = Object.keys(arr[0] || {});
                    this.output = [keys.join(','), ...arr.map(o => keys.map(k => `"${String(o[k] ?? '').replace(/"/g, '""')}"`).join(','))].join('\n');
                } else if (m === 'csv_md') {
                    const lines = this.input.trim().split(/\r?\n/).map(l => l.split(',').map(c => c.trim()));
                    if (lines.length) {
                        const sep = '| ' + lines[0].map(() => '---').join(' | ') + ' |';
                        this.output = ['| ' + lines[0].join(' | ') + ' |', sep, ...lines.slice(1).map(r => '| ' + r.join(' | ') + ' |')].join('\n');
                    }
                } else if (m === 'csv_sql') {
                    const lines = this.input.trim().split(/\r?\n/);
                    const cols = lines[0].split(',').map(c => c.trim());
                    this.output = lines.slice(1).map(l => {
                        const vals = l.split(',').map(v => `'${v.trim().replace(/'/g, "''")}'`).join(', ');
                        return `INSERT INTO ${p.table || 'records'} (${cols.join(', ')}) VALUES (${vals});`;
                    }).join('\n');
                } else if (m === 'tsv_csv') {
                    this.output = this.input.trim().split(/\r?\n/).map(l => l.split('\t').map(c => `"${c.replace(/"/g, '""')}"`).join(',')).join('\n');
                } else if (m === 'xml_format') {
                    this.output = this.input.replace(/>\s*</g, '>\n<').trim();
                } else if (m === 'json_yaml') {
                    const obj = JSON.parse(this.input);
                    this.output = Object.entries(obj).map(([k, v]) => `${k}: ${JSON.stringify(v)}`).join('\n');
                } else if (m === 'yaml_json') {
                    const obj = {};
                    this.input.split(/\r?\n/).forEach(l => { const [k, ...v] = l.split(':'); if (k && v.length) obj[k.trim()] = v.join(':').trim(); });
                    this.output = JSON.stringify(obj, null, 2);
                } else if (m === 'env_json') {
                    const obj = {};
                    this.input.split(/\r?\n/).forEach(l => { if (!l.startsWith('#') && l.includes('=')) { const [k, ...v] = l.split('='); obj[k.trim()] = v.join('=').trim(); } });
                    this.output = JSON.stringify(obj, null, 2);
                } else if (m === 'json_minify') {
                    this.output = JSON.stringify(JSON.parse(this.input));
                } else if (m === 'url_codec') {
                    this.output = `Encoded:\n${encodeURIComponent(this.input)}\n\nDecoded:\n${decodeURIComponent(this.input)}`;
                } else if (m === 'html_entities') {
                    this.output = this.esc(this.input);
                } else if (m === 'jwt') {
                    const parts = this.input.trim().split('.');
                    const dec = (s) => JSON.parse(atob(s.replace(/-/g, '+').replace(/_/g, '/')));
                    this.output = JSON.stringify({ header: dec(parts[0]), payload: dec(parts[1]) }, null, 2);
                } else if (m === 'regex') {
                    const re = new RegExp(p.pattern, p.flags || 'g');
                    const matches = [...this.input.matchAll(re)].map(x => x[0]);
                    this.output = `Matches (${matches.length}):\n` + matches.join('\n');
                } else if (m === 'cron') {
                    const [min, hr, dom, mon, dow] = (p.expr || '* * * * *').trim().split(/\s+/);
                    this.output = `Minute: ${min}\nHour: ${hr}\nDay of Month: ${dom}\nMonth: ${mon}\nDay of Week: ${dow}`;
                } else if (m === 'uuid') {
                    this.output = Array.from({ length: Math.min(100, Number(p.count) || 5) }, () => crypto.randomUUID()).join('\n');
                } else if (m === 'epoch') {
                    const d = new Date((Number(p.ts) || 0) * 1000);
                    this.output = `UTC:   ${d.toUTCString()}\nISO:   ${d.toISOString()}\nLocal: ${d.toLocaleString()}`;
                } else if (m === 'sql_format') {
                    this.output = this.input.replace(/\b(SELECT|FROM|WHERE|JOIN|LEFT JOIN|ORDER BY|GROUP BY|LIMIT)\b/gi, '\n$1').trim();
                } else if (m === 'sql_create') {
                    const table = (p.table || '').trim();
                    const identifier = /^[A-Za-z_][A-Za-z0-9_]*$/;
                    const type = '(?:BIGINT|INTEGER|INT|SMALLINT|VARCHAR\\(\\d+\\)|CHAR\\(\\d+\\)|TEXT|BOOLEAN|DATE|TIMESTAMP|DECIMAL\\(\\d+,\\s*\\d+\\)|NUMERIC\\(\\d+,\\s*\\d+\\)|JSON|UUID)';
                    const constraint = "(?:NOT NULL|NULL|UNIQUE|PRIMARY KEY|DEFAULT (?:'[^'\\n]*'|-?\\d+(?:\\.\\d+)?|TRUE|FALSE|NULL))";
                    const columnPattern = new RegExp('^([A-Za-z_][A-Za-z0-9_]*)\\s+' + type + '(?:\\s+' + constraint + ')*$', 'i');
                    const columns = (p.columns || '').split(/\r?\n/).map(line => line.trim().replace(/,$/, '')).filter(Boolean);
                    if (!identifier.test(table)) throw new Error('Use a simple table name with letters, numbers, and underscores.');
                    if (!columns.length) throw new Error('Add at least one column definition.');
                    if (columns.length > 40) throw new Error('Use no more than 40 columns per table.');
                    const seenColumns = new Set();
                    const quote = p.dialect === 'mysql' ? '`' : '"';
                    const safeColumns = columns.map(line => {
                        const match = line.match(columnPattern);
                        if (!match) throw new Error('Use a supported type and simple constraints for each column.');
                        const name = match[1];
                        if (seenColumns.has(name.toLowerCase())) throw new Error('Column names must be unique.');
                        seenColumns.add(name.toLowerCase());
                        return quote + name + quote + line.slice(name.length);
                    });
                    this.output = `CREATE TABLE ${quote}${table}${quote} (\n  ${safeColumns.join(',\n  ')}\n);`;
                } else if (m === 'css_minify') {
                    this.output = this.input.replace(/\/\*[\s\S]*?\*\//g, '').replace(/\s+/g, ' ').replace(/\s*([{}:;,])\s*/g, '$1').trim();
                } else if (m === 'js_minify') {
                    this.output = this.input.replace(/\/\/.*$/gm, '').replace(/\/\*[\s\S]*?\*\//g, '').replace(/\s+/g, ' ').trim();
                } else if (m === 'html_minify') {
                    this.output = this.input.replace(/<!--[\s\S]*?-->/g, '').replace(/>\s+</g, '><').trim();
                } else if (m === 'color' || m === 'color_pick') {
                    const color = formatColor(parseColor(p.hex).rgb);
                    this.previewHtml = `<div class="flex items-center gap-4"><span class="w-16 h-16 shrink-0 rounded-lg border border-black/10" style="background:${color.hex}"></span><div><strong>${color.hex}</strong><p class="text-sm mt-1">${color.rgbText}</p><p class="text-sm">${color.hslText}</p></div></div>`;
                    this.output = `HEX: ${color.hex}\nRGB: ${color.rgbText}\nHSL: ${color.hslText}`;
                } else if (m === 'palette') {
                    const base = formatColor(parseColor(p.hex).rgb);
                    const [hue, saturation, lightness] = base.hsl;
                    const harmony = p.harmony || 'Complementary';
                    const offsets = {
                        Complementary: [0, 180, 30, 210, 330, 150, 15, 195],
                        Analogous: [-40, -25, -10, 0, 10, 25, 40, 55],
                        Triadic: [0, 120, 240, 30, 150, 270, 60, 180],
                        Monochromatic: [0, 0, 0, 0, 0, 0, 0, 0],
                    }[harmony] || [0, 180, 30, 210, 330, 150, 15, 195];
                    const count = Math.max(3, Math.min(8, Number(p.count) || 5));
                    const colors = Array.from({ length: count }, (_, index) => {
                        const light = harmony === 'Monochromatic'
                            ? [24, 34, 44, 54, 64, 74, 84, 94][index]
                            : Math.max(22, Math.min(82, lightness + [0, -14, 14, -7, 7, -21, 21, 28][index]));
                        return formatColor(hslToRgb(hue + offsets[index], Math.max(28, saturation), light));
                    });
                    this.previewHtml = `<div><div class="grid grid-cols-2 sm:grid-cols-5 gap-2">${colors.map((color) => `<div class="overflow-hidden rounded-lg border border-black/10"><div class="h-20" style="background:${color.hex}"></div><div class="bg-white dark:bg-obsidian-soft px-2 py-2 text-xs font-mono">${color.hex}</div></div>`).join('')}</div><p class="mt-3 text-xs text-coco-600 dark:text-coco-300">${harmony} palette from ${base.hex}</p></div>`;
                    this.output = colors.map((color) => color.hex).join('\n');
                } else if (m === 'color_mix') {
                    const first = parseColor(p.first).rgb;
                    const second = parseColor(p.second).rgb;
                    const ratio = Math.max(0, Math.min(100, Number(p.ratio) || 0)) / 100;
                    const mixed = formatColor(first.map((value, index) => Math.round(value * (1 - ratio) + second[index] * ratio)));
                    this.previewHtml = `<div class="flex items-center gap-4"><span class="w-16 h-16 shrink-0 rounded-lg border border-black/10" style="background:${mixed.hex}"></span><div><strong>${mixed.hex}</strong><p class="text-sm mt-1">${mixed.rgbText}</p><p class="text-sm">${mixed.hslText}</p></div></div>`;
                    this.output = `Mix: ${Math.round(ratio * 100)}% second color\nHEX: ${mixed.hex}\nRGB: ${mixed.rgbText}\nHSL: ${mixed.hslText}`;
                } else if (m === 'contrast') {
                    const lum = (value) => {
                        const rgb = parseColor(value).rgb.map((channel) => channel / 255).map(v => v <= 0.04045 ? v / 12.92 : Math.pow((v + 0.055) / 1.055, 2.4));
                        return 0.2126 * rgb[0] + 0.7152 * rgb[1] + 0.0722 * rgb[2];
                    };
                    const fg = parseColor(p.fg || '#3E2C23').hex;
                    const bg = parseColor(p.bg || '#F5E9D8').hex;
                    const l1 = lum(fg), l2 = lum(bg);
                    const ratio = ((Math.max(l1, l2) + 0.05) / (Math.min(l1, l2) + 0.05)).toFixed(2);
                    this.previewHtml = `<div class="p-4 rounded-lg font-semibold" style="color:${fg};background:${bg}">Sample Contrast Text (${ratio}:1)</div>`;
                    this.output = `Contrast Ratio: ${ratio}:1\nWCAG AA Normal: ${ratio >= 4.5 ? 'PASS' : 'FAIL'}\nWCAG AAA Normal: ${ratio >= 7 ? 'PASS' : 'FAIL'}`;
                } else if (m === 'http_status') {
                    const codes = ['200 OK', '201 Created', '301 Moved Permanently', '302 Found', '400 Bad Request', '401 Unauthorized', '403 Forbidden', '404 Not Found', '429 Too Many Requests', '500 Internal Server Error', '502 Bad Gateway', '503 Service Unavailable'];
                    this.output = codes.filter(c => c.toLowerCase().includes((p.query || '').toLowerCase())).join('\n');
                } else if (m === 'chmod') {
                    const sym = (n) => ((n & 4) ? 'r' : '-') + ((n & 2) ? 'w' : '-') + ((n & 1) ? 'x' : '-');
                    this.output = `Octal: ${p.owner}${p.group}${p.public}\nSymbolic: ${sym(p.owner)}${sym(p.group)}${sym(p.public)}`;
                } else if (m === 'cidr') {
                    const [ip, bits] = (p.cidr || '192.168.1.0/24').split('/');
                    const b = Number(bits) || 24;
                    this.output = `Network: ${ip}\nPrefix: /${b}\nTotal Addresses: ${Math.pow(2, 32 - b)}\nUsable Hosts: ${Math.max(0, Math.pow(2, 32 - b) - 2)}`;
                } else if (m === 'ua_parser') {
                    this.output = `User-Agent: ${this.input}\nPlatform: ${navigator.platform || 'Unknown'}\nLanguage: ${navigator.language}`;
                } else if (m === 'qs_json') {
                    const sp = new URLSearchParams(this.input.replace(/^\?/, ''));
                    this.output = JSON.stringify(Object.fromEntries(sp), null, 2);
                } else if (m === 'px_rem') {
                    const base = Number(p.base) || 16;
                    this.output = `${p.px}px = ${(p.px / base).toFixed(4)}rem = ${(p.px / base).toFixed(4)}em`;
                } else if (m === 'passphrase') {
                    const words = ['coco', 'obsidian', 'alabaster', 'latte', 'espresso', 'studio', 'ledger', 'cipher', 'summit', 'velvet', 'amber', 'cedar'];
                    const arr = new Uint32Array(Number(p.words) || 4);
                    crypto.getRandomValues(arr);
                    this.output = Array.from(arr, n => words[n % words.length]).join(p.sep || '-');
                } else if (m === 'api_token') {
                    const arr = new Uint8Array(Math.min(64, Number(p.bytes) || 24));
                    crypto.getRandomValues(arr);
                    this.output = (p.prefix || '') + Array.from(arr, b => b.toString(16).padStart(2, '0')).join('');
                } else if (m === 'pw_strength') {
                    const s = this.input;
                    let score = (s.length >= 12 ? 2 : 0) + (/[A-Z]/.test(s) ? 1 : 0) + (/[a-z]/.test(s) ? 1 : 0) + (/[0-9]/.test(s) ? 1 : 0) + (/[^A-Za-z0-9]/.test(s) ? 2 : 0);
                    this.output = `Length: ${s.length}\nScore: ${score}/7 (${score >= 6 ? 'Strong' : (score >= 4 ? 'Moderate' : 'Weak')})`;
                } else if (m === 'web_hash') {
                    const buf = await crypto.subtle.digest('SHA-256', new TextEncoder().encode(this.input));
                    const hex = Array.from(new Uint8Array(buf), b => b.toString(16).padStart(2, '0')).join('');
                    this.output = `SHA-256:\n${hex}`;
                } else if (m === 'hmac') {
                    const key = await crypto.subtle.importKey('raw', new TextEncoder().encode(p.secret || 'secret'), { name: 'HMAC', hash: 'SHA-256' }, false, ['sign']);
                    const sig = await crypto.subtle.sign('HMAC', key, new TextEncoder().encode(this.input));
                    this.output = Array.from(new Uint8Array(sig), b => b.toString(16).padStart(2, '0')).join('');
                } else if (m === 'sri') {
                    const buf = await crypto.subtle.digest('SHA-384', new TextEncoder().encode(this.input));
                    const b64 = btoa(String.fromCharCode(...new Uint8Array(buf)));
                    this.output = `integrity="sha384-${b64}"`;
                } else if (m === 'caesar') {
                    const sh = ((Number(p.shift) || 13) % 26 + 26) % 26;
                    this.output = this.input.replace(/[a-zA-Z]/g, c => {
                        const base = c <= 'Z' ? 65 : 97;
                        return String.fromCharCode(((c.charCodeAt(0) - base + sh) % 26) + base);
                    });
                } else if (m === 'checksum') {
                    const match = this.input.trim().toLowerCase() === this.input2.trim().toLowerCase();
                    this.output = match ? 'MATCH: Both checksums are identical.' : 'MISMATCH: Checksums differ.';
                } else if (m === 'pin_gen') {
                    const len = Number(p.digits) || 6;
                    this.output = Array.from({ length: Number(p.count) || 10 }, () => {
                        const arr = new Uint32Array(len); crypto.getRandomValues(arr);
                        return Array.from(arr, n => n % 10).join('');
                    }).join('\n');
                } else if (m === 'speech_time' || m === 'sentence_length') {
                    const countWords = text => (text.match(/[\p{L}\p{N}][\p{L}\p{M}\p{N}'’-]*/gu) || []).length;
                    const count = countWords(this.input);
                    if (!count) {
                        this.output = 'Enter a passage to analyze.';
                    } else if (m === 'speech_time') {
                        const pace = Number(p.pace);
                        if (!Number.isFinite(pace) || pace < 1) throw new Error('Enter a speaking pace of at least one word per minute.');
                        const seconds = Math.ceil(count * 60 / pace);
                        this.output = count + ' words · Estimated speaking time: ' + Math.floor(seconds / 60) + ' min ' + seconds % 60 + ' sec';
                    } else {
                        const sentences = typeof Intl.Segmenter === 'function'
                            ? Array.from(new Intl.Segmenter(undefined, { granularity: 'sentence' }).segment(this.input), part => part.segment)
                            : this.input.split(/[.!?।]+/u);
                        this.output = sentences.filter(countWords).map(sentence => countWords(sentence) + ' words — ' + sentence.trim()).join('\n');
                    }
                } else if (m === 'sort_lines') {
                    this.output = this.input.split(/\r?\n/).sort((a, b) => a.localeCompare(b)).join('\n');
                } else if (m === 'dedupe') {
                    this.output = [...new Set(this.input.split(/\r?\n/))].join('\n');
                } else if (m === 'find_replace') {
                    this.output = this.input.split(p.find || '').join(p.replace || '');
                } else if (m === 'diff') {
                    const a = this.input.split(/\r?\n/), b = this.input2.split(/\r?\n/);
                    const max = Math.max(a.length, b.length);
                    const lines = [];
                    for (let i = 0; i < max; i++) {
                        if (a[i] === b[i]) lines.push(`  ${a[i] ?? ''}`);
                        else { if (a[i] !== undefined) lines.push(`- ${a[i]}`); if (b[i] !== undefined) lines.push(`+ ${b[i]}`); }
                    }
                    this.output = lines.join('\n');
                } else if (m === 'slug') {
                    this.output = this.input.toLowerCase().trim().replace(/[^a-z0-9]+/g, '-').replace(/^-|-$/g, '');
                } else if (m === 'reverse') {
                    this.output = [...this.input].reverse().join('');
                } else if (m === 'unwrap') {
                    this.output = this.input.replace(/\r?\n+/g, ' ').replace(/\s+/g, ' ').trim();
                } else if (m === 'extract_emails') {
                    this.output = [...new Set(this.input.match(/[A-Za-z0-9._%+-]+@[A-Za-z0-9.-]+\.[A-Za-z]{2,}/g) || [])].join('\n');
                } else if (m === 'extract_urls') {
                    this.output = [...new Set(this.input.match(/https?:\/\/[^\s"'<>]+/g) || [])].join('\n');
                } else if (m === 'char_freq') {
                    const freq = {};
                    [...this.input].forEach(c => freq[c] = (freq[c] || 0) + 1);
                    this.output = Object.entries(freq).sort((a, b) => b[1] - a[1]).map(([k, v]) => `${JSON.stringify(k)}: ${v}`).join('\n');
                } else if (m === 'markdown') {
                    const html = this.esc(this.input).replace(/^# (.*)$/gm, '<h2 class="font-serif text-2xl font-bold mb-2">$1</h2>').replace(/\*\*(.*?)\*\*/g, '<strong>$1</strong>').replace(/^- (.*)$/gm, '<li>• $1</li>').replace(/\n/g, '<br>');
                    this.previewHtml = html;
                    this.output = html;
                } else if (m === 'strip_html') {
                    const d = new DOMParser().parseFromString(this.input, 'text/html');
                    this.output = d.body.textContent || '';
                } else if (m === 'binary') {
                    this.output = [...this.input].map(c => c.charCodeAt(0).toString(2).padStart(8, '0')).join(' ');
                } else if (m === 'morse') {
                    const mc = { A: '.-', B: '-...', C: '-.-.', D: '-..', E: '.', F: '..-.', G: '--.', H: '....', I: '..', J: '.---', K: '-.-', L: '.-..', M: '--', N: '-.', O: '---', P: '.--.', Q: '--.-', R: '.-.', S: '...', T: '-', U: '..-', V: '...-', W: '.--', X: '-..-', Y: '-.--', Z: '--..', '0': '-----', '1': '.----', '2': '..---', '3': '...--', '4': '....-', '5': '.....', '6': '-....', '7': '--...', '8': '---..', '9': '----.' };
                    this.output = this.input.toUpperCase().split('').map(c => c === ' ' ? '/' : (mc[c] || '')).join(' ');
                } else if (m === 'prefix_suffix') {
                    this.output = this.input.split(/\r?\n/).map(l => `${p.prefix || ''}${l}${p.suffix || ''}`).join('\n');
                } else if (m === 'discount') {
                    const p1 = p.price * (1 - (p.d1 || 0) / 100);
                    const p2 = p1 * (1 - (p.d2 || 0) / 100);
                    this.output = `Final Price: ${p2.toFixed(2)}\nTotal Saved: ${(p.price - p2).toFixed(2)}`;
                } else if (m === 'margin') {
                    const profit = p.price - p.cost;
                    this.output = `Profit: ${profit.toFixed(2)}\nGross Margin: ${((profit / Math.max(1, p.price)) * 100).toFixed(2)}%\nMarkup: ${((profit / Math.max(1, p.cost)) * 100).toFixed(2)}%`;
                } else if (m === 'compound' || m === 'fd') {
                    const n = m === 'fd' ? 4 : 12;
                    const amt = p.principal * Math.pow(1 + (p.rate / 100) / n, n * p.years);
                    this.output = `Maturity Value: ${amt.toFixed(2)}\nInterest Earned: ${(amt - p.principal).toFixed(2)}`;
                } else if (m === 'tip') {
                    const tot = p.bill * (1 + p.tip / 100);
                    this.output = `Total with Tip: ${tot.toFixed(2)}\nPer Person (${p.people}): ${(tot / Math.max(1, p.people)).toFixed(2)}`;
                } else if (m === 'date_diff') {
                    const days = Math.round(Math.abs(new Date(p.d2) - new Date(p.d1)) / 86400000);
                    this.output = `Difference: ${days} days (${(days / 7).toFixed(1)} weeks)`;
                } else if (m === 'aspect') {
                    const newH = Math.round((p.newW * p.h) / Math.max(1, p.w));
                    this.output = `Target Dimensions: ${p.newW} x ${newH} px`;
                } else if (m === 'math_eval') {
                    const safe = String(p.expr || '0').replace(/[^0-9+\-*/().%\sMathsqrtpow]/g, '');
                    const val = Function('"use strict";return (' + safe + ')')();
                    this.output = `Result: ${val}`;
                } else if (m === 'pomodoro' || m === 'countdown' || m === 'stopwatch') {
                    if (!this.timerRunning) this.resetTimer();
                    this.statusText = m === 'pomodoro' ? 'Focus timer ready' : (m === 'countdown' ? 'Countdown ready' : 'Stopwatch ready');
                } else if (m === 'random') {
                    const lines = this.input.split(/\r?\n/).filter(Boolean);
                    const pick = lines.length ? lines[Math.floor(Math.random() * lines.length)] : '';
                    const num = Math.floor(Math.random() * ((p.max || 100) - (p.min || 1) + 1)) + Number(p.min || 1);
                    this.output = `Random Number (${p.min}-${p.max}): ${num}` + (pick ? `\nRandom List Pick: ${pick}` : '');
                } else if (m === 'scratchpad') {
                    localStorage.setItem('tw_scratchpad', this.input);
                    this.output = `Saved locally (${this.input.length} chars) at ${new Date().toLocaleTimeString()}`;
                } else if (m === 'invoice') {
                    const taxAmt = (Number(p.amount) || 0) * ((Number(p.tax) || 0) / 100);
                    const total = (Number(p.amount) || 0) + taxAmt;
                    this.output = `INVOICE\nFrom: ${p.seller}\nTo: ${p.client}\nItem: ${p.item}\nSubtotal: ${p.amount}\nTax (${p.tax}%): ${taxAmt.toFixed(2)}\nTotal: ${total.toFixed(2)}`;
                } else if (m === 'world_clock') {
                    const now = new Date();
                    const zones = ['Asia/Kolkata', 'UTC', 'America/New_York', 'America/Los_Angeles', 'Europe/London', 'Asia/Tokyo'];
                    this.output = zones.map(z => `${z.padEnd(22)} ${now.toLocaleString('en-US', { timeZone: z })}`).join('\n');
                } else if (m === 'land_area') {
                    const sqFt = { 'Sq Feet': 1, 'Sq Meter': 10.76391, 'Gaj / Sq Yard': 9, 'Guntha': 1089, 'Cent': 435.6, 'Bigha (Pucca)': 27225, 'Acre': 43560, 'Hectare': 107639.1 };
                    const base = (Number(p.value) || 0) * (sqFt[p.from] || 1);
                    const out = base / (sqFt[p.to] || 1);
                    this.output = `${p.value} ${p.from} = ${out.toFixed(4)} ${p.to}\n\nQuick Equivalents:\n- Sq Feet: ${base.toFixed(2)}\n- Acres: ${(base / 43560).toFixed(4)}\n- Gaj / Sq Yard: ${(base / 9).toFixed(2)}`;
                } else if (m === 'num_words') {
                    const n = Math.floor(Math.abs(Number(p.num) || 0));
                    const ones = ['', 'One', 'Two', 'Three', 'Four', 'Five', 'Six', 'Seven', 'Eight', 'Nine', 'Ten', 'Eleven', 'Twelve', 'Thirteen', 'Fourteen', 'Fifteen', 'Sixteen', 'Seventeen', 'Eighteen', 'Nineteen'];
                    const tens = ['', '', 'Twenty', 'Thirty', 'Forty', 'Fifty', 'Sixty', 'Seventy', 'Eighty', 'Ninety'];
                    const two = (x) => x < 20 ? ones[x] : (tens[Math.floor(x / 10)] + (x % 10 ? ' ' + ones[x % 10] : ''));
                    const three = (x) => x >= 100 ? (ones[Math.floor(x / 100)] + ' Hundred' + (x % 100 ? ' ' + two(x % 100) : '')) : two(x);
                    const inWords = (x) => {
                        if (x === 0) return 'Zero';
                        const parts = [];
                        if (Math.floor(x / 10000000)) { parts.push(two(Math.floor(x / 10000000) % 100) + ' Crore'); }
                        if (Math.floor(x / 100000) % 100) { parts.push(two(Math.floor(x / 100000) % 100) + ' Lakh'); }
                        if (Math.floor(x / 1000) % 100) { parts.push(two(Math.floor(x / 1000) % 100) + ' Thousand'); }
                        if (x % 1000) { parts.push(three(x % 1000)); }
                        return parts.join(' ').trim();
                    };
                    this.output = `Indian System:\nRupees ${inWords(n)} Only\n\nFormatted: ₹${n.toLocaleString('en-IN')}`;
                } else if (m === 'ppf') {
                    const dep = Number(p.yearly) || 0, r = (Number(p.rate) || 7.1) / 100, yrs = Number(p.years) || 15;
                    let bal = 0;
                    for (let y = 1; y <= yrs; y++) { bal = (bal + dep) * (1 + r); }
                    const inv = dep * yrs;
                    this.output = `Total Deposited: ₹${Math.round(inv).toLocaleString('en-IN')}\nTotal Interest (Tax-Free): ₹${Math.round(bal - inv).toLocaleString('en-IN')}\nMaturity Value: ₹${Math.round(bal).toLocaleString('en-IN')}`;
                } else if (m === 'nsc') {
                    const pri = Number(p.principal) || 0, r = (Number(p.rate) || 7.7) / 100;
                    const mat = pri * Math.pow(1 + r, 5);
                    this.output = `Invested: ₹${Math.round(pri).toLocaleString('en-IN')}\n5-Year Maturity: ₹${Math.round(mat).toLocaleString('en-IN')}\nInterest Earned: ₹${Math.round(mat - pri).toLocaleString('en-IN')}`;
                } else if (m === 'potd') {
                    const pri = Number(p.principal) || 0, r = (Number(p.rate) || 7.5) / 100, yrs = Number(p.years) || 5;
                    const annualInt = pri * (Math.pow(1 + r / 4, 4) - 1);
                    this.output = `Deposit: ₹${Math.round(pri).toLocaleString('en-IN')}\nAnnual Interest Payout: ₹${Math.round(annualInt).toLocaleString('en-IN')}\nTotal Interest (${yrs} yrs): ₹${Math.round(annualInt * yrs).toLocaleString('en-IN')}`;
                } else if (m === 'kvp') {
                    const pri = Number(p.principal) || 0, r = (Number(p.rate) || 7.5) / 100;
                    const months = Math.ceil((Math.log(2) / Math.log(1 + r)) * 12);
                    this.output = `Invested: ₹${Math.round(pri).toLocaleString('en-IN')}\nDoubles To: ₹${Math.round(pri * 2).toLocaleString('en-IN')}\nEstimated Doubling Time: ${Math.floor(months / 12)} yrs ${months % 12} months`;
                } else if (m === 'calorie') {
                    const bmr = (10 * (Number(p.weight) || 70)) + (6.25 * (Number(p.height) || 175)) - (5 * (Number(p.age) || 27)) + (p.gender === 'Male' ? 5 : -161);
                    const tdee = Math.round(bmr * (Number(p.activity) || 1.55));
                    this.output = `BMR (Resting): ${Math.round(bmr)} kcal/day\nMaintenance (TDEE): ${tdee} kcal/day\nMild Fat Loss: ${tdee - 350} kcal/day\nLean Gain: ${tdee + 300} kcal/day`;
                } else if (m === 'body_fat') {
                    const h = Number(p.height) || 175, w = Number(p.waist) || 84, n = Number(p.neck) || 38, hip = Number(p.hip) || 95;
                    const bf = p.gender === 'Male'
                        ? 495 / (1.0324 - 0.19077 * Math.log10(Math.max(1, w - n)) + 0.15456 * Math.log10(h)) - 450
                        : 495 / (1.29579 - 0.35004 * Math.log10(Math.max(1, w + hip - n)) + 0.22100 * Math.log10(h)) - 450;
                    this.output = `Estimated Body Fat (US Navy): ${bf.toFixed(1)}%`;
                } else if (m === 'ideal_weight') {
                    const inchesOver5ft = Math.max(0, ((Number(p.height) || 175) / 2.54) - 60);
                    const devine = (p.gender === 'Male' ? 50 : 45.5) + 2.3 * inchesOver5ft;
                    const robinson = (p.gender === 'Male' ? 52 : 49) + (p.gender === 'Male' ? 1.9 : 1.7) * inchesOver5ft;
                    this.output = `Devine Formula: ${devine.toFixed(1)} kg\nRobinson Formula: ${robinson.toFixed(1)} kg`;
                } else if (m === 'water') {
                    const litres = ((Number(p.weight) || 70) * 0.033) + ((Number(p.exerciseMin) || 0) / 30) * 0.35;
                    this.output = `Recommended Daily Water: ${litres.toFixed(2)} Litres (~${Math.round(litres * 4)} glasses of 250ml)`;
                } else if (m === 'due_date') {
                    const lmp = new Date(p.lmp || '2026-06-01');
                    const edd = new Date(lmp.getTime() + 280 * 86400000);
                    this.output = `Estimated Due Date (EDD): ${edd.toDateString()}\nGestation Length: 40 Weeks (280 Days)`;
                } else if (m === 'cgpa') {
                    const c = Number(p.cgpa) || 0;
                    let pct = c * 9.5;
                    if ((p.scale || '').includes('VTU')) pct = (c - 0.75) * 10;
                    else if ((p.scale || '').includes('Mumbai')) pct = 7.1 * c + 11;
                    else if ((p.scale || '').includes('Direct')) pct = c * 10;
                    this.output = `CGPA: ${c}\nFormula: ${p.scale}\nEquivalent Percentage: ${Math.min(100, Math.max(0, pct)).toFixed(2)}%`;
                } else if (m === 'gpa') {
                    const lines = this.input.trim().split(/\r?\n/).filter(Boolean);
                    let pts = 0, creds = 0;
                    lines.forEach(l => { const [, c, g] = l.split(',').map(s => s.trim()); pts += (Number(c) || 0) * (Number(g) || 0); creds += (Number(c) || 0); });
                    this.output = `Total Credits: ${creds}\nWeighted GPA: ${creds ? (pts / creds).toFixed(2) : '0.00'}`;
                } else if (m === 'exam_cd') {
                    const diff = Math.ceil((new Date(p.date) - new Date()) / 86400000);
                    this.output = `Exam: ${p.exam}\nTarget Date: ${p.date}\nTime Remaining: ${Math.max(0, diff)} days (${Math.max(0, Math.floor(diff / 7))} weeks)`;
                } else if (m === 'gst_invoice') {
                    const amt = Number(p.amount) || 0, r = Number(p.gst) || 18, tax = amt * (r / 100);
                    const taxLines = p.type === 'IGST' ? `IGST (${r}%): ₹${tax.toFixed(2)}` : `CGST (${r / 2}%): ₹${(tax / 2).toFixed(2)}\nSGST (${r / 2}%): ₹${(tax / 2).toFixed(2)}`;
                    this.output = `TAX INVOICE\nSeller: ${p.seller} (GSTIN: ${p.gstin})\nBuyer: ${p.client}\nItem: ${p.item}\nTaxable Value: ₹${amt.toFixed(2)}\n${taxLines}\nGrand Total: ₹${(amt + tax).toFixed(2)}`;
                } else if (m === 'quotation') {
                    const amt = Number(p.amount) || 0, tax = amt * ((Number(p.tax) || 0) / 100);
                    this.output = `QUOTATION\nFrom: ${p.seller}\nTo: ${p.client}\nValid For: ${p.valid}\nScope: ${p.item}\nSubtotal: ₹${amt.toFixed(2)}\nTax (${p.tax}%): ₹${tax.toFixed(2)}\nTotal Estimate: ₹${(amt + tax).toFixed(2)}`;
                } else if (m === 'challan') {
                    this.output = `DELIVERY CHALLAN\nConsignor: ${p.from}\nConsignee: ${p.to}\nReason: ${p.reason}\nGoods: ${p.item}\nQuantity: ${p.qty}`;
                } else if (m === 'rent_receipt') {
                    this.output = `HRA RENT RECEIPT\nReceived ₹${Number(p.rent).toLocaleString('en-IN')} from ${p.tenant} towards rent for ${p.month}.\nProperty: ${p.address}\nLandlord: ${p.landlord} (PAN: ${(p.pan || '').toUpperCase()})`;
                } else if (m === 'stats') {
                    const nums = this.input.split(/[\s,]+/).map(Number).filter(n => !isNaN(n)).sort((a, b) => a - b);
                    const n = nums.length || 1;
                    const mean = nums.reduce((s, v) => s + v, 0) / n;
                    const mid = Math.floor(n / 2);
                    const median = n % 2 ? nums[mid] : (nums[mid - 1] + nums[mid]) / 2;
                    const variance = nums.reduce((s, v) => s + Math.pow(v - mean, 2), 0) / n;
                    this.output = `Count: ${nums.length}\nMean: ${mean.toFixed(4)}\nMedian: ${median}\nMin / Max: ${nums[0]} / ${nums[nums.length - 1]}\nStd Deviation: ${Math.sqrt(variance).toFixed(4)}`;
                } else if (m === 'fraction') {
                    const gcd = (x, y) => y === 0 ? x : gcd(y, x % y);
                    let rn = 0, rd = 1;
                    const n1 = Number(p.n1), d1 = Number(p.d1) || 1, n2 = Number(p.n2), d2 = Number(p.d2) || 1;
                    if (p.op === '+') { rn = n1 * d2 + n2 * d1; rd = d1 * d2; }
                    else if (p.op === '-') { rn = n1 * d2 - n2 * d1; rd = d1 * d2; }
                    else if (p.op === '*') { rn = n1 * n2; rd = d1 * d2; }
                    else { rn = n1 * d2; rd = d1 * (n2 || 1); }
                    const g = Math.abs(gcd(rn, rd)) || 1;
                    this.output = `Simplified Fraction: ${rn / g} / ${rd / g}\nDecimal Value: ${(rn / rd).toFixed(6)}`;
                } else if (m === 'quadratic') {
                    const a = Number(p.a) || 1, b = Number(p.b) || 0, c = Number(p.c) || 0;
                    const d = b * b - 4 * a * c;
                    if (d > 0) this.output = `Discriminant (D): ${d}\nNature: Two Distinct Real Roots\nx₁ = ${((-b + Math.sqrt(d)) / (2 * a)).toFixed(4)}\nx₂ = ${((-b - Math.sqrt(d)) / (2 * a)).toFixed(4)}`;
                    else if (d === 0) this.output = `Discriminant (D): 0\nNature: One Repeated Real Root\nx = ${(-b / (2 * a)).toFixed(4)}`;
                    else this.output = `Discriminant (D): ${d}\nNature: Complex Conjugate Roots\nx = ${(-b / (2 * a)).toFixed(3)} ± ${(Math.sqrt(-d) / (2 * a)).toFixed(3)}i`;
                } else if (m === 'pan') {
                    const v = (p.pan || '').trim().toUpperCase();
                    const ok = /^[A-Z]{5}[0-9]{4}[A-Z]$/.test(v);
                    const types = { P: 'Individual', C: 'Company', H: 'HUF', F: 'Firm', A: 'AOP', T: 'Trust' };
                    this.output = ok ? `VALID PAN FORMAT\nHolder Type (${v[3]}): ${types[v[3]] || 'Other'}\nSurname Initial: ${v[4]}` : 'INVALID PAN FORMAT (Expected: 5 letters + 4 digits + 1 letter, e.g. ABCDE1234F)';
                } else if (m === 'gstin') {
                    const v = (p.gstin || '').trim().toUpperCase();
                    const ok = /^[0-9]{2}[A-Z]{5}[0-9]{4}[A-Z][1-9A-Z]Z[0-9A-Z]$/.test(v);
                    const states = { '07': 'Delhi', '27': 'Maharashtra', '29': 'Karnataka', '33': 'Tamil Nadu', '09': 'Uttar Pradesh', '24': 'Gujarat', '19': 'West Bengal', '02': 'Himachal Pradesh', '06': 'Haryana' };
                    this.output = ok ? `VALID GSTIN FORMAT\nState (${v.slice(0, 2)}): ${states[v.slice(0, 2)] || 'India State Code ' + v.slice(0, 2)}\nEmbedded PAN: ${v.slice(2, 12)}` : 'INVALID GSTIN FORMAT (Expected 15 characters)';
                } else if (m === 'aadhaar') {
                    const digits = (p.aadhaar || '').replace(/\s+/g, '');
                    const d = [[0,1,2,3,4,5,6,7,8,9],[1,2,3,4,0,6,7,8,9,5],[2,3,4,0,1,7,8,9,5,6],[3,4,0,1,2,8,9,5,6,7],[4,0,1,2,3,9,5,6,7,8],[5,9,8,7,6,0,4,3,2,1],[6,5,9,8,7,1,0,4,3,2],[7,6,5,9,8,2,1,0,4,3],[8,7,6,5,9,3,2,1,0,4],[9,8,7,6,5,4,3,2,1,0]];
                    const perm = [[0,1,2,3,4,5,6,7,8,9],[1,5,7,6,2,8,3,0,9,4],[5,8,0,3,7,9,6,1,4,2],[8,9,1,6,0,4,3,5,2,7],[9,4,5,3,1,2,6,8,7,0],[4,2,8,6,5,7,3,9,0,1],[2,7,9,3,8,0,6,4,1,5],[7,0,4,6,9,1,3,2,5,8]];
                    let c = 0;
                    const validLen = /^[2-9][0-9]{11}$/.test(digits);
                    if (validLen) { [...digits].reverse().forEach((ch, i) => { c = d[c][perm[i % 8][Number(ch)]]; }); }
                    const ok = validLen && c === 0;
                    this.output = validLen ? `Format: 12 digits\nVerhoeff Checksum: ${ok ? 'PASS' : 'FAIL (Invalid Check Digit)'}\nMasked View: XXXX XXXX ${digits.slice(8)}` : 'INVALID AADHAAR (Must be 12 digits, cannot start with 0 or 1)';
                } else if (m === 'ifsc') {
                    const v = (p.ifsc || '').trim().toUpperCase();
                    const ok = /^[A-Z]{4}0[A-Z0-9]{6}$/.test(v);
                    this.output = ok ? `VALID IFSC FORMAT\nBank Code: ${v.slice(0, 4)}\nBranch Code: ${v.slice(5)}` : 'INVALID IFSC FORMAT (Expected: 4 letters + 0 + 6 alphanumeric, e.g. SBIN0000691)';
                } else if (m === 'og_tags') {
                    this.previewHtml = `<div class="max-w-md border border-coco-200 rounded-xl overflow-hidden bg-white dark:bg-obsidian-soft"><div class="p-3"><div class="text-[11px] font-mono uppercase text-coco-400">${this.esc(p.site || 'Website')}</div><div class="font-semibold text-sm mt-0.5">${this.esc(p.title)}</div><div class="text-xs text-coco-500 mt-1">${this.esc(p.desc)}</div></div></div>`;
                    this.output = `<meta property="og:type" content="${p.type || 'website'}">\n<meta property="og:site_name" content="${this.esc(p.site)}">\n<meta property="og:title" content="${this.esc(p.title)}">\n<meta property="og:description" content="${this.esc(p.desc)}">\n<meta property="og:url" content="${this.esc(p.url)}">\n<meta property="og:image" content="${this.esc(p.image)}">`;
                } else if (m === 'faq_schema') {
                    const pairs = this.input.split('\n').map(l => l.split('|')).filter(x => x.length >= 2);
                    const obj = { '@context': 'https://schema.org', '@type': 'FAQPage', mainEntity: pairs.map(([q, a]) => ({ '@type': 'Question', name: q.trim(), acceptedAnswer: { '@type': 'Answer', text: a.trim() } })) };
                    this.output = `<script type="application/ld+json">\n${JSON.stringify(obj, null, 2)}\n<\/script>`;
                } else if (m === 'local_schema') {
                    const obj = { '@context': 'https://schema.org', '@type': p.type || 'LocalBusiness', name: p.name, url: p.url, telephone: p.phone, address: { '@type': 'PostalAddress', streetAddress: p.street, addressLocality: p.city, addressRegion: p.state, postalCode: p.postal, addressCountry: p.country || 'US' } };
                    this.output = `<script type="application/ld+json">\n${JSON.stringify(obj, null, 2)}\n<\/script>`;
                } else if (m === 'breadcrumb_schema') {
                    const items = this.input.split('\n').map(l => l.split('|')).filter(x => x.length >= 2);
                    const obj = { '@context': 'https://schema.org', '@type': 'BreadcrumbList', itemListElement: items.map(([name, url], i) => ({ '@type': 'ListItem', position: i + 1, name: name.trim(), item: url.trim() })) };
                    this.output = `<script type="application/ld+json">\n${JSON.stringify(obj, null, 2)}\n<\/script>`;
                } else if (m === 'heading_audit') {
                    const matches = [...this.input.matchAll(/<h([1-6])[^>]*>(.*?)<\/h\1>/gi)];
                    let h1Count = 0, skips = 0, prev = 0;
                    const lines = matches.map(mt => {
                        const lvl = Number(mt[1]);
                        if (lvl === 1) h1Count++;
                        if (prev && lvl - prev > 1) skips++;
                        prev = lvl;
                        return `${'  '.repeat(lvl - 1)}H${lvl}: ${mt[2].replace(/<[^>]+>/g, '').trim()}`;
                    });
                    this.output = `Total Headings: ${matches.length}\nH1 Count: ${h1Count} ${h1Count === 1 ? '(Optimal)' : '(Recommend exactly 1 H1)'}\nSkipped Levels: ${skips}\n\n${lines.join('\n') || 'No <h1>-<h6> tags found.'}`;
                } else if (m === 'readability') {
                    const words = (this.input.match(/\b[a-zA-Z0-9']+\b/g) || []);
                    if (!words.length) {
                        this.output = 'Enter an English passage to estimate its reading level.';
                        return;
                    }
                    const sentences = Math.max(1, (this.input.match(/[.!?]+/g) || []).length);
                    const syllables = words.reduce((s, w) => s + Math.max(1, (w.toLowerCase().replace(/(?:[^laeiouy]es|ed|[^laeiouy]e)$/, '').match(/[aeiouy]{1,2}/g) || []).length), 0);
                    const wCount = Math.max(1, words.length);
                    const ease = 206.835 - 1.015 * (wCount / sentences) - 84.6 * (syllables / wCount);
                    const grade = 0.39 * (wCount / sentences) + 11.8 * (syllables / wCount) - 15.59;
                    this.output = `Words: ${words.length} | Sentences: ${sentences} | Syllables: ${syllables}\nFlesch Reading Ease: ${ease.toFixed(1)} (${ease >= 60 ? 'Good for Web SEO' : 'Consider shorter sentences'})\nFlesch-Kincaid Grade Level: ${Math.max(1, grade).toFixed(1)}`;
                } else if (m === 'redirect_301') {
                    const oldP = p.oldPath || '/old-page', newU = p.newUrl || 'https://example.com/new-page';
                    this.output = p.server === 'Nginx'
                        ? `location = ${oldP} {\n    return 301 ${newU};\n}`
                        : `RewriteEngine On\nRedirect 301 ${oldP} ${newU}`;
                } else if (m === 'robots_meta') {
                    const directives = [p.index || 'index', p.follow || 'follow'];
                    if (p.snippet !== undefined && p.snippet !== '') directives.push(`max-snippet:${p.snippet}`);
                    if (p.imagePreview) directives.push(`max-image-preview:${p.imagePreview}`);
                    if (p.archive === 'noarchive') directives.push('noarchive');
                    const joined = directives.join(', ');
                    this.output = `<!-- HTML Head Meta Tag -->\n<meta name="robots" content="${joined}">\n\n# HTTP Response Header (Nginx / Apache)\nX-Robots-Tag: ${joined}`;
                } else if (m === 'slug_optimizer') {
                    const stop = new Set(['a','an','the','and','or','but','for','nor','on','at','to','from','by','in','of','with','is','are','was','were']);
                    const rawWords = String(p.title || '').toLowerCase().replace(/[^a-z0-9\s-]/g, ' ').trim().split(/\s+/).filter(Boolean);
                    const filtered = p.removeStopWords === 'Yes' ? rawWords.filter(w => !stop.has(w)) : rawWords;
                    const slug = (filtered.length ? filtered : rawWords).join('-').replace(/-+/g, '-');
                    this.output = `Optimized Slug: /${slug}\nFull Example URL: https://example.com/${slug}\nCharacter Length: ${slug.length} chars (${slug.length <= 60 ? 'Ideal for SEO' : 'Consider shortening under 60 chars'})`;
                } else if (m === 'link_analyzer') {
                    const html = this.input || '';
                    const matches = [...html.matchAll(/<a\s+([^>]*?)href=["']([^"']+)["']([^>]*)>([\s\S]*?)<\/a>/gi)];
                    let external = 0, internal = 0, nofollow = 0, emptyAnchor = 0;
                    const lines = matches.map((mt, idx) => {
                        const attrs = (mt[1] + ' ' + mt[3]).toLowerCase();
                        const href = mt[2];
                        const text = mt[4].replace(/<[^>]+>/g, '').trim();
                        const isExt = /^https?:\/\//i.test(href);
                        if (isExt) external++; else internal++;
                        if (attrs.includes('nofollow')) nofollow++;
                        if (!text) emptyAnchor++;
                        return `${idx + 1}. [${isExt ? 'EXT' : 'INT'}] ${text || '(empty anchor)'} -> ${href}${attrs.includes('nofollow') ? ' [nofollow]' : ''}`;
                    });
                    this.output = `Total Links: ${matches.length} | Internal: ${internal} | External: ${external} | Nofollow: ${nofollow} | Empty Anchor: ${emptyAnchor}\n\n${lines.join('\n') || 'Paste HTML containing <a> tags to analyze.'}`;
                } else if (m === 'sitemap_check') {
                    const xml = this.input || '';
                    const locs = [...xml.matchAll(/<loc>\s*([^<]+?)\s*<\/loc>/gi)].map(mt => mt[1].trim());
                    const lastmods = (xml.match(/<lastmod>/gi) || []).length;
                    const hasUrlset = /<urlset/i.test(xml) || /<sitemapindex/i.test(xml);
                    this.output = `Valid Root Tag (<urlset> / <sitemapindex>): ${hasUrlset ? 'Yes' : 'No'}\nTotal <loc> URLs Found: ${locs.length}\n<lastmod> Tags Found: ${lastmods}\n\nExtracted URLs:\n${locs.join('\n') || 'Paste XML sitemap content to extract URLs.'}`;
                } else if (m === 'yt_thumb') {
                    const raw = String(p.url || '').trim();
                    const idMatch = raw.match(/(?:v=|youtu\.be\/|shorts\/|embed\/)([A-Za-z0-9_-]{11})/) || raw.match(/^([A-Za-z0-9_-]{11})$/);
                    const id = idMatch ? idMatch[1] : '';
                    if (!id) {
                        this.error = 'Enter a valid YouTube video URL or 11-character video ID.';
                        this.output = '';
                        this.previewHtml = '';
                    } else {
                        const urls = {
                            maxres: `https://i.ytimg.com/vi/${id}/maxresdefault.jpg`,
                            sd: `https://i.ytimg.com/vi/${id}/sddefault.jpg`,
                            hq: `https://i.ytimg.com/vi/${id}/hqdefault.jpg`,
                            mq: `https://i.ytimg.com/vi/${id}/mqdefault.jpg`,
                        };
                        this.previewHtml = `<div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-left">
                            <div class="space-y-2"><div class="font-mono text-xs font-semibold">MaxRes HD (1280x720)</div><img src="${urls.maxres}" alt="MaxRes YouTube Thumbnail" class="w-full rounded-xl border border-coco-200"><a href="${urls.maxres}" target="_blank" rel="noopener" class="inline-block text-xs font-semibold text-[#126f47] underline">Open MaxRes JPG &nearr;</a></div>
                            <div class="space-y-2"><div class="font-mono text-xs font-semibold">HQ Default (480x360)</div><img src="${urls.hq}" alt="HQ YouTube Thumbnail" class="w-full rounded-xl border border-coco-200"><a href="${urls.hq}" target="_blank" rel="noopener" class="inline-block text-xs font-semibold text-[#126f47] underline">Open HQ JPG &nearr;</a></div>
                        </div>`;
                        this.output = `Video ID: ${id}\nMaxRes (1280x720): ${urls.maxres}\nSD (640x480): ${urls.sd}\nHQ (480x360): ${urls.hq}\nMQ (320x180): ${urls.mq}`;
                    }
                } else if (m === 'yt_seo') {
                    const title = String(p.title || '').trim();
                    const kws = String(p.keywords || '').split(',').map(k => k.trim()).filter(Boolean);
                    const channel = String(p.channel || 'Creator').trim();
                    const tags = [...new Set([...kws, ...kws.map(k => `${k} tutorial`), ...kws.map(k => `${k} 2026`), channel.toLowerCase()])];
                    const hashtags = kws.slice(0, 3).map(k => '#' + k.replace(/[^a-zA-Z0-9]/g, '')).join(' ');
                    const titleStatus = title.length >= 30 && title.length <= 70 ? 'Optimal (30-70 chars)' : (title.length > 70 ? 'Too long (may truncate at ~70 chars)' : 'Short (aim for 40-70 chars)');
                    this.output = `Title Length: ${title.length} / 100 chars — ${titleStatus}\n\nRecommended Video Tags (${tags.join(', ').length}/500 chars):\n${tags.join(', ')}\n\nHashtags:\n${hashtags}\n\nSEO Description Template:\n${title}\n\nIn this video from ${channel}, we cover ${kws.slice(0, 4).join(', ')}.\n\n00:00 Introduction\n01:15 Key Setup & Walkthrough\n04:30 Best Practices\n\n${hashtags}`;
                } else if (m === 'yt_chapters') {
                    const lines = String(this.input || '').split(/\r?\n/).map(l => l.trim()).filter(Boolean);
                    const valid = [];
                    let hasZero = false;
                    lines.forEach((line) => {
                        const mt = line.match(/^(\d{1,2}:\d{2}(?::\d{2})?)\s+[-–]?\s*(.+)$/);
                        if (mt) {
                            if (mt[1] === '0:00' || mt[1] === '00:00') hasZero = true;
                            valid.push(`${mt[1]} ${mt[2]}`);
                        }
                    });
                    if (!hasZero && valid.length) valid.unshift('00:00 Intro');
                    const ok = valid.length >= 3;
                    this.output = `Chapters Found: ${valid.length} (${ok ? 'Valid: 3+ chapters starting at 00:00' : 'YouTube requires at least 3 timestamps starting at 00:00'})\n\nCopy into YouTube Description:\n${valid.join('\n')}`;
                } else if (m === 'pdf_estimator') {
                    const words = (this.input.match(/\S+/g) || []).length;
                    const baseWpp = p.pageSize?.includes('Legal') ? 540 : 450;
                    const factor = (12 / Math.max(8, Number(p.fontSize) || 12)) * (1.5 / (Number(p.spacing) || 1.5));
                    const wpp = Math.max(120, Math.round(baseWpp * factor));
                    const pages = Math.max(1, Math.ceil(words / wpp));
                    this.output = `Word Count: ${words}\nPaper Size: ${p.pageSize}\nEstimated Words / Page: ~${wpp}\nEstimated PDF Pages: ${pages}`;
                } else if (m === 'ssy') {
                    const y = Number(p.yearly) || 0, r = (Number(p.rate) || 8.2) / 100;
                    let bal = 0;
                    for (let i = 1; i <= 21; i++) {
                        if (i <= 15) bal += y;
                        bal *= (1 + r);
                    }
                    const dep = y * 15;
                    this.output = `Total 15-Yr Deposit: ₹${Math.round(dep).toLocaleString('en-IN')}\nInterest Earned (Tax-Free): ₹${Math.round(bal - dep).toLocaleString('en-IN')}\n21-Year Maturity Value: ₹${Math.round(bal).toLocaleString('en-IN')}`;
                } else if (m === 'epf') {
                    const basic = Number(p.basic) || 0, emp = basic * ((Number(p.empPct) || 12) / 100), er = basic * ((Number(p.erPct) || 3.67) / 100);
                    const monthly = emp + er, rm = ((Number(p.rate) || 8.25) / 100) / 12, n = (Number(p.years) || 1) * 12;
                    const corpus = monthly * ((Math.pow(1 + rm, n) - 1) / rm) * (1 + rm);
                    const contrib = monthly * n;
                    this.output = `Monthly EPF Contribution: ₹${Math.round(monthly).toLocaleString('en-IN')}\nTotal Principal Contributed: ₹${Math.round(contrib).toLocaleString('en-IN')}\nEstimated EPF Corpus: ₹${Math.round(corpus).toLocaleString('en-IN')}`;
                } else if (m === 'nps') {
                    const mAmt = Number(p.monthly) || 0, n = (Number(p.years) || 1) * 12, rm = ((Number(p.rate) || 10) / 100) / 12;
                    const corpus = mAmt * ((Math.pow(1 + rm, n) - 1) / rm) * (1 + rm);
                    const annPct = Math.max(40, Math.min(100, Number(p.annuityPct) || 40));
                    const annAmt = corpus * (annPct / 100), lump = corpus - annAmt;
                    this.output = `Total Invested: ₹${Math.round(mAmt * n).toLocaleString('en-IN')}\nTotal NPS Corpus: ₹${Math.round(corpus).toLocaleString('en-IN')}\nTax-Free Lump Sum (${100 - annPct}%): ₹${Math.round(lump).toLocaleString('en-IN')}\nAnnuity Purchase (${annPct}%): ₹${Math.round(annAmt).toLocaleString('en-IN')}\nEst. Monthly Pension (@6%): ₹${Math.round((annAmt * 0.06) / 12).toLocaleString('en-IN')}/mo`;
                } else if (m === 'in_tax') {
                    const inc = Number(p.income) || 0, ded = Number(p.deductions) || 0;
                    const newTaxable = Math.max(0, inc - 75000);
                    let newTax = 0;
                    const slabs = [[400000, 0], [400000, 0.05], [400000, 0.10], [400000, 0.15], [400000, 0.20], [400000, 0.25], [Infinity, 0.30]];
                    let rem = newTaxable;
                    for (const [cap, rate] of slabs) { const chunk = Math.min(rem, cap); newTax += chunk * rate; rem -= chunk; if (rem <= 0) break; }
                    if (newTaxable <= 1200000) newTax = 0;
                    const oldTaxable = Math.max(0, inc - 50000 - ded);
                    let oldTax = 0;
                    if (oldTaxable > 250000) oldTax += Math.min(250000, oldTaxable - 250000) * 0.05;
                    if (oldTaxable > 500000) oldTax += Math.min(500000, oldTaxable - 500000) * 0.20;
                    if (oldTaxable > 1000000) oldTax += (oldTaxable - 1000000) * 0.30;
                    if (oldTaxable <= 500000) oldTax = 0;
                    const newTotal = Math.round(newTax * 1.04), oldTotal = Math.round(oldTax * 1.04);
                    this.output = `New Regime (FY 25-26/26-27, ₹75k Std Ded): ₹${newTotal.toLocaleString('en-IN')} (incl. 4% cess)\nOld Regime (with ₹${ded.toLocaleString('en-IN')} deductions): ₹${oldTotal.toLocaleString('en-IN')} (incl. 4% cess)\nRecommendation: ${newTotal <= oldTotal ? 'New Regime saves ₹' + (oldTotal - newTotal).toLocaleString('en-IN') : 'Old Regime saves ₹' + (newTotal - oldTotal).toLocaleString('en-IN')}`;
                } else if (m === 'hra_calc') {
                    const b = Number(p.basic) || 0, hra = Number(p.hraReceived) || 0, rent = Number(p.rentPaid) || 0;
                    const pct = p.metro?.includes('50%') ? 0.50 : 0.40;
                    const exempt = Math.max(0, Math.min(hra, b * pct, Math.max(0, rent - 0.10 * b)));
                    this.output = `Exempt HRA (Sec 10(13A)): ₹${Math.round(exempt).toLocaleString('en-IN')}\nTaxable HRA: ₹${Math.round(Math.max(0, hra - exempt)).toLocaleString('en-IN')}`;
                } else if (m === 'gratuity') {
                    const sal = Number(p.salary) || 0, yrs = Math.round(Number(p.years) || 0);
                    const g = (sal * 15 * yrs) / 26;
                    this.output = yrs >= 5
                        ? `Eligible Gratuity (15/26 formula): ₹${Math.round(g).toLocaleString('en-IN')}`
                        : `Computed Amount: ₹${Math.round(g).toLocaleString('en-IN')} (Note: 5 continuous years of service generally required under Payment of Gratuity Act)`;
                } else if (m === 'upi_qr') {
                    const link = `upi://pay?pa=${encodeURIComponent(p.vpa || '')}&pn=${encodeURIComponent(p.name || '')}&am=${encodeURIComponent(p.amount || '')}&cu=INR&tn=${encodeURIComponent(p.note || '')}`;
                    this.output = link;
                    this.previewHtml = `<div class="text-xs font-mono text-coco-600">UPI Deep Link Ready — Paste into any QR generator or mobile button:<br><span class="text-obsidian dark:text-alabaster break-all">${this.esc(link)}</span></div>`;
                } else if (m === 'pincode') {
                    const pin = (p.pin || '').trim();
                    const zones = { '1': 'Northern (Delhi, Haryana, Punjab, HP, J&K)', '2': 'Northern (Uttar Pradesh, Uttarakhand)', '3': 'Western (Rajasthan, Gujarat, Daman & Diu)', '4': 'Western (Maharashtra, Goa, MP, Chhattisgarh)', '5': 'Southern (Telangana, Andhra Pradesh, Karnataka)', '6': 'Southern (Tamil Nadu, Kerala, Puducherry)', '7': 'Eastern (West Bengal, Odisha, North-East)', '8': 'Eastern (Bihar, Jharkhand)', '9': 'Army Postal Service (APS)' };
                    const ok = /^[1-9][0-9]{5}$/.test(pin);
                    this.output = ok ? `VALID INDIAN PIN CODE: ${pin}\nPostal Zone (${pin[0]}): ${zones[pin[0]]}\nSub-Region Prefix: ${pin.slice(0, 2)}\nSorting District: ${pin.slice(0, 3)}` : 'INVALID PIN CODE (Must be 6 digits, first digit 1-9)';
                } else if (m === 'us_sales_tax') {
                    const amt = Number(p.amount) || 0, r = (Number(p.rate) || 0) / 100;
                    if (p.mode?.includes('Inclusive')) {
                        const pre = amt / (1 + r), tax = amt - pre;
                        this.output = `Pre-Tax Subtotal: $${pre.toFixed(2)}\nSales Tax (${p.rate}%): $${tax.toFixed(2)}\nTotal Paid: $${amt.toFixed(2)}`;
                    } else {
                        const tax = amt * r;
                        this.output = `Subtotal: $${amt.toFixed(2)}\nSales Tax (${p.rate}%): $${tax.toFixed(2)}\nTotal Checkout: $${(amt + tax).toFixed(2)}`;
                    }
                } else if (m === 'us_salary') {
                    const amt = Number(p.amount) || 0, hpw = Math.max(1, Number(p.hoursPerWeek) || 40);
                    const annual = p.basis?.includes('Hourly') ? amt * hpw * 52 : amt;
                    const hourly = annual / (hpw * 52);
                    this.output = `Annual Gross: $${annual.toLocaleString('en-US', { maximumFractionDigits: 2 })}\nMonthly: $${(annual / 12).toLocaleString('en-US', { maximumFractionDigits: 2 })}\nBi-Weekly (26): $${(annual / 26).toLocaleString('en-US', { maximumFractionDigits: 2 })}\nWeekly: $${(annual / 52).toLocaleString('en-US', { maximumFractionDigits: 2 })}\nHourly (${hpw}h/wk): $${hourly.toFixed(2)}/hr`;
                } else if (m === 'us_mortgage') {
                    const price = Number(p.price) || 0, down = price * ((Number(p.downPct) || 0) / 100), loan = price - down;
                    const r = ((Number(p.rate) || 0) / 100) / 12, n = (Number(p.years) || 30) * 12;
                    const pi = r === 0 ? loan / n : loan * r * Math.pow(1 + r, n) / (Math.pow(1 + r, n) - 1);
                    const taxM = (Number(p.taxYear) || 0) / 12, hoa = Number(p.hoa) || 0;
                    this.output = `Loan Amount: $${Math.round(loan).toLocaleString('en-US')} (Down: $${Math.round(down).toLocaleString('en-US')})\nPrincipal & Interest: $${pi.toFixed(2)}/mo\nProperty Tax: $${taxM.toFixed(2)}/mo | HOA: $${hoa.toFixed(2)}/mo\nTotal Monthly PITI: $${(pi + taxM + hoa).toFixed(2)}/mo`;
                } else if (m === 'us_401k') {
                    const sal = Number(p.salary) || 0, emp = sal * ((Number(p.contribPct) || 0) / 100) / 12, match = sal * ((Number(p.matchPct) || 0) / 100) / 12;
                    const rm = ((Number(p.returnPct) || 7) / 100) / 12, n = (Number(p.years) || 1) * 12, cur = Number(p.current) || 0;
                    const fvCur = cur * Math.pow(1 + rm, n);
                    const fvContrib = (emp + match) * ((Math.pow(1 + rm, n) - 1) / rm);
                    const total = fvCur + fvContrib;
                    this.output = `Monthly Contribution (You + Match): $${Math.round(emp + match).toLocaleString('en-US')}\nProjected 401(k) Balance: $${Math.round(total).toLocaleString('en-US')}`;
                } else if (m === 'us_1099') {
                    const profit = Number(p.netProfit) || 0, seBase = profit * 0.9235, seTax = seBase * 0.153;
                    const fed = profit * ((Number(p.fedRate) || 15) / 100), total = seTax + fed;
                    this.output = `1099 Net Profit: $${Math.round(profit).toLocaleString('en-US')}\nSelf-Employment Tax (15.3% on 92.35%): $${Math.round(seTax).toLocaleString('en-US')}\nEst. Federal Income Tax (${p.fedRate}%): $${Math.round(fed).toLocaleString('en-US')}\nTotal Est. Annual Tax: $${Math.round(total).toLocaleString('en-US')}\nQuarterly IRS Payment: $${Math.round(total / 4).toLocaleString('en-US')}/quarter`;
                } else if (m === 'us_zip') {
                    const states = [
                        ['AL','Alabama','350-369','CT'],['AK','Alaska','995-999','AKT'],['AZ','Arizona','850-865','MT'],['AR','Arkansas','716-729','CT'],
                        ['CA','California','900-961','PT'],['CO','Colorado','800-816','MT'],['CT','Connecticut','060-069','ET'],['DE','Delaware','197-199','ET'],
                        ['FL','Florida','320-349','ET'],['GA','Georgia','300-319','ET'],['HI','Hawaii','967-968','HT'],['IL','Illinois','600-629','CT'],
                        ['MA','Massachusetts','010-027','ET'],['MI','Michigan','480-499','ET'],['NJ','New Jersey','070-089','ET'],['NY','New York','100-149','ET'],
                        ['NC','North Carolina','270-289','ET'],['OH','Ohio','430-459','ET'],['PA','Pennsylvania','150-196','ET'],['TX','Texas','750-799','CT'],
                        ['VA','Virginia','201, 220-246','ET'],['WA','Washington','980-994','PT']
                    ];
                    const q = (p.query || '').trim().toLowerCase();
                    const hits = states.filter(([c, n]) => !q || c.toLowerCase().includes(q) || n.toLowerCase().includes(q));
                    this.output = hits.map(([c, n, z, tz]) => `${c} — ${n} | ZIP Prefix: ${z} | Timezone: ${tz}`).join('\n') || 'No matching state found.';
                }
            } catch (e) {
                this.error = e.message || 'Invalid input';
            }

            if (recordLog && !this.logged) {
                this.logged = true;
                fetch(logUrl, {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content },
                    body: JSON.stringify({})
                })
                .then(async (res) => {
                    if (res.status === 403) {
                        const data = await res.json().catch(() => ({}));
                        if (data.limit_reached) {
                            this.error = data.message || 'Free guest limit reached. Sign in for unlimited access.';
                            this.output = '';
                            this.previewHtml = '';
                        }
                    }
                })
                .catch(() => {});
            }
        },

        esc(s) {
            return String(s || '').replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;');
        },
        formatTimer() {
            const minutes = Math.floor(this.timerSec / 60).toString().padStart(2, '0');
            const seconds = (this.timerSec % 60).toString().padStart(2, '0');
            return `${minutes}:${seconds}`;
        },
        resetTimer() {
            if (this.timerRef) clearInterval(this.timerRef);
            this.timerRef = null;
            this.timerRunning = false;
            this.timerSec = this.mode === 'stopwatch' ? 0 : Math.max(1, Number(this.params.minutes) || (this.mode === 'pomodoro' ? 25 : 5)) * 60;
        },
        startTimer() {
            if (this.timerRunning) return;
            if (this.mode !== 'stopwatch' && this.timerSec <= 0) this.resetTimer();
            this.timerRunning = true;
            this.timerRef = setInterval(() => {
                if (this.mode === 'stopwatch') {
                    this.timerSec += 1;
                    return;
                }
                if (this.timerSec > 0) {
                    this.timerSec -= 1;
                    return;
                }
                clearInterval(this.timerRef);
                this.timerRef = null;
                this.timerRunning = false;
                if (this.mode === 'pomodoro') this.completedSessions += 1;
                this.statusText = this.mode === 'pomodoro' ? 'Focus session complete' : 'Countdown complete';
            }, 1000);
        },
        pauseTimer() {
            if (this.timerRef) clearInterval(this.timerRef);
            this.timerRef = null;
            this.timerRunning = false;
            this.statusText = 'Timer paused';
        },
        copyOutput() {
            navigator.clipboard.writeText(this.output);
            this.copied = true;
            setTimeout(() => this.copied = false, 2000);
        },
        downloadResult() {
            const a = document.createElement('a');
            if (this.downloadUrl) { a.href = this.downloadUrl; a.download = this.downloadName; }
            else { a.href = URL.createObjectURL(new Blob([this.output], { type: 'text/plain' })); a.download = `${this.slug}.txt`; }
            a.click();
        }
    };
};
