<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Traits\ApiResponseTrait;
use App\Models\Schedule;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ScheduleController extends Controller
{
    use ApiResponseTrait;

    // GET /api/v1/schedules
    public function index(Request $request): JsonResponse
    {
        $user = $request->user();

        $query = Schedule::where('user_id', $user->id);

        // Optional day filter
        if ($request->has('day')) {
            $query->where('day', ucfirst(strtolower($request->query('day'))));
        }

        $schedules = $query
            ->orderByRaw("CASE \"day\"
                WHEN 'Monday' THEN 1
                WHEN 'Tuesday' THEN 2
                WHEN 'Wednesday' THEN 3
                WHEN 'Thursday' THEN 4
                WHEN 'Friday' THEN 5
                WHEN 'Saturday' THEN 6
                WHEN 'Sunday' THEN 7
                ELSE 8 END")
            ->orderBy('time_start')
            ->get();

        // Group by day
        $grouped = $schedules->groupBy('day');

        // Build 7-day bucket structure (Monday → Sunday)
        $days = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'];
        $weekly = collect($days)->map(fn ($d) => [
            'day'     => $d,
            'classes' => $grouped->get($d, collect())->values(),
        ]);

        // Calculate summary data for Flutter
        $uniqueSubjects = $schedules->unique('subject_code');

        return $this->successResponse([
            'student' => [
                'id'         => $user->id,
                'name'       => $user->name,
                'student_id' => $user->student_id,
            ],
            'weekly_schedule' => $weekly,
            'summary' => [
                'total_subjects' => $uniqueSubjects->count(),
                'total_units'    => (int) $uniqueSubjects->sum('units'),
                'school_year'    => $schedules->first()->school_year ?? '2026-2027',
                'semester'       => $schedules->first()->semester ?? '1st',
            ],
            'all_schedules'   => $schedules,
            'total'           => $schedules->count(),
        ], 'Schedule retrieved.');
    }
}
