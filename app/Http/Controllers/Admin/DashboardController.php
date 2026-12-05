<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DomainRecord;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function __invoke()
    {
        $today = today();
        $totalDomains = DomainRecord::count();
        $byStatus = DomainRecord::select('status', DB::raw('count(*) as total'))->groupBy('status')->pluck('total', 'status');
        $monthExpression = DB::connection()->getDriverName() === 'sqlite' ? "strftime('%Y-%m', created_at)" : "DATE_FORMAT(created_at, '%Y-%m')";
        $byMonthMap = DomainRecord::selectRaw("{$monthExpression} as month, COUNT(*) as total")
            ->where('created_at', '>=', now()->subMonths(5)->startOfMonth())
            ->groupBy('month')->pluck('total', 'month');
        $monthSlots = collect(range(5, 0))->map(fn ($offset) => now()->subMonths($offset)->startOfMonth());
        $leaders = User::withCount('domainRecords')->orderByDesc('domain_records_count')->limit(5)->get();
        $registrars = DomainRecord::select('registrar', DB::raw('count(*) as total'))
            ->groupBy('registrar')->orderByDesc('total')->limit(4)->get();
        $autoRenewOn = DomainRecord::where('auto_renewal', true)->count();
        $expiringSoon = DomainRecord::where('status', 'active')
            ->whereBetween('expiry_date', [$today, $today->copy()->addDays(30)])
            ->count();
        $annualSpend = (float) DomainRecord::whereNotNull('price')->sum('price');

        $recentRecords = DomainRecord::with('user')->latest()->limit(6)->get();
        $galaxyNodes = DomainRecord::with('user')->latest()->limit(28)->get()->map(fn ($record) => [
            'name' => $record->domain_name . $record->domain_extension,
            'registrar' => $record->user->name . ' · ' . $record->registrar,
            'status' => $record->display_status,
            'expiry' => 'Expires ' . $record->expiry_date->format('M j, Y'),
            'days_left' => $record->days_until_expiry,
            'auto_renewal' => (bool) $record->auto_renewal,
            'url' => route('admin.domains.show', $record),
            'edit_url' => route('admin.domains.edit', $record),
        ])->values();

        return view('admin.dashboard', [
            'stats' => [
                'users' => User::count(),
                'domains' => $totalDomains,
                'active' => DomainRecord::where('status', 'active')->whereDate('expiry_date', '>=', $today)->count(),
                'expired' => DomainRecord::whereDate('expiry_date', '<', $today)->count(),
                'pending' => DomainRecord::whereIn('status', ['pending', 'inactive'])->count(),
                'recent' => DomainRecord::where('created_at', '>=', now()->subDays(7))->count(),
            ],
            'recentRecords' => $recentRecords,
            'galaxyNodes' => $galaxyNodes,
            'chartStatus' => [
                'labels' => ['Active', 'Pending', 'Inactive', 'Expired'],
                'values' => [DomainRecord::where('status', 'active')->whereDate('expiry_date', '>=', $today)->count(), (int) ($byStatus['pending'] ?? 0), (int) ($byStatus['inactive'] ?? 0), DomainRecord::whereDate('expiry_date', '<', $today)->count()],
            ],
            'chartMonths' => [
                'labels' => $monthSlots->map(fn ($date) => $date->format('M y'))->values(),
                'values' => $monthSlots->map(fn ($date) => (int) ($byMonthMap[$date->format('Y-m')] ?? 0))->values(),
            ],
            'leaders' => $leaders,
            'insights' => [
                'autoRenewOn' => $autoRenewOn,
                'autoRenewOff' => max(0, $totalDomains - $autoRenewOn),
                'expiringSoon' => $expiringSoon,
                'annualSpend' => $annualSpend,
                'registrars' => $registrars,
            ],
        ]);
    }
}
