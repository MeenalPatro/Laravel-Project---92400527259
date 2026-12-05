<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function __invoke()
    {
        $user = Auth::user();
        $records = $user->domainRecords();

        $recentRecords = (clone $records)->latest()->limit(5)->get();
        $galaxyNodes = (clone $records)->latest()->limit(24)->get()->map(fn ($record) => [
            'name' => $record->domain_name . $record->domain_extension,
            'registrar' => $record->registrar,
            'status' => $record->display_status,
            'expiry' => 'Expires ' . $record->expiry_date->format('M j, Y'),
            'days_left' => $record->days_until_expiry,
            'auto_renewal' => (bool) $record->auto_renewal,
            'url' => route('user.domains.show', $record),
            'edit_url' => route('user.domains.edit', $record),
        ])->values();

        return view('user.dashboard', [
            'stats' => [
                'total' => (clone $records)->count(),
                'active' => (clone $records)->where('status', 'active')->whereDate('expiry_date', '>=', today())->count(),
                'expired' => (clone $records)->whereDate('expiry_date', '<', today())->count(),
                'soon' => (clone $records)->where('status', 'active')->whereBetween('expiry_date', [today(), today()->addDays(30)])->count(),
            ],
            'recentRecords' => $recentRecords,
            'galaxyNodes' => $galaxyNodes,
        ]);
    }
}
