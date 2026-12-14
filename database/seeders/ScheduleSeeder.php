<?php

namespace Database\Seeders;

use App\Models\Schedule;
use App\Models\User;
use Illuminate\Database\Seeder;

class ScheduleSeeder extends Seeder
{
    public function run(): void
    {
        $student = User::where('email', 'student@university.edu')->first();

        $schedules = [
            [
                'user_id' => $student->id,
                'subject_code' => 'CS 301',
                'subject_name' => 'Database Systems',
                'room' => 'Room 201',
                'instructor' => 'Prof. Cruz',
                'day' => 'Monday',
                'time_start' => '08:00:00',
                'time_end' => '10:00:00',
                'semester' => '1st',
                'school_year' => '2025-2026'
            ],
            [
                'user_id' => $student->id,
                'subject_code' => 'CS 302',
                'subject_name' => 'Web Development',
                'room' => 'Room 305',
                'instructor' => 'Prof. Santos',
                'day' => 'Monday',
                'time_start' => '10:30:00',
                'time_end' => '12:30:00',
                'semester' => '1st',
                'school_year' => '2025-2026'
            ],
            [
                'user_id' => $student->id,
                'subject_code' => 'IT 201',
                'subject_name' => 'Networking Fundamentals',
                'room' => 'Room 102',
                'instructor' => 'Prof. Reyes',
                'day' => 'Tuesday',
                'time_start' => '13:00:00',
                'time_end' => '15:00:00',
                'semester' => '1st',
                'school_year' => '2025-2026'
            ],
            [
                'user_id' => $student->id,
                'subject_code' => 'MATH 101',
                'subject_name' => 'Discrete Mathematics',
                'room' => 'Room 405',
                'instructor' => 'Prof. Lim',
                'day' => 'Wednesday',
                'time_start' => '09:00:00',
                'time_end' => '11:00:00',
                'semester' => '1st',
                'school_year' => '2025-2026'
            ],
            [
                'user_id' => $student->id,
                'subject_code' => 'CS 303',
                'subject_name' => 'Mobile Computing',
                'room' => 'Room 201',
                'instructor' => 'Prof. Cruz',
                'day' => 'Thursday',
                'time_start' => '14:00:00',
                'time_end' => '17:00:00',
                'semester' => '1st',
                'school_year' => '2025-2026'
            ],
            [
                'user_id' => $student->id,
                'subject_code' => 'PHILO 101',
                'subject_name' => 'Philosophy',
                'room' => 'Room 301',
                'instructor' => 'Prof. Garcia',
                'day' => 'Friday',
                'time_start' => '10:00:00',
                'time_end' => '12:00:00',
                'semester' => '1st',
                'school_year' => '2025-2026'
            ]
        ];

        foreach ($schedules as $schedule) {
            Schedule::firstOrCreate(
                [
                    'user_id' => $schedule['user_id'],
                    'subject_code' => $schedule['subject_code'],
                    'day' => $schedule['day']
                ],
                $schedule
            );
        }
    }
}