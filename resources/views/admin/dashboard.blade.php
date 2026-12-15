@extends('layouts.panel')
@section('title', 'Admin overview')
@section('crumb', 'Overview')
@section('content')
<div class="page-heading dashboard-heading"><div><span class="eyebrow">{{ strtoupper(now()->format('l, F j, Y')) }}</span><h1>Good day, {{ auth()->user()->name }} <span class="heading-flower">✿</span><span class="dashboard-sparkle" aria-hidden="true">✧</span></h1><p>Here’s what’s growing across DomainBloom today.</p></div><a class="button" href="{{ route('admin.domains.create') }}">＋ Add a domain record</a></div>
<div class="stat-grid stat-grid-six"><x-stat-card label="Registered users" :value="$stats['users']" icon="♧" tone="lavender" hint="All accounts"/><x-stat-card label="Domain records" :value="$stats['domains']" icon="◎" tone="pink" hint="Across all users"/><x-stat-card label="Active" :value="$stats['active']" icon="✿" tone="mint" hint="Not yet expired"/><x-stat-card label="Expired" :value="$stats['expired']" icon="◷" tone="peach" hint="Past expiry date"/><x-stat-card label="Pending / inactive" :value="$stats['pending']" icon="☼" tone="yellow" hint="Needs a check-in"/><x-stat-card label="Added this week" :value="$stats['recent']" icon="✧" tone="blue" hint="Last 7 days"/></div>
<x-domain-galaxy :nodes="$galaxyNodes ?? []" title="3D Solar Domain Command" subtitle="Platform-wide domains orbiting in 3D · Drag to rotate, click any planet or card to inspect" />
@php
    $totalDomains = max(1, (int) ($stats['domains'] ?? 0));
    $healthPct = $stats['domains'] > 0 ? (int) round(($stats['active'] / $totalDomains) * 100) : 100;
    $autoPct = $stats['domains'] > 0 ? (int) round(($insights['autoRenewOn'] / $totalDomains) * 100) : 0;
    $ringCirc = 264;
    $ringOffset = $ringCirc - ($ringCirc * $healthPct) / 100;
    $maxMonthCount = max(1, ...($chartMonths['values']->all() ?: [1]));
@endphp
<div class="dashboard-grid">
    <section class="panel-card health-radar-card">
        <div class="card-heading">
            <div>
                <h2>Domain health radar</h2>
                <p>Live portfolio status &amp; auto-renewal protection</p>
            </div>
            <span class="card-kicker">{{ $healthPct }}% HEALTHY</span>
        </div>
        <div class="health-radar-body">
            <div class="health-gauge-wrap">
                <svg class="health-gauge" viewBox="0 0 100 100" aria-label="Domain health {{ $healthPct }}%">
                    <defs>
                        <linearGradient id="dbHealthGrad" x1="0%" y1="0%" x2="100%" y2="100%">
                            <stop offset="0%" stop-color="#4ee8a8"/>
                            <stop offset="55%" stop-color="#8be8ff"/>
                            <stop offset="100%" stop-color="#d4b3ff"/>
                        </linearGradient>
                    </defs>
                    <circle class="gauge-track" cx="50" cy="50" r="42"/>
                    <circle class="gauge-fill" cx="50" cy="50" r="42" stroke="url(#dbHealthGrad)" stroke-dasharray="{{ $ringCirc }}" stroke-dashoffset="{{ $ringOffset }}"/>
                </svg>
                <div class="gauge-center">
                    <strong>{{ $healthPct }}%</strong>
                    <small>{{ $stats['active'] }}/{{ $stats['domains'] }} active</small>
                </div>
            </div>
            <div class="health-bars">
                <a class="health-bar-row" href="{{ route('admin.domains.index', ['status' => 'active']) }}">
                    <div class="health-bar-meta"><span><i class="galaxy-dot dot-active"></i> Active domains</span><strong>{{ $stats['active'] }}</strong></div>
                    <div class="health-bar-track"><span class="fill-active" style="width: {{ $stats['domains'] > 0 ? round(($stats['active'] / $totalDomains) * 100) : 0 }}%"></span></div>
                </a>
                <a class="health-bar-row" href="{{ route('admin.domains.index', ['expiry' => 'soon']) }}">
                    <div class="health-bar-meta"><span><i class="galaxy-dot dot-expiring"></i> Expiring in 30 days</span><strong>{{ $insights['expiringSoon'] }}</strong></div>
                    <div class="health-bar-track"><span class="fill-expiring" style="width: {{ $stats['domains'] > 0 ? round(($insights['expiringSoon'] / $totalDomains) * 100) : 0 }}%"></span></div>
                </a>
                <a class="health-bar-row" href="{{ route('admin.domains.index', ['status' => 'pending']) }}">
                    <div class="health-bar-meta"><span><i class="galaxy-dot dot-pending"></i> Pending / inactive</span><strong>{{ $stats['pending'] }}</strong></div>
                    <div class="health-bar-track"><span class="fill-pending" style="width: {{ $stats['domains'] > 0 ? round(($stats['pending'] / $totalDomains) * 100) : 0 }}%"></span></div>
                </a>
                <div class="health-bar-row">
                    <div class="health-bar-meta"><span>◎ Auto-renew coverage</span><strong>{{ $autoPct }}% ({{ $insights['autoRenewOn'] }})</strong></div>
                    <div class="health-bar-track"><span class="fill-auto" style="width: {{ $autoPct }}%"></span></div>
                </div>
            </div>
        </div>
    </section>

    <section class="panel-card portfolio-pulse-card">
        <div class="card-heading">
            <div>
                <h2>Registrars &amp; growth pulse</h2>
                <p>Top providers &amp; 6-month domain activity</p>
            </div>
            <span class="spend-pill">${{ number_format($insights['annualSpend'], 2) }} / yr</span>
        </div>
        <div class="registrar-list">
            @forelse($insights['registrars'] as $reg)
                <a class="registrar-row" href="{{ route('admin.domains.index', ['registrar' => $reg->registrar]) }}">
                    <span class="registrar-name">{{ $reg->registrar }}</span>
                    <div class="registrar-track"><span style="width: {{ round(($reg->total / $totalDomains) * 100) }}%"></span></div>
                    <strong>{{ $reg->total }}</strong>
                </a>
            @empty
                <p class="muted-copy">Registrar distribution will appear once domains are added.</p>
            @endforelse
        </div>
        <div class="pulse-timeline">
            <div class="pulse-timeline-head"><span>6-month additions</span><small>Total: {{ $stats['domains'] }}</small></div>
            <div class="pulse-bars">
                @foreach($chartMonths['labels'] as $idx => $mLabel)
                    @php($mVal = (int) ($chartMonths['values'][$idx] ?? 0))
                    <div class="pulse-col {{ $mVal > 0 ? 'has-data' : '' }}">
                        <strong class="pulse-val">{{ $mVal }}</strong>
                        <div class="pulse-rail"><span style="height: {{ $mVal > 0 ? max(22, round(($mVal / $maxMonthCount) * 100)) : 10 }}%"></span></div>
                        <small>{{ $mLabel }}</small>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
</div>
<div class="dashboard-grid dashboard-grid-bottom"><section class="panel-card recent-card"><div class="card-heading"><div><h2>Recently added</h2><p>The newest domain records across accounts</p></div><a class="text-link" href="{{ route('admin.domains.index') }}">All domains <span>→</span></a></div>@if($recentRecords->isEmpty())<x-empty-state title="No domains yet" description="When a user adds a record, it will appear here." icon="🌱"/>@else<div class="compact-record-list">@foreach($recentRecords as $record)<a href="{{ route('admin.domains.show', $record) }}" class="compact-record"><span class="compact-flower">✿</span><span class="compact-main"><strong>{{ $record->domain_name }}{{ $record->domain_extension }}</strong><small>{{ $record->user->name }} · {{ $record->registrar }}</small></span><span class="compact-date">{{ $record->created_at->diffForHumans() }}</span></a>@endforeach</div>@endif</section><section class="panel-card owner-card"><div class="card-heading"><div><h2>Domain gardens</h2><p>Accounts with the most saved records</p></div><a class="card-arrow" href="{{ route('admin.users.index') }}">↗</a></div>@forelse($leaders as $leader)<div class="owner-row"><span class="avatar avatar-small">{{ mb_substr($leader->name, 0, 1) }}</span><span class="owner-name">{{ $leader->name }}</span><strong>{{ $leader->domain_records_count }}</strong></div>@empty<p class="muted-copy">Users’ records will show here.</p>@endforelse</section></div>
@endsection
