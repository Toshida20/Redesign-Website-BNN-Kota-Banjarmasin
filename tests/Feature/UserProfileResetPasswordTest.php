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

        // Elemen badge icon dan dropdown opsi foto profil
        $response->assertSee('avatar-badge-btn');
        $response->assertSee('icon-edit-profil.png');
        $response->assertSee('avatar-dropdown-menu');
        $response->assertSee('id="btnLihatFoto"', false);
        $response->assertSee('id="btnAmbilFoto"', false);
        $response->assertSee('id="btnUnggahFoto"', false);
        $response->assertSee('id="btnHapusFoto"', false);
        $response->assertSee('fa-regular fa-eye', false);
        $response->assertSee('fa-solid fa-camera', false);
        $response->assertSee('fa-solid fa-folder', false);
        $response->assertSee('fa-regular fa-trash-can', false);

        // Modal konfirmasi keluar perubahan belum disimpan
        $response->assertSee('id="unsavedChangesModal"', false);
        $response->assertSee('Apakah Anda yakin ingin keluar?');
        $response->assertSee('Perubahan yang belum disimpan akan hilang jika Anda keluar dari halaman ini. Apakah Anda ingin melanjutkan?');
        $response->assertSee('Buang Perubahan');
        $response->assertSee('Lanjutkan Mengedit');
    }

    public function test_profile_delete_avatar_success(): void
    {
        $user = User::factory()->create([
            'role_id' => 4,
            'avatar' => 'storage/avatars/fake_avatar.jpg',
        ]);

        $response = $this->actingAs($user)->postJson(route('user.profile.update'), [
            'name' => 'Updated User Name',
            'delete_avatar' => '1',
        ]);

        $response->assertStatus(200);
        $response->assertJson([
            'success' => true,
            'message' => 'Profil berhasil diperbarui!',
            'avatar' => asset('images/assets/public/logo/photo-profile-default-user.avif'),
            'is_default' => true,
        ]);

        $user->refresh();
        $this->assertNull($user->avatar);
        $this->assertEquals('Updated User Name', $user->name);
    }

    public function test_profile_default_avatar_for_regular_user(): void
    {
        $user = User::factory()->create([
            'role_id' => 4, // user
            'avatar' => null,
        ]);

        $this->assertStringContainsString('photo-profile-default-user.avif', $user->getDefaultAvatarUrl());
        $this->assertStringContainsString('photo-profile-default-user.avif', $user->getAvatarUrl());

        $response = $this->actingAs($user)->get(route('user.profile'));
        $response->assertStatus(200);
        $response->assertSee('photo-profile-default-user.avif');
    }

    public function test_profile_default_avatar_for_staff_roles(): void
    {
        // Admin
        $admin = User::factory()->create([
            'role_id' => 1, // admin
            'avatar' => 'storage/avatars/admin_avatar.jpg',
        ]);
        $this->assertStringContainsString('photo-profile-default-petugas.avif', $admin->getDefaultAvatarUrl());

        // Deleting avatar replaces with petugas default
        $response = $this->actingAs($admin)->postJson(route('user.profile.update'), [
            'name' => 'Admin Name',
            'delete_avatar' => '1',
        ]);
        $response->assertStatus(200);
        $response->assertJson([
            'success' => true,
            'avatar' => asset('images/assets/public/logo/photo-profile-default-petugas.avif'),
            'is_default' => true,
        ]);
        $admin->refresh();
        $this->assertNull($admin->avatar);
        $this->assertStringContainsString('photo-profile-default-petugas.avif', $admin->getAvatarUrl());

        // Editor
        $editor = User::factory()->create([
            'role_id' => 2, // editor
            'avatar' => null,
        ]);
        $this->assertStringContainsString('photo-profile-default-petugas.avif', $editor->getDefaultAvatarUrl());

        // Author
        $author = User::factory()->create([
            'role_id' => 3, // author
            'avatar' => null,
        ]);
        $this->assertStringContainsString('photo-profile-default-petugas.avif', $author->getDefaultAvatarUrl());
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
