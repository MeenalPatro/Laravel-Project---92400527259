<?php

namespace Tests\Feature;

use App\Models\DnsRecord;
use App\Models\DomainRecord;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class DnsManagementTest extends TestCase
{
    use RefreshDatabase;

    private function createDomain(User $owner, array $overrides = []): DomainRecord
    {
        return $owner->domainRecords()->create(array_merge([
            'domain_name' => 'bloomgarden',
            'domain_extension' => '.com',
            'registrar' => 'Cloudflare',
            'registration_date' => '2026-01-10',
            'expiry_date' => '2027-01-10',
            'status' => 'active',
            'auto_renewal' => true,
            'price' => '14.99',
            'notes' => 'Primary domain',
        ], $overrides));
    }

    private function createAdmin(): User
    {
        return User::forceCreate([
            'name' => 'Admin Bloom',
            'email' => 'dns-admin@example.test',
            'password' => Hash::make('strong-password'),
            'role' => 'admin',
            'is_active' => true,
        ]);
    }

    public function test_sidebar_displays_dns_management_link_for_users_and_admins(): void
    {
        $user = User::factory()->create();
        $admin = $this->createAdmin();

        $this->actingAs($user)
            ->get(route('user.dashboard'))
            ->assertOk()
            ->assertSee('DNS Management')
            ->assertSee(route('user.dns-records.index'));

        $this->actingAs($admin)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('DNS Management')
            ->assertSee(route('admin.dns-records.index'));
    }

    public function test_user_can_create_view_edit_and_delete_all_supported_dns_record_types(): void
    {
        $user = User::factory()->create();
        $domain = $this->createDomain($user);
        $this->actingAs($user);

        $samples = [
            ['type' => 'A', 'name' => '@', 'content' => '93.184.216.34', 'ttl' => 3600, 'priority' => null],
            ['type' => 'AAAA', 'name' => 'www', 'content' => '2001:db8::1', 'ttl' => 3600, 'priority' => null],
            ['type' => 'CNAME', 'name' => 'blog', 'content' => 'target.example.com', 'ttl' => 1800, 'priority' => null],
            ['type' => 'MX', 'name' => '@', 'content' => 'mail.example.com', 'ttl' => 3600, 'priority' => 10],
            ['type' => 'TXT', 'name' => '_dmarc', 'content' => 'v=DMARC1; p=none', 'ttl' => 7200, 'priority' => null],
            ['type' => 'NS', 'name' => '@', 'content' => 'ns1.example.com', 'ttl' => 86400, 'priority' => null],
        ];

        foreach ($samples as $payload) {
            $this->post(route('user.dns-records.store'), array_merge($payload, ['domain_id' => $domain->id]))
                ->assertRedirect(route('user.dns-records.index'));
        }

        $this->assertDatabaseCount('dns_records', 6);

        $mxRecord = DnsRecord::where('type', 'MX')->firstOrFail();

        $this->get(route('user.dns-records.index'))
            ->assertOk()
            ->assertSee('stored locally')
            ->assertSee('not automatically published to public DNS')
            ->assertSee('93.184.216.34')
            ->assertSee('2001:db8::1')
            ->assertSee('mail.example.com')
            ->assertSee('data-confirm=', false);

        $this->get(route('user.dns-records.show', $mxRecord))
            ->assertOk()
            ->assertSee('mail.example.com')
            ->assertSee('10');

        $this->get(route('user.dns-records.edit', $mxRecord))
            ->assertOk()
            ->assertSee('mail.example.com');

        $this->put(route('user.dns-records.update', $mxRecord), [
            'domain_id' => $domain->id,
            'type' => 'MX',
            'name' => '@',
            'content' => 'mx2.example.com',
            'ttl' => 1800,
            'priority' => 20,
        ])->assertRedirect(route('user.dns-records.show', $mxRecord));

        $this->assertDatabaseHas('dns_records', [
            'id' => $mxRecord->id,
            'content' => 'mx2.example.com',
            'ttl' => 1800,
            'priority' => 20,
        ]);

        $this->delete(route('user.dns-records.destroy', $mxRecord))
            ->assertRedirect(route('user.dns-records.index'));

        $this->assertDatabaseMissing('dns_records', ['id' => $mxRecord->id]);
    }

    public function test_dns_validation_enforces_record_type_rules_and_mx_priority(): void
    {
        $user = User::factory()->create();
        $domain = $this->createDomain($user);
        $this->actingAs($user);

        // Invalid IPv4 for A
        $this->from(route('user.dns-records.create'))
            ->post(route('user.dns-records.store'), [
                'domain_id' => $domain->id,
                'type' => 'A',
                'name' => '@',
                'content' => 'not-an-ip',
                'ttl' => 3600,
            ])->assertSessionHasErrors('content');

        // Invalid IPv6 for AAAA
        $this->from(route('user.dns-records.create'))
            ->post(route('user.dns-records.store'), [
                'domain_id' => $domain->id,
                'type' => 'AAAA',
                'name' => '@',
                'content' => '192.168.1.1',
                'ttl' => 3600,
            ])->assertSessionHasErrors('content');

        // IP address rejected for CNAME/MX/NS
        $this->from(route('user.dns-records.create'))
            ->post(route('user.dns-records.store'), [
                'domain_id' => $domain->id,
                'type' => 'CNAME',
                'name' => 'www',
                'content' => '93.184.216.34',
                'ttl' => 3600,
            ])->assertSessionHasErrors('content');

        // Missing priority for MX
        $this->from(route('user.dns-records.create'))
            ->post(route('user.dns-records.store'), [
                'domain_id' => $domain->id,
                'type' => 'MX',
                'name' => '@',
                'content' => 'mail.example.com',
                'ttl' => 3600,
                'priority' => '',
            ])->assertSessionHasErrors('priority');

        // TTL bounds enforced
        $this->from(route('user.dns-records.create'))
            ->post(route('user.dns-records.store'), [
                'domain_id' => $domain->id,
                'type' => 'TXT',
                'name' => '@',
                'content' => 'hello',
                'ttl' => 10,
            ])->assertSessionHasErrors('ttl');

        // Non-MX ignores supplied priority and stores null
        $this->post(route('user.dns-records.store'), [
            'domain_id' => $domain->id,
            'type' => 'A',
            'name' => 'app',
            'content' => '198.51.100.5',
            'ttl' => 3600,
            'priority' => 15,
        ])->assertRedirect(route('user.dns-records.index'));

        $this->assertDatabaseHas('dns_records', [
            'name' => 'app',
            'type' => 'A',
            'priority' => null,
        ]);
    }

    public function test_domain_selection_search_and_type_filtering_work(): void
    {
        $user = User::factory()->create();
        $firstDomain = $this->createDomain($user, ['domain_name' => 'firstbloom', 'domain_extension' => '.com']);
        $secondDomain = $this->createDomain($user, ['domain_name' => 'secondleaf', 'domain_extension' => '.org']);

        $firstDomain->dnsRecords()->create(['type' => 'A', 'name' => 'web', 'content' => '93.184.216.10', 'ttl' => 3600]);
        $firstDomain->dnsRecords()->create(['type' => 'TXT', 'name' => '_verify', 'content' => 'token-alpha', 'ttl' => 3600]);
        $secondDomain->dnsRecords()->create(['type' => 'MX', 'name' => '@', 'content' => 'mx.secondleaf.org', 'ttl' => 3600, 'priority' => 10]);

        $this->actingAs($user);

        // Domain filter
        $this->get(route('user.dns-records.index', ['domain_id' => $firstDomain->id]))
            ->assertOk()
            ->assertSee('93.184.216.10')
            ->assertSee('token-alpha')
            ->assertDontSee('mx.secondleaf.org');

        // Type filter
        $this->get(route('user.dns-records.index', ['type' => 'MX']))
            ->assertOk()
            ->assertSee('mx.secondleaf.org')
            ->assertDontSee('93.184.216.10');

        // Search filter
        $this->get(route('user.dns-records.index', ['q' => 'token-alpha']))
            ->assertOk()
            ->assertSee('_verify')
            ->assertDontSee('93.184.216.10');

        // Pre-selected domain on create page
        $this->get(route('user.dns-records.create', ['domain_id' => $secondDomain->id]))
            ->assertOk()
            ->assertSee('<option value="'.$secondDomain->id.'" selected>', false);
    }

    public function test_user_cannot_access_or_manipulate_another_users_dns_records_or_domains(): void
    {
        $owner = User::factory()->create();
        $intruder = User::factory()->create();
        $ownerDomain = $this->createDomain($owner, ['domain_name' => 'privatezone']);
        $intruderDomain = $this->createDomain($intruder, ['domain_name' => 'myzone']);

        $ownerRecord = $ownerDomain->dnsRecords()->create([
            'type' => 'A',
            'name' => '@',
            'content' => '203.0.113.42',
            'ttl' => 3600,
        ]);

        $intruderRecord = $intruderDomain->dnsRecords()->create([
            'type' => 'A',
            'name' => '@',
            'content' => '203.0.113.99',
            'ttl' => 3600,
        ]);

        $this->assertFalse(Gate::forUser($intruder)->allows('view', $ownerRecord));
        $this->assertFalse(Gate::forUser($intruder)->allows('update', $ownerRecord));
        $this->assertFalse(Gate::forUser($intruder)->allows('delete', $ownerRecord));

        $this->actingAs($intruder);

        // Index only shows own records
        $this->get(route('user.dns-records.index'))
            ->assertOk()
            ->assertSee('203.0.113.99')
            ->assertDontSee('203.0.113.42');

        // URL manipulation on index domain_id filter
        $this->get(route('user.dns-records.index', ['domain_id' => $ownerDomain->id]))
            ->assertForbidden();

        // URL manipulation on create prefill
        $this->get(route('user.dns-records.create', ['domain_id' => $ownerDomain->id]))
            ->assertForbidden();

        // Direct show/edit/update/delete URL manipulation
        $this->get(route('user.dns-records.show', $ownerRecord))->assertForbidden();
        $this->get(route('user.dns-records.edit', $ownerRecord))->assertForbidden();
        $this->put(route('user.dns-records.update', $ownerRecord), [
            'domain_id' => $ownerDomain->id,
            'type' => 'A',
            'name' => 'hacked',
            'content' => '192.0.2.1',
            'ttl' => 3600,
        ])->assertForbidden();
        $this->delete(route('user.dns-records.destroy', $ownerRecord))->assertForbidden();

        // Trying to create a record under someone else's domain_id
        $this->post(route('user.dns-records.store'), [
            'domain_id' => $ownerDomain->id,
            'type' => 'A',
            'name' => 'spoof',
            'content' => '192.0.2.1',
            'ttl' => 3600,
        ])->assertForbidden();

        // Trying to move own record to someone else's domain_id
        $this->put(route('user.dns-records.update', $intruderRecord), [
            'domain_id' => $ownerDomain->id,
            'type' => 'A',
            'name' => '@',
            'content' => '203.0.113.99',
            'ttl' => 3600,
        ])->assertForbidden();

        // User cannot hit admin DNS routes
        $this->get(route('admin.dns-records.index'))->assertForbidden();
        $this->get(route('admin.dns-records.show', $ownerRecord))->assertForbidden();

        $this->assertDatabaseHas('dns_records', [
            'id' => $ownerRecord->id,
            'content' => '203.0.113.42',
        ]);
    }

    public function test_admin_can_view_add_edit_and_delete_any_dns_record(): void
    {
        $admin = $this->createAdmin();
        $user = User::factory()->create(['name' => 'Flora User']);
        $domain = $this->createDomain($user, ['domain_name' => 'floradom']);
        $record = $domain->dnsRecords()->create([
            'type' => 'A',
            'name' => '@',
            'content' => '198.51.100.12',
            'ttl' => 3600,
        ]);

        $this->actingAs($admin);

        $this->get(route('admin.dns-records.index'))
            ->assertOk()
            ->assertSee('floradom.com')
            ->assertSee('Flora User')
            ->assertSee('198.51.100.12');

        $this->get(route('admin.dns-records.create'))->assertOk();
        $this->get(route('admin.dns-records.show', $record))->assertOk();
        $this->get(route('admin.dns-records.edit', $record))->assertOk();

        // Admin adds record for user's domain
        $this->post(route('admin.dns-records.store'), [
            'domain_id' => $domain->id,
            'type' => 'NS',
            'name' => '@',
            'content' => 'ns1.floradom.com',
            'ttl' => 3600,
        ])->assertRedirect(route('admin.dns-records.index'));

        $this->assertDatabaseHas('dns_records', [
            'domain_id' => $domain->id,
            'type' => 'NS',
            'content' => 'ns1.floradom.com',
        ]);

        // Admin edits user's record
        $this->put(route('admin.dns-records.update', $record), [
            'domain_id' => $domain->id,
            'type' => 'A',
            'name' => 'api',
            'content' => '198.51.100.77',
            'ttl' => 600,
        ])->assertRedirect(route('admin.dns-records.show', $record));

        $this->assertDatabaseHas('dns_records', [
            'id' => $record->id,
            'name' => 'api',
            'content' => '198.51.100.77',
            'ttl' => 600,
        ]);

        // Admin deletes user's record
        $this->delete(route('admin.dns-records.destroy', $record))
            ->assertRedirect(route('admin.dns-records.index'));

        $this->assertDatabaseMissing('dns_records', ['id' => $record->id]);
    }

    public function test_eloquent_relationships_and_cascade_deletion_work(): void
    {
        $user = User::factory()->create();
        $domain = $this->createDomain($user);

        $record = $domain->dnsRecords()->create([
            'type' => 'TXT',
            'name' => '@',
            'content' => 'verification=123',
            'ttl' => 3600,
        ]);

        $this->assertTrue($domain->dnsRecords->contains($record));
        $this->assertTrue($record->domain->is($domain));

        $domain->delete();

        $this->assertDatabaseMissing('dns_records', ['id' => $record->id]);
    }
}
