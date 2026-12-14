<?php

namespace Database\Seeders;

use App\Models\Announcement;
use App\Models\User;
use Illuminate\Database\Seeder;

class AnnouncementSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::where('email', 'admin@university.edu')->first();
        $faculty = User::where('email', 'mike@university.edu')->first();

        $announcements = [
            [
                'user_id' => $admin->id,
                'title' => '📢 Enrollment Open for 2nd Semester 2025-2026',
                'body' => 'Enrollment for the 2nd semester is now open. Please complete your enrollment by January 15, 2026. Visit the registrar\'s office for more information.',
                'category' => 'Academic',
                'priority' => 'high',
                'is_pinned' => true,
                'expires_at' => now()->addDays(30)
            ],
            [
                'user_id' => $admin->id,
                'title' => '🔧 WiFi Maintenance This Weekend',
                'body' => 'Campus WiFi will undergo scheduled maintenance on Saturday from 2:00 AM to 6:00 AM. Please plan accordingly if you need internet access during these hours.',
                'category' => 'Technical',
                'priority' => 'medium',
                'is_pinned' => false,
                'expires_at' => now()->addDays(2)
            ],
            [
                'user_id' => $faculty->id,
                'title' => '💻 CS301 Midterm Exam Schedule',
                'body' => 'The CS301 (Database Systems) midterm exam will be held on November 15, 2025 at 10:00 AM in Room 201. Please bring your student ID and answer sheets.',
                'category' => 'Academic',
                'priority' => 'high',
                'is_pinned' => true,
                'expires_at' => now()->addDays(14)
            ],
            [
                'user_id' => $admin->id,
                'title' => '🎓 Campus Career Fair 2025',
                'body' => 'Annual Career Fair will be held on December 1-2, 2025. Register now to meet with top companies and explore job opportunities.',
                'category' => 'Event',
                'priority' => 'medium',
                'is_pinned' => false,
                'expires_at' => now()->addDays(21)
            ],
            [
                'user_id' => $faculty->id,
                'title' => '📚 Library Extended Hours During Finals',
                'body' => 'The library will extend its hours during finals week from December 10-17. It will be open from 7:00 AM to 12:00 AM (midnight).',
                'category' => 'General',
                'priority' => 'low',
                'is_pinned' => false,
                'expires_at' => now()->addDays(25)
            ]
        ];

        foreach ($announcements as $announcement) {
            Announcement::firstOrCreate(
                ['title' => $announcement['title']],
                $announcement
            );
        }
    }
}