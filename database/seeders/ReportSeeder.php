<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Report;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class ReportSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // تحقق أن هناك مستخدمين في الجدول
        if (User::count() === 0) {
            $this->command->warn('⚠️ لا يوجد مستخدمون في جدول users، يرجى تشغيل UserSeeder أولاً.');
            return;
        }

        $reporters = User::where('role','=','user')->inRandomOrder()->take(5)->get();

        $subjects = ['Spam', 'Fake Job', 'Inappropriate Content', 'Scam Alert', 'Harassment'];
        $descriptions = [
            'This post looks like spam or phishing.',
            'The job posting contains fake information.',
            'User shared offensive content.',
            'Scam message trying to get personal info.',
            'Harassment reported by multiple users.',
        ];

        foreach (range(1, 10) as $i) {
            $reporter = $reporters->random();
            $entityType = fake()->randomElement(['job', 'user']);
            $status = fake()->randomElement(['open', 'closed']);

            Report::create([
                'reporter_id' => $reporter->id,
                'subject' => $subjects[array_rand($subjects)],
                'description' => $descriptions[array_rand($descriptions)],
                'entity_type' => $entityType,
                'entity_id' => fake()->numberBetween(1, 50),
                'status' => $status,
                'admin_note' => $status === 'closed' ? fake()->sentence() : null,
            ]);
        }

        $this->command->info('✅ ReportSeeder: تم إنشاء 10 بلاغات تجريبية بنجاح.');
    }
}
