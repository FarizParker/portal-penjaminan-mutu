<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthAndRoleTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_login(): void
    {
        $admin = User::factory()->create([
            'name' => 'Admin Mutu',
            'email' => 'admin@portal.test',
            'password' => 'password123',
            'role' => 'admin',
        ]);

        $response = $this->post(route('login'), [
            'email' => 'admin@portal.test',
            'password' => 'password123',
        ]);

        $response->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticatedAs($admin);
        $this->get(route('admin.dashboard'))->assertOk();
    }

    public function test_editor_can_login(): void
    {
        $editor = User::factory()->create([
            'name' => 'Editor Mutu',
            'email' => 'editor@portal.test',
            'password' => 'password123',
            'role' => 'editor',
        ]);

        $response = $this->post(route('login'), [
            'email' => 'editor@portal.test',
            'password' => 'password123',
        ]);

        $response->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticatedAs($editor);
        $this->get(route('admin.dashboard'))->assertOk();
    }

    public function test_login_page_does_not_display_sample_credentials(): void
    {
        $this->get(route('login'))
            ->assertOk()
            ->assertSee('Masuk ke Akun')
            ->assertDontSee('Akun Uji (Data Contoh)')
            ->assertDontSee('admin@portal.ac.id')
            ->assertDontSee('editor@portal.ac.id')
            ->assertDontSee('password123');
    }

    public function test_invalid_credentials_are_rejected(): void
    {
        User::factory()->create([
            'email' => 'admin@portal.test',
            'password' => 'password123',
            'role' => 'admin',
        ]);

        $this->from(route('login'))
            ->post(route('login'), ['email' => 'admin@portal.test', 'password' => 'salah'])
            ->assertRedirect(route('login'))
            ->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_editor_cannot_access_user_management(): void
    {
        $editor = User::factory()->create(['role' => 'editor', 'password' => 'password123']);

        $this->actingAs($editor)->get(route('admin.users.index'))->assertForbidden();
        $this->actingAs($editor)->get(route('admin.users.create'))->assertForbidden();
        $this->actingAs($editor)->post(route('admin.users.store'), [
            'name' => 'Baru',
            'email' => 'baru@portal.test',
            'role' => 'admin',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ])->assertForbidden();

        $this->assertDatabaseMissing('users', ['email' => 'baru@portal.test']);
    }

    public function test_editor_cannot_manage_site_profile(): void
    {
        $editor = User::factory()->create(['role' => 'editor']);

        $this->actingAs($editor)->get(route('admin.profile.edit'))->assertForbidden();
        $this->actingAs($editor)->put(route('admin.profile.update'), [
            'site_name' => 'Diubah Editor',
            'institution_name' => 'Institusi',
            'vision' => 'Visi',
            'mission' => 'Misi',
        ])->assertForbidden();
    }

    public function test_admin_can_access_user_management(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)->get(route('admin.users.index'))->assertOk();
        $this->actingAs($admin)->get(route('admin.users.create'))->assertOk();
        $this->actingAs($admin)->get(route('admin.profile.edit'))->assertOk();
    }

    public function test_guest_cannot_access_admin_dashboard(): void
    {
        $this->get(route('admin.dashboard'))->assertRedirect(route('login'));
    }

    public function test_authenticated_user_can_logout(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)
            ->post(route('logout'))
            ->assertRedirect(route('home'));

        $this->assertGuest();
    }
}
