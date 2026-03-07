<?php

namespace Doxroot\LaravelRedisCache;

/**
 * This can be used for a general purpose.
 */
class DoxrootDefaultRedisCache  extends AbstractRedisCache
{
    protected static string $cachePrefix = 'doxDefCh';
}