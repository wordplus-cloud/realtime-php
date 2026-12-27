<?php

declare(strict_types=1);

namespace WordPlus\Realtime\Laravel;

use Illuminate\Contracts\Cache\Repository;
use WordPlus\Realtime\DeliveryStore;

/**
 * The deliveries the webhook took, in one of Laravel's cache stores, each for its seconds: a store every server shares
 * (redis, database) where several of them take the webhook.
 */
final class CacheDeliveries implements DeliveryStore
{
    public function __construct(private readonly Repository $cache) {}

    public function add(string $key, int $seconds): bool
    {
        return $this->cache->add($key, 1, $seconds);
    }
}
