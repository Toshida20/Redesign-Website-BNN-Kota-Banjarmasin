<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class UserProfileResetPasswordTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RoleSeeder::class);
    }

    public function test_user_profile_page_renders_with_exact_login_card_elements(): void
    {
        $user = User::factory()->create([
            'role_id' => 4,
            'password' => Hash::make('password123'),
        ]);

        $response = $this->actingAs($user)->get(route('user.profile'));

        $response->assertStatus(200);
        $response->assertSee('flip-card-wrapper');
        $response->assertSee('id="passwordForm"', false);
        $response->assertSee('id="passwordAlertContainer"', false);
        $response->assertSee('input-wrap');
        $response->assertSee('eye-btn');
        $response->assertSee('btn-reset-submit');
    }

    public function test_profile_update_password_with_wrong_current_password_returns_422(): void
    {
        $user = User::factory()->create([
            'role_id' => 4,
            'password' => Hash::make('oldpassword123'),
        ]);

        $response = $this->actingAs($user)->postJson(route('user.profile.password'), [
            'current_password' => 'wrongpassword',
            'password' => 'newpassword123',
            'password_confirmation' => 'newpassword123',
        ]);

        $response->assertStatus(422);
        $response->assertJson([
            'success' => false,
            'message' => 'Password saat ini yang Anda masukkan salah.',
        ]);
    }

    public function test_profile_update_password_success(): void
    {
        $user = User::factory()->create([
            'role_id' => 4,
            'password' => Hash::make('oldpassword123'),
        ]);

        $response = $this->actingAs($user)->postJson(route('user.profile.password'), [
            'current_password' => 'oldpassword123',
            'password' => 'newpassword123',
            'password_confirmation' => 'newpassword123',
        ]);

        $response->assertStatus(200);
        $response->assertJson([
            'success' => true,
            'message' => 'Password berhasil diubah!',
        ]);

        $user->refresh();
        $this->assertTrue(Hash::check('newpassword123', $user->password));
    }
}
