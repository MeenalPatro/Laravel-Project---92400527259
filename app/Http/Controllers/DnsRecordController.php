<?php

namespace App\Http\Controllers;

use App\Http\Requests\DnsRecordRequest;
use App\Models\DnsRecord;
use App\Models\DomainRecord;
use App\Models\User;
use App\Services\Dns\DnsProviderInterface;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DnsRecordController extends Controller
{
    public function __construct(protected readonly DnsProviderInterface $dnsProvider)
    {
    }

    protected function isAdminPanel(): bool
    {
        return (bool) auth()->user()?->isAdmin();
    }

    protected function routePrefix(): string
    {
        return $this->isAdminPanel() ? 'admin' : 'user';
    }

    protected function viewPrefix(): string
    {
        return $this->isAdminPanel() ? 'admin.dns_records' : 'user.dns_records';
    }

    /**
     * @return Collection<int, DomainRecord>
     */
    protected function availableDomains(User $user): Collection
    {
        $query = DomainRecord::query()->orderBy('domain_name')->orderBy('domain_extension');

        if ($this->isAdminPanel()) {
            return $query->with('user')->get();
        }

        return $query->where('user_id', $user->id)->get();
    }

    public function index(Request $request): View
    {
        $this->authorize('viewAny', DnsRecord::class);

        $user = $request->user();
        $isAdmin = $this->isAdminPanel();

        $query = DnsRecord::with(['domain', 'domain.user']);

        if (!$isAdmin) {
            $query->whereHas('domain', fn ($domain) => $domain->where('user_id', $user->id));
        }

        $selectedDomain = null;
        if ($request->filled('domain_id')) {
            $domainId = $request->integer('domain_id');
            $selectedDomain = DomainRecord::find($domainId);

            if ($selectedDomain && !$isAdmin) {
                $this->authorize('createForDomain', [DnsRecord::class, $selectedDomain]);
            }

            $query->where('domain_id', $domainId);
        }

        $type = strtoupper(trim((string) $request->query('type')));
        if (in_array($type, DnsRecord::TYPES, true)) {
            $query->where('type', $type);
        } else {
            $type = '';
        }

        $rawSearch = $request->query('q');
        if ($search = (is_string($rawSearch) ? trim($rawSearch) : '')) {
            $query->where(function ($builder) use ($search, $isAdmin) {
                $builder->where('name', 'like', "%{$search}%")
                    ->orWhere('content', 'like', "%{$search}%")
                    ->orWhere('type', 'like', "%{$search}%")
                    ->orWhereHas('domain', function ($domain) use ($search, $isAdmin) {
                        $domain->where('domain_name', 'like', "%{$search}%")
                            ->orWhere('domain_extension', 'like', "%{$search}%");

                        $separator = strpos($search, '.');
                        if ($separator !== false) {
                            $domainName = substr($search, 0, $separator);
                            $domainExt = substr($search, $separator);
                            if ($domainName !== '' && $domainExt !== '') {
                                $domain->orWhere(fn ($parts) => $parts
                                    ->where('domain_name', 'like', "%{$domainName}%")
                                    ->where('domain_extension', 'like', "%{$domainExt}%"));
                            }
                        }

                        if ($isAdmin) {
                            $domain->orWhereHas('user', fn ($owner) => $owner
                                ->where('name', 'like', "%{$search}%")
                                ->orWhere('email', 'like', "%{$search}%"));
                        }
                    });
            });
        }

        $hasFilters = collect($request->only(['q', 'type', 'domain_id']))
            ->contains(fn ($value) => is_string($value) && trim($value) !== '');

        return view($this->viewPrefix().'.index', [
            'records' => $query->latest('id')->paginate(12)->withQueryString(),
            'domains' => $this->availableDomains($user),
            'selectedDomain' => $selectedDomain,
            'selectedType' => $type,
            'hasFilters' => $hasFilters,
            'types' => DnsRecord::TYPES,
            'isLocalOnly' => $this->dnsProvider->isLocalOnly(),
        ]);
    }

    public function create(Request $request): View
    {
        $this->authorize('create', DnsRecord::class);

        $selectedDomainId = null;
        if ($request->filled('domain_id')) {
            $domain = DomainRecord::findOrFail($request->integer('domain_id'));
            $this->authorize('createForDomain', [DnsRecord::class, $domain]);
            $selectedDomainId = $domain->id;
        }

        return view($this->viewPrefix().'.create', [
            'record' => new DnsRecord(['ttl' => 3600, 'type' => 'A']),
            'domains' => $this->availableDomains($request->user()),
            'selectedDomainId' => $selectedDomainId,
            'isLocalOnly' => $this->dnsProvider->isLocalOnly(),
        ]);
    }

    public function store(DnsRecordRequest $request): RedirectResponse
    {
        $data = $request->validatedPayload();
        $domain = DomainRecord::findOrFail($data['domain_id']);
        $this->authorize('createForDomain', [DnsRecord::class, $domain]);

        $record = DnsRecord::create($data);
        $this->dnsProvider->syncRecord($record);

        return redirect()
            ->route($this->routePrefix().'.dns-records.index')
            ->with('success', 'DNS record added.');
    }

    public function show(int $dnsRecord): View
    {
        $record = DnsRecord::with(['domain', 'domain.user'])->findOrFail($dnsRecord);
        $this->authorize('view', $record);

        return view($this->viewPrefix().'.show', [
            'record' => $record,
            'isLocalOnly' => $this->dnsProvider->isLocalOnly(),
        ]);
    }

    public function edit(Request $request, int $dnsRecord): View
    {
        $record = DnsRecord::with(['domain', 'domain.user'])->findOrFail($dnsRecord);
        $this->authorize('update', $record);

        return view($this->viewPrefix().'.edit', [
            'record' => $record,
            'domains' => $this->availableDomains($request->user()),
            'isLocalOnly' => $this->dnsProvider->isLocalOnly(),
        ]);
    }

    public function update(DnsRecordRequest $request, int $dnsRecord): RedirectResponse
    {
        $record = DnsRecord::with('domain')->findOrFail($dnsRecord);
        $this->authorize('update', $record);

        $data = $request->validatedPayload();
        $targetDomain = DomainRecord::findOrFail($data['domain_id']);
        $this->authorize('createForDomain', [DnsRecord::class, $targetDomain]);

        $record->update($data);
        $this->dnsProvider->syncRecord($record);

        return redirect()
            ->route($this->routePrefix().'.dns-records.show', $record)
            ->with('success', 'DNS record updated.');
    }

    public function destroy(int $dnsRecord): RedirectResponse
    {
        $record = DnsRecord::with('domain')->findOrFail($dnsRecord);
        $this->authorize('delete', $record);

        $this->dnsProvider->deleteRecord($record);
        $record->delete();

        return redirect()
            ->route($this->routePrefix().'.dns-records.index')
            ->with('success', 'DNS record deleted.');
    }
}
