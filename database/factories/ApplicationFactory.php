<?php

namespace Database\Factories;

use App\Models\Job;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Application>
 */
class ApplicationFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $coverLetters = [
            'I am excited to apply for this position. My background in software development and passion for technology make me a great fit for this role.',
            'With my recent graduation and hands-on experience in various projects, I believe I can contribute effectively to your team.',
            'I am eager to bring my skills and enthusiasm to your company. I have been following your work and admire your innovative approach.',
            'This opportunity aligns perfectly with my career goals. I am confident that my technical skills and willingness to learn will be valuable assets.',
            'I am passionate about software development and excited about the possibility of joining your team and contributing to exciting projects.'
        ];

        return [
            'job_id' => Job::factory(),
            'user_id' => User::factory(),
            'status' => fake()->randomElement(['pending', 'review', 'interview', 'accepted', 'rejected']),
            'cv_url' => fake()->boolean(85) ? 'https://example.com/cv/' . fake()->uuid() . '.pdf' : null,
            'cover_letter' => fake()->boolean(60) ? fake()->randomElement($coverLetters) : null,
        ];
    }

    public function pending(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'pending',
        ]);
    }

    public function accepted(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'accepted',
        ]);
    }

    public function rejected(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'rejected',
        ]);
    }
}
