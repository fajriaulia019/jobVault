<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    private function userRoleId(): int
    {
        return (int) DB::table('roles')->where('name', 'user')->value('id');
    }

    public function test_register_creates_user_with_unique_lowercase_username_and_default_role(): void
    {
        $response = $this->post(route('register.store'), [
            'name' => 'Budi Santoso',
            'username' => 'BudiSantoso',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $response->assertRedirect(route('dashboard'));
        $this->assertAuthenticated();
        $this->assertDatabaseHas('users', [
            'name' => 'Budi Santoso',
            'username' => 'budisantoso',
            'email' => null,
            'role_id' => $this->userRoleId(),
        ]);
        $this->assertDatabaseHas('roles', ['name' => 'admin']);
        $this->assertDatabaseHas('roles', ['name' => 'user']);
    }

    public function test_register_rejects_duplicate_username_case_insensitively(): void
    {
        User::factory()->create(['username' => 'budi']);

        $response = $this->from(route('register'))->post(route('register.store'), [
            'name' => 'Budi Lain',
            'username' => 'BUDI',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $response->assertRedirect(route('register'));
        $response->assertSessionHasErrors('username');
        $this->assertDatabaseCount('users', 1);
    }

    public function test_register_requires_valid_username_and_password_confirmation(): void
    {
        $response = $this->from(route('register'))->post(route('register.store'), [
            'name' => 'Budi',
            'username' => 'budi santoso',
            'password' => 'password123',
            'password_confirmation' => 'berbeda',
        ]);

        $response->assertRedirect(route('register'));
        $response->assertSessionHasErrors(['username', 'password']);
        $this->assertDatabaseCount('users', 0);
    }

    public function test_login_uses_username_and_redirects_to_dashboard(): void
    {
        $user = User::factory()->create([
            'username' => 'budi',
            'password' => Hash::make('password123'),
        ]);

        $response = $this->post(route('login.store'), [
            'username' => 'budi',
            'password' => 'password123',
        ]);

        $response->assertRedirect(route('dashboard'));
        $this->assertAuthenticatedAs($user);
    }

    public function test_login_username_is_case_sensitive(): void
    {
        User::factory()->create([
            'username' => 'budi',
            'password' => Hash::make('password123'),
        ]);

        $response = $this->from(route('login'))->post(route('login.store'), [
            'username' => 'BUDI',
            'password' => 'password123',
        ]);

        $response->assertRedirect(route('login'));
        $response->assertSessionHasErrors('username');
        $this->assertGuest();
    }

    public function test_login_fails_with_wrong_password(): void
    {
        User::factory()->create([
            'username' => 'budi',
            'password' => Hash::make('password123'),
        ]);

        $response = $this->from(route('login'))->post(route('login.store'), [
            'username' => 'budi',
            'password' => 'salah',
        ]);

        $response->assertRedirect(route('login'));
        $response->assertSessionHasErrors('username');
        $this->assertGuest();
    }

    public function test_login_is_rate_limited_with_error_on_login_page(): void
    {
        $this->freezeTime(function (): void {
            $user = User::factory()->create([
                'username' => 'budi',
                'password' => Hash::make('password123'),
            ]);

            for ($attempt = 0; $attempt < 5; $attempt++) {
                $this->from(route('login'))->post(route('login.store'), [
                    'username' => 'tidak-ada-'.$attempt,
                    'password' => 'salah',
                ])->assertRedirect(route('login'));

                if ($attempt < 4) {
                    $this->travel(10)->seconds();
                }
            }

            $response = $this->from(route('login'))->post(route('login.store'), [
                'username' => 'budi',
                'password' => 'password123',
            ]);

            $response->assertRedirect(route('login'));
            $response->assertSessionHasErrors([
                'username' => 'Terlalu banyak percobaan login. Coba lagi dalam 60 detik.',
            ]);
            $response->assertSessionHasInput('username', 'budi');
            $response->assertSessionHas('lockout_seconds', 60);
            $this->assertGuest();

            $sessionCookie = config('session.cookie');
            $sessionId = $response->getCookie($sessionCookie)->getValue();

            $this->withCookie($sessionCookie, $sessionId)
                ->get(route('login'))
                ->assertOk()
                ->assertSee('data-countdown-seconds="60"', false);

            $this->travel(59)->seconds();

            $response = $this->from(route('login'))->post(route('login.store'), [
                'username' => 'budi',
                'password' => 'password123',
            ]);

            $response->assertRedirect(route('login'));
            $response->assertSessionHasErrors([
                'username' => 'Terlalu banyak percobaan login. Coba lagi dalam 1 detik.',
            ]);
            $this->assertGuest();

            $this->travel(1)->seconds();

            $response = $this->from(route('login'))->post(route('login.store'), [
                'username' => 'budi',
                'password' => 'password123',
            ]);

            $response->assertRedirect(route('dashboard'));
            $this->assertAuthenticatedAs($user);
        });
    }

    public function test_authenticated_user_is_redirected_away_from_login_and_register(): void
    {
        $this->actingAs(User::factory()->create());

        $this->get(route('login'))->assertRedirect(route('dashboard'));
        $this->get(route('register'))->assertRedirect(route('dashboard'));
    }

    public function test_guest_is_redirected_to_login_from_protected_pages(): void
    {
        $this->get(route('dashboard'))->assertRedirect(route('login'));
        $this->get(route('job-listings.index'))->assertRedirect(route('login'));
        $this->get(route('password.edit'))->assertRedirect(route('login'));
    }

    public function test_guest_can_view_login_and_register_pages(): void
    {
        $this->get(route('login'))
            ->assertOk()
            ->assertSee('name="username"', false);

        $this->get(route('register'))
            ->assertOk()
            ->assertSee('name="username"', false)
            ->assertSee('name="password_confirmation"', false);
    }

    public function test_authenticated_user_can_view_change_password_page(): void
    {
        $this->actingAs(User::factory()->create());

        $this->get(route('password.edit'))
            ->assertOk()
            ->assertSee('Ganti Password')
            ->assertSee('name="current_password"', false)
            ->assertSee('Keluar');
    }

    public function test_user_can_update_password_with_current_password(): void
    {
        $user = User::factory()->create([
            'password' => Hash::make('password123'),
        ]);

        $response = $this->actingAs($user)
            ->from(route('password.edit'))
            ->put(route('user-password.update'), [
                'current_password' => 'password123',
                'password' => 'password-baru-456',
                'password_confirmation' => 'password-baru-456',
            ]);

        $response->assertRedirect(route('password.edit'));
        $response->assertSessionHasNoErrors();
        $response->assertSessionHas('status', 'password-updated');
        $this->assertTrue(Hash::check('password-baru-456', $user->fresh()->password));
    }

    public function test_update_password_rejects_wrong_current_password(): void
    {
        $user = User::factory()->create([
            'password' => Hash::make('password123'),
        ]);

        $response = $this->actingAs($user)
            ->from(route('password.edit'))
            ->put(route('user-password.update'), [
                'current_password' => 'salah',
                'password' => 'password-baru-456',
                'password_confirmation' => 'password-baru-456',
            ]);

        $response->assertRedirect(route('password.edit'));
        $response->assertSessionHasErrors(['current_password'], null, 'updatePassword');
        $this->assertTrue(Hash::check('password123', $user->fresh()->password));
    }

    public function test_user_can_logout(): void
    {
        $this->actingAs(User::factory()->create());

        $this->post(route('logout'))->assertRedirect('/');

        $this->assertGuest();
    }
}
