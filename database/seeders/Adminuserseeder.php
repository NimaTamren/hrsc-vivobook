<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@demo.local'],
            [
                'name'       => 'Admin Demo',
                'username'   => 'admin',
                'password'   => Hash::make('password123'),
                'status'     => 'active',
                'is_admin'   => true,
                'permissions' => null,
                'email_verified_at' => now(),
            ]
        );
    }
}
