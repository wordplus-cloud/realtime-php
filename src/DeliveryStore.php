<?php

declare(strict_types=1);

namespace WordPlus\Realtime;

/**
 * Where the webhook keeps the deliveries it took, so a copy of one is refused: a store every server that takes the webhook
 * shares, such as Redis or a cache (Laravel\CacheDeliveries), or a folder of this server (FileDeliveries, the default).
 */
interface DeliveryStore
{
    /**
     * Keeps the key for that many seconds and answers true, or answers false when the key is kept already: Redis SET NX EX,
     * a cache add(). Throws when it can keep nothing, and the webhook then answers 500, so the delivery comes again.
     */
    public function add(string $key, int $seconds): bool;
}
