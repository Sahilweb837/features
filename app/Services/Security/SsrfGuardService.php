<?php

namespace App\Services\Security;

use InvalidArgumentException;

class SsrfGuardService
{
    /**
     * Validate that a URL uses http/https and does not resolve to private/loopback/reserved IPs.
     */
    public function validateAndNormalizeUrl(string $rawUrl): string
    {
        $url = trim($rawUrl);
        if (! preg_match('#^https?://#i', $url)) {
            $url = 'https://' . $url;
        }

        $parts = parse_url($url);
        if (! $parts || empty($parts['scheme']) || empty($parts['host'])) {
            throw new InvalidArgumentException('Please enter a valid http:// or https:// URL.');
        }

        $scheme = strtolower($parts['scheme']);
        if (! in_array($scheme, ['http', 'https'], true)) {
            throw new InvalidArgumentException('Only HTTP and HTTPS protocols are permitted.');
        }

        $host = strtolower($parts['host']);
        if (in_array($host, ['localhost', 'localhost.localdomain'], true)) {
            throw new InvalidArgumentException('Localhost targets are blocked for security.');
        }

        // Reject raw private/reserved IPv4 or IPv6 literals directly
        if (filter_var($host, FILTER_VALIDATE_IP)) {
            if (! $this->isPublicIp($host)) {
                throw new InvalidArgumentException('Private or reserved IP addresses are not permitted.');
            }
            return $url;
        }

        $records = @dns_get_record($host, DNS_A | DNS_AAAA);
        if (! $records || count($records) === 0) {
            // Fallback to gethostbyname for hosts without full DNS_AAAA support
            $resolved = gethostbyname($host);
            if ($resolved === $host || ! filter_var($resolved, FILTER_VALIDATE_IP) || ! $this->isPublicIp($resolved)) {
                throw new InvalidArgumentException('Domain could not be resolved to a valid public IP address.');
            }
            return $url;
        }

        foreach ($records as $record) {
            $ip = $record['ip'] ?? $record['ipv6'] ?? null;
            if ($ip && ! $this->isPublicIp($ip)) {
                throw new InvalidArgumentException('Target resolves to a restricted internal network address.');
            }
        }

        return $url;
    }

    public function isPublicIp(string $ip): bool
    {
        return filter_var(
            $ip,
            FILTER_VALIDATE_IP,
            FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE
        ) !== false;
    }

    /**
     * Resolve a valid CA certificate bundle path for Guzzle/cURL on Windows/XAMPP and Linux.
     */
    public function caVerifyOption(): string|bool
    {
        $candidates = array_filter([
            ini_get('curl.cainfo') ?: null,
            ini_get('openssl.cafile') ?: null,
            'C:\\xampp\\apache\\bin\\curl-ca-bundle.crt',
            'C:\\xampp\\php\\extras\\ssl\\cacert.pem',
            '/etc/ssl/certs/ca-certificates.crt',
            '/etc/pki/tls/certs/ca-bundle.crt',
        ]);

        foreach ($candidates as $path) {
            if (is_string($path) && is_file($path)) {
                return $path;
            }
        }

        return true;
    }
}
