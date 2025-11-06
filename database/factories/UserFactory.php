<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\User>
 */
class UserFactory extends Factory
{
    /**
     * The current password being used by the factory.
     */
    protected static ?string $password;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'email' => fake()->unique()->safeEmail(),
            'password' => Hash::make('password'),
            'phone' => fake()->phoneNumber(),
            'role' => 'user',
            'education' => fake()->randomElement([
                'Bachelor of Computer Science',
                'Bachelor of Software Engineering',
                'Master of Artificial Intelligence',
                'Diploma in Programming',
                'Bachelor of Information Systems',
                'Bachelor of Data Science',
                'Master of Computer Engineering'
            ]),
            'skills' => fake()->randomElements([
                'PHP',
                'Laravel',
                'Flutter',
                'React',
                'Node.js',
                'Python',
                'Java',
                'JavaScript',
                'TypeScript',
                'MySQL',
                'PostgreSQL',
                'MongoDB',
                'Docker',
                'AWS',
                'Git',
                'API Development',
                'Vue.js',
                'Angular',
                'Kubernetes',
                'Redis',
                'GraphQL',
                'CI/CD',
                'Microservices'
            ], rand(3, 8)),
            'cv_url' => fake()->boolean(70) ? 'https://example.com/cv/' . Str::random(10) . '.pdf' : null,
            'experiences' => json_encode([
                [
                    'title' => fake()->jobTitle(),
                    'company' => fake()->company(),
                    'duration' => fake()->year() . ' - ' . (fake()->year() + 1),
                    'description' => fake()->sentence(8),
                ],
                [
                    'title' => fake()->jobTitle(),
                    'company' => fake()->company(),
                    'duration' => fake()->year() . ' - ' . (fake()->year() + 1),
                    'description' => fake()->sentence(8),
                ],
            ],true),

            'languages' => json_encode([
                ['name' => 'English', 'level' => fake()->randomElement(['Fluent', 'Intermediate', 'Basic'])],
                ['name' => 'Arabic', 'level' => 'Native'],
            ],true),
        ];
    }

    public function employer(): static
    {
        return $this->state(fn(array $attributes) => [
            'role' => 'employer',
        ]);
    }

    public function admin(): static
    {
        return $this->state(fn(array $attributes) => [
            'role' => 'admin',
        ]);
    }

    /**
     * Indicate that the model's email address should be unverified.
     */
    public function unverified(): static
    {
        return $this->state(fn(array $attributes) => [
            'email_verified_at' => null,
        ]);
    }
}
