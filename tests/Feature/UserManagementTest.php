<?php

namespace Tests\Feature;

use App\Models\News;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class UserManagementTest extends TestCase
{
    use RefreshDatabase;

    private function payload(array $overrides = []): array
    {
        return array_replace(['name' => 'Admin Baru', 'email' => 'Baru@Desa.test', 'password' => 'rahasia-desa-1', 'password_confirmation' => 'rahasia-desa-1'], $overrides);
    }

    public function test_user_and_account_routes_require_authentication(): void
    {
        $user = User::factory()->create();
        foreach ([route('admin.users.index'), route('admin.users.create'), route('admin.users.edit', $user), route('admin.account.edit')] as $url) {
            $this->get($url)->assertRedirect(route('admin.login'));
        }
        $this->post(route('admin.users.store'), $this->payload())->assertRedirect(route('admin.login'));
        $this->delete(route('admin.users.destroy', $user))->assertRedirect(route('admin.login'));
        $this->assertDatabaseCount('users', 1);
    }

    public function test_admin_can_create_a_user_who_can_log_in(): void
    {
        $this->actingAs(User::factory()->create())->post(route('admin.users.store'), $this->payload())->assertRedirect(route('admin.users.index'));
        $this->get(route('admin.users.index', ['search' => 'baru@']))->assertOk()->assertSeeText('Admin Baru');
        $this->post(route('admin.logout'));
        $this->post(route('admin.login.store'), ['email' => 'baru@desa.test', 'password' => 'rahasia-desa-1'])->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticated();
    }

    public function test_weak_unconfirmed_and_duplicate_credentials_are_rejected_in_indonesian(): void
    {
        $admin = User::factory()->create(['email' => 'ada@desa.test']);
        $this->actingAs($admin)->post(route('admin.users.store'), $this->payload(['email' => 'ADA@desa.test', 'password' => 'pendek', 'password_confirmation' => 'beda']))
            ->assertSessionHasErrors(['email' => 'Email sudah digunakan.', 'password']);
        $this->post(route('admin.users.store'), [])->assertSessionHasErrors(['name' => 'Nama wajib diisi.', 'password' => 'Kata sandi wajib diisi.']);
        $this->assertDatabaseCount('users', 1);
    }

    public function test_updating_another_admin_keeps_password_when_blank(): void
    {
        $other = User::factory()->create(['password' => 'sandi-lama-1']);
        $this->actingAs(User::factory()->create());
        $this->get(route('admin.users.edit', $other))->assertOk();
        $this->patch(route('admin.users.update', $other), ['name' => 'Nama Baru', 'email' => $other->email, 'password' => ''])->assertSessionHasNoErrors();
        $this->assertSame('Nama Baru', $other->fresh()->name);
        $this->assertTrue(Hash::check('sandi-lama-1', $other->fresh()->password));
    }

    public function test_own_account_cannot_be_changed_or_deleted_through_user_management(): void
    {
        $admin = User::factory()->create();
        $this->actingAs($admin);
        $this->get(route('admin.users.edit', $admin))->assertRedirect(route('admin.account.edit'));
        $this->patch(route('admin.users.update', $admin), ['name' => 'X', 'email' => $admin->email])->assertForbidden();
        $this->delete(route('admin.users.destroy', $admin))->assertSessionHas('error');
        $this->assertModelExists($admin);
    }

    public function test_deleting_an_admin_keeps_authored_content(): void
    {
        $author = User::factory()->create();
        $news = News::factory()->create(['user_id' => $author->id]);
        $this->actingAs(User::factory()->create())->delete(route('admin.users.destroy', $author))->assertRedirect(route('admin.users.index'));
        $this->assertModelMissing($author);
        $this->assertNull($news->fresh()->user_id);
    }

    public function test_account_update_requires_current_password_and_keeps_this_session(): void
    {
        $admin = User::factory()->create(['password' => 'sandi-lama-1']);
        $this->actingAs($admin)->get(route('admin.account.edit'))->assertOk();
        $data = $this->payload(['email' => $admin->email]);
        $this->patch(route('admin.account.update'), [...$data, 'current_password' => 'salah'])->assertSessionHasErrors(['current_password' => 'Kata sandi salah.']);
        $this->patch(route('admin.account.update'), [...$data, 'current_password' => 'sandi-lama-1'])->assertSessionHasNoErrors();
        $this->assertTrue(Hash::check('rahasia-desa-1', $admin->fresh()->password));
        $this->get(route('admin.dashboard'))->assertOk();
    }

    public function test_session_with_an_outdated_password_is_signed_out(): void
    {
        $admin = User::factory()->create();
        $this->actingAs($admin)->get(route('admin.dashboard'))->assertOk();
        $admin->update(['password' => 'diubah-dari-perangkat-lain-1']);
        $this->get(route('admin.dashboard'))->assertRedirect(route('admin.login'));
        $this->assertGuest();
    }

    public function test_console_command_creates_the_first_admin(): void
    {
        $this->artisan('admin:create')
            ->expectsQuestion('Nama', 'Admin Desa')->expectsQuestion('Email', 'Admin@Desa.test')
            ->expectsQuestion('Kata sandi', 'rahasia-desa-1')->expectsQuestion('Ulangi kata sandi', 'rahasia-desa-1')
            ->assertSuccessful();
        $this->assertTrue(Hash::check('rahasia-desa-1', User::where('email', 'admin@desa.test')->sole()->password));

        $this->artisan('admin:create')
            ->expectsQuestion('Nama', 'Lain')->expectsQuestion('Email', 'admin@desa.test')
            ->expectsQuestion('Kata sandi', 'lemah')->expectsQuestion('Ulangi kata sandi', 'lemah')
            ->assertFailed();
        $this->assertDatabaseCount('users', 1);
    }
}
