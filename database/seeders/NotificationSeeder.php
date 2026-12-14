<?php

namespace Database\Seeders;

use App\Models\Notification;
use App\Models\User;
use Illuminate\Database\Seeder;

class NotificationSeeder extends Seeder
{
    public function run(): void
    {
        $student = User::where('email', 'student@university.edu')->first();

        if (!$student) {
            $this->command->warn('No student found. Run UserSeeder first.');
            return;
        }

        $notifications = [
            [
                'user_id'    => $student->id,
                'title'      => '📝 Assignment Reminder',
                'message'    => 'CS301 Assignment #3 is due tomorrow at 11:59 PM.',
                'type'       => 'warning',
                'is_read'    => false,
                'read_at'    => null,
                'action_url' => null,
            ],
            [
                'user_id'    => $student->id,
                'title'      => '✅ Grade Posted',
                'message'    => 'Your CS302 midterm grade has been posted.',
                'type'       => 'success',
                'is_read'    => true,
                'read_at'    => now()->subDays(2),
                'action_url' => '/grades',
            ],
            [
                'user_id'    => $student->id,
                'title'      => '🔔 New Announcement',
                'message'    => 'New announcement from the Registrar: Enrollment is now open.',
                'type'       => 'info',
                'is_read'    => false,
                'read_at'    => null,
                'action_url' => '/announcements',
            ],
            [
                'user_id'    => $student->id,
                'title'      => '⚡ Event Reminder',
                'message'    => 'Tech Job Fair starts in 2 days! Don\'t forget to register.',
                'type'       => 'alert',
                'is_read'    => false,
                'read_at'    => null,
                'action_url' => '/events',
            ],
            [
                'user_id'    => $student->id,
                'title'      => '📚 Library Notice',
                'message'    => 'Your book "Database Systems" is due in 3 days.',
                'type'       => 'info',
                'is_read'    => false,
                'read_at'    => null,
                'action_url' => null,
            ],
        ];

        foreach ($notifications as $notification) {
            Notification::firstOrCreate(
                [
                    'user_id' => $notification['user_id'],
                    'title'   => $notification['title'],
                ],
                $notification
            );
        }
    }
}