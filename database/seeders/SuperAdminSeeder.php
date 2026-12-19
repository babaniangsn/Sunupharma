<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class SuperAdminSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@sunupharma.sn'],
            [
                'name' => 'Super Admin SunuPharma',
                'password' => Hash::make('Password123!'),
                'role' => 'super_admin',
                'email_verified_at' => now(),
            ]
        );
    }
}
