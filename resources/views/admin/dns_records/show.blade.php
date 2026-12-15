@extends('layouts.panel')
@section('title', $record->type.' · '.$record->name)
@section('crumb', 'DNS record details')
@section('content')
@php($domainLabel = $record->domain->domain_name.$record->domain->domain_extension)
<div class="page-heading">
    <div>
        <span class="eyebrow">DNS RECORD</span>
        <h1>{{ $record->name }} <span class="domain-title-extension">{{ $record->type }}</span></h1>
        <p>
            Configured for <a class="text-link" href="{{ route('admin.domains.show', $record->domain) }}">{{ $domainLabel }}</a>
            @if($record->domain->user)
                · Owned by <a class="text-link" href="{{ route('admin.users.show', $record->domain->user) }}">{{ $record->domain->user->name }}</a>
            @endif
        </p>
    </div>
    <div class="heading-actions">
        <a class="button button-outline" href="{{ route('admin.dns-records.index', ['domain_id' => $record->domain_id]) }}">← Back to DNS</a>
        <a class="button" href="{{ route('admin.dns-records.edit', $record) }}">Edit record <span>✎</span></a>
        <form method="post" action="{{ route('admin.dns-records.destroy', $record) }}" data-confirm="Delete {{ $record->type }} record '{{ $record->name }}' for {{ $domainLabel }}? This cannot be undone.">
            @csrf
            @method('DELETE')
            <button type="submit" class="button button-danger">Delete</button>
        </form>
    </div>
</div>
<section class="detail-card">
    <div class="detail-top">
        <span class="detail-domain-icon">⇄</span>
        <div>
            <span class="eyebrow">{{ $record->type }} RECORD</span>
            <h2>{{ $record->name }}</h2>
            <span class="detail-registrar">{{ $domainLabel }}</span>
        </div>
        <span class="role-pill {{ in_array($record->type, ['A', 'AAAA'], true) ? 'role-admin' : '' }}">{{ $record->type }}</span>
    </div>
    <div class="detail-grid">
        <div class="detail-item">
            <span>Domain</span>
            <strong>{{ $domainLabel }}</strong>
            @if($record->domain->user)
                <small>{{ $record->domain->user->name }} · {{ $record->domain->user->email }}</small>
            @endif
        </div>
        <div class="detail-item">
            <span>Record Type</span>
            <strong>{{ $record->type }}</strong>
        </div>
        <div class="detail-item">
            <span>Name / Host</span>
            <strong>{{ $record->name }}</strong>
        </div>
        <div class="detail-item">
            <span>TTL</span>
            <strong>{{ $record->ttl }} seconds</strong>
        </div>
        <div class="detail-item">
            <span>Priority</span>
            <strong>{{ $record->type === 'MX' && $record->priority !== null ? $record->priority : 'Not applicable' }}</strong>
        </div>
        <div class="detail-item">
            <span>Last updated</span>
            <strong>{{ $record->updated_at->format('F j, Y · g:i A') }}</strong>
        </div>
    </div>
    <div class="detail-notes">
        <span>Content / Value</span>
        <p>{{ $record->content }}</p>
    </div>
    @if($isLocalOnly)
        <div class="detail-footnote">
            <span>✧</span> DNS records are stored locally in the DomainBloom database and are not automatically published to public DNS.
        </div>
    @endif
</section>
@endsection
