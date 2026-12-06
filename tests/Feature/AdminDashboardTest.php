<?php

namespace Tests\Feature;

use App\Models\Role;
use App\Models\User;
use Database\Seeders\AdminSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminDashboardTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(AdminSeeder::class);
    }

    public function test_guest_cannot_access_admin_dashboard(): void
    {
        $response = $this->get('/admin/dashboard');
        $response->assertStatus(404);
        $response->assertSee('Page Not Found');
    }

    public function test_admin_dashboard_renders_identical_to_mockup(): void
    {
        $admin = User::where('email', 'adminbnnk@gmail.com')->first();

        $response = $this->actingAs($admin)->get('/admin/dashboard');

        $response->assertStatus(200);

        // Header Topbar
        $response->assertSee('Badan Narkotika Nasional');
        $response->assertSee('Kota Banjarmasin');
        $response->assertSee('Selamat datang kembali,');
        $response->assertSee('Admin BNNK');

        // Sidebar Menus
        $response->assertSee('Kembali ke Beranda');
        $response->assertSee('Kelola Akun Petugas');
        $response->assertSee('Lihat Unggahan');
        $response->assertSee('Pengaturan');
        $response->assertSee('Layanan Kontak');
        $response->assertSee('Keluar Akun');

        // Main Controls
        $response->assertSee('Kelola Akun Petugas');
        $response->assertSee('Semua Akun Petugas');
        $response->assertSee('Oktober');
        $response->assertSee('2026');
        $response->assertSee('Saring');
        $response->assertSee('Ketik yang ingin anda cari');
        $response->assertSee('Cari');
        $response->assertSee('Tambah Akun Petugas');

        // Table Headers & Content
        $response->assertSee('Nama');
        $response->assertSee('Alamat Email');
        $response->assertSee('Role');
        $response->assertSee('Dibuat sejak');

        // Pastikan akun admin sendiri TIDAK muncul di daftar kelola akun petugas
        $response->assertDontSee('adminbnnk@gmail.com');

        // Akun petugas (Editor & Author) tetap muncul
        $response->assertSee('Editor BNNK');
        $response->assertSee('editorbnnk@gmail.com');
        $response->assertSee('authorbnnk1@gmail.com');
        $response->assertSee('authorbnnk2@gmail.com');
    }

    public function test_admin_can_create_new_staff_account(): void
    {
        $admin = User::where('email', 'adminbnnk@gmail.com')->first();

        $response = $this->actingAs($admin)->post('/admin/users', [
            'name'                  => 'Author Baru BNNK',
            'email'                 => 'authorbaru@gmail.com',
            'role'                  => 'author',
            'password'              => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $response->assertRedirect(route('admin.dashboard'));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('users', [
            'email' => 'authorbaru@gmail.com',
            'name'  => 'Author Baru BNNK',
        ]);
    }

    public function test_admin_cannot_delete_own_active_account(): void
    {
        $admin = User::where('email', 'adminbnnk@gmail.com')->first();

        $response = $this->actingAs($admin)->delete('/admin/users/' . $admin->id);

        $response->assertRedirect(route('admin.dashboard'));
        $response->assertSessionHasErrors('delete_error');

        $this->assertDatabaseHas('users', [
            'id' => $admin->id,
        ]);
    }

    public function test_admin_dashboard_sorting_by_date_asc_and_desc(): void
    {
        $admin = User::where('email', 'adminbnnk@gmail.com')->first();

        // 1. Sort Ascending (Terlama)
        $responseAsc = $this->actingAs($admin)->get('/admin/dashboard?order=asc');
        $responseAsc->assertStatus(200);
        $contentAsc = $responseAsc->getContent();
        $posEditor = strpos($contentAsc, 'editorbnnk@gmail.com');
        $posAuthor2 = strpos($contentAsc, 'authorbnnk2@gmail.com');
        $this->assertTrue($posEditor < $posAuthor2, 'Pada order asc, editorbnnk (terlama) harus muncul sebelum authorbnnk2');

        // 2. Sort Descending (Terbaru)
        $responseDesc = $this->actingAs($admin)->get('/admin/dashboard?order=desc');
        $responseDesc->assertStatus(200);
        $contentDesc = $responseDesc->getContent();
        $posDescAuthor2 = strpos($contentDesc, 'authorbnnk2@gmail.com');
        $posDescEditor = strpos($contentDesc, 'editorbnnk@gmail.com');
        $this->assertTrue($posDescAuthor2 < $posDescEditor, 'Pada order desc, authorbnnk2 (terbaru) harus muncul sebelum editorbnnk');
    }

    public function test_admin_and_own_account_do_not_appear_on_petugas_list(): void
    {
        $admin = User::where('email', 'adminbnnk@gmail.com')->first();

        $response = $this->actingAs($admin)->get('/admin/dashboard');

        $response->assertStatus(200);
        // Pastikan akun admin sendiri maupun role admin tidak tampil dalam daftar kelola petugas
        $response->assertDontSee('adminbnnk@gmail.com');
        $response->assertDontSee('admin@bnnk.go.id');
    }

    public function test_admin_cannot_edit_or_delete_admin_account_via_petugas_management(): void
    {
        $admin = User::where('email', 'adminbnnk@gmail.com')->first();
        $otherAdmin = User::where('email', 'admin@bnnk.go.id')->first();

        // Coba edit akun admin lain via form edit petugas
        $responseEdit = $this->actingAs($admin)->get('/admin/users/' . $otherAdmin->id . '/edit');
        $responseEdit->assertRedirect(route('admin.dashboard'));
        $responseEdit->assertSessionHasErrors('user_error');

        // Coba perbarui akun admin lain via form edit petugas
        $responseUpdate = $this->actingAs($admin)->put('/admin/users/' . $otherAdmin->id, [
            'name'  => 'Admin Diubah',
            'email' => 'admin@bnnk.go.id',
            'role'  => 'author',
        ]);
        $responseUpdate->assertRedirect(route('admin.dashboard'));
        $responseUpdate->assertSessionHasErrors('user_error');

        // Coba hapus akun admin lain via form hapus petugas
        $responseDelete = $this->actingAs($admin)->delete('/admin/users/' . $otherAdmin->id);
        $responseDelete->assertRedirect(route('admin.dashboard'));
        $responseDelete->assertSessionHasErrors('delete_error');

        $this->assertDatabaseHas('users', ['id' => $otherAdmin->id]);
    }

    public function test_scrollpad_and_sort_arrows_elements_are_rendered(): void
    {
        $admin = User::where('email', 'adminbnnk@gmail.com')->first();

        $response = $this->actingAs($admin)->get('/admin/dashboard');

        $response->assertStatus(200);
        $response->assertSee('admin-table-scrollpad');
        $response->assertSee('scrollpad-arrow-up');
        $response->assertSee('scrollpad-arrow-down');
        $response->assertSee('scrollpad-thumb');
        $response->assertSee('sort-arrow-up');
        $response->assertSee('sort-arrow-down');
        $response->assertSee('Saring dari yang terlama');
        $response->assertSee('Saring dari yang terbaru');
    }

    public function test_public_users_do_not_appear_on_admin_dashboard(): void
    {
        $admin = User::where('email', 'adminbnnk@gmail.com')->first();
        $userRole = Role::firstOrCreate(['name' => 'user']);

        $publicUser = User::create([
            'name'              => 'User Publik Terdaftar',
            'email'             => 'userpublik@gmail.com',
            'role_id'           => $userRole->id,
            'password'          => bcrypt('password123'),
            'is_active'         => true,
            'email_verified_at' => now(),
        ]);

        $response = $this->actingAs($admin)->get('/admin/dashboard');

        $response->assertStatus(200);
        $response->assertDontSee('userpublik@gmail.com');
        $response->assertDontSee('User Publik Terdaftar');
    }

    public function test_admin_cannot_create_public_user(): void
    {
        $admin = User::where('email', 'adminbnnk@gmail.com')->first();

        $response = $this->actingAs($admin)->post('/admin/users', [
            'name'                  => 'Akun Publik Baru',
            'email'                 => 'publikbaru@gmail.com',
            'role'                  => 'user',
            'password'              => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $response->assertSessionHasErrors('role');
        $this->assertDatabaseMissing('users', ['email' => 'publikbaru@gmail.com']);
    }

    public function test_admin_cannot_edit_public_user(): void
    {
        $admin = User::where('email', 'adminbnnk@gmail.com')->first();
        $userRole = Role::firstOrCreate(['name' => 'user']);

        $publicUser = User::create([
            'name'              => 'User Publik Edit',
            'email'             => 'useredit@gmail.com',
            'role_id'           => $userRole->id,
            'password'          => bcrypt('password123'),
            'is_active'         => true,
            'email_verified_at' => now(),
        ]);

        $response = $this->actingAs($admin)->get('/admin/users/' . $publicUser->id . '/edit');

        $response->assertRedirect(route('admin.dashboard'));
        $response->assertSessionHasErrors('user_error');
    }

    public function test_admin_cannot_update_public_user(): void
    {
        $admin = User::where('email', 'adminbnnk@gmail.com')->first();
        $userRole = Role::firstOrCreate(['name' => 'user']);

        $publicUser = User::create([
            'name'              => 'User Publik Asli',
            'email'             => 'userasli@gmail.com',
            'role_id'           => $userRole->id,
            'password'          => bcrypt('password123'),
            'is_active'         => true,
            'email_verified_at' => now(),
        ]);

        $response = $this->actingAs($admin)->put('/admin/users/' . $publicUser->id, [
            'name'                  => 'Nama Diubah Admin',
            'email'                 => 'userasli@gmail.com',
            'role'                  => 'author',
        ]);

        $response->assertRedirect(route('admin.dashboard'));
        $response->assertSessionHasErrors('user_error');

        $this->assertDatabaseHas('users', [
            'id'      => $publicUser->id,
            'name'    => 'User Publik Asli',
            'role_id' => $userRole->id,
        ]);
    }

    public function test_admin_cannot_delete_public_user(): void
    {
        $admin = User::where('email', 'adminbnnk@gmail.com')->first();
        $userRole = Role::firstOrCreate(['name' => 'user']);

        $publicUser = User::create([
            'name'              => 'User Publik Hapus',
            'email'             => 'userhapus@gmail.com',
            'role_id'           => $userRole->id,
            'password'          => bcrypt('password123'),
            'is_active'         => true,
            'email_verified_at' => now(),
        ]);

        $response = $this->actingAs($admin)->delete('/admin/users/' . $publicUser->id);

        $response->assertRedirect(route('admin.dashboard'));
        $response->assertSessionHasErrors('delete_error');

        $this->assertDatabaseHas('users', [
            'id' => $publicUser->id,
        ]);
    }
}
