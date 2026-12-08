<?php

namespace App\Services\Dns;

use App\Models\DnsRecord;

/**
 * Stores DNS records solely in the local MySQL/SQLite database without external propagation.
 */
class LocalDatabaseDnsProvider implements DnsProviderInterface
{
    public function syncRecord(DnsRecord $record): void
    {
        // Local-only persistence is handled by Eloquent; external API sync (e.g. Cloudflare) hooks in here.
    }

    public function deleteRecord(DnsRecord $record): void
    {
        // Local-only deletion is handled by Eloquent; external API deletion hooks in here.
    }

    public function isLocalOnly(): bool
    {
        return true;
    }
}
