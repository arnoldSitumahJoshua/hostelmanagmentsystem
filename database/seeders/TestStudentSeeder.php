<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Room;
use App\Models\Booking;
use Illuminate\Support\Facades\Hash;

class TestStudentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create test student
        $student = User::create([
            'name' => 'John Student',
            'email' => 'john@student.com',
            'registration_number' => 'STU2024001',
            'password' => Hash::make('password'),
            'is_admin' => false,
            'phone' => '+1234567891',
            'address' => 'Student Hostel, Room 101',
        ]);

        $this->command->info('Test student created successfully!');
        $this->command->info('Email: john@student.com');
        $this->command->info('Registration: STU2024001');
        $this->command->info('Password: password');

        // Create some rooms if none exist
        if (Room::count() == 0) {
            $rooms = [
                ['room_number' => 'A101', 'capacity' => 4, 'floor' => '1st Floor', 'building' => 'Block A'],
                ['room_number' => 'A102', 'capacity' => 4, 'floor' => '1st Floor', 'building' => 'Block A'],
                ['room_number' => 'B201', 'capacity' => 4, 'floor' => '2nd Floor', 'building' => 'Block B'],
                ['room_number' => 'B202', 'capacity' => 4, 'floor' => '2nd Floor', 'building' => 'Block B'],
                ['room_number' => 'C301', 'capacity' => 4, 'floor' => '3rd Floor', 'building' => 'Block C'],
            ];

            foreach ($rooms as $room) {
                Room::create($room);
            }

            $this->command->info('Sample rooms created successfully!');
        }
    }
}
