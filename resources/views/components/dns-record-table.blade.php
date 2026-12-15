@php
    $admin = $admin ?? false;
    $hasFilters = $hasFilters ?? false;
    $selectedDomainId = $selectedDomainId ?? null;
    $prefix = $admin ? 'admin' : 'user';
    $createUrl = route($prefix.'.dns-records.create', $selectedDomainId ? ['domain_id' => $selectedDomainId] : []);
@endphp
<div class="table-wrap">
    <table class="data-table">
        <colgroup>
            <col style="width: 10%">
            <col style="width: 17%">
            <col style="width: 24%">
            <col style="width: 9%">
            <col style="width: 9%">
            <col style="width: 16%">
            <col style="width: 15%">
        </colgroup>
        <thead>
            <tr>
                <th>Record Type</th>
                <th>Name/Host</th>
                <th>Content/Value</th>
                <th>TTL</th>
                <th>Priority</th>
                <th>Domain</th>
                <th class="table-actions-head">Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($records as $record)
                @php($domainLabel = $record->domain->domain_name.$record->domain->domain_extension)
                <tr>
                    <td>
                        <span class="role-pill {{ in_array($record->type, ['A', 'AAAA'], true) ? 'role-admin' : '' }}">{{ $record->type }}</span>
                    </td>
                    <td><strong>{{ $record->name }}</strong></td>
                    <td>{{ \Illuminate\Support\Str::limit($record->content, 56) }}</td>
                    <td>{{ $record->ttl }}s</td>
                    <td>{{ $record->type === 'MX' && $record->priority !== null ? $record->priority : '—' }}</td>
                    <td>
                        <a class="owner-link" href="{{ route($prefix.'.domains.show', $record->domain) }}">{{ $domainLabel }}</a>
                        @if($admin && $record->domain->user)
                            <small class="cell-subline">{{ $record->domain->user->name }}</small>
                        @endif
                    </td>
                    <td class="table-actions-cell">
                        <div class="row-actions">
                            <a href="{{ route($prefix.'.dns-records.show', $record) }}" aria-label="View {{ $record->type }} record {{ $record->name }}">View</a>
                            <a href="{{ route($prefix.'.dns-records.edit', $record) }}" aria-label="Edit {{ $record->type }} record {{ $record->name }}">Edit</a>
                            <form method="post" action="{{ route($prefix.'.dns-records.destroy', $record) }}" data-confirm="Delete {{ $record->type }} record '{{ $record->name }}' for {{ $domainLabel }}? This cannot be undone.">
                                @csrf
                                @method('DELETE')
                                <button type="submit">Delete</button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7">
                        @if($hasFilters)
                            <x-empty-state title="No DNS records match your filters" description="Try a different search or clear your filters to see all DNS records." :action="route($prefix.'.dns-records.index')" action-label="Clear filters" icon="⌕" />
                        @else
                            <x-empty-state title="No DNS records yet" description="Add your first A, AAAA, CNAME, MX, TXT, or NS record for a registered domain." :action="$createUrl" action-label="Add DNS record" icon="⇄" />
                        @endif
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
<div class="mobile-domain-list">
    @forelse($records as $record)
        @php($domainLabel = $record->domain->domain_name.$record->domain->domain_extension)
        <article class="mobile-domain-card">
            <div class="mobile-domain-head">
                <span class="domain-mini-icon">⇄</span>
                <span>
                    <strong>{{ $record->name }}</strong>
                    <small>{{ $domainLabel }}@if($admin && $record->domain->user) · {{ $record->domain->user->name }}@endif</small>
                </span>
                <span class="role-pill {{ in_array($record->type, ['A', 'AAAA'], true) ? 'role-admin' : '' }}">{{ $record->type }}</span>
            </div>
            <div class="mobile-domain-meta">
                <span>{{ \Illuminate\Support\Str::limit($record->content, 48) }}</span>
                <span>TTL {{ $record->ttl }}s</span>
                @if($record->type === 'MX' && $record->priority !== null)
                    <span>Priority {{ $record->priority }}</span>
                @endif
            </div>
            <div class="mobile-domain-actions">
                <a href="{{ route($prefix.'.dns-records.show', $record) }}">View</a>
                <a href="{{ route($prefix.'.dns-records.edit', $record) }}">Edit</a>
                <form method="post" action="{{ route($prefix.'.dns-records.destroy', $record) }}" data-confirm="Delete {{ $record->type }} record '{{ $record->name }}' for {{ $domainLabel }}? This cannot be undone.">
                    @csrf
                    @method('DELETE')
                    <button type="submit">Delete</button>
                </form>
            </div>
        </article>
    @empty
        <div class="mobile-empty">
            @if($hasFilters)
                <x-empty-state title="No DNS records match your filters" description="Try a different search or clear your filters to see all DNS records." :action="route($prefix.'.dns-records.index')" action-label="Clear filters" icon="⌕" />
            @else
                <x-empty-state title="No DNS records yet" description="Add your first A, AAAA, CNAME, MX, TXT, or NS record for a registered domain." :action="$createUrl" action-label="Add DNS record" icon="⇄" />
            @endif
        </div>
    @endforelse
</div>
