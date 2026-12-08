<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DnsRecord extends Model
{
    public const TYPES = ['A', 'AAAA', 'CNAME', 'MX', 'TXT', 'NS'];

    public const TYPE_LABELS = [
        'A' => 'A — IPv4 address',
        'AAAA' => 'AAAA — IPv6 address',
        'CNAME' => 'CNAME — Domain alias',
        'MX' => 'MX — Mail server',
        'TXT' => 'TXT — Text & verification',
        'NS' => 'NS — Nameservers',
    ];

    protected $fillable = [
        'domain_id',
        'type',
        'name',
        'content',
        'ttl',
        'priority',
    ];

    protected $casts = [
        'ttl' => 'integer',
        'priority' => 'integer',
    ];

    public function domain(): BelongsTo
    {
        return $this->belongsTo(DomainRecord::class, 'domain_id');
    }
}
