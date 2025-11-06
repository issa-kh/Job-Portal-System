<?php

namespace Database\Seeders;

use App\Models\Job;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class JobSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        $employers = User::where('role', 'employer')->get();

        if ($employers->isEmpty()) {
            $this->command->warn('No employers found! Creating jobs with new employers.');
            
            // Create 30 published jobs
            Job::factory()->published()->count(30)->create();
            
            // Create 10 pending jobs
            Job::factory()->pending()->count(10)->create();
            
            // Create 20 random jobs
            Job::factory()->count(20)->create();
            
            $this->command->info('✅ Jobs created successfully!');
            return;
        }

        // Create jobs for each employer
        foreach ($employers as $employer) {
            // 2-5 jobs per employer
            $jobsCount = rand(2, 5);
            
            Job::factory()
                ->count($jobsCount)
                ->create([
                    'employer_id' => $employer->id,
                    'company' => $employer->name,
                ]);
        }

        $this->command->info('✅ Jobs created successfully!');
    }
}
