-- ============================================================================
-- ToolsWallet — Complete MySQL / MariaDB Database Schema & Seed Script
-- Compatible with XAMPP / phpMyAdmin / MySQL 8.0+ / MariaDB 10.4+
-- ============================================================================

-- Target Database: Select your existing cPanel/phpMyAdmin database first, then import this file.
-- (CREATE DATABASE / USE omitted so shared-hosting phpMyAdmin does not throw #1044 Access Denied)

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

-- ----------------------------------------------------------------------------
-- 1. Users & Sessions
-- ----------------------------------------------------------------------------
DROP TABLE IF EXISTS `users`;
CREATE TABLE `users` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `role` varchar(20) NOT NULL DEFAULT 'user',
  `status` varchar(20) NOT NULL DEFAULT 'active',
  `last_active_at` timestamp NULL DEFAULT NULL,
  `last_login_ip` varchar(45) DEFAULT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`),
  KEY `users_role_index` (`role`),
  KEY `users_status_index` (`status`),
  KEY `users_last_active_at_index` (`last_active_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `password_reset_tokens`;
CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `sessions`;
CREATE TABLE `sessions` (
  `id` varchar(255) NOT NULL,
  `user_id` bigint unsigned DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text,
  `payload` longtext NOT NULL,
  `last_activity` int NOT NULL,
  PRIMARY KEY (`id`),
  KEY `sessions_user_id_index` (`user_id`),
  KEY `sessions_last_activity_index` (`last_activity`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- 2. Cache & Queue Tables
-- ----------------------------------------------------------------------------
DROP TABLE IF EXISTS `cache`;
CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` int NOT NULL,
  PRIMARY KEY (`key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `cache_locks`;
CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` int NOT NULL,
  PRIMARY KEY (`key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `jobs`;
CREATE TABLE `jobs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `attempts` tinyint unsigned NOT NULL,
  `reserved_at` int unsigned DEFAULT NULL,
  `available_at` int unsigned NOT NULL,
  `created_at` int unsigned NOT NULL,
  PRIMARY KEY (`id`),
  KEY `jobs_queue_index` (`queue`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- 3. Tools Registry & Real-Time Telemetry Logs
-- ----------------------------------------------------------------------------
DROP TABLE IF EXISTS `tools`;
CREATE TABLE `tools` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `slug` varchar(80) NOT NULL,
  `name` varchar(120) NOT NULL,
  `category` varchar(50) NOT NULL,
  `description` varchar(500) NOT NULL,
  `route_name` varchar(120) NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `is_featured` tinyint(1) NOT NULL DEFAULT 0,
  `rate_limit_per_min` int unsigned NOT NULL DEFAULT 30,
  `usage_count` bigint unsigned NOT NULL DEFAULT 0,
  `sort_order` int unsigned NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `tools_slug_unique` (`slug`),
  KEY `tools_category_index` (`category`),
  KEY `tools_is_active_index` (`is_active`),
  KEY `tools_is_featured_index` (`is_featured`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `tool_usage_logs`;
CREATE TABLE `tool_usage_logs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `tool_id` bigint unsigned NOT NULL,
  `user_id` bigint unsigned DEFAULT NULL,
  `session_id` varchar(100) DEFAULT NULL,
  `ip_hash` varchar(64) NOT NULL,
  `execution_ms` int unsigned NOT NULL DEFAULT 0,
  `status` varchar(20) NOT NULL DEFAULT 'success',
  `metadata_json` json DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `tool_usage_logs_session_id_index` (`session_id`),
  KEY `tool_usage_logs_ip_hash_index` (`ip_hash`),
  KEY `tool_usage_logs_status_index` (`status`),
  KEY `tool_usage_logs_created_at_index` (`created_at`),
  KEY `tool_usage_logs_tool_id_created_at_index` (`tool_id`,`created_at`),
  CONSTRAINT `tool_usage_logs_tool_id_foreign` FOREIGN KEY (`tool_id`) REFERENCES `tools` (`id`) ON DELETE CASCADE,
  CONSTRAINT `tool_usage_logs_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- 4. SEO Audits & Typing Results
-- ----------------------------------------------------------------------------
DROP TABLE IF EXISTS `seo_audits`;
CREATE TABLE `seo_audits` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned DEFAULT NULL,
  `url` varchar(2048) NOT NULL,
  `domain` varchar(255) NOT NULL,
  `score` tinyint unsigned NOT NULL DEFAULT 0,
  `issues_count` int unsigned NOT NULL DEFAULT 0,
  `warnings_count` int unsigned NOT NULL DEFAULT 0,
  `passed_count` int unsigned NOT NULL DEFAULT 0,
  `report_json` json NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `seo_audits_domain_index` (`domain`),
  KEY `seo_audits_created_at_index` (`created_at`),
  CONSTRAINT `seo_audits_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `typing_results`;
CREATE TABLE `typing_results` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned DEFAULT NULL,
  `guest_name` varchar(60) DEFAULT NULL,
  `language` varchar(10) NOT NULL,
  `mode` varchar(30) NOT NULL,
  `wpm` smallint unsigned NOT NULL,
  `raw_wpm` smallint unsigned NOT NULL,
  `accuracy` decimal(5,2) NOT NULL,
  `duration_sec` smallint unsigned NOT NULL,
  `errors_count` smallint unsigned NOT NULL DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `typing_results_language_index` (`language`),
  KEY `typing_results_created_at_index` (`created_at`),
  KEY `typing_results_language_wpm_index` (`language`,`wpm`),
  CONSTRAINT `typing_results_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- 5. Admin Audit Logs & System Settings
-- ----------------------------------------------------------------------------
DROP TABLE IF EXISTS `admin_audit_logs`;
CREATE TABLE `admin_audit_logs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `admin_id` bigint unsigned NOT NULL,
  `action` varchar(100) NOT NULL,
  `target_type` varchar(80) DEFAULT NULL,
  `target_id` bigint unsigned DEFAULT NULL,
  `details_json` json DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `admin_audit_logs_action_index` (`action`),
  KEY `admin_audit_logs_created_at_index` (`created_at`),
  CONSTRAINT `admin_audit_logs_admin_id_foreign` FOREIGN KEY (`admin_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `system_settings`;
CREATE TABLE `system_settings` (
  `key` varchar(100) NOT NULL,
  `value` text,
  `type` varchar(30) NOT NULL DEFAULT 'string',
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- 6. Default System Settings
-- ----------------------------------------------------------------------------
INSERT INTO `system_settings` (`key`, `value`, `type`) VALUES
('maintenance_mode', '0', 'boolean'),
('max_upload_mb', '10', 'integer'),
('site_tagline', 'Precision digital utilities crafted in Black, White & Coco.', 'string');

-- ----------------------------------------------------------------------------
-- 7. Seeded Tools (administrator accounts must be provisioned with ADMIN_PASSWORD)
-- ----------------------------------------------------------------------------
INSERT INTO `tools` (`slug`, `name`, `category`, `description`, `route_name`, `is_active`, `is_featured`, `rate_limit_per_min`, `usage_count`, `sort_order`) VALUES ('seo-audit', 'Website SEO Audit', 'seo', 'Deep on-page SEO health check: meta tags, headings, alt tags, canonical, OG tags, speed & fixes.', 'tools.seo.audit', 1, 1, 15, 0, 1);
INSERT INTO `tools` (`slug`, `name`, `category`, `description`, `route_name`, `is_active`, `is_featured`, `rate_limit_per_min`, `usage_count`, `sort_order`) VALUES ('sitemap-generator', 'XML Sitemap Generator', 'seo', 'Crawl same-origin links safely and generate a search-engine-ready sitemap.xml file.', 'tools.seo.sitemap', 1, 1, 10, 0, 2);
INSERT INTO `tools` (`slug`, `name`, `category`, `description`, `route_name`, `is_active`, `is_featured`, `rate_limit_per_min`, `usage_count`, `sort_order`) VALUES ('robots-txt', 'Robots.txt Generator', 'seo', 'Build and validate crawler rules for Googlebot, Bingbot, GPTBot, and custom paths.', 'tools.seo.robots', 1, 0, 60, 0, 3);
INSERT INTO `tools` (`slug`, `name`, `category`, `description`, `route_name`, `is_active`, `is_featured`, `rate_limit_per_min`, `usage_count`, `sort_order`) VALUES ('meta-tags', 'Meta & Open Graph Studio', 'seo', 'Generate SEO meta tags, Open Graph, and Twitter Cards with live Google SERP preview.', 'tools.seo.meta', 1, 0, 120, 0, 4);
INSERT INTO `tools` (`slug`, `name`, `category`, `description`, `route_name`, `is_active`, `is_featured`, `rate_limit_per_min`, `usage_count`, `sort_order`) VALUES ('http-inspector', 'HTTP Header & Link Checker', 'seo', 'Inspect live HTTP status codes, redirect chains, server headers, and broken links safely.', 'tools.seo.inspector', 1, 1, 20, 0, 5);
INSERT INTO `tools` (`slug`, `name`, `category`, `description`, `route_name`, `is_active`, `is_featured`, `rate_limit_per_min`, `usage_count`, `sort_order`) VALUES ('serp-preview', 'SERP Snippet Preview', 'seo', 'Preview how your title, URL, and meta description appear on desktop and mobile Google.', 'tools.studio', 1, 0, 120, 0, 6);
INSERT INTO `tools` (`slug`, `name`, `category`, `description`, `route_name`, `is_active`, `is_featured`, `rate_limit_per_min`, `usage_count`, `sort_order`) VALUES ('keyword-density', 'Keyword Density Checker', 'seo', 'Analyze 1-word, 2-word, and 3-word phrase frequency and keyword density in any copy.', 'tools.studio', 1, 0, 120, 0, 7);
INSERT INTO `tools` (`slug`, `name`, `category`, `description`, `route_name`, `is_active`, `is_featured`, `rate_limit_per_min`, `usage_count`, `sort_order`) VALUES ('utm-builder', 'UTM Campaign Link Builder', 'seo', 'Build clean Google Analytics UTM tracking URLs for ads, newsletters, and social posts.', 'tools.studio', 1, 0, 120, 0, 8);
INSERT INTO `tools` (`slug`, `name`, `category`, `description`, `route_name`, `is_active`, `is_featured`, `rate_limit_per_min`, `usage_count`, `sort_order`) VALUES ('schema-jsonld', 'Schema JSON-LD Generator', 'seo', 'Generate valid Article, FAQ, Organization, and Product structured data JSON-LD.', 'tools.studio', 1, 0, 120, 0, 9);
INSERT INTO `tools` (`slug`, `name`, `category`, `description`, `route_name`, `is_active`, `is_featured`, `rate_limit_per_min`, `usage_count`, `sort_order`) VALUES ('canonical-tag', 'Canonical Tag Generator', 'seo', 'Create clean rel=\"canonical\" HTML tags to prevent duplicate content penalties.', 'tools.studio', 1, 0, 120, 0, 10);
INSERT INTO `tools` (`slug`, `name`, `category`, `description`, `route_name`, `is_active`, `is_featured`, `rate_limit_per_min`, `usage_count`, `sort_order`) VALUES ('hreflang-generator', 'Hreflang Tag Generator', 'seo', 'Generate multilingual hreflang link annotations for international SEO targeting.', 'tools.studio', 1, 0, 120, 0, 11);
INSERT INTO `tools` (`slug`, `name`, `category`, `description`, `route_name`, `is_active`, `is_featured`, `rate_limit_per_min`, `usage_count`, `sort_order`) VALUES ('twitter-card', 'Twitter / X Card Generator', 'seo', 'Generate summary and large-image Twitter Card meta tags for social sharing.', 'tools.studio', 1, 0, 120, 0, 12);
INSERT INTO `tools` (`slug`, `name`, `category`, `description`, `route_name`, `is_active`, `is_featured`, `rate_limit_per_min`, `usage_count`, `sort_order`) VALUES ('url-parser', 'Domain & URL Parser', 'seo', 'Break down any URL into protocol, host, subdomain, path, query params, and hash.', 'tools.studio', 1, 0, 120, 0, 13);
INSERT INTO `tools` (`slug`, `name`, `category`, `description`, `route_name`, `is_active`, `is_featured`, `rate_limit_per_min`, `usage_count`, `sort_order`) VALUES ('adsense-calc', 'AdSense Revenue Estimator', 'seo', 'Estimate daily, monthly, and yearly publisher earnings from pageviews, CTR, and CPC.', 'tools.studio', 1, 0, 120, 0, 14);
INSERT INTO `tools` (`slug`, `name`, `category`, `description`, `route_name`, `is_active`, `is_featured`, `rate_limit_per_min`, `usage_count`, `sort_order`) VALUES ('roas-ctr-calc', 'CTR, CPC & ROAS Calculator', 'seo', 'Calculate ad click-through rate, cost per click, and return on ad spend.', 'tools.studio', 1, 0, 120, 0, 15);
INSERT INTO `tools` (`slug`, `name`, `category`, `description`, `route_name`, `is_active`, `is_featured`, `rate_limit_per_min`, `usage_count`, `sort_order`) VALUES ('image-batch-compress', 'Batch 100-Image Compressor', 'image', 'Compress up to 100 JPG, PNG, or WebP images at once in-browser with instant ZIP/file download.', 'tools.image.batch', 1, 1, 30, 0, 16);
INSERT INTO `tools` (`slug`, `name`, `category`, `description`, `route_name`, `is_active`, `is_featured`, `rate_limit_per_min`, `usage_count`, `sort_order`) VALUES ('image-compress', 'Image Compressor (Server)', 'image', 'Reduce JPG, PNG, and WebP file sizes with adjustable quality and instant size comparison.', 'tools.image.compress', 1, 1, 25, 0, 17);
INSERT INTO `tools` (`slug`, `name`, `category`, `description`, `route_name`, `is_active`, `is_featured`, `rate_limit_per_min`, `usage_count`, `sort_order`) VALUES ('image-reduce-kb', 'Image Target-KB Reducer', 'image', 'Compress images to an exact target KB size (20KB, 50KB, 100KB) for forms and portals.', 'tools.image.reduce', 1, 1, 25, 0, 18);
INSERT INTO `tools` (`slug`, `name`, `category`, `description`, `route_name`, `is_active`, `is_featured`, `rate_limit_per_min`, `usage_count`, `sort_order`) VALUES ('image-convert', 'Image Format Converter', 'image', 'Convert cleanly between JPG, PNG, and WebP with automatic EXIF metadata stripping.', 'tools.image.convert', 1, 0, 25, 0, 19);
INSERT INTO `tools` (`slug`, `name`, `category`, `description`, `route_name`, `is_active`, `is_featured`, `rate_limit_per_min`, `usage_count`, `sort_order`) VALUES ('images-to-pdf', 'Images to PDF Converter', 'image', 'Combine multiple JPG, PNG, or WebP images into a clean, printable multi-page PDF document.', 'tools.pdf.images', 1, 1, 40, 0, 20);
INSERT INTO `tools` (`slug`, `name`, `category`, `description`, `route_name`, `is_active`, `is_featured`, `rate_limit_per_min`, `usage_count`, `sort_order`) VALUES ('text-to-pdf', 'Markdown & Text to PDF', 'image', 'Convert formatted notes, documentation, or markdown into a clean Coco-styled PDF.', 'tools.pdf.text', 1, 0, 60, 0, 21);
INSERT INTO `tools` (`slug`, `name`, `category`, `description`, `route_name`, `is_active`, `is_featured`, `rate_limit_per_min`, `usage_count`, `sort_order`) VALUES ('image-resizer', 'Image Resizer & Cropper', 'image', 'Resize images to exact pixel dimensions or aspect ratios with instant download.', 'tools.studio', 1, 0, 120, 0, 22);
INSERT INTO `tools` (`slug`, `name`, `category`, `description`, `route_name`, `is_active`, `is_featured`, `rate_limit_per_min`, `usage_count`, `sort_order`) VALUES ('image-grayscale', 'Image Grayscale & Filter', 'image', 'Apply grayscale, sepia, contrast, or brightness adjustments to images locally.', 'tools.studio', 1, 0, 120, 0, 23);
INSERT INTO `tools` (`slug`, `name`, `category`, `description`, `route_name`, `is_active`, `is_featured`, `rate_limit_per_min`, `usage_count`, `sort_order`) VALUES ('image-to-base64', 'Image to Base64 Data URI', 'image', 'Convert any PNG, JPG, or SVG image into an embeddable Base64 Data URI string.', 'tools.studio', 1, 0, 120, 0, 24);
INSERT INTO `tools` (`slug`, `name`, `category`, `description`, `route_name`, `is_active`, `is_featured`, `rate_limit_per_min`, `usage_count`, `sort_order`) VALUES ('base64-to-image', 'Base64 to Image Preview', 'image', 'Decode a Base64 Data URI back into a downloadable PNG or JPG image.', 'tools.studio', 1, 0, 120, 0, 25);
INSERT INTO `tools` (`slug`, `name`, `category`, `description`, `route_name`, `is_active`, `is_featured`, `rate_limit_per_min`, `usage_count`, `sort_order`) VALUES ('svg-optimizer', 'SVG Cleaner & Previewer', 'image', 'Strip comments, metadata, and redundant whitespace from inline SVG files.', 'tools.studio', 1, 0, 120, 0, 26);
INSERT INTO `tools` (`slug`, `name`, `category`, `description`, `route_name`, `is_active`, `is_featured`, `rate_limit_per_min`, `usage_count`, `sort_order`) VALUES ('favicon-preview', 'Favicon & App Icon Preview', 'image', 'Preview how your logo or icon looks at 16px, 32px, 64px, and 180px browser tab sizes.', 'tools.studio', 1, 0, 120, 0, 27);
INSERT INTO `tools` (`slug`, `name`, `category`, `description`, `route_name`, `is_active`, `is_featured`, `rate_limit_per_min`, `usage_count`, `sort_order`) VALUES ('csv-viewer', 'CSV & TSV File Viewer', 'data', 'Open, search, sort, and inspect CSV/TSV text files in an interactive table.', 'tools.data.csv', 1, 1, 60, 0, 28);
INSERT INTO `tools` (`slug`, `name`, `category`, `description`, `route_name`, `is_active`, `is_featured`, `rate_limit_per_min`, `usage_count`, `sort_order`) VALUES ('csv-to-json', 'CSV to JSON Converter', 'data', 'Convert comma-separated spreadsheet rows into structured JSON arrays.', 'tools.studio', 1, 0, 120, 0, 29);
INSERT INTO `tools` (`slug`, `name`, `category`, `description`, `route_name`, `is_active`, `is_featured`, `rate_limit_per_min`, `usage_count`, `sort_order`) VALUES ('json-to-csv', 'JSON to CSV Exporter', 'data', 'Flatten JSON object arrays into downloadable CSV spreadsheet files.', 'tools.studio', 1, 0, 120, 0, 30);
INSERT INTO `tools` (`slug`, `name`, `category`, `description`, `route_name`, `is_active`, `is_featured`, `rate_limit_per_min`, `usage_count`, `sort_order`) VALUES ('csv-to-markdown', 'CSV to Markdown Table', 'data', 'Convert CSV data into clean GitHub-flavored Markdown tables.', 'tools.studio', 1, 0, 120, 0, 31);
INSERT INTO `tools` (`slug`, `name`, `category`, `description`, `route_name`, `is_active`, `is_featured`, `rate_limit_per_min`, `usage_count`, `sort_order`) VALUES ('csv-to-sql', 'CSV to SQL INSERT Builder', 'data', 'Generate parameterized-style SQL INSERT statements from CSV spreadsheet rows.', 'tools.studio', 1, 0, 120, 0, 32);
INSERT INTO `tools` (`slug`, `name`, `category`, `description`, `route_name`, `is_active`, `is_featured`, `rate_limit_per_min`, `usage_count`, `sort_order`) VALUES ('tsv-to-csv', 'TSV to CSV Converter', 'data', 'Convert tab-separated Excel clipboard pastes into standard quoted CSV.', 'tools.studio', 1, 0, 120, 0, 33);
INSERT INTO `tools` (`slug`, `name`, `category`, `description`, `route_name`, `is_active`, `is_featured`, `rate_limit_per_min`, `usage_count`, `sort_order`) VALUES ('xml-formatter', 'XML Formatter & Validator', 'data', 'Pretty-print, indent, and validate XML documents and RSS/Atom feeds.', 'tools.studio', 1, 0, 120, 0, 34);
INSERT INTO `tools` (`slug`, `name`, `category`, `description`, `route_name`, `is_active`, `is_featured`, `rate_limit_per_min`, `usage_count`, `sort_order`) VALUES ('json-to-yaml', 'JSON to YAML Converter', 'data', 'Convert JSON configuration objects into clean YAML indentation.', 'tools.studio', 1, 0, 120, 0, 35);
INSERT INTO `tools` (`slug`, `name`, `category`, `description`, `route_name`, `is_active`, `is_featured`, `rate_limit_per_min`, `usage_count`, `sort_order`) VALUES ('yaml-to-json', 'YAML to JSON Converter', 'data', 'Parse simple YAML key-value configs into valid JSON output.', 'tools.studio', 1, 0, 120, 0, 36);
INSERT INTO `tools` (`slug`, `name`, `category`, `description`, `route_name`, `is_active`, `is_featured`, `rate_limit_per_min`, `usage_count`, `sort_order`) VALUES ('env-to-json', '.env to JSON Converter', 'data', 'Transform dotenv environment variable files into JSON key-value maps.', 'tools.studio', 1, 0, 120, 0, 37);
INSERT INTO `tools` (`slug`, `name`, `category`, `description`, `route_name`, `is_active`, `is_featured`, `rate_limit_per_min`, `usage_count`, `sort_order`) VALUES ('json-formatter', 'JSON Formatter & Validator', 'developer', 'Prettify, minify, validate syntax, and inspect JSON payloads cleanly.', 'tools.utility.json', 1, 1, 120, 0, 38);
INSERT INTO `tools` (`slug`, `name`, `category`, `description`, `route_name`, `is_active`, `is_featured`, `rate_limit_per_min`, `usage_count`, `sort_order`) VALUES ('base64-codec', 'Base64 & URL Encoder', 'developer', 'UTF-8 safe Base64 and URL encode/decode studio with instant clipboard copy.', 'tools.utility.base64', 1, 0, 120, 0, 39);
INSERT INTO `tools` (`slug`, `name`, `category`, `description`, `route_name`, `is_active`, `is_featured`, `rate_limit_per_min`, `usage_count`, `sort_order`) VALUES ('json-minifier', 'JSON Minifier', 'developer', 'Strip whitespace and newlines from JSON payloads for production APIs.', 'tools.studio', 1, 0, 120, 0, 40);
INSERT INTO `tools` (`slug`, `name`, `category`, `description`, `route_name`, `is_active`, `is_featured`, `rate_limit_per_min`, `usage_count`, `sort_order`) VALUES ('url-codec', 'URL Percent Encoder / Decoder', 'developer', 'Safely encode and decode query parameters and full URIs.', 'tools.studio', 1, 0, 120, 0, 41);
INSERT INTO `tools` (`slug`, `name`, `category`, `description`, `route_name`, `is_active`, `is_featured`, `rate_limit_per_min`, `usage_count`, `sort_order`) VALUES ('html-entities', 'HTML Entity Encoder / Decoder', 'developer', 'Escape or unescape <, >, &, and special characters for safe HTML rendering.', 'tools.studio', 1, 0, 120, 0, 42);
INSERT INTO `tools` (`slug`, `name`, `category`, `description`, `route_name`, `is_active`, `is_featured`, `rate_limit_per_min`, `usage_count`, `sort_order`) VALUES ('jwt-decoder', 'JWT Token Decoder', 'developer', 'Inspect JWT header, payload claims, and expiration timestamps locally without network calls.', 'tools.studio', 1, 0, 120, 0, 43);
INSERT INTO `tools` (`slug`, `name`, `category`, `description`, `route_name`, `is_active`, `is_featured`, `rate_limit_per_min`, `usage_count`, `sort_order`) VALUES ('regex-tester', 'Regex Pattern Tester', 'developer', 'Test JavaScript regular expressions with flags and live match highlighting.', 'tools.studio', 1, 0, 120, 0, 44);
INSERT INTO `tools` (`slug`, `name`, `category`, `description`, `route_name`, `is_active`, `is_featured`, `rate_limit_per_min`, `usage_count`, `sort_order`) VALUES ('cron-explainer', 'Cron Expression Builder', 'developer', 'Build and decode 5-field cron schedules into human-readable intervals.', 'tools.studio', 1, 0, 120, 0, 45);
INSERT INTO `tools` (`slug`, `name`, `category`, `description`, `route_name`, `is_active`, `is_featured`, `rate_limit_per_min`, `usage_count`, `sort_order`) VALUES ('uuid-generator', 'UUID v4 Batch Generator', 'developer', 'Generate cryptographically random RFC 4122 UUID v4 identifiers in bulk.', 'tools.studio', 1, 0, 120, 0, 46);
INSERT INTO `tools` (`slug`, `name`, `category`, `description`, `route_name`, `is_active`, `is_featured`, `rate_limit_per_min`, `usage_count`, `sort_order`) VALUES ('epoch-converter', 'Unix Timestamp Converter', 'developer', 'Convert Unix epoch seconds/milliseconds to ISO 8601 and local dates.', 'tools.studio', 1, 0, 120, 0, 47);
INSERT INTO `tools` (`slug`, `name`, `category`, `description`, `route_name`, `is_active`, `is_featured`, `rate_limit_per_min`, `usage_count`, `sort_order`) VALUES ('sql-formatter', 'SQL Query Formatter', 'developer', 'Format raw SQL SELECT, JOIN, WHERE, and GROUP BY queries for readability.', 'tools.studio', 1, 0, 120, 0, 48);
INSERT INTO `tools` (`slug`, `name`, `category`, `description`, `route_name`, `is_active`, `is_featured`, `rate_limit_per_min`, `usage_count`, `sort_order`) VALUES ('css-minifier', 'CSS Minifier & Cleaner', 'developer', 'Remove comments and whitespace from stylesheets to reduce bundle size.', 'tools.studio', 1, 0, 120, 0, 49);
INSERT INTO `tools` (`slug`, `name`, `category`, `description`, `route_name`, `is_active`, `is_featured`, `rate_limit_per_min`, `usage_count`, `sort_order`) VALUES ('js-minifier', 'JS Comment & Space Stripper', 'developer', 'Compact simple JavaScript snippets by stripping comments and extra whitespace.', 'tools.studio', 1, 0, 120, 0, 50);
INSERT INTO `tools` (`slug`, `name`, `category`, `description`, `route_name`, `is_active`, `is_featured`, `rate_limit_per_min`, `usage_count`, `sort_order`) VALUES ('html-minifier', 'HTML Minifier', 'developer', 'Collapse redundant whitespace and comments from HTML templates.', 'tools.studio', 1, 0, 120, 0, 51);
INSERT INTO `tools` (`slug`, `name`, `category`, `description`, `route_name`, `is_active`, `is_featured`, `rate_limit_per_min`, `usage_count`, `sort_order`) VALUES ('color-converter', 'Color Converter (HEX/RGB/HSL)', 'developer', 'Convert colors between HEX, RGB, and HSL with live swatch preview.', 'tools.studio', 1, 0, 120, 0, 52);
INSERT INTO `tools` (`slug`, `name`, `category`, `description`, `route_name`, `is_active`, `is_featured`, `rate_limit_per_min`, `usage_count`, `sort_order`) VALUES ('color-palette-generator', 'Color Palette Generator', 'developer', 'Generate analogous, complementary, triadic, or monochromatic palettes from a base color.', 'tools.studio', 1, 1, 120, 0, 168);
INSERT INTO `tools` (`slug`, `name`, `category`, `description`, `route_name`, `is_active`, `is_featured`, `rate_limit_per_min`, `usage_count`, `sort_order`) VALUES ('color-mixer', 'Color Mixer & Blend Tool', 'developer', 'Mix two colors with an adjustable blend ratio and copy the resulting HEX, RGB, and HSL values.', 'tools.studio', 1, 0, 120, 0, 169);
INSERT INTO `tools` (`slug`, `name`, `category`, `description`, `route_name`, `is_active`, `is_featured`, `rate_limit_per_min`, `usage_count`, `sort_order`) VALUES ('color-picker', 'Color Picker', 'developer', 'Pick a color visually and get its HEX, RGB, and HSL values instantly.', 'tools.studio', 1, 0, 120, 0, 170);
INSERT INTO `tools` (`slug`, `name`, `category`, `description`, `route_name`, `is_active`, `is_featured`, `rate_limit_per_min`, `usage_count`, `sort_order`) VALUES ('contrast-checker', 'WCAG Color Contrast Checker', 'developer', 'Verify AA and AAA accessibility contrast ratios between foreground and background.', 'tools.studio', 1, 0, 120, 0, 53);
INSERT INTO `tools` (`slug`, `name`, `category`, `description`, `route_name`, `is_active`, `is_featured`, `rate_limit_per_min`, `usage_count`, `sort_order`) VALUES ('http-status-lookup', 'HTTP Status Code Reference', 'developer', 'Searchable reference for 1xx–5xx HTTP status codes and meanings.', 'tools.studio', 1, 0, 120, 0, 54);
INSERT INTO `tools` (`slug`, `name`, `category`, `description`, `route_name`, `is_active`, `is_featured`, `rate_limit_per_min`, `usage_count`, `sort_order`) VALUES ('chmod-calculator', 'Linux Chmod Calculator', 'developer', 'Compute octal (e.g. 755, 644) and symbolic rwxr-xr-x file permissions.', 'tools.studio', 1, 0, 120, 0, 55);
INSERT INTO `tools` (`slug`, `name`, `category`, `description`, `route_name`, `is_active`, `is_featured`, `rate_limit_per_min`, `usage_count`, `sort_order`) VALUES ('cidr-calculator', 'IPv4 Subnet & CIDR Calculator', 'developer', 'Calculate network address, broadcast, usable hosts, and subnet mask from CIDR.', 'tools.studio', 1, 0, 120, 0, 56);
INSERT INTO `tools` (`slug`, `name`, `category`, `description`, `route_name`, `is_active`, `is_featured`, `rate_limit_per_min`, `usage_count`, `sort_order`) VALUES ('user-agent-parser', 'User-Agent Inspector', 'developer', 'Inspect your current or pasted browser User-Agent string, OS, and engine.', 'tools.studio', 1, 0, 120, 0, 57);
INSERT INTO `tools` (`slug`, `name`, `category`, `description`, `route_name`, `is_active`, `is_featured`, `rate_limit_per_min`, `usage_count`, `sort_order`) VALUES ('query-string-json', 'Query String to JSON', 'developer', 'Parse URL query parameters into a clean JSON key-value object.', 'tools.studio', 1, 0, 120, 0, 58);
INSERT INTO `tools` (`slug`, `name`, `category`, `description`, `route_name`, `is_active`, `is_featured`, `rate_limit_per_min`, `usage_count`, `sort_order`) VALUES ('px-rem-converter', 'PX to REM / EM Converter', 'developer', 'Convert pixel values to responsive REM and EM units based on root font size.', 'tools.studio', 1, 0, 120, 0, 59);
INSERT INTO `tools` (`slug`, `name`, `category`, `description`, `route_name`, `is_active`, `is_featured`, `rate_limit_per_min`, `usage_count`, `sort_order`) VALUES ('password-hash', 'Password & Hash Studio', 'security', 'Cryptographic password generator plus SHA-256, SHA-512, MD5, and Bcrypt hash tools.', 'tools.utility.password', 1, 1, 60, 0, 60);
INSERT INTO `tools` (`slug`, `name`, `category`, `description`, `route_name`, `is_active`, `is_featured`, `rate_limit_per_min`, `usage_count`, `sort_order`) VALUES ('passphrase-gen', 'Diceware Passphrase Generator', 'security', 'Generate memorable multi-word passphrases with high entropy.', 'tools.studio', 1, 0, 120, 0, 61);
INSERT INTO `tools` (`slug`, `name`, `category`, `description`, `route_name`, `is_active`, `is_featured`, `rate_limit_per_min`, `usage_count`, `sort_order`) VALUES ('api-token-gen', 'API Key & Secret Generator', 'security', 'Generate hex, base64url, and prefixed API tokens using Web Crypto.', 'tools.studio', 1, 0, 120, 0, 62);
INSERT INTO `tools` (`slug`, `name`, `category`, `description`, `route_name`, `is_active`, `is_featured`, `rate_limit_per_min`, `usage_count`, `sort_order`) VALUES ('password-strength', 'Password Strength Analyzer', 'security', 'Evaluate password entropy, character classes, and estimated crack resistance.', 'tools.studio', 1, 0, 120, 0, 63);
INSERT INTO `tools` (`slug`, `name`, `category`, `description`, `route_name`, `is_active`, `is_featured`, `rate_limit_per_min`, `usage_count`, `sort_order`) VALUES ('sha256-client', 'WebCrypto SHA-256 / SHA-512', 'security', 'Hash text locally in your browser using native SubtleCrypto SHA-256/384/512.', 'tools.studio', 1, 0, 120, 0, 64);
INSERT INTO `tools` (`slug`, `name`, `category`, `description`, `route_name`, `is_active`, `is_featured`, `rate_limit_per_min`, `usage_count`, `sort_order`) VALUES ('hmac-generator', 'HMAC-SHA256 Signer', 'security', 'Generate HMAC-SHA256 webhook signatures from a message and secret key.', 'tools.studio', 1, 0, 120, 0, 65);
INSERT INTO `tools` (`slug`, `name`, `category`, `description`, `route_name`, `is_active`, `is_featured`, `rate_limit_per_min`, `usage_count`, `sort_order`) VALUES ('sri-hash', 'SRI Integrity Hash Generator', 'security', 'Generate Subresource Integrity (sha384/sha256) hashes for script & link tags.', 'tools.studio', 1, 0, 120, 0, 66);
INSERT INTO `tools` (`slug`, `name`, `category`, `description`, `route_name`, `is_active`, `is_featured`, `rate_limit_per_min`, `usage_count`, `sort_order`) VALUES ('rot13-caesar', 'ROT13 & Caesar Cipher', 'security', 'Encode and decode text using classic ROT13 or custom shift Caesar ciphers.', 'tools.studio', 1, 0, 120, 0, 67);
INSERT INTO `tools` (`slug`, `name`, `category`, `description`, `route_name`, `is_active`, `is_featured`, `rate_limit_per_min`, `usage_count`, `sort_order`) VALUES ('checksum-compare', 'Hash & Checksum Comparer', 'security', 'Compare two SHA-256 or MD5 checksums safely with exact match verification.', 'tools.studio', 1, 0, 120, 0, 68);
INSERT INTO `tools` (`slug`, `name`, `category`, `description`, `route_name`, `is_active`, `is_featured`, `rate_limit_per_min`, `usage_count`, `sort_order`) VALUES ('pin-generator', 'Secure PIN Batch Generator', 'security', 'Generate 4-digit, 6-digit, or 8-digit cryptographic numeric PINs.', 'tools.studio', 1, 0, 120, 0, 69);
INSERT INTO `tools` (`slug`, `name`, `category`, `description`, `route_name`, `is_active`, `is_featured`, `rate_limit_per_min`, `usage_count`, `sort_order`) VALUES ('word-counter', 'Word & Text Analyzer', 'text', 'Real-time word count, character count, sentence density, and reading time estimator.', 'tools.utility.words', 1, 1, 120, 0, 70);
INSERT INTO `tools` (`slug`, `name`, `category`, `description`, `route_name`, `is_active`, `is_featured`, `rate_limit_per_min`, `usage_count`, `sort_order`) VALUES ('lorem-generator', 'Lorem Ipsum Generator', 'text', 'Generate clean placeholder paragraphs, sentences, or HTML blocks for UI mockups.', 'tools.utility.lorem', 1, 0, 120, 0, 71);
INSERT INTO `tools` (`slug`, `name`, `category`, `description`, `route_name`, `is_active`, `is_featured`, `rate_limit_per_min`, `usage_count`, `sort_order`) VALUES ('case-converter', 'Case Converter & Cleaner', 'text', 'Transform text to Title Case, camelCase, snake_case, kebab-case, and strip duplicates.', 'tools.utility.case', 1, 0, 120, 0, 72);
INSERT INTO `tools` (`slug`, `name`, `category`, `description`, `route_name`, `is_active`, `is_featured`, `rate_limit_per_min`, `usage_count`, `sort_order`) VALUES ('line-sorter', 'Alphabetical Line Sorter', 'text', 'Sort lines A–Z, Z–A, numerically, or by line length.', 'tools.studio', 1, 0, 120, 0, 73);
INSERT INTO `tools` (`slug`, `name`, `category`, `description`, `route_name`, `is_active`, `is_featured`, `rate_limit_per_min`, `usage_count`, `sort_order`) VALUES ('dedupe-lines', 'Duplicate Line Remover', 'text', 'Remove duplicate lines from lists while preserving original order.', 'tools.studio', 1, 0, 120, 0, 74);
INSERT INTO `tools` (`slug`, `name`, `category`, `description`, `route_name`, `is_active`, `is_featured`, `rate_limit_per_min`, `usage_count`, `sort_order`) VALUES ('find-replace', 'Bulk Find & Replace', 'text', 'Replace exact words or regex patterns across large text blocks.', 'tools.studio', 1, 0, 120, 0, 75);
INSERT INTO `tools` (`slug`, `name`, `category`, `description`, `route_name`, `is_active`, `is_featured`, `rate_limit_per_min`, `usage_count`, `sort_order`) VALUES ('text-diff', 'Text Diff Checker', 'text', 'Compare two text blocks line-by-line to spot additions and removals.', 'tools.studio', 1, 0, 120, 0, 76);
INSERT INTO `tools` (`slug`, `name`, `category`, `description`, `route_name`, `is_active`, `is_featured`, `rate_limit_per_min`, `usage_count`, `sort_order`) VALUES ('slug-generator', 'SEO URL Slug Generator', 'text', 'Convert article titles into clean lowercase hyphenated URL slugs.', 'tools.studio', 1, 0, 120, 0, 77);
INSERT INTO `tools` (`slug`, `name`, `category`, `description`, `route_name`, `is_active`, `is_featured`, `rate_limit_per_min`, `usage_count`, `sort_order`) VALUES ('reverse-text', 'Reverse Text & Words', 'text', 'Flip text character-by-character, word-by-word, or line-by-line.', 'tools.studio', 1, 0, 120, 0, 78);
INSERT INTO `tools` (`slug`, `name`, `category`, `description`, `route_name`, `is_active`, `is_featured`, `rate_limit_per_min`, `usage_count`, `sort_order`) VALUES ('remove-line-breaks', 'Remove Line Breaks', 'text', 'Join wrapped PDF or email paragraphs into clean single-line text.', 'tools.studio', 1, 0, 120, 0, 79);
INSERT INTO `tools` (`slug`, `name`, `category`, `description`, `route_name`, `is_active`, `is_featured`, `rate_limit_per_min`, `usage_count`, `sort_order`) VALUES ('extract-emails', 'Email Address Extractor', 'text', 'Extract all unique email addresses from raw text, logs, or documents.', 'tools.studio', 1, 0, 120, 0, 80);
INSERT INTO `tools` (`slug`, `name`, `category`, `description`, `route_name`, `is_active`, `is_featured`, `rate_limit_per_min`, `usage_count`, `sort_order`) VALUES ('extract-urls', 'URL & Link Extractor', 'text', 'Pull all HTTP/HTTPS links from messy HTML or plain text.', 'tools.studio', 1, 0, 120, 0, 81);
INSERT INTO `tools` (`slug`, `name`, `category`, `description`, `route_name`, `is_active`, `is_featured`, `rate_limit_per_min`, `usage_count`, `sort_order`) VALUES ('char-frequency', 'Character Frequency Counter', 'text', 'Inspect exact character distribution and whitespace counts in text.', 'tools.studio', 1, 0, 120, 0, 82);
INSERT INTO `tools` (`slug`, `name`, `category`, `description`, `route_name`, `is_active`, `is_featured`, `rate_limit_per_min`, `usage_count`, `sort_order`) VALUES ('markdown-preview', 'Live Markdown Previewer', 'text', 'Write Markdown and preview clean rendered HTML output side-by-side.', 'tools.studio', 1, 0, 120, 0, 83);
INSERT INTO `tools` (`slug`, `name`, `category`, `description`, `route_name`, `is_active`, `is_featured`, `rate_limit_per_min`, `usage_count`, `sort_order`) VALUES ('html-to-text', 'HTML Tag Stripper', 'text', 'Strip HTML tags cleanly to extract plain readable copy.', 'tools.studio', 1, 0, 120, 0, 84);
INSERT INTO `tools` (`slug`, `name`, `category`, `description`, `route_name`, `is_active`, `is_featured`, `rate_limit_per_min`, `usage_count`, `sort_order`) VALUES ('binary-text', 'Text to Binary / Hex Converter', 'text', 'Convert UTF-8 text into 8-bit binary or hexadecimal byte sequences.', 'tools.studio', 1, 0, 120, 0, 85);
INSERT INTO `tools` (`slug`, `name`, `category`, `description`, `route_name`, `is_active`, `is_featured`, `rate_limit_per_min`, `usage_count`, `sort_order`) VALUES ('morse-code', 'Morse Code Translator', 'text', 'Translate plain text into international Morse code and back.', 'tools.studio', 1, 0, 120, 0, 86);
INSERT INTO `tools` (`slug`, `name`, `category`, `description`, `route_name`, `is_active`, `is_featured`, `rate_limit_per_min`, `usage_count`, `sort_order`) VALUES ('add-prefix-suffix', 'Line Prefix & Suffix Tool', 'text', 'Prepend or append custom characters, quotes, or commas to every line.', 'tools.studio', 1, 0, 120, 0, 87);
INSERT INTO `tools` (`slug`, `name`, `category`, `description`, `route_name`, `is_active`, `is_featured`, `rate_limit_per_min`, `usage_count`, `sort_order`) VALUES ('calc-age', 'Age Calculator', 'calculator', 'Exact age in years, months, days, total hours, and next birthday countdown.', 'tools.calc.age', 1, 1, 120, 0, 88);
INSERT INTO `tools` (`slug`, `name`, `category`, `description`, `route_name`, `is_active`, `is_featured`, `rate_limit_per_min`, `usage_count`, `sort_order`) VALUES ('calc-emi', 'EMI & Loan Calculator', 'calculator', 'Calculate monthly loan EMI, total interest payable, and principal breakdown.', 'tools.calc.emi', 1, 1, 120, 0, 89);
INSERT INTO `tools` (`slug`, `name`, `category`, `description`, `route_name`, `is_active`, `is_featured`, `rate_limit_per_min`, `usage_count`, `sort_order`) VALUES ('calc-gst', 'GST & Tax Calculator', 'calculator', 'Compute inclusive or exclusive GST with instant CGST + SGST split.', 'tools.calc.gst', 1, 0, 120, 0, 90);
INSERT INTO `tools` (`slug`, `name`, `category`, `description`, `route_name`, `is_active`, `is_featured`, `rate_limit_per_min`, `usage_count`, `sort_order`) VALUES ('calc-sip', 'SIP & Wealth Calculator', 'calculator', 'Project mutual fund SIP returns, invested capital, and compounded wealth.', 'tools.calc.sip', 1, 0, 120, 0, 91);
INSERT INTO `tools` (`slug`, `name`, `category`, `description`, `route_name`, `is_active`, `is_featured`, `rate_limit_per_min`, `usage_count`, `sort_order`) VALUES ('calc-bmi', 'BMI & BMR Health Calculator', 'calculator', 'Check Body Mass Index, healthy weight range, and daily BMR calories.', 'tools.calc.bmi', 1, 0, 120, 0, 92);
INSERT INTO `tools` (`slug`, `name`, `category`, `description`, `route_name`, `is_active`, `is_featured`, `rate_limit_per_min`, `usage_count`, `sort_order`) VALUES ('calc-percentage', 'Percentage Calculator', 'calculator', 'Solve percentage of values, percentage change, and reverse ratios.', 'tools.calc.percentage', 1, 0, 120, 0, 93);
INSERT INTO `tools` (`slug`, `name`, `category`, `description`, `route_name`, `is_active`, `is_featured`, `rate_limit_per_min`, `usage_count`, `sort_order`) VALUES ('calc-units', 'Unit & Data Converter', 'calculator', 'Convert length, weight, temperature, speed, and digital storage.', 'tools.calc.units', 1, 0, 120, 0, 94);
INSERT INTO `tools` (`slug`, `name`, `category`, `description`, `route_name`, `is_active`, `is_featured`, `rate_limit_per_min`, `usage_count`, `sort_order`) VALUES ('calc-suite', 'All-in-One Calculators', 'calculator', 'Combined multi-tab workspace for EMI, GST, SIP, Percentage, BMI, and Units.', 'tools.calc.suite', 1, 0, 120, 0, 95);
INSERT INTO `tools` (`slug`, `name`, `category`, `description`, `route_name`, `is_active`, `is_featured`, `rate_limit_per_min`, `usage_count`, `sort_order`) VALUES ('discount-calc', 'Discount & Sale Price Calculator', 'calculator', 'Calculate final price after single or stacked percentage discounts.', 'tools.studio', 1, 0, 120, 0, 96);
INSERT INTO `tools` (`slug`, `name`, `category`, `description`, `route_name`, `is_active`, `is_featured`, `rate_limit_per_min`, `usage_count`, `sort_order`) VALUES ('margin-markup', 'Profit Margin & Markup Calculator', 'calculator', 'Compute gross margin %, markup %, and net profit from cost and revenue.', 'tools.studio', 1, 0, 120, 0, 97);
INSERT INTO `tools` (`slug`, `name`, `category`, `description`, `route_name`, `is_active`, `is_featured`, `rate_limit_per_min`, `usage_count`, `sort_order`) VALUES ('compound-interest', 'Compound Interest Calculator', 'calculator', 'Calculate compound growth across daily, monthly, quarterly, or annual rests.', 'tools.studio', 1, 0, 120, 0, 98);
INSERT INTO `tools` (`slug`, `name`, `category`, `description`, `route_name`, `is_active`, `is_featured`, `rate_limit_per_min`, `usage_count`, `sort_order`) VALUES ('fd-calculator', 'Fixed Deposit (FD) Calculator', 'calculator', 'Estimate FD maturity amount and interest earned across quarterly compounding.', 'tools.studio', 1, 0, 120, 0, 99);
INSERT INTO `tools` (`slug`, `name`, `category`, `description`, `route_name`, `is_active`, `is_featured`, `rate_limit_per_min`, `usage_count`, `sort_order`) VALUES ('tip-splitter', 'Bill & Tip Split Calculator', 'calculator', 'Split restaurant or group bills evenly with custom tip percentages.', 'tools.studio', 1, 0, 120, 0, 100);
INSERT INTO `tools` (`slug`, `name`, `category`, `description`, `route_name`, `is_active`, `is_featured`, `rate_limit_per_min`, `usage_count`, `sort_order`) VALUES ('date-diff', 'Date Difference Calculator', 'calculator', 'Count exact days, weeks, and business days between any two dates.', 'tools.studio', 1, 0, 120, 0, 101);
INSERT INTO `tools` (`slug`, `name`, `category`, `description`, `route_name`, `is_active`, `is_featured`, `rate_limit_per_min`, `usage_count`, `sort_order`) VALUES ('aspect-ratio', 'Aspect Ratio & Screen Calculator', 'calculator', 'Calculate proportional 16:9, 4:3, or custom video/image dimensions.', 'tools.studio', 1, 0, 120, 0, 102);
INSERT INTO `tools` (`slug`, `name`, `category`, `description`, `route_name`, `is_active`, `is_featured`, `rate_limit_per_min`, `usage_count`, `sort_order`) VALUES ('land-area-converter', 'Land Area Converter (Bigha/Acre)', 'calculator', 'Convert land between bigha, gaj, guntha, cent, acre, hectare, and sq ft.', 'tools.studio', 1, 0, 120, 0, 103);
INSERT INTO `tools` (`slug`, `name`, `category`, `description`, `route_name`, `is_active`, `is_featured`, `rate_limit_per_min`, `usage_count`, `sort_order`) VALUES ('number-to-words', 'Number to Words (Indian & Intl)', 'calculator', 'Write any number or rupee amount in words: lakh/crore and million/billion.', 'tools.studio', 1, 0, 120, 0, 104);
INSERT INTO `tools` (`slug`, `name`, `category`, `description`, `route_name`, `is_active`, `is_featured`, `rate_limit_per_min`, `usage_count`, `sort_order`) VALUES ('ppf-calculator', 'PPF Calculator (Public Provident Fund)', 'government', 'Calculate 15-year PPF maturity amount, total deposit, and tax-free interest.', 'tools.studio', 1, 1, 120, 0, 105);
INSERT INTO `tools` (`slug`, `name`, `category`, `description`, `route_name`, `is_active`, `is_featured`, `rate_limit_per_min`, `usage_count`, `sort_order`) VALUES ('nsc-calculator', 'NSC Calculator', 'government', 'Calculate National Savings Certificate 5-year maturity and compounded interest.', 'tools.studio', 1, 0, 120, 0, 106);
INSERT INTO `tools` (`slug`, `name`, `category`, `description`, `route_name`, `is_active`, `is_featured`, `rate_limit_per_min`, `usage_count`, `sort_order`) VALUES ('time-deposit', 'Post Office Time Deposit', 'government', 'Calculate maturity for 1, 2, 3, or 5-year Post Office TD accounts.', 'tools.studio', 1, 0, 120, 0, 107);
INSERT INTO `tools` (`slug`, `name`, `category`, `description`, `route_name`, `is_active`, `is_featured`, `rate_limit_per_min`, `usage_count`, `sort_order`) VALUES ('kisan-vikas-patra', 'Kisan Vikas Patra (KVP)', 'government', 'Calculate when your Kisan Vikas Patra investment doubles at current rates.', 'tools.studio', 1, 0, 120, 0, 108);
INSERT INTO `tools` (`slug`, `name`, `category`, `description`, `route_name`, `is_active`, `is_featured`, `rate_limit_per_min`, `usage_count`, `sort_order`) VALUES ('calorie-calculator', 'Daily Calorie (TDEE) Calculator', 'health', 'Calculate daily calorie needs based on age, gender, height, weight, and activity.', 'tools.studio', 1, 0, 120, 0, 109);
INSERT INTO `tools` (`slug`, `name`, `category`, `description`, `route_name`, `is_active`, `is_featured`, `rate_limit_per_min`, `usage_count`, `sort_order`) VALUES ('body-fat-calculator', 'Body Fat % (US Navy Method)', 'health', 'Estimate body fat percentage using waist, neck, hip, and height measurements.', 'tools.studio', 1, 0, 120, 0, 110);
INSERT INTO `tools` (`slug`, `name`, `category`, `description`, `route_name`, `is_active`, `is_featured`, `rate_limit_per_min`, `usage_count`, `sort_order`) VALUES ('ideal-weight-calculator', 'Ideal Body Weight Calculator', 'health', 'Find your ideal body weight range using Devine and Robinson formulas.', 'tools.studio', 1, 0, 120, 0, 111);
INSERT INTO `tools` (`slug`, `name`, `category`, `description`, `route_name`, `is_active`, `is_featured`, `rate_limit_per_min`, `usage_count`, `sort_order`) VALUES ('water-intake', 'Daily Water Intake Calculator', 'health', 'Calculate recommended daily water intake in litres based on weight and exercise.', 'tools.studio', 1, 0, 120, 0, 112);
INSERT INTO `tools` (`slug`, `name`, `category`, `description`, `route_name`, `is_active`, `is_featured`, `rate_limit_per_min`, `usage_count`, `sort_order`) VALUES ('pregnancy-due-date', 'Pregnancy Due Date Calculator', 'health', 'Estimate due date and current trimester from last menstrual period (LMP).', 'tools.studio', 1, 0, 120, 0, 113);
INSERT INTO `tools` (`slug`, `name`, `category`, `description`, `route_name`, `is_active`, `is_featured`, `rate_limit_per_min`, `usage_count`, `sort_order`) VALUES ('cgpa-to-percentage', 'CGPA to Percentage Converter', 'student', 'Convert 10-point CGPA to percentage for CBSE, VTU, Anna, and Mumbai Univ.', 'tools.studio', 1, 1, 120, 0, 114);
INSERT INTO `tools` (`slug`, `name`, `category`, `description`, `route_name`, `is_active`, `is_featured`, `rate_limit_per_min`, `usage_count`, `sort_order`) VALUES ('gpa-calculator', 'Semester GPA Calculator', 'student', 'Calculate weighted GPA from course grades and credit hours.', 'tools.studio', 1, 0, 120, 0, 115);
INSERT INTO `tools` (`slug`, `name`, `category`, `description`, `route_name`, `is_active`, `is_featured`, `rate_limit_per_min`, `usage_count`, `sort_order`) VALUES ('exam-countdown', 'Exam Countdown Planner', 'student', 'Track days and weeks remaining until your upcoming exam date.', 'tools.studio', 1, 0, 120, 0, 116);
INSERT INTO `tools` (`slug`, `name`, `category`, `description`, `route_name`, `is_active`, `is_featured`, `rate_limit_per_min`, `usage_count`, `sort_order`) VALUES ('gst-invoice-generator', 'GST Tax Invoice Generator', 'documents', 'Create GST tax invoices with CGST/SGST or IGST worked out cleanly.', 'tools.studio', 1, 1, 120, 0, 117);
INSERT INTO `tools` (`slug`, `name`, `category`, `description`, `route_name`, `is_active`, `is_featured`, `rate_limit_per_min`, `usage_count`, `sort_order`) VALUES ('quotation-generator', 'Quotation & Estimate Builder', 'documents', 'Build clean client quotations and proforma estimates with tax.', 'tools.studio', 1, 0, 120, 0, 118);
INSERT INTO `tools` (`slug`, `name`, `category`, `description`, `route_name`, `is_active`, `is_featured`, `rate_limit_per_min`, `usage_count`, `sort_order`) VALUES ('delivery-challan-generator', 'Delivery Challan Generator', 'documents', 'Generate GST delivery challans for job work, approval, or stock transfers.', 'tools.studio', 1, 0, 120, 0, 119);
INSERT INTO `tools` (`slug`, `name`, `category`, `description`, `route_name`, `is_active`, `is_featured`, `rate_limit_per_min`, `usage_count`, `sort_order`) VALUES ('rent-receipt-generator', 'HRA Rent Receipt Generator', 'documents', 'Generate monthly/quarterly HRA rent receipts with landlord PAN details.', 'tools.studio', 1, 0, 120, 0, 120);
INSERT INTO `tools` (`slug`, `name`, `category`, `description`, `route_name`, `is_active`, `is_featured`, `rate_limit_per_min`, `usage_count`, `sort_order`) VALUES ('scientific-calc', 'Expression & Math Evaluator', 'maths', 'Evaluate arithmetic, powers, roots, and trig expressions cleanly.', 'tools.studio', 1, 0, 120, 0, 121);
INSERT INTO `tools` (`slug`, `name`, `category`, `description`, `route_name`, `is_active`, `is_featured`, `rate_limit_per_min`, `usage_count`, `sort_order`) VALUES ('statistics-calculator', 'Statistics Calculator (Mean/SD)', 'maths', 'Compute mean, median, mode, variance, and standard deviation for any dataset.', 'tools.studio', 1, 0, 120, 0, 122);
INSERT INTO `tools` (`slug`, `name`, `category`, `description`, `route_name`, `is_active`, `is_featured`, `rate_limit_per_min`, `usage_count`, `sort_order`) VALUES ('fraction-calculator', 'Fraction & Simplifier Calculator', 'maths', 'Add, subtract, multiply, divide, and simplify fractions with decimal output.', 'tools.studio', 1, 0, 120, 0, 123);
INSERT INTO `tools` (`slug`, `name`, `category`, `description`, `route_name`, `is_active`, `is_featured`, `rate_limit_per_min`, `usage_count`, `sort_order`) VALUES ('quadratic-equation-solver', 'Quadratic Equation Solver', 'maths', 'Solve ax² + bx + c = 0 with discriminant, nature of roots, and exact roots.', 'tools.studio', 1, 0, 120, 0, 124);
INSERT INTO `tools` (`slug`, `name`, `category`, `description`, `route_name`, `is_active`, `is_featured`, `rate_limit_per_min`, `usage_count`, `sort_order`) VALUES ('pan-validator', 'PAN Format & Holder Decoder', 'india', 'Check PAN format and decode holder type from the 4th letter (format only).', 'tools.studio', 1, 1, 120, 0, 125);
INSERT INTO `tools` (`slug`, `name`, `category`, `description`, `route_name`, `is_active`, `is_featured`, `rate_limit_per_min`, `usage_count`, `sort_order`) VALUES ('gstin-validator', 'GSTIN Format & State Decoder', 'india', 'Validate GSTIN format, check digit, state code, and embedded PAN.', 'tools.studio', 1, 1, 120, 0, 126);
INSERT INTO `tools` (`slug`, `name`, `category`, `description`, `route_name`, `is_active`, `is_featured`, `rate_limit_per_min`, `usage_count`, `sort_order`) VALUES ('aadhaar-validator', 'Aadhaar Verhoeff Format Checker', 'india', 'Verify 12-digit Aadhaar format and Verhoeff check digit with masked output.', 'tools.studio', 1, 0, 120, 0, 127);
INSERT INTO `tools` (`slug`, `name`, `category`, `description`, `route_name`, `is_active`, `is_featured`, `rate_limit_per_min`, `usage_count`, `sort_order`) VALUES ('ifsc-code-validator', 'IFSC Format & Bank Code Parser', 'india', 'Validate 11-character RBI IFSC format and decode bank & branch codes.', 'tools.studio', 1, 0, 120, 0, 128);
INSERT INTO `tools` (`slug`, `name`, `category`, `description`, `route_name`, `is_active`, `is_featured`, `rate_limit_per_min`, `usage_count`, `sort_order`) VALUES ('typing-english', 'English Typing Test', 'typing', 'Real-time WPM, Raw WPM, accuracy tracking, and global SQL leaderboard.', 'tools.typing.english', 1, 1, 60, 0, 129);
INSERT INTO `tools` (`slug`, `name`, `category`, `description`, `route_name`, `is_active`, `is_featured`, `rate_limit_per_min`, `usage_count`, `sort_order`) VALUES ('typing-hindi', 'Hindi Typing Test (हिन्दी)', 'typing', 'Practice Devanagari Unicode Hindi typing with live WPM, accuracy, and error highlighting.', 'tools.typing.hindi', 1, 1, 60, 0, 130);
INSERT INTO `tools` (`slug`, `name`, `category`, `description`, `route_name`, `is_active`, `is_featured`, `rate_limit_per_min`, `usage_count`, `sort_order`) VALUES ('typing-game', 'Typing Speed Arcade Game', 'typing', 'Fast-paced English & Hindi word-sprint typing game with live combo multipliers and streak score.', 'tools.typing.game', 1, 1, 60, 0, 131);
INSERT INTO `tools` (`slug`, `name`, `category`, `description`, `route_name`, `is_active`, `is_featured`, `rate_limit_per_min`, `usage_count`, `sort_order`) VALUES ('digital-alarm', 'Digital Alarm & Clock Studio', 'typing', 'Full-featured digital clock with multiple custom alarms, snooze, and Web Audio chimes.', 'tools.utility.alarm', 1, 1, 120, 0, 132);
INSERT INTO `tools` (`slug`, `name`, `category`, `description`, `route_name`, `is_active`, `is_featured`, `rate_limit_per_min`, `usage_count`, `sort_order`) VALUES ('qr-generator', 'QR Code Studio', 'typing', 'Generate crisp SVG QR codes for URLs, Wi-Fi, or text with custom Coco palettes.', 'tools.utility.qr', 1, 1, 60, 0, 133);
INSERT INTO `tools` (`slug`, `name`, `category`, `description`, `route_name`, `is_active`, `is_featured`, `rate_limit_per_min`, `usage_count`, `sort_order`) VALUES ('pomodoro-timer', 'Pomodoro Focus Timer', 'typing', 'Distraction-free 25/5 minute focus timer with session counter.', 'tools.studio', 1, 0, 120, 0, 134);
INSERT INTO `tools` (`slug`, `name`, `category`, `description`, `route_name`, `is_active`, `is_featured`, `rate_limit_per_min`, `usage_count`, `sort_order`) VALUES ('stopwatch-timer', 'Stopwatch & Lap Timer', 'typing', 'Millisecond-accurate stopwatch with lap recording and CSV export.', 'tools.studio', 1, 0, 120, 0, 135);
INSERT INTO `tools` (`slug`, `name`, `category`, `description`, `route_name`, `is_active`, `is_featured`, `rate_limit_per_min`, `usage_count`, `sort_order`) VALUES ('countdown-timer', 'Custom Countdown Timer', 'typing', 'Set any minutes/seconds countdown with visual progress bar.', 'tools.studio', 1, 0, 120, 0, 136);
INSERT INTO `tools` (`slug`, `name`, `category`, `description`, `route_name`, `is_active`, `is_featured`, `rate_limit_per_min`, `usage_count`, `sort_order`) VALUES ('random-picker', 'Random Name & Number Picker', 'typing', 'Pick random winners from a list, roll dice, or generate random ranges.', 'tools.studio', 1, 0, 120, 0, 137);
INSERT INTO `tools` (`slug`, `name`, `category`, `description`, `route_name`, `is_active`, `is_featured`, `rate_limit_per_min`, `usage_count`, `sort_order`) VALUES ('scratchpad-notes', 'Local Markdown Scratchpad', 'typing', 'Auto-saved browser scratchpad for quick notes, snippets, and checklists.', 'tools.studio', 1, 0, 120, 0, 138);
INSERT INTO `tools` (`slug`, `name`, `category`, `description`, `route_name`, `is_active`, `is_featured`, `rate_limit_per_min`, `usage_count`, `sort_order`) VALUES ('invoice-builder', 'Quick Invoice & Receipt Builder', 'typing', 'Create a clean printable invoice with line items, GST/tax, and PDF print.', 'tools.studio', 1, 0, 120, 0, 139);
INSERT INTO `tools` (`slug`, `name`, `category`, `description`, `route_name`, `is_active`, `is_featured`, `rate_limit_per_min`, `usage_count`, `sort_order`) VALUES ('world-clock', 'World Timezone Converter', 'typing', 'Compare current times across IST, UTC, EST, PST, GMT, and JST.', 'tools.studio', 1, 0, 120, 0, 140);

-- Video & Media Studio Tools
INSERT INTO `tools` (`slug`, `name`, `category`, `description`, `route_name`, `is_active`, `is_featured`, `rate_limit_per_min`, `usage_count`, `sort_order`) VALUES ('video-audio-downloader', 'Video & Audio Downloader', 'video', 'Download permitted public-domain or authorized media into MP4 (1080p-360p) or MP3 (192kbps) via yt-dlp & FFmpeg.', 'tools.video.downloader', 1, 1, 15, 0, 1);
INSERT INTO `tools` (`slug`, `name`, `category`, `description`, `route_name`, `is_active`, `is_featured`, `rate_limit_per_min`, `usage_count`, `sort_order`) VALUES ('youtube-video-tool', 'YouTube Video Tool', 'video', 'Inspect YouTube Data API metadata, open YouTube Studio for your uploads, and convert authorized videos to MP4/MP3.', 'tools.video.youtube', 1, 1, 15, 0, 2);
INSERT INTO `tools` (`slug`, `name`, `category`, `description`, `route_name`, `is_active`, `is_featured`, `rate_limit_per_min`, `usage_count`, `sort_order`) VALUES ('instagram-video-tool', 'Instagram Video Tool', 'video', 'Connect Instagram Professional accounts via Meta Graph OAuth, inspect Reel/Post metadata, and convert authorized videos.', 'tools.video.instagram', 1, 1, 15, 0, 2);
INSERT INTO `tools` (`slug`, `name`, `category`, `description`, `route_name`, `is_active`, `is_featured`, `rate_limit_per_min`, `usage_count`, `sort_order`) VALUES ('og-tag-generator', 'Open Graph Meta Tag Generator', 'seo', 'Generate Facebook, LinkedIn, and WhatsApp Open Graph meta tags with live preview.', 'tools.studio', 1, 1, 120, 0, 141);
INSERT INTO `tools` (`slug`, `name`, `category`, `description`, `route_name`, `is_active`, `is_featured`, `rate_limit_per_min`, `usage_count`, `sort_order`) VALUES ('faq-schema-generator', 'FAQPage JSON-LD Schema Generator', 'seo', 'Build Google Rich Results FAQPage structured data JSON-LD from Q&A pairs.', 'tools.studio', 1, 1, 120, 0, 142);
INSERT INTO `tools` (`slug`, `name`, `category`, `description`, `route_name`, `is_active`, `is_featured`, `rate_limit_per_min`, `usage_count`, `sort_order`) VALUES ('local-business-schema', 'LocalBusiness Schema Generator', 'seo', 'Create USA & India LocalBusiness JSON-LD structured data for Google Maps & local SEO.', 'tools.studio', 1, 0, 120, 0, 143);
INSERT INTO `tools` (`slug`, `name`, `category`, `description`, `route_name`, `is_active`, `is_featured`, `rate_limit_per_min`, `usage_count`, `sort_order`) VALUES ('breadcrumb-schema', 'BreadcrumbList Schema Generator', 'seo', 'Generate BreadcrumbList JSON-LD structured data for cleaner Google SERP breadcrumbs.', 'tools.studio', 1, 0, 120, 0, 144);
INSERT INTO `tools` (`slug`, `name`, `category`, `description`, `route_name`, `is_active`, `is_featured`, `rate_limit_per_min`, `usage_count`, `sort_order`) VALUES ('heading-analyzer', 'H1-H6 Heading Structure Analyzer', 'seo', 'Audit HTML heading hierarchy (H1-H6) to catch skipped levels and multiple H1 tags.', 'tools.studio', 1, 0, 120, 0, 145);
INSERT INTO `tools` (`slug`, `name`, `category`, `description`, `route_name`, `is_active`, `is_featured`, `rate_limit_per_min`, `usage_count`, `sort_order`) VALUES ('readability-checker', 'Flesch-Kincaid Readability Checker', 'seo', 'Measure Flesch Reading Ease, grade level, and sentence length for US & global SEO.', 'tools.studio', 1, 1, 120, 0, 146);
INSERT INTO `tools` (`slug`, `name`, `category`, `description`, `route_name`, `is_active`, `is_featured`, `rate_limit_per_min`, `usage_count`, `sort_order`) VALUES ('redirect-generator', '301 Redirect Generator (.htaccess & Nginx)', 'seo', 'Generate clean Apache .htaccess and Nginx 301 permanent redirect rules without loops.', 'tools.studio', 1, 0, 120, 0, 147);
INSERT INTO `tools` (`slug`, `name`, `category`, `description`, `route_name`, `is_active`, `is_featured`, `rate_limit_per_min`, `usage_count`, `sort_order`) VALUES ('image-webp-converter', 'JPG / PNG to WebP Optimizer', 'image', 'Convert JPG and PNG images to lightweight WebP in-browser for faster Core Web Vitals.', 'tools.studio', 1, 1, 120, 0, 148);
INSERT INTO `tools` (`slug`, `name`, `category`, `description`, `route_name`, `is_active`, `is_featured`, `rate_limit_per_min`, `usage_count`, `sort_order`) VALUES ('image-exif-stripper', 'EXIF & Metadata Privacy Stripper', 'image', 'Remove GPS location, camera model, and EXIF metadata from photos locally in your browser.', 'tools.studio', 1, 0, 120, 0, 149);
INSERT INTO `tools` (`slug`, `name`, `category`, `description`, `route_name`, `is_active`, `is_featured`, `rate_limit_per_min`, `usage_count`, `sort_order`) VALUES ('image-watermark', 'Image Text Watermark Studio', 'image', 'Stamp custom text watermarks onto photos locally with adjustable opacity and position.', 'tools.studio', 1, 0, 120, 0, 150);
INSERT INTO `tools` (`slug`, `name`, `category`, `description`, `route_name`, `is_active`, `is_featured`, `rate_limit_per_min`, `usage_count`, `sort_order`) VALUES ('image-rotate-flip', 'Image Rotate & Flip Studio', 'image', 'Rotate images 90, 180, or 270 degrees or flip horizontally/vertically in-browser.', 'tools.studio', 1, 0, 120, 0, 151);
INSERT INTO `tools` (`slug`, `name`, `category`, `description`, `route_name`, `is_active`, `is_featured`, `rate_limit_per_min`, `usage_count`, `sort_order`) VALUES ('passport-photo-resizer', 'Passport & Visa Photo Resizer (IN/US)', 'image', 'Resize photos to India 35x45mm (413x531px) or US 2x2 inch (600x600px) passport specs.', 'tools.studio', 1, 1, 120, 0, 152);
INSERT INTO `tools` (`slug`, `name`, `category`, `description`, `route_name`, `is_active`, `is_featured`, `rate_limit_per_min`, `usage_count`, `sort_order`) VALUES ('pdf-page-estimator', 'PDF & Print Page Size Estimator', 'image', 'Estimate A4, US Letter, and Legal PDF page counts and word density before exporting.', 'tools.studio', 1, 0, 120, 0, 153);
INSERT INTO `tools` (`slug`, `name`, `category`, `description`, `route_name`, `is_active`, `is_featured`, `rate_limit_per_min`, `usage_count`, `sort_order`) VALUES ('ssy-calculator', 'Sukanya Samriddhi Yojana (SSY) Calculator', 'government', 'Project 21-year SSY maturity corpus and annual tax-free interest for girl child savings.', 'tools.studio', 1, 1, 120, 0, 154);
INSERT INTO `tools` (`slug`, `name`, `category`, `description`, `route_name`, `is_active`, `is_featured`, `rate_limit_per_min`, `usage_count`, `sort_order`) VALUES ('epf-calculator', 'EPF (Employee Provident Fund) Calculator', 'government', 'Estimate EPF retirement corpus from basic salary, employee/employer share, and interest.', 'tools.studio', 1, 0, 120, 0, 155);
INSERT INTO `tools` (`slug`, `name`, `category`, `description`, `route_name`, `is_active`, `is_featured`, `rate_limit_per_min`, `usage_count`, `sort_order`) VALUES ('nps-calculator', 'NPS Retirement & Pension Calculator', 'government', 'Calculate National Pension System corpus, 60% lump sum, and monthly annuity.', 'tools.studio', 1, 0, 120, 0, 156);
INSERT INTO `tools` (`slug`, `name`, `category`, `description`, `route_name`, `is_active`, `is_featured`, `rate_limit_per_min`, `usage_count`, `sort_order`) VALUES ('indian-income-tax-calculator', 'India Income Tax Calculator (New vs Old)', 'india', 'Compare FY 2025-26 / AY 2026-27 New Tax Regime vs Old Regime with 87A rebate & cess.', 'tools.studio', 1, 1, 120, 0, 157);
INSERT INTO `tools` (`slug`, `name`, `category`, `description`, `route_name`, `is_active`, `is_featured`, `rate_limit_per_min`, `usage_count`, `sort_order`) VALUES ('hra-exemption-calculator', 'HRA Tax Exemption Calculator (Sec 10(13A))', 'india', 'Calculate House Rent Allowance tax exemption for Metro and Non-Metro cities in India.', 'tools.studio', 1, 0, 120, 0, 158);
INSERT INTO `tools` (`slug`, `name`, `category`, `description`, `route_name`, `is_active`, `is_featured`, `rate_limit_per_min`, `usage_count`, `sort_order`) VALUES ('gratuity-calculator', 'India Gratuity Calculator (15/26 Formula)', 'india', 'Estimate tax-exempt gratuity payout based on last drawn basic+DA and years of service.', 'tools.studio', 1, 0, 120, 0, 159);
INSERT INTO `tools` (`slug`, `name`, `category`, `description`, `route_name`, `is_active`, `is_featured`, `rate_limit_per_min`, `usage_count`, `sort_order`) VALUES ('upi-qr-generator', 'UPI Payment Link & QR Code Generator', 'india', 'Create BHIM / GPay / PhonePe UPI deep links (upi://pay) with instant QR preview.', 'tools.studio', 1, 1, 120, 0, 160);
INSERT INTO `tools` (`slug`, `name`, `category`, `description`, `route_name`, `is_active`, `is_featured`, `rate_limit_per_min`, `usage_count`, `sort_order`) VALUES ('pincode-state-decoder', 'India PIN Code Zone & State Decoder', 'india', 'Decode 6-digit Indian PIN codes into postal zone, circle, and state/UT region.', 'tools.studio', 1, 0, 120, 0, 161);
INSERT INTO `tools` (`slug`, `name`, `category`, `description`, `route_name`, `is_active`, `is_featured`, `rate_limit_per_min`, `usage_count`, `sort_order`) VALUES ('us-sales-tax-calculator', 'US Sales Tax Calculator', 'usa', 'Calculate US state and local sales tax, pre-tax subtotal, and total checkout price.', 'tools.studio', 1, 1, 120, 0, 162);
INSERT INTO `tools` (`slug`, `name`, `category`, `description`, `route_name`, `is_active`, `is_featured`, `rate_limit_per_min`, `usage_count`, `sort_order`) VALUES ('us-salary-hourly-converter', 'US Salary to Hourly Wage Calculator', 'usa', 'Convert annual US salary to hourly, weekly, biweekly, and monthly gross pay.', 'tools.studio', 1, 1, 120, 0, 163);
INSERT INTO `tools` (`slug`, `name`, `category`, `description`, `route_name`, `is_active`, `is_featured`, `rate_limit_per_min`, `usage_count`, `sort_order`) VALUES ('us-mortgage-calculator', 'US Mortgage & PITI Calculator', 'usa', 'Estimate monthly US home mortgage payment including principal, interest, property tax, and HOA.', 'tools.studio', 1, 0, 120, 0, 164);
INSERT INTO `tools` (`slug`, `name`, `category`, `description`, `route_name`, `is_active`, `is_featured`, `rate_limit_per_min`, `usage_count`, `sort_order`) VALUES ('us-401k-calculator', 'US 401(k) Retirement Calculator', 'usa', 'Project 401(k) retirement balance with employee contributions, employer match, and compounding.', 'tools.studio', 1, 0, 120, 0, 165);
INSERT INTO `tools` (`slug`, `name`, `category`, `description`, `route_name`, `is_active`, `is_featured`, `rate_limit_per_min`, `usage_count`, `sort_order`) VALUES ('us-freelance-1099-tax', 'US 1099 Self-Employment Tax Estimator', 'usa', 'Estimate 15.3% Social Security & Medicare SE tax and quarterly IRS estimated payments.', 'tools.studio', 1, 0, 120, 0, 166);
INSERT INTO `tools` (`slug`, `name`, `category`, `description`, `route_name`, `is_active`, `is_featured`, `rate_limit_per_min`, `usage_count`, `sort_order`) VALUES ('us-zip-state-lookup', 'US State & ZIP Code Prefix Reference', 'usa', 'Look up USPS 2-letter state abbreviations, ZIP code prefix ranges, and primary timezones.', 'tools.studio', 1, 0, 120, 0, 167);

-- Video Tool Default Settings
INSERT INTO `system_settings` (`key`, `value`, `type`) VALUES ('video_max_upload_mb', '100', 'integer');
INSERT INTO `system_settings` (`key`, `value`, `type`) VALUES ('video_rate_limit_per_min', '15', 'integer');

-- Video Processing & OAuth Tables
DROP TABLE IF EXISTS `video_processing_jobs`;
CREATE TABLE `video_processing_jobs` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `uuid` CHAR(36) NOT NULL,
    `user_id` BIGINT UNSIGNED NULL,
    `session_id` VARCHAR(120) NULL,
    `platform` VARCHAR(30) NOT NULL,
    `action` VARCHAR(40) NOT NULL,
    `source_url` VARCHAR(500) NULL,
    `external_media_id` VARCHAR(120) NULL,
    `original_filename` VARCHAR(255) NULL,
    `input_path` VARCHAR(500) NULL,
    `output_path` VARCHAR(500) NULL,
    `output_format` VARCHAR(16) NULL,
    `resolution` VARCHAR(20) NOT NULL DEFAULT 'original',
    `file_size_bytes` BIGINT UNSIGNED NOT NULL DEFAULT 0,
    `output_size_bytes` BIGINT UNSIGNED NOT NULL DEFAULT 0,
    `status` VARCHAR(24) NOT NULL DEFAULT 'queued',
    `progress` TINYINT UNSIGNED NOT NULL DEFAULT 0,
    `metadata_json` JSON NULL,
    `error_message` TEXT NULL,
    `expires_at` TIMESTAMP NULL DEFAULT NULL,
    `ip_address` VARCHAR(45) NULL,
    `created_at` TIMESTAMP NULL DEFAULT NULL,
    `updated_at` TIMESTAMP NULL DEFAULT NULL,
    PRIMARY KEY (`id`),
    UNIQUE KEY `video_processing_jobs_uuid_unique` (`uuid`),
    KEY `video_processing_jobs_session_id_index` (`session_id`),
    KEY `video_processing_jobs_platform_index` (`platform`),
    KEY `video_processing_jobs_external_media_id_index` (`external_media_id`),
    KEY `video_processing_jobs_status_index` (`status`),
    KEY `video_processing_jobs_expires_at_index` (`expires_at`),
    CONSTRAINT `video_processing_jobs_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `platform_oauth_tokens`;
CREATE TABLE `platform_oauth_tokens` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `user_id` BIGINT UNSIGNED NULL,
    `session_id` VARCHAR(120) NULL,
    `platform` VARCHAR(30) NOT NULL,
    `account_id` VARCHAR(120) NULL,
    `username` VARCHAR(120) NULL,
    `access_token` TEXT NOT NULL,
    `scopes` VARCHAR(255) NULL,
    `expires_at` TIMESTAMP NULL DEFAULT NULL,
    `created_at` TIMESTAMP NULL DEFAULT NULL,
    `updated_at` TIMESTAMP NULL DEFAULT NULL,
    PRIMARY KEY (`id`),
    KEY `platform_oauth_tokens_session_id_index` (`session_id`),
    KEY `platform_oauth_tokens_platform_index` (`platform`),
    CONSTRAINT `platform_oauth_tokens_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `page_visits`;
CREATE TABLE `page_visits` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `session_id` VARCHAR(120) NULL,
    `path` VARCHAR(255) NOT NULL,
    `referrer_host` VARCHAR(120) NOT NULL DEFAULT 'Direct',
    `device_type` VARCHAR(20) NOT NULL DEFAULT 'Desktop',
    `ip_hash` VARCHAR(64) NULL,
    `user_agent` VARCHAR(255) NULL,
    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    KEY `page_visits_session_id_index` (`session_id`),
    KEY `page_visits_path_index` (`path`),
    KEY `page_visits_referrer_host_index` (`referrer_host`),
    KEY `page_visits_device_type_index` (`device_type`),
    KEY `page_visits_ip_hash_index` (`ip_hash`),
    KEY `page_visits_created_at_index` (`created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

SET FOREIGN_KEY_CHECKS = 1;
npx shadcn@latest add landing-01