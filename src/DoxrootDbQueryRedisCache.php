<?php

namespace Doxroot\LaravelRedisCache;

/**
 * @Notes:
 * This cache WILL BE COMPLETELY CLEARED before DEPLOY !!!
 *
 * @Extra
 * An example of using: queries
 */
class DoxrootDbQueryRedisCache extends AbstractRedisCache
{
    protected static string $cachePrefix = 'doxQryCh';
}