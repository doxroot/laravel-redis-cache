<?php

namespace Doxroot\LaravelRedisCache;

/**
 * @Notes:
 * This cache will NOT be cleared before DEPLOY !!!
 *
 * @Extra
 * An example of using: queries that must not be impacted when applications changes are made.
 */
class DoxrootDbQueryPersistentRedisCache extends AbstractRedisCache
{
    protected static string $cachePrefix = 'doxQryPersistCh';
}