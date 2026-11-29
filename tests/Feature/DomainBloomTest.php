<?php

namespace Tests\Feature;

use App\Models\ContactMessage;
use App\Models\DomainRecord;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Gate;
use Tests\TestCase;

class DomainBloomTest extends TestCase
{
    use RefreshDatabase;

    private function domainData(array $overrides = []): array
    {
        return array_merge([
            'domain_name' => 'mycreativecorner',
            'domain_extension' => '.com',
            'registrar' => 'Cloudflare',
            'registration_date' => '2026-01-10',
            'expiry_date' => '2027-01-10',
            'status' => 'active',
            'auto_renewal' => '1',
            'price' => '18.99',
            'notes' => 'Personal portfolio',
        ], $overrides);
    }

    public function test_visitor_can_register_as_a_regular_user_and_reach_their_dashboard(): void
    {
        $this->get(route('home'))->assertOk();
        $this->get(route('about'))->assertOk();
        $this->get(route('features'))->assertOk();
        $this->get(route('register'))->assertOk();
        $this->get(route('login'))->assertOk();
        $response = $this->post(route('register.store'), [
            'name' => 'Meenal Patro',
            'email' => 'meenal@example.test',
            'password' => 'garden1234',
            'password_confirmation' => 'garden1234',
            'role' => 'admin',
        ]);

        $user = User::where('email', 'meenal@example.test')->firstOrFail();
        $response->assertRedirect(route('user.dashboard'));
        $this->assertSame('user', $user->role);
        $this->assertTrue($user->is_active);
        $this->assertTrue(Hash::check('garden1234', $user->password));
        $this->assertAuthenticatedAs($user);
        $this->get(route('user.dashboard'))->assertOk()->assertSee('Welcome back, Meenal Patro');
        $this->get(route('profile.edit'))->assertOk()->assertSee('Personal details');
    }

    public function test_regular_user_cannot_open_admin_pages_or_another_users_domain(): void
    {
        $user = User::factory()->create();
        $other = User::factory()->create();
        $record = $other->domainRecords()->create($this->domainData());

        $this->assertFalse(Gate::forUser($user)->allows('view', $record));
        $this->actingAs($user)->get(route('admin.dashboard'))->assertForbidden();
        $this->get(route('user.domains.show', $record))->assertNotFound();
        $this->get(route('user.domains.edit', $record))->assertNotFound();
    }

    public function test_user_and_admin_login_redirect_to_their_panels_and_logout_clears_the_session(): void
    {
        $user = User::factory()->create();
        $this->post(route('login.store'), ['email' => $user->email, 'password' => 'password'])
            ->assertRedirect(route('user.dashboard'));
        $this->assertAuthenticatedAs($user);
        $this->post(route('logout'))->assertRedirect(route('home'));
        $this->assertGuest();

        $admin = User::forceCreate(['name' => 'Admin Bloom', 'email' => 'admin-login@example.test', 'password' => Hash::make('strong-password'), 'role' => 'admin', 'is_active' => true]);
        $this->post(route('login.store'), ['email' => $admin->email, 'password' => 'strong-password'])
            ->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticatedAs($admin);
    }

    public function test_a_deactivated_account_cannot_reopen_its_profile(): void
    {
        $user = User::factory()->create();
        $user->is_active = false;
        $user->save();

        $this->actingAs($user)->get(route('profile.edit'))->assertForbidden();
    }

    public function test_user_can_create_update_view_and_delete_only_their_own_domain_records(): void
    {
        $user = User::factory()->create();
        $other = User::factory()->create();
        $this->actingAs($user);

        $this->post(route('user.domains.store'), $this->domainData(['user_id' => $other->id]))
            ->assertRedirect(route('user.domains.index'));
        $record = DomainRecord::firstOrFail();
        $this->assertSame($user->id, $record->user_id);
        $this->get(route('user.domains.show', $record))->assertOk()->assertSee('mycreativecorner.com');
        $this->put(route('user.domains.update', $record), $this->domainData(['registrar' => 'Porkbun']))
            ->assertRedirect(route('user.domains.show', $record));
        $this->assertDatabaseHas('domain_records', ['id' => $record->id, 'registrar' => 'Porkbun']);
        $this->delete(route('user.domains.destroy', $record))->assertRedirect(route('user.domains.index'));
        $this->assertDatabaseMissing('domain_records', ['id' => $record->id]);
    }

    public function test_domain_validation_rejects_an_expiry_before_registration(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->from(route('user.domains.create'))
            ->post(route('user.domains.store'), $this->domainData(['expiry_date' => '2025-12-01']))
            ->assertSessionHasErrors('expiry_date');
        $this->assertDatabaseCount('domain_records', 0);
    }

    public function test_domain_search_expiry_filters_sorting_and_pagination_work(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);
        for ($index = 0; $index < 13; $index++) {
            $user->domainRecords()->create($this->domainData([
                'domain_name' => 'garden'.str_pad((string) $index, 2, '0', STR_PAD_LEFT),
                'expiry_date' => now()->addDays(90)->toDateString(),
            ]));
        }
        $soon = $user->domainRecords()->create($this->domainData(['domain_name' => 'autumnbloom', 'expiry_date' => now()->addDays(12)->toDateString()]));
        $expired = $user->domainRecords()->create($this->domainData(['domain_name' => 'oldgarden', 'expiry_date' => now()->subDays(12)->toDateString()]));
        $outsider = User::factory()->create();
        $outsider->domainRecords()->create($this->domainData(['domain_name' => 'privategarden']));

        $this->get(route('user.domains.index', ['q' => 'autumn', 'expiry' => 'soon']))
            ->assertOk()->assertSee($soon->domain_name)->assertDontSee($expired->domain_name)->assertDontSee('privategarden');
        $this->get(route('user.domains.index', ['expiry' => 'expired']))
            ->assertOk()->assertSee($expired->domain_name)->assertDontSee($soon->domain_name);
        $this->get(route('user.domains.index', ['sort' => 'name', 'direction' => 'asc', 'page' => 2]))
            ->assertOk()->assertSee('garden10')->assertDontSee('garden00');
    }

    public function test_admin_can_manage_records_and_cannot_delete_themselves_or_the_last_admin(): void
    {
        $admin = User::forceCreate(['name' => 'Admin Bloom', 'email' => 'admin@example.test', 'password' => Hash::make('strong-password'), 'role' => 'admin', 'is_active' => true]);
        $owner = User::factory()->create();
        $record = $owner->domainRecords()->create($this->domainData());

        $this->actingAs($admin)->get(route('admin.dashboard'))->assertOk();
        $this->get(route('admin.domains.index'))->assertOk()->assertSee('mycreativecorner.com');
        $this->get(route('admin.domains.create'))->assertOk();
        $this->get(route('admin.domains.edit', $record))->assertOk();
        $this->get(route('admin.users.index'))->assertOk()->assertSee($owner->email);
        $this->get(route('admin.users.show', $owner))->assertOk()->assertSee($owner->email);
        $this->get(route('admin.users.edit', $owner))->assertOk();
        $this->put(route('admin.domains.update', $record), $this->domainData(['user_id' => $admin->id, 'registrar' => 'Porkbun']))->assertRedirect(route('admin.domains.show', $record));
        $this->assertDatabaseHas('domain_records', ['id' => $record->id, 'user_id' => $admin->id, 'registrar' => 'Porkbun']);
        $this->put(route('admin.users.update', $owner), ['name' => 'Garden Owner', 'email' => $owner->email, 'is_active' => '0'])->assertRedirect(route('admin.users.show', $owner));
        $this->assertDatabaseHas('users', ['id' => $owner->id, 'is_active' => 0]);
        $this->delete(route('admin.users.destroy', $admin))->assertRedirect();
        $this->assertDatabaseHas('users', ['id' => $admin->id]);
    }

    public function test_homepage_contact_form_saves_messages_and_rejects_invalid_input(): void
    {
        $this->get(route('home'))->assertOk()->assertSee('Developed by - Meenal Patro')->assertSee('Your Domains,');
        $this->post(route('contact.store'), [
            'name' => 'Jane Bloom', 'email' => 'jane@example.test', 'subject' => 'A little hello', 'message' => 'This is a test note.',
        ])->assertRedirect()->assertSessionHas('success');
        $this->assertDatabaseHas('contact_messages', ['email' => 'jane@example.test', 'status' => 'new']);
        $this->assertSame(1, ContactMessage::count());
        $message = ContactMessage::firstOrFail();
        $admin = User::forceCreate(['name' => 'Admin Bloom', 'email' => 'message-admin@example.test', 'password' => Hash::make('strong-password'), 'role' => 'admin', 'is_active' => true]);
        $this->actingAs($admin)->get(route('admin.messages.index'))->assertOk()->assertSee('A little hello');
        $this->patch(route('admin.messages.update', $message), ['status' => 'read'])->assertRedirect();
        $this->assertDatabaseHas('contact_messages', ['id' => $message->id, 'status' => 'read']);
        $this->from(route('home'))->post(route('contact.store'), ['name' => '', 'email' => 'bad', 'subject' => '', 'message' => ''])
            ->assertSessionHasErrors(['name', 'email', 'subject', 'message']);
    }
}
