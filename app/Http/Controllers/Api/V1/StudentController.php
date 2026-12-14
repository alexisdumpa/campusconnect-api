<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class StudentController extends Controller
{
    // GET /api/v1/students
    public function index(Request $request): JsonResponse
    {
        $search = $request->query('search');
        
        $students = Student::when($search, function ($query, $search) {
            return $query->where('name', 'like', "%{$search}%")
                         ->orWhere('email', 'like', "%{$search}%");
        })->orderBy('id', 'desc')->paginate(10);

        return response()->json($students);
    }

    // POST /api/v1/students
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:students,email',
            'course' => 'required|string|max:100',
            'year_level' => 'required|integer|min:1|max:5',
            'student_number' => 'nullable|string|unique:students,student_number',
        ]);

        $student = Student::create($validated);
        return response()->json(['data' => $student], 201);
    }

    // GET /api/v1/students/{id}
    public function show(Student $student): JsonResponse
    {
        return response()->json(['data' => $student]);
    }

    // PUT /api/v1/students/{id}
    public function update(Request $request, Student $student): JsonResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:students,email,' . $student->id,
            'course' => 'required|string|max:100',
            'year_level' => 'required|integer|min:1|max:5',
            'student_number' => 'nullable|string|unique:students,student_number,' . $student->id,
        ]);

        $student->update($validated);
        return response()->json(['data' => $student]);
    }

    // DELETE /api/v1/students/{id}
    public function destroy(Student $student): JsonResponse
    {
        $student->delete();
        return response()->json(null, 204);
    }
}