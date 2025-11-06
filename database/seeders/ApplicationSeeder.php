<?php

namespace Database\Seeders;

use App\Models\Application;
use App\Models\ApplicationHistory;
use App\Models\Job;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ApplicationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        $users = User::where('role', 'user')->get();
        $jobs = Job::where('published', true)->get();

        if ($users->isEmpty() || $jobs->isEmpty()) {
            $this->command->warn('Not enough users or jobs available!');
            return;
        }

        // Create 100 random applications
        foreach ($users->random(min(30, $users->count())) as $user) {
            // Each user applies to 2-5 jobs
            $randomJobs = $jobs->random(min(rand(2, 5), $jobs->count()));

            foreach ($randomJobs as $job) {
                // Check if application already exists
                $exists = Application::where('job_id', $job->id)
                    ->where('user_id', $user->id)
                    ->exists();

                if ($exists) {
                    continue;
                }

                $application = Application::create([
                    'job_id' => $job->id,
                    'user_id' => $user->id,
                    'status' => fake()->randomElement(['pending', 'review', 'interview', 'accepted', 'rejected']),
                    'cv_url' => $user->cv_url ?? 'https://example.com/cv/default.pdf',
                    'cover_letter' => fake()->boolean(60) ? fake()->paragraph() : null,
                    'created_at' => fake()->dateTimeBetween('-60 days', 'now'),
                ]);

                // Create application history
                $this->createApplicationHistory($application);
            }
        }

        $this->command->info('✅ Applications created successfully!');
    }

    private function createApplicationHistory(Application $application): void
    {
        $statuses = ['pending', 'review', 'interview', 'accepted', 'rejected'];
        $currentStatusIndex = array_search($application->status, $statuses);

        $notes = [
            'pending' => 'Application received and under initial review',
            'review' => 'Application moved to detailed review stage',
            'interview' => 'Candidate scheduled for interview',
            'accepted' => 'Congratulations! Application accepted',
            'rejected' => 'Application rejected after review',
        ];

        // Create history record for each stage up to current status
        for ($i = 0; $i <= $currentStatusIndex; $i++) {
            ApplicationHistory::create([
                'application_id' => $application->id,
                'action' => $statuses[$i],
                'note' => $notes[$statuses[$i]] ?? null,
                'at' => fake()->dateTimeBetween($application->created_at, 'now'),
            ]);
        }
    }
}
