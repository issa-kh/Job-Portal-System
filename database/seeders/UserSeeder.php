<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        User::create([
            'name' => 'System Administrator',
            'email' => 'admin@example.com',
            'password' => Hash::make('password'),
            'phone' => '+1234567890',
            'role' => 'admin',
        ]);

        // Create sample employer
        User::create([
            'name' => 'Tech Solutions Inc',
            'email' => 'employer@example.com',
            'password' => Hash::make('password'),
            'phone' => '+1987654321',
            'role' => 'employer',
        ]);

        // Create sample user
        User::create([
            'name' => 'John Doe',
            'email' => 'user@example.com',
            'password' => Hash::make('password'),
            'phone' => '+1555123456',
            'role' => 'user',
            'education' => 'Bachelor of Computer Science',
            'skills' => ['Laravel', 'PHP', 'MySQL', 'JavaScript', 'React'],
            'cv_url' => 'https://example.com/cv/john-doe.pdf',
             
        ]);

        // Create 10 employers
        User::factory()->employer()->count(10)->create();

        // Create 50 regular users
        User::factory()->count(50)->create();

        
        

        $this->command->info('✅ Users created successfully!');
    }
}
