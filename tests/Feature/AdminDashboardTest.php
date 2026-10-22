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
        $response->assertRedirect('/login');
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
        $response->assertSee('Lihat Statistik Unggahan');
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
        $response->assertSee('Aksi');

        // User accounts matching mockup
        $response->assertSee('adminbnnk@gmail.com');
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
        $posAdmin = strpos($contentAsc, 'adminbnnk@gmail.com');
        $posAuthor2 = strpos($contentAsc, 'authorbnnk2@gmail.com');
        $this->assertTrue($posAdmin < $posAuthor2, 'Pada order asc, adminbnnk (terlama) harus muncul sebelum authorbnnk2');

        // 2. Sort Descending (Terbaru)
        $responseDesc = $this->actingAs($admin)->get('/admin/dashboard?order=desc');
        $responseDesc->assertStatus(200);
        $contentDesc = $responseDesc->getContent();
        $posDescAuthor2 = strpos($contentDesc, 'authorbnnk2@gmail.com');
        $posDescAdmin = strpos($contentDesc, 'adminbnnk@gmail.com');
        $this->assertTrue($posDescAuthor2 < $posDescAdmin, 'Pada order desc, authorbnnk2 (terbaru) harus muncul sebelum adminbnnk');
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
