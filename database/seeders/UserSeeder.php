<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Admin User
        $admin = User::firstOrCreate(
            ['email' => 'superadmin@4nh.lk'],
            [
                'name'     => 'Admin User',
                'password' => Hash::make('123456789'),
            ]
        );
        $admin->assignRole('admin');

        // 2. Editor User
        $editor = User::firstOrCreate(
            ['email' => 'editor@4nh.lk'],
            [
                'name'     => 'Editor User',
                'password' => Hash::make('123456789'),
            ]
        );
        $editor->assignRole('editor');

        // 3. Reader User
        $reader = User::firstOrCreate(
            ['email' => 'reader@4nh.lk'],
            [
                'name'     => 'Reader User',
                'password' => Hash::make('123456789'),
            ]
        );
        $reader->assignRole('reader');
    }
}
