<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\DnsRecordController as BaseDnsRecordController;

class DnsRecordController extends BaseDnsRecordController
{
    protected function isAdminPanel(): bool
    {
        return true;
    }

    protected function routePrefix(): string
    {
        return 'admin';
    }

    protected function viewPrefix(): string
    {
        return 'admin.dns_records';
    }
}
