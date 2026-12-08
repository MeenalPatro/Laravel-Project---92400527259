<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\DnsRecordController as BaseDnsRecordController;

class DnsRecordController extends BaseDnsRecordController
{
    protected function isAdminPanel(): bool
    {
        return false;
    }

    protected function routePrefix(): string
    {
        return 'user';
    }

    protected function viewPrefix(): string
    {
        return 'user.dns_records';
    }
}
