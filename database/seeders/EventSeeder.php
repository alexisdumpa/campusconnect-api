<?php

namespace Database\Seeders;

use App\Models\Event;
use App\Models\User;
use Illuminate\Database\Seeder;

class EventSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::where('email', 'admin@university.edu')->first() ?? User::first();

        if (! $admin) {
            $this->command?->warn('No users found, skipping EventSeeder.');
            return;
        }

        $events = [
            [
                'user_id' => $admin->id,
                'title' => '🎯 Tech Job Fair 2025',
                'description' => 'Meet with recruiters from 50+ top tech companies. Bring your resumes and portfolios. Open to all students and alumni.',
                'location' => 'University Gymnasium',
                'date' => '2025-12-01',
                'time_start' => '09:00:00',
                'time_end' => '17:00:00',
                'capacity' => 500,
                'is_full' => false
            ],
            [
                'user_id' => $admin->id,
                'title' => '🤖 AI & Data Science Workshop',
                'description' => 'Hands-on workshop covering practical AI applications, machine learning, and data science tools. Limited slots available.',
                'location' => 'Room 301, IT Building',
                'date' => '2025-11-20',
                'time_start' => '14:00:00',
                'time_end' => '18:00:00',
                'capacity' => 50,
                'is_full' => false
            ],
            [
                'user_id' => $admin->id,
                'title' => '🎨 Campus Art Exhibit',
                'description' => 'Annual art exhibition featuring works from students, faculty, and alumni. Opening night includes a gallery tour and refreshments.',
                'location' => 'Fine Arts Building',
                'date' => '2025-11-25',
                'time_start' => '18:00:00',
                'time_end' => '21:00:00',
                'capacity' => 200,
                'is_full' => false
            ],
            [
                'user_id' => $admin->id,
                'title' => '🏃 Charity Run for Education',
                'description' => '5K run to raise funds for student scholarships. Registration fee: ₱500. Includes a free shirt and refreshments.',
                'location' => 'University Oval',
                'date' => '2025-12-10',
                'time_start' => '05:30:00',
                'time_end' => '08:00:00',
                'capacity' => 300,
                'is_full' => false
            ],
            [
                'user_id' => $admin->id,
                'title' => '🎓 Research Symposium 2025',
                'description' => 'Students from various departments will present their research projects. Open to all students and faculty members.',
                'location' => 'University Auditorium',
                'date' => '2025-12-05',
                'time_start' => '08:00:00',
                'time_end' => '17:00:00',
                'capacity' => 400,
                'is_full' => false
            ]
        ];

        foreach ($events as $event) {
            Event::firstOrCreate(
                ['title' => $event['title']],
                $event
            );
        }
    }
}
