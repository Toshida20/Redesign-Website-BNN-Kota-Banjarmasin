<?php

namespace Tests\Feature;

use App\Models\User;
use App\Support\Password;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class LoginCaseInsensitiveTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RoleSeeder::class);
    }

    public function test_login_publik_menerima_semua_varian_kapitalisasi(): void
    {
        $user = User::factory()->create([
            'role_id' => 4,
            'password' => Hash::make('password123'),
        ]);

        foreach (['password123', 'Password123', 'PASSWORD123', 'pAsSwOrD123'] as $varian) {
            $this->post('/login', ['email' => $user->email, 'password' => $varian])
                ->assertRedirect('/');
            $this->assertAuthenticatedAs($user);
            Auth::logout();
        }
    }

    public function test_login_publik_hash_lama_kapital_campuran_tetap_bisa_masuk(): void
    {
        $user = User::factory()->create([
            'role_id' => 4,
            'password' => Hash::make('RaHasia123'),
        ]);

        $this->post('/login', ['email' => $user->email, 'password' => 'RaHasia123'])
            ->assertRedirect('/');
        $this->assertAuthenticatedAs($user);
    }

    public function test_login_masuk_staf_tidak_peka_kapitalisasi(): void
    {
        $admin = User::factory()->create([
            'role_id' => 1,
            'name' => 'Admin Uji',
            'password' => Hash::make('password123'),
        ]);

        foreach (['Admin Uji', 'admin uji', 'ADMIN UJI', 'aDmIn uJi'] as $nama) {
            $this->post('/masuk', ['login' => $nama, 'password' => 'Password123'])
                ->assertRedirect(route('admin.dashboard'));
            $this->assertAuthenticatedAs($admin);
            Auth::logout();
        }

        foreach ([$admin->email, strtoupper($admin->email)] as $email) {
            $this->post('/masuk', ['login' => $email, 'password' => 'PASSWORD123'])
                ->assertRedirect(route('admin.dashboard'));
            $this->assertAuthenticatedAs($admin);
            Auth::logout();
        }
    }

    public function test_password_baru_disimpan_sebagai_lowercase(): void
    {
        $user = User::factory()->create([
            'role_id' => 4,
            'password' => Password::hash('SandiBaru123'),
        ]);

        $this->assertTrue(Hash::check('sandibaru123', $user->password));

        $this->post('/login', ['email' => $user->email, 'password' => 'SANDIBARU123'])
            ->assertRedirect('/');
        $this->assertAuthenticatedAs($user);
    }

    public function test_password_salah_tetap_ditolak(): void
    {
        $user = User::factory()->create([
            'role_id' => 4,
            'password' => Hash::make('password123'),
        ]);

        $this->from('/login')->post('/login', ['email' => $user->email, 'password' => 'password124'])
            ->assertSessionHasErrors('email');
        $this->assertGuest();

        $this->from('/masuk')->post('/masuk', ['login' => $user->email, 'password' => 'password124'])
            ->assertSessionHasErrors('login');
        $this->assertGuest();
    }

    public function test_ganti_password_profil_menerima_kapitalisasi_bebas(): void
    {
        $user = User::factory()->create([
            'role_id' => 4,
            'password' => Hash::make('oldpassword123'),
        ]);

        $this->actingAs($user)->postJson(route('user.profile.password'), [
            'current_password' => 'OLDPASSWORD123',
            'password' => 'NewPassword123',
            'password_confirmation' => 'NewPassword123',
        ])->assertStatus(200);

        $user->refresh();
        $this->assertTrue(Hash::check('newpassword123', $user->password));
    }
}