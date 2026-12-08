<?php

namespace App\Services\Dns;

use App\Models\DnsRecord;

/**
 * Contract for DNS synchronization providers (e.g. local database or future Cloudflare API).
 */
interface DnsProviderInterface
{
    public function syncRecord(DnsRecord $record): void;

    public function deleteRecord(DnsRecord $record): void;

    public function isLocalOnly(): bool;
}
