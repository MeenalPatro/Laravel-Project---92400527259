<?php

namespace App\Policies;

use App\Models\DnsRecord;
use App\Models\DomainRecord;
use App\Models\User;

class DnsRecordPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->is_active;
    }

    public function view(User $user, DnsRecord $record): bool
    {
        return $user->isAdmin() || $record->domain?->user_id === $user->id;
    }

    public function create(User $user): bool
    {
        return $user->is_active;
    }

    public function createForDomain(User $user, DomainRecord $domain): bool
    {
        return $user->isAdmin() || $domain->user_id === $user->id;
    }

    public function update(User $user, DnsRecord $record): bool
    {
        return $user->isAdmin() || $record->domain?->user_id === $user->id;
    }

    public function delete(User $user, DnsRecord $record): bool
    {
        return $user->isAdmin() || $record->domain?->user_id === $user->id;
    }
}
