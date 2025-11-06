<?php

namespace Database\Factories;

use App\Models\Job;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Report>
 */
class ReportFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $subjects = [
            'Misleading Information',
            'Fake Job Posting',
            'Inappropriate Content',
            'Spam or Scam',
            'Duplicate Listing',
            'Incorrect Company Details'
        ];

        $descriptions = [
            'This job posting contains misleading information about salary and benefits.',
            'I believe this is a fake job posting designed to collect personal information.',
            'The content of this posting is inappropriate and unprofessional.',
            'This appears to be a spam posting with suspicious requirements.',
            'This job has been posted multiple times with different details.',
            'The company information provided does not match the actual company.'
        ];

        return [
            'reporter_id' => User::factory(),
            'subject' => fake()->randomElement($subjects),
            'description' => fake()->randomElement($descriptions),
            'entity_type' => 'job',
            'entity_id' => Job::factory(),
            'status' => fake()->randomElement(['open', 'resolved', 'dismissed']),
            'admin_note' => fake()->boolean(40) ? fake()->sentence() : null,
            'resolved_at' => fake()->boolean(40) ? fake()->dateTimeBetween('-7 days', 'now') : null,
        ];
    }
}
