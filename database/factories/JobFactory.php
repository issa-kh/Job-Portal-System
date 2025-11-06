<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Job>
 */
class JobFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $companies = [
            'Tech Solutions Inc', 'Digital Innovations LLC', 'Cloud Systems Co',
            'DataFlow Corporation', 'NextGen Software', 'CodeCraft Studios',
            'WebWorks International', 'AI Dynamics', 'CyberSecure Systems',
            'Mobile First Technologies', 'DevOps Masters', 'Agile Development Group'
        ];

        $cities = [
            'New York', 'San Francisco', 'London', 'Berlin', 
            'Toronto', 'Sydney', 'Singapore', 'Dubai',
            'Austin', 'Seattle', 'Amsterdam', 'Tokyo'
        ];

        $titles = [
            'Junior Laravel Developer',
            'Flutter Mobile Developer',
            'Full Stack Developer - Entry Level',
            'Backend Developer Intern',
            'Frontend Developer - React',
            'PHP Developer - Junior',
            'Mobile App Developer',
            'Junior DevOps Engineer',
            'Data Analyst - Entry Level',
            'Software Engineer Trainee',
            'Web Developer Intern',
            'Junior Python Developer',
            'React Native Developer',
            'Node.js Backend Developer',
            'Junior Cloud Engineer'
        ];

        $descriptions = [
            'We are looking for a passionate developer to join our growing team. You will work on exciting projects and learn from experienced professionals.',
            'Join our dynamic startup and help build innovative solutions. This is a great opportunity for recent graduates looking to kickstart their career.',
            'We offer a collaborative environment where you can grow your skills. Perfect for someone eager to learn and contribute to real-world projects.',
            'Be part of our mission to create cutting-edge technology. We provide mentorship and training to help you succeed in your career.',
            'Looking for motivated individuals ready to take on new challenges. You will work with modern technologies and agile methodologies.'
        ];

        $requirements = [
            ['Laravel', 'PHP', 'MySQL', 'REST API'],
            ['Flutter', 'Dart', 'Firebase', 'Mobile Development'],
            ['React', 'JavaScript', 'Node.js', 'MongoDB'],
            ['Vue.js', 'JavaScript', 'REST API', 'Git'],
            ['Python', 'Django', 'PostgreSQL', 'Docker'],
            ['Java', 'Spring Boot', 'MySQL', 'Microservices'],
            ['Angular', 'TypeScript', 'RxJS', 'Material UI'],
        ];

        $isRemote = fake()->boolean(40);
        $city = fake()->randomElement($cities);

        return [
            'employer_id' => User::factory()->employer(),
            'title' => fake()->randomElement($titles),
            'company' => fake()->randomElement($companies),
            'description' => fake()->randomElement($descriptions) . "\n\n" . fake()->paragraph(3),
            'location' => $isRemote ? 'Remote' : $city . ', ' . fake()->country(),
            'type' => fake()->randomElement(['internship', 'entry']),
            'remote' => $isRemote,
            'paid' => fake()->boolean(65),
            'published' => fake()->boolean(80),
            'latitude' => $isRemote ? null : fake()->latitude(20, 50),
            'longitude' => $isRemote ? null : fake()->longitude(-120, 140),
            'requirements' => fake()->randomElement($requirements),
            'images' => fake()->boolean(30) ? [
                'https://picsum.photos/800/600?random=' . rand(1, 100),
                'https://picsum.photos/800/600?random=' . rand(101, 200),
            ] : null,
            'website' => fake()->boolean(70) ? fake()->url() : null,
            'apply_url' => fake()->boolean(50) ? fake()->url() . '/careers/apply' : null,
            'links' => fake()->boolean(40) ? [
                [
                    'label' => 'Job Description PDF',
                    'url' => 'https://example.com/jd/' . fake()->uuid() . '.pdf'
                ],
                [
                    'label' => 'Application Form',
                    'url' => 'https://example.com/form/' . fake()->uuid()
                ]
            ] : null,
            'verification_status' => fake()->randomElement(['pending', 'approved', 'approved', 'approved']),
            'verified_at' => fake()->boolean(70) ? fake()->dateTimeBetween('-30 days', 'now') : null,
        ];
    }

    public function published(): static
    {
        return $this->state(fn (array $attributes) => [
            'published' => true,
            'verification_status' => 'approved',
            'verified_at' => fake()->dateTimeBetween('-30 days', 'now'),
        ]);
    }

    public function pending(): static
    {
        return $this->state(fn (array $attributes) => [
            'published' => false,
            'verification_status' => 'pending',
            'verified_at' => null,
        ]);
    }

    public function remote(): static
    {
        return $this->state(fn (array $attributes) => [
            'remote' => true,
            'location' => 'Remote',
            'latitude' => null,
            'longitude' => null,
        ]);
    }
}
