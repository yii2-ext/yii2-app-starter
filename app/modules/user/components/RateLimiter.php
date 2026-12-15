<?php

declare(strict_types=1);

namespace app\modules\user\components;

use Yii;

/**
 * A small fixed-window counter on top of the application cache.
 *
 * It limits how often the module sends emails or accepts signup attempts, so one client cannot flood
 * the mail queue or the users table. Exact atomicity is not required: the worst case is a slightly
 * higher request count at the window boundary.
 */
final class RateLimiter
{
    /**
     * Counts one attempt and tells whether it fits into the window.
     *
     * @param string $key Limiter name, usually combined with an IP address or an email address.
     * @param int $limit Maximum number of attempts per window.
     * @param int $windowSeconds Window length in seconds.
     * @return bool `true` when the attempt is allowed.
     */
    public static function attempt(string $key, int $limit, int $windowSeconds): bool
    {
        $cache = Yii::$app->cache;
        $cacheKey = self::cacheKey($key);
        $count = (int) $cache->get($cacheKey);

        if ($count >= $limit) {
            return false;
        }

        $cache->set($cacheKey, $count + 1, $windowSeconds);

        return true;
    }

    private static function cacheKey(string $key): string
    {
        return 'user-rate-' . sha1($key);
    }
}
