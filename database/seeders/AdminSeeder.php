<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{

    public function run(): void
    {

        $superAdminRole = Role::firstOrCreate(['name' => 'super_admin']);
        $adminRole = Role::firstOrCreate(['name' => 'admin']);

        $createdDate = '2026-10-20 08:00:00';

        // Akun staf standar pengujian
        User::updateOrCreate(
            ['email' => 'admin@bnnk.go.id'],
            [
                'name' => 'admin-bnnk',
                'password' => Hash::make('password123'),
                'role_id' => $superAdminRole->id,
                'email_verified_at' => now(),
                'is_active' => true,
                'created_at' => $createdDate,
            ]
        );

        User::updateOrCreate(
            ['email' => 'editor@bnnk.go.id'],
            [
                'name' => 'editor-bnnk',
                'password' => Hash::make('password123'),
                'role_id' => $adminRole->id,
                'email_verified_at' => now(),
                'is_active' => true,
                'created_at' => $createdDate,
            ]
        );

        User::updateOrCreate(
            ['email' => 'author@bnnk.go.id'],
            [
                'name' => 'author-bnn',
                'password' => Hash::make('password123'),
                'role_id' => $adminRole->id,
                'email_verified_at' => now(),
                'is_active' => true,
                'created_at' => $createdDate,
            ]
        );

        // Akun staf persis sesuai konfigurasi terbaru
        User::updateOrCreate(
            ['email' => 'freejpgtopng1@gmail.com'],
            [
                'name' => 'admin-bnnk',
                'password' => Hash::make('password123'),
                'role_id' => $superAdminRole->id,
                'email_verified_at' => now(),
                'is_active' => true,
                'created_at' => '2026-10-20 08:00:00',
            ]
        );

        User::updateOrCreate(
            ['email' => 'freejpgtopng2@gmail.com'],
            [
                'name' => 'editor-bnnk',
                'password' => Hash::make('password123'),
                'role_id' => $adminRole->id,
                'email_verified_at' => now(),
                'is_active' => true,
                'created_at' => '2026-10-20 08:30:00',
            ]
        );

        User::updateOrCreate(
            ['email' => 'freejpgtopng3@gmail.com'],
            [
                'name' => 'author-bnn',
                'password' => Hash::make('password123'),
                'role_id' => $adminRole->id,
                'email_verified_at' => now(),
                'is_active' => true,
                'created_at' => '2026-10-20 09:00:00',
            ]
        );
    }
}
