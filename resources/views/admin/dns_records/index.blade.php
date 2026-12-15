@extends('layouts.panel')
@section('title', 'DNS Management')
@section('crumb', 'DNS Management')
@section('content')
<div class="page-heading">
    <div>
        <span class="eyebrow">DNS RECORDS</span>
        <h1>DNS Management <span class="heading-flower">✿</span></h1>
        <p>Manage A, AAAA, CNAME, MX, TXT, and NS records across all registered domains.</p>
    </div>
    <a class="button" href="{{ route('admin.dns-records.create', request('domain_id') ? ['domain_id' => request('domain_id')] : []) }}">＋ Add DNS record</a>
</div>
<section class="panel-card list-card">
    <form class="filter-bar admin-filter-bar" method="get">
        <div class="search-field">
            <span>⌕</span>
            <input name="q" value="{{ request('q') }}" placeholder="Search host, value, domain, or owner…" aria-label="Search DNS records">
        </div>
        <select name="domain_id" aria-label="Select domain">
            <option value="">All domains</option>
            @foreach($domains as $domain)
                <option value="{{ $domain->id }}" @selected((string) request('domain_id') === (string) $domain->id)>
                    {{ $domain->domain_name }}{{ $domain->domain_extension }} · {{ $domain->user->name }}
                </option>
            @endforeach
        </select>
        <select name="type" aria-label="Filter by record type">
            <option value="">All types</option>
            @foreach($types as $typeOption)
                <option value="{{ $typeOption }}" @selected($selectedType === $typeOption)>{{ $typeOption }}</option>
            @endforeach
        </select>
        <button class="button button-filter" type="submit">Apply</button>
    </form>

    <div class="list-summary">
        <span>
            {{ $records->total() }} {{ \Illuminate\Support\Str::plural('DNS record', $records->total()) }}
            @if($selectedDomain)
                for <strong>{{ $selectedDomain->domain_name }}{{ $selectedDomain->domain_extension }}</strong>
            @endif
        </span>
        @if($hasFilters)
            <a href="{{ route('admin.dns-records.index') }}">Clear filters</a>
        @endif
    </div>

    <x-dns-record-table :records="$records" :has-filters="$hasFilters" :selected-domain-id="request('domain_id')" admin />

    @if($records->hasPages())
        <div class="pagination-wrap">{{ $records->links() }}</div>
    @endif

    @if($isLocalOnly)
        <div class="detail-footnote">
            <span>✧</span> DNS records are stored locally in the DomainBloom database and are not automatically published to public DNS.
        </div>
    @endif
</section>
@endsection
