<?php

namespace Database\Seeders;

use App\Models\Application;
use App\Models\ApplicationHistory;
use App\Models\Job;
use App\Models\PrivacyRequest;
use App\Models\Report;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DemoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        $this->command->info('🚀 Starting demo data creation...');

        // 1. Create main users
        $admin = User::create([
            'name' => 'Admin User',
            'email' => 'admin@test.com',
            'password' => Hash::make('password'),
            'phone' => '+1234567890',
            'role' => 'admin',
        ]);
        $this->command->info('✅ Admin created');

        $employer = User::create([
            'name' => 'Tech Innovations Corp',
            'email' => 'employer@test.com',
            'password' => Hash::make('password'),
            'phone' => '+1987654321',
            'role' => 'employer',
        ]);
        $this->command->info('✅ Employer created');

        $user = User::create([
            'name' => 'John Smith',
            'email' => 'user@test.com',
            'password' => Hash::make('password'),
            'phone' => '+1555123456',
            'role' => 'user',
            'education' => 'Bachelor of Computer Science',
            'skills' => ['Laravel', 'PHP', 'React', 'JavaScript', 'MySQL'],
            'cv_url' => 'https://example.com/cv/john-smith.pdf',
        ]);
        $this->command->info('✅ User created');

        // 2. Create additional users
        User::factory()->employer()->count(5)->create();
        User::factory()->count(20)->create();
        $this->command->info('✅ Created 25 additional users');

        // 3. Create jobs
        $publishedJobs = Job::factory()->published()->count(20)->create([
            'employer_id' => $employer->id,
            'company' => $employer->name,
        ]);
        Job::factory()->pending()->count(5)->create([
            'employer_id' => $employer->id,
            'company' => $employer->name,
        ]);
        $this->command->info('✅ Created 25 jobs');

        // 4. Create applications with history
        foreach ($publishedJobs->random(10) as $job) {
            $status = fake()->randomElement(['pending', 'review', 'interview', 'accepted', 'rejected']);
            
            $application = Application::create([
                'job_id' => $job->id,
                'user_id' => $user->id,
                'status' => $status,
                'cv_url' => $user->cv_url,
                'cover_letter' => 'I am very excited about this opportunity and believe my skills align perfectly with the requirements.',
            ]);

            // Create application history
            $this->createHistory($application);
        }
        $this->command->info('✅ Created 10 applications with history');

        // 5. Create reports
        Report::factory()->count(5)->create([
            'reporter_id' => $user->id,
        ]);
        $this->command->info('✅ Created 5 reports');

        // 6. Create privacy requests
        PrivacyRequest::create([
            'user_id' => $user->id,
            'type' => 'export',
            'status' => 'open',
            'note' => 'I would like to export all my personal data',
        ]);

        PrivacyRequest::create([
            'user_id' => $user->id,
            'type' => 'delete',
            'status' => 'approved',
            'note' => 'Please delete my account and all associated data',
            'admin_note' => 'Approved for deletion in 30 days',
            'approved_at' => now(),
        ]);
        $this->command->info('✅ Created 2 privacy requests');

        $this->command->info('');
        $this->command->info('🎉 All demo data created successfully!');
        $this->command->info('');
        $this->command->table(
            ['Role', 'Email', 'Password'],
            [
                ['Admin', 'admin@test.com', 'password'],
                ['Employer', 'employer@test.com', 'password'],
                ['User', 'user@test.com', 'password'],
            ]
        );
    }

    private function createHistory(Application $application): void
    {
        $statuses = ['pending', 'review', 'interview', 'accepted', 'rejected'];
        $currentStatusIndex = array_search($application->status, $statuses);

        $notes = [
            'pending' => 'Application received and logged in the system',
            'review' => 'Application is being reviewed by the hiring team',
            'interview' => 'Candidate has been invited for an interview',
            'accepted' => 'Congratulations! Your application has been accepted',
            'rejected' => 'Unfortunately, we have decided to move forward with other candidates',
        ];

        for ($i = 0; $i <= $currentStatusIndex; $i++) {
            ApplicationHistory::create([
                'application_id' => $application->id,
                'action' => $statuses[$i],
                'note' => $notes[$statuses[$i]],
                'at' => now()->subDays($currentStatusIndex - $i),
            ]);
        }
    }
}
