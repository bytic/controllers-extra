<?php

declare(strict_types=1);

namespace ByTIC\Controllers\Behaviors;

use Symfony\Component\HttpKernel\Exception\AccessDeniedHttpException;

/**
 * Protects actions that change data against requests started by another site (CSRF).
 *
 * The browser itself says where a request comes from, so links and forms need no token. Links typed
 * by hand, bookmarks and clients that send none of these headers keep working.
 */
trait BlocksCrossSiteRequests
{
    /**
     * Call it first in every action that changes data.
     */
    protected function denyCrossSiteRequest(): void
    {
        if ($this->isCrossSiteRequest()) {
            throw new AccessDeniedHttpException('This action cannot be started from another site.');
        }
    }

    private function isCrossSiteRequest(): bool
    {
        $site = $_SERVER['HTTP_SEC_FETCH_SITE'] ?? null;
        if ($site !== null) {
            return $site === 'cross-site';
        }

        // Older browsers, and sites without HTTPS
        $source = $_SERVER['HTTP_ORIGIN'] ?? $_SERVER['HTTP_REFERER'] ?? null;
        if ($source === null) {
            return false;
        }

        // Behind a proxy the original host can be in X-Forwarded-Host. A page cannot set that header.
        $hosts = explode(',', ($_SERVER['HTTP_HOST'] ?? '') . ',' . ($_SERVER['HTTP_X_FORWARDED_HOST'] ?? ''));
        $hosts = array_filter(array_map(
            static fn ($host) => strtolower((string) preg_replace('/:\d+$/', '', trim($host))),
            $hosts
        ));

        if ($hosts === []) {
            return false;
        }

        // "null" is the origin of a sandboxed or local page, and has no host
        $sourceHost = strtolower((string) parse_url($source, PHP_URL_HOST));
        foreach ($hosts as $host) {
            if ($sourceHost !== '' && $this->isSameSiteHost($sourceHost, $host)) {
                return false;
            }
        }

        return true;
    }

    /**
     * Subdomains count as the same site, as they do for browsers: www.example.com and
     * admin.example.com, but not one.co.uk and two.co.uk.
     */
    private function isSameSiteHost(string $first, string $second): bool
    {
        if ($first === $second || str_ends_with($first, '.' . $second) || str_ends_with($second, '.' . $first)) {
            return true;
        }
        $parent = (string) preg_replace('/^[^.]+\./', '', $first);

        return !filter_var($first, FILTER_VALIDATE_IP)
            && preg_match('/^[^.]{4,}\./', $parent) === 1
            && $parent === preg_replace('/^[^.]+\./', '', $second);
    }
}
