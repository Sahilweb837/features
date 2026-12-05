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

        init() {
            this.seedDefaults();
            this.run(false);
        },

        seedDefaults() {
            const defaults = {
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
                regex: { pattern: '\\b[A-Z][a-z]+\\b', flags: 'g' },
                cron: { expr: '*/15 * * * *' },
                uuid: { count: 10 },
                epoch: { ts: Math.floor(Date.now() / 1000) },
                color: { hex: '#4A3525' },
                contrast: { fg: '#181512', bg: '#FCFBF8' },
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
                css_minify: '/* Coco theme */\n.card {\n  background: #FCFBF8;\n  color: #181512;\n}',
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
                svg_clean: '<!-- icon -->\n<svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="#4A3525" stroke-width="2"><circle cx="12" cy="12" r="9"/></svg>',
                random: "Alice\nBob\nCharlie\nDiana",
                scratchpad: localStorage.getItem('tw_scratchpad') || 'Quick notes saved automatically in your browser...',
                gpa: "Data Structures, 4, 9\nAlgorithms, 4, 8\nDBMS, 3, 10",
                stats: "12, 18, 22, 18, 25, 30, 18, 40",
            };
            this.input = sampleInputs[this.mode] || '';
            if (this.mode === 'diff') this.input2 = "Line 1: ToolsWallet\nLine 2: Coco Mode\nLine 3: 100 Tools\nLine 4: PDF Studio";
            if (this.mode === 'checksum') this.input2 = this.input;
        },

        needsFile() { return ['resizer', 'filter', 'img_base64', 'favicon'].includes(this.mode); },
        fileLabel() { return 'Select Image File'; },
        fileAccept() { return 'image/*'; },
        needsTextInput() {
            return !['serp', 'utm', 'canonical', 'hreflang', 'twitter', 'schema', 'adsense', 'roas',
                'resizer', 'filter', 'img_base64', 'favicon', 'uuid', 'epoch', 'color', 'contrast',
                'chmod', 'cidr', 'px_rem', 'passphrase', 'api_token', 'pin_gen', 'discount', 'margin',
                'compound', 'fd', 'tip', 'date_diff', 'aspect', 'math_eval', 'pomodoro', 'stopwatch',
                'countdown', 'invoice', 'world_clock', 'land_area', 'num_words', 'ppf', 'nsc', 'potd',
                'kvp', 'calorie', 'body_fat', 'ideal_weight', 'water', 'due_date', 'cgpa', 'exam_cd',
                'gst_invoice', 'quotation', 'challan', 'rent_receipt', 'fraction', 'quadratic', 'pan',
                'gstin', 'aadhaar', 'ifsc'].includes(this.mode);
        },
        needsSecondInput() { return ['diff', 'checksum'].includes(this.mode); },
        inputLabel() { return this.mode === 'checksum' ? 'Hash A' : (this.mode === 'diff' ? 'Original Text' : 'Input'); },
        secondLabel() { return this.mode === 'checksum' ? 'Hash B' : 'Modified Text'; },
        inputPlaceholder() { return 'Enter input...'; },
        secondPlaceholder() { return 'Enter second input...'; },

        controls() {
            const map = {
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
            };
            return map[this.mode] || [];
        },

        onFile(e) {
            const file = e.target.files[0];
            if (!file) return;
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
                        c.width = this.mode === 'resizer' ? (Number(this.params.width) || img.width) : img.width;
                        c.height = this.mode === 'resizer' ? (Number(this.params.height) || img.height) : img.height;
                        const ctx = c.getContext('2d');
                        if (this.mode === 'filter') {
                            const fMap = { grayscale: 'grayscale(100%)', sepia: 'sepia(100%)', invert: 'invert(100%)', contrast: 'contrast(160%)' };
                            ctx.filter = fMap[this.params.effect] || 'none';
                        }
                        ctx.drawImage(img, 0, 0, c.width, c.height);
                        this.downloadUrl = c.toDataURL('image/png');
                        this.downloadName = `${this.slug}.png`;
                    };
                    img.src = ev.target.result;
                }
            };
            reader.readAsDataURL(file);
        },

        async run(recordLog = false) {
            this.error = '';
            this.previewHtml = '';
            const m = this.mode;
            const p = this.params;

            try {
                if (m === 'serp') {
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
                } else if (m === 'css_minify') {
                    this.output = this.input.replace(/\/\*[\s\S]*?\*\//g, '').replace(/\s+/g, ' ').replace(/\s*([{}:;,])\s*/g, '$1').trim();
                } else if (m === 'js_minify') {
                    this.output = this.input.replace(/\/\/.*$/gm, '').replace(/\/\*[\s\S]*?\*\//g, '').replace(/\s+/g, ' ').trim();
                } else if (m === 'html_minify') {
                    this.output = this.input.replace(/<!--[\s\S]*?-->/g, '').replace(/>\s+</g, '><').trim();
                } else if (m === 'color') {
                    const hex = (p.hex || '#4A3525').replace('#', '');
                    const n = parseInt(hex.length === 3 ? hex.split('').map(c => c + c).join('') : hex, 16);
                    const r = (n >> 16) & 255, g = (n >> 8) & 255, b = n & 255;
                    this.previewHtml = `<div class="h-14 rounded-lg border border-coco-200" style="background:#${hex}"></div>`;
                    this.output = `HEX: #${hex.toUpperCase()}\nRGB: rgb(${r}, ${g}, ${b})`;
                } else if (m === 'contrast') {
                    const lum = (h) => {
                        const c = h.replace('#', '');
                        const rgb = [0, 2, 4].map(i => parseInt(c.substr(i, 2), 16) / 255).map(v => v <= 0.03928 ? v / 12.92 : Math.pow((v + 0.055) / 1.055, 2.4));
                        return 0.2126 * rgb[0] + 0.7152 * rgb[1] + 0.0722 * rgb[2];
                    };
                    const l1 = lum(p.fg || '#181512'), l2 = lum(p.bg || '#FCFBF8');
                    const ratio = ((Math.max(l1, l2) + 0.05) / (Math.min(l1, l2) + 0.05)).toFixed(2);
                    this.previewHtml = `<div class="p-4 rounded-lg font-semibold" style="color:${p.fg};background:${p.bg}">Sample Contrast Text (${ratio}:1)</div>`;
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
                    this.output = `Ready (${m}). Click Run/Refresh to generate a session timestamp: ${new Date().toLocaleTimeString()}`;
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
                }
            } catch (e) {
                this.error = e.message || 'Invalid input';
            }

            if (recordLog && !this.logged) {
                this.logged = true;
                fetch(logUrl, {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content },
                    body: JSON.stringify({})
                }).catch(() => {});
            }
        },

        esc(s) {
            return String(s || '').replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;');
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
