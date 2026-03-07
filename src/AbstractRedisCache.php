<?php

namespace Doxroot\LaravelRedisCache;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Redis;

abstract class AbstractRedisCache extends Cache
{
    protected static string $cachePrefix = 'doxroot';

    public static function get(
        string $key,
        mixed $default = null,
        ?string $filterKey = null,
    ): mixed {
        return parent::get(static::getComputedKey($key, $filterKey), $default);
    }

    public static function has(
        string $key,
        ?string $filterKey = null
    ): bool {
        return parent::has(static::getComputedKey($key, $filterKey));
    }

    public static function put(
        string $key,
        $value,
        \DateInterval|\DateTimeInterface|int|null $ttl = null,
        ?string $filterKey = null,
    ): bool {
        return parent::put(static::getComputedKey($key, $filterKey), $value, $ttl);
    }

    public static function add(
        string $key,
        $value,
        \DateInterval|\DateTimeInterface|int|null $ttl = null,
        ?string $filterKey = null,
    ): bool {
        return parent::add(static::getComputedKey($key, $filterKey), $value, $ttl);
    }

    public static function remember(
        string $key,
        \DateInterval|\DateTimeInterface|int $ttl,
        \Closure $callback,
        ?string $filterKey = null,
    ): mixed {
        return parent::remember(static::getComputedKey($key, $filterKey), $ttl, $callback);
    }

    public static function rememberForever(
        string $key,
        \Closure $callback,
        ?string $filterKey = null,
    ): mixed {
        return parent::rememberForever(static::getComputedKey($key, $filterKey), $callback);
    }

    public static function pull(
        string $key,
        mixed $default = null,
        ?string $filterKey = null,
    ): mixed {
        return parent::pull(static::getComputedKey($key, $filterKey), $default);
    }

    public static function forever(
        string $key,
        $value,
        ?string $filterKey = null,
    ): bool {
        return parent::forever(static::getComputedKey($key), $value);
    }

    public static function forget(
        string $key,
        ?string $filterKey = null
    ): bool {
        return parent::forget(static::getComputedKey($key));
    }

    public static function flush(?string $filterKey = null): bool
    {
        return self::flushOwnedKeys($filterKey);
    }

    public static function increment(
        string $key,
        $value = 1,
        ?string $filterKey = null,
    ): bool|int {
        return parent::increment(static::getComputedKey($key, $filterKey), $value);
    }

    public static function decrement(
        string $key,
        $value = 1,
        ?string $filterKey = null,
    ): bool|int {
        return parent::decrement(static::getComputedKey($key, $filterKey), $value);
    }

    public static function flushOwnedKeys(?string $filterKey = null): bool
    {
        Redis::select(config('database.redis.cache.database'));

        $redisPrefix = config('database.redis.options.prefix');
        $redisCachePrefix = config('cache.prefix');
        $match = $filterKey
            ? $redisPrefix . $redisCachePrefix . static::$cachePrefix . ':' . $filterKey . ':*'
            : $redisPrefix . $redisCachePrefix .static::$cachePrefix . ':*';
        $it = null;

        /** @var \Redis $redisClient */
        $redisClient = Redis::client();

        do {
            $keys = $redisClient->scan($it, $match, 2500);
            foreach ($keys as $index => $key) {
                $keys[$index] = str_replace($redisPrefix, '', $key);
            }

            $redisClient->del($keys);
        } while ($it > 0);

        return true;
    }

    protected static function getComputedKey(string $key, ?string $filterKey = null): string
    {
        return null !== $filterKey
            ? static::$cachePrefix . ':' . $filterKey . ':' . $key
            : static::$cachePrefix . ':' . $key;
    }
}