<?php

namespace Doxroot\LaravelRedisCache;

class DoxrootDbQueryRedisCache extends AbstractRedisCache
{
    protected static string $cachePrefix = 'doxQryCh';
}