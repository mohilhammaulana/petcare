<?php

namespace Tests\Feature;

use App\Models\Role;
use App\Models\User;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_to_login(): void
    {
        $this->get(route('admin.dashboard'))->assertRedirect(route('login'));
    }

    public function test_registration_assigns_pengguna_even_if_role_id_is_sent(): void
    {
        $this->seed(RoleSeeder::class);
        $admin = Role::where('name', 'admin')->firstOrFail();
        $this->post(route('register.process'), [
            'name' => 'Pelanggan Baru', 'email' => 'baru@example.test',
            'password' => 'Test12345!', 'password_confirmation' => 'Test12345!',
            'role_id' => $admin->id,
        ])->assertRedirect(route('login'));

        $user = User::where('email', 'baru@example.test')->firstOrFail();
        $this->assertTrue($user->hasRole('pengguna'));
        $this->assertTrue(Hash::check('Test12345!', $user->password));
    }

    public function test_each_role_can_login_and_cannot_open_other_dashboards(): void
    {
        foreach (['admin', 'pengguna', 'keeper'] as $name) {
            $role = Role::firstOrCreate(['name' => $name]);
            $user = User::factory()->create(['role_id' => $role->id]);
            $this->post(route('login.process'), ['email' => $user->email, 'password' => 'password'])
                ->assertRedirect(route('dashboard'));
            $this->get(route('dashboard'))->assertRedirect(route($name.'.dashboard'));
            $this->get(route($name.'.dashboard'))->assertOk();
            foreach (array_diff(['admin', 'pengguna', 'keeper'], [$name]) as $other) {
                $this->get(route($other.'.dashboard'))->assertForbidden();
            }
            $this->post(route('logout'))->assertRedirect(route('login'));
            $this->assertGuest();
        }
    }

    public function test_wrong_password_does_not_authenticate(): void
    {
        $user = User::factory()->create();
        $this->from(route('login'))->post(route('login.process'), [
            'email' => $user->email, 'password' => 'wrong',
        ])->assertSessionHasErrors('email');
        $this->assertGuest();
    }
}
