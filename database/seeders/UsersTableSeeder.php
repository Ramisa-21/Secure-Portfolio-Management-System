<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class UsersTableSeeder extends Seeder
{
    public function run(): void
    {
        $usersData = [
            [
                'name' => 'John Doe',
                'email' => 'john@gmail.com',
                'bio' => 'Passionate web developer and designer.',
                'profile_picture' => 'images/profiles.jpg',
                'contact_phone' => '+8801700000001',
                'skills' => 'HTML, CSS, JavaScript',
                'experience' => '3 years at XYZ company',
                'password' => Hash::make('password123'),
            ],
            [
                'name' => 'Jane Smith',
                'email' => 'jane@gmail.com',
                'bio' => 'Creative graphic designer and freelancer.',
                'profile_picture' => 'images/profiles.jpg',
                'contact_phone' => '+8801700000002',
                'skills' => 'Photoshop, Illustrator, Figma',
                'experience' => '2 years freelance projects',
                'password' => Hash::make('password123'),
            ],
            [
                'name' => 'Alice Johnson',
                'email' => 'alice@gmail.com',
                'bio' => 'Frontend developer with a love for UI/UX.',
                'profile_picture' => 'images/profiles.jpg',
                'contact_phone' => '+8801700000003',
                'skills' => 'Vue.js, React, Tailwind CSS',
                'experience' => '1.5 years at ABC company',
                'password' => Hash::make('password123'),
            ],
        ];

        foreach ($usersData as $data) {
            User::firstOrCreate(
                ['email' => $data['email']], // Check uniqueness by email
                $data // Create if it does not exist
            );
        }
    }
}
