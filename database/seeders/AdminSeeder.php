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

        $adminRole = Role::firstOrCreate(['name' => 'admin']);
        $editorRole = Role::firstOrCreate(['name' => 'editor']);
        $authorRole = Role::firstOrCreate(['name' => 'author']);

        $createdDate = '2026-10-20 08:00:00';

        // Akun staf standar pengujian
        User::updateOrCreate(
            ['email' => 'admin@bnnk.go.id'],
            [
                'name' => 'Admin BNNK',
                'password' => Hash::make('password123'),
                'role_id' => $adminRole->id,
                'email_verified_at' => now(),
                'is_active' => true,
                'created_at' => $createdDate,
            ]
        );

        User::updateOrCreate(
            ['email' => 'editor@bnnk.go.id'],
            [
                'name' => 'Editor BNNK',
                'password' => Hash::make('password123'),
                'role_id' => $editorRole->id,
                'email_verified_at' => now(),
                'is_active' => true,
                'created_at' => $createdDate,
            ]
        );

        User::updateOrCreate(
            ['email' => 'author@bnnk.go.id'],
            [
                'name' => 'Author BNNK',
                'password' => Hash::make('password123'),
                'role_id' => $authorRole->id,
                'email_verified_at' => now(),
                'is_active' => true,
                'created_at' => $createdDate,
            ]
        );

        // Akun staf persis sesuai mockup dashboard admin (dengan timestamp urut)
        User::updateOrCreate(
            ['email' => 'adminbnnk@gmail.com'],
            [
                'name' => 'Admin BNNK',
                'password' => Hash::make('password123'),
                'role_id' => $adminRole->id,
                'email_verified_at' => now(),
                'is_active' => true,
                'created_at' => '2026-10-20 08:00:00',
            ]
        );

        User::updateOrCreate(
            ['email' => 'editorbnnk@gmail.com'],
            [
                'name' => 'Editor BNNK',
                'password' => Hash::make('password123'),
                'role_id' => $editorRole->id,
                'email_verified_at' => now(),
                'is_active' => true,
                'created_at' => '2026-10-20 08:30:00',
            ]
        );

        User::updateOrCreate(
            ['email' => 'authorbnnk1@gmail.com'],
            [
                'name' => 'Author BNNK',
                'password' => Hash::make('password123'),
                'role_id' => $authorRole->id,
                'email_verified_at' => now(),
                'is_active' => true,
                'created_at' => '2026-10-20 09:00:00',
            ]
        );

        User::updateOrCreate(
            ['email' => 'authorbnnk2@gmail.com'],
            [
                'name' => 'Author BNNK',
                'password' => Hash::make('password123'),
                'role_id' => $authorRole->id,
                'email_verified_at' => now(),
                'is_active' => true,
                'created_at' => '2026-10-20 09:30:00',
            ]
        );
    }
}
