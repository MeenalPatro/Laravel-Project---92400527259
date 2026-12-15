@php
    $isAdmin = $isAdmin ?? false;
    $isLocalOnly = $isLocalOnly ?? true;
    $prefix = $isAdmin ? 'admin' : 'user';
    $record = $record ?? new \App\Models\DnsRecord(['ttl' => 3600, 'type' => 'A']);
    $selectedDomainId = $selectedDomainId ?? null;
    $currentDomainId = (string) old('domain_id', $record->domain_id ?? $selectedDomainId ?? '');
    $currentType = strtoupper((string) old('type', $record->type ?? 'A'));
    $submitLabel = $submitLabel ?? 'Save DNS record';
    $cancelRoute = $currentDomainId !== ''
        ? route($prefix.'.dns-records.index', ['domain_id' => $currentDomainId])
        : route($prefix.'.dns-records.index');
@endphp
<form action="{{ $action }}" method="post" class="form-card domain-form" data-dns-form>
    @csrf
    @if($method ?? null) @method($method) @endif

    <div class="field">
        <label for="domain_id">Select Domain <span>*</span></label>
        <select id="domain_id" name="domain_id" required>
            <option value="">Choose a domain</option>
            @foreach($domains as $domain)
                <option value="{{ $domain->id }}" @selected($currentDomainId === (string) $domain->id)>
                    {{ $domain->domain_name }}{{ $domain->domain_extension }}@if($isAdmin && $domain->user) · {{ $domain->user->name }}@endif
                </option>
            @endforeach
        </select>
        @if($domains->isEmpty())
            <small class="field-help">No registered domains available yet. <a class="text-link" href="{{ route($prefix.'.domains.create') }}">Add a domain first →</a></small>
        @endif
        @error('domain_id')<small class="field-error">{{ $message }}</small>@enderror
    </div>

    <div class="field">
        <label for="type">Record Type <span>*</span></label>
        <select id="type" name="type" required data-dns-type>
            @foreach(\App\Models\DnsRecord::TYPE_LABELS as $value => $label)
                <option value="{{ $value }}" @selected($currentType === $value)>{{ $label }}</option>
            @endforeach
        </select>
        @error('type')<small class="field-error">{{ $message }}</small>@enderror
    </div>

    <div class="field">
        <label for="name">Name / Host <span>*</span></label>
        <input id="name" name="name" value="{{ old('name', $record->name) }}" placeholder="@, www, mail, or _dmarc" maxlength="255" required>
        <small class="field-help">Use @ for the root domain, * for wildcard, or a subdomain host.</small>
        @error('name')<small class="field-error">{{ $message }}</small>@enderror
    </div>

    <div class="field">
        <label for="content">Content / Value <span>*</span></label>
        <input id="content" name="content" value="{{ old('content', $record->content) }}" placeholder="93.184.216.34" maxlength="2000" required data-dns-content>
        <small class="field-help" data-dns-content-help>Enter the IP address, target domain, or text value for this record.</small>
        @error('content')<small class="field-error">{{ $message }}</small>@enderror
    </div>

    <div class="field">
        <label for="ttl">TTL (seconds) <span>*</span></label>
        <input type="number" id="ttl" name="ttl" min="60" max="86400" value="{{ old('ttl', $record->ttl ?? 3600) }}" required>
        <small class="field-help">Default is 3600 seconds (1 hour). Allowed range: 60 – 86400.</small>
        @error('ttl')<small class="field-error">{{ $message }}</small>@enderror
    </div>

    <div class="field">
        <label for="priority">
            Priority
            <span data-dns-priority-required @if($currentType !== 'MX') hidden @endif>*</span>
            <small data-dns-priority-hint>{{ $currentType === 'MX' ? '(required for MX)' : '(required for MX only)' }}</small>
        </label>
        <input type="number" id="priority" name="priority" min="0" max="65535" value="{{ old('priority', $record->priority) }}" placeholder="10" data-dns-priority @if($currentType === 'MX') required @endif>
        <small class="field-help">Lower values indicate higher mail server priority (e.g. 10).</small>
        @error('priority')<small class="field-error">{{ $message }}</small>@enderror
    </div>

    @if($isLocalOnly)
        <div class="detail-footnote field-full" style="margin-top: 0;">
            <span>✧</span> DNS records are stored locally in the DomainBloom database and are not automatically published to public DNS.
        </div>
    @endif

    <div class="form-actions field-full">
        <a class="button button-quiet" href="{{ $cancelRoute }}">Cancel</a>
        <button class="button" type="submit">{{ $submitLabel }} <span>→</span></button>
    </div>
</form>

<script>
    (function () {
        var form = document.querySelector('[data-dns-form]');
        if (!form) return;

        var typeSelect = form.querySelector('[data-dns-type]');
        var contentInput = form.querySelector('[data-dns-content]');
        var contentHelp = form.querySelector('[data-dns-content-help]');
        var priorityInput = form.querySelector('[data-dns-priority]');
        var priorityStar = form.querySelector('[data-dns-priority-required]');
        var priorityHint = form.querySelector('[data-dns-priority-hint]');

        var hints = {
            A: { placeholder: '93.184.216.34', help: 'Enter a valid IPv4 address (e.g. 93.184.216.34).' },
            AAAA: { placeholder: '2001:db8::1', help: 'Enter a valid IPv6 address (e.g. 2001:db8::1).' },
            CNAME: { placeholder: 'target.example.com', help: 'Enter a valid target domain hostname (e.g. target.example.com).' },
            MX: { placeholder: 'mail.example.com', help: 'Enter a valid mail server hostname and set a Priority.' },
            TXT: { placeholder: 'v=spf1 include:_spf.example.com ~all', help: 'Enter verification or SPF/DKIM/DMARC text content.' },
            NS: { placeholder: 'ns1.example.com', help: 'Enter a valid nameserver hostname (e.g. ns1.example.com).' }
        };

        var syncType = function () {
            var type = (typeSelect.value || 'A').toUpperCase();
            var info = hints[type] || hints.A;
            if (contentInput) contentInput.placeholder = info.placeholder;
            if (contentHelp) contentHelp.textContent = info.help;

            var isMx = type === 'MX';
            if (priorityInput) priorityInput.required = isMx;
            if (priorityStar) priorityStar.hidden = !isMx;
            if (priorityHint) priorityHint.textContent = isMx ? '(required for MX)' : '(required for MX only)';
        };

        typeSelect?.addEventListener('change', syncType);
        syncType();
    })();
</script>
