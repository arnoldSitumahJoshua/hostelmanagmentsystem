<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::create([
            'name' => 'Super Admin',
            'email' => 'admin@hostelms.com',
            'registration_number' => 'ADMIN001',
            'password' => Hash::make('password'),
            'is_admin' => true,
            'phone' => '+1234567890',
            'address' => 'Admin Office',
        ]);

        $this->command->info('Admin user created successfully!');
        $this->command->info('Email: admin@hostelms.com');
        $this->command->info('Password: password');
    }
}
