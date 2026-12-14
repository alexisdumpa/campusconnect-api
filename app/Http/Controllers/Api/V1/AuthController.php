<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Traits\ApiResponseTrait;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class AuthController extends Controller
{
    use ApiResponseTrait;

    private function formatUser(User $user): array
    {
        return [
            'id'         => $user->id,
            'name'       => $user->name,
            'email'      => $user->email,
            'student_id' => $user->student_id,
            'role'       => $user->role,
            'created_at' => $user->created_at->toDateTimeString(),
            'updated_at' => $user->updated_at->toDateTimeString(),
        ];
    }

        /**
     * Register a new user
     * POST /api/v1/auth/register
     */
    public function register(Request $request): JsonResponse
    {
    // 1. Validate the request
    $validated = $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|string|email|max:255|unique:users',
        'password' => 'required|string|min:8',
        // Only allow specific roles to be requested
        'role' => 'nullable|in:student,faculty,admin', 
        'student_id' => 'nullable|string'
    ]);

    // 2. Create the user
    $user = User::create([
        'name' => $validated['name'],
        'email' => $validated['email'],
        'password' => Hash::make($validated['password']),
        'student_id' => $validated['student_id'] ?? null,
        // 3. Explicitly assign the role, defaulting to 'student'
        'role' => $validated['role'] ?? 'student', 
    ]);

    // 4. Generate token
    $token = $user->createToken('auth_token')->plainTextToken;

    return response()->json([
        'success' => true,
        'message' => 'User registered successfully',
        'data' => [
            'user' => $user,
            'token' => $token
        ]
    ], 201);
    }

    public function login(Request $request): JsonResponse
    {
    $validated = $request->validate([
        'email' => ['required', 'email'],
        'password' => ['required', 'string'],
    ]);

    $user = User::where('email', $validated['email'])->first();

    if (!$user || !Hash::check($validated['password'], $user->password)) {
        return $this->errorResponse(
            'Invalid credentials. Please check your email and password.',
            401
        );
    }

    $user->tokens()->delete(); // revoke all existing tokens

    $token = $user->createToken('campusconnect-mobile')->plainTextToken;

    return $this->successResponse(
        [
            'user' => $this->formatUser($user),
            'token' => $token,
            'token_type' => 'Bearer',
        ],
        "Login successful. Welcome back, {$user->name}!"
    );
    }

        /**
     * Logout this device only
     * POST /api/v1/auth/logout
     */
    // 1. Logout this device only
    public function logout(Request $request): JsonResponse
    {
    $request->user()->currentAccessToken()->delete();

    return $this->successResponse(null, 'Logged out successfully. Your session has been ended.');
    }

// 2. Logout all devices
    public function logoutAll(Request $request): JsonResponse
    {
    $count = $request->user()->tokens()->count();
    $request->user()->tokens()->delete();

    return $this->successResponse(null, "Logged out from {$count} device(s) successfully.");
    }

// 3. Get current user profile
    public function me(Request $request): JsonResponse
    {
    return $this->successResponse(
        $this->formatUser($request->user()),
        'Profile retrieved successfully.'
    );
    }

// 4. Update profile
    public function updateProfile(Request $request): JsonResponse
    {
    $user = $request->user();

    $validated = $request->validate([
        'name'       => ['sometimes', 'string', 'max:255'],
        'student_id' => ['sometimes', 'nullable', 'string', 'max:20'],
    ]);

    $user->update($validated);

    return $this->successResponse(
        $this->formatUser($user->fresh()),
        'Profile updated successfully.'
    );
    }

    public function user(Request $request): JsonResponse
    {
        return response()->json([
            'success' => true,
            'data' => $request->user()
        ]);
    }
}