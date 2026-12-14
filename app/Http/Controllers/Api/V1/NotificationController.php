<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Traits\ApiResponseTrait;
use App\Models\Notification;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    use ApiResponseTrait;

    // GET /api/v1/notifications
    public function index(Request $request): JsonResponse
    {
        $user = $request->user();

        // IDOR protection — only this user's notifications
        $query = Notification::where('user_id', $user->id);

        if ($request->boolean('unread')) {
            $query->where('is_read', false);
        }

        if ($request->has('type')) {
            $query->where('type', $request->query('type'));
        }

        $notifications = $query->orderBy('is_read')
                               ->orderByDesc('created_at')
                               ->get();

        $unreadCount = Notification::where('user_id', $user->id)
                                   ->where('is_read', false)
                                   ->count();

        return $this->successResponse([
            'unread_count'  => $unreadCount,
            'notifications' => $notifications,
        ], 'Notifications retrieved.');
    }

    // GET /api/v1/notifications/{id}
    public function show(Request $request, string $id): JsonResponse
    {
        // IDOR protection
        $notification = Notification::where('user_id', $request->user()->id)
                                    ->find($id);

        if (!$notification) {
            return $this->notFoundResponse('Notification');
        }

        return $this->successResponse($notification, 'Notification retrieved.');
    }

    // PATCH /api/v1/notifications/{id}/read
    public function markAsRead(Request $request, string $id): JsonResponse
    {
        // IDOR protection
        $notification = Notification::where('user_id', $request->user()->id)
                                    ->find($id);

        if (!$notification) {
            return $this->notFoundResponse('Notification');
        }

        $notification->update([
            'is_read' => true,
            'read_at' => now(),
        ]);

        return $this->successResponse($notification->fresh(), 'Notification marked as read.');
    }

    // DELETE /api/v1/notifications/{id}
    public function destroy(Request $request, string $id): JsonResponse
    {
        // IDOR protection
        $notification = Notification::where('user_id', $request->user()->id)
                                    ->find($id);

        if (!$notification) {
            return $this->notFoundResponse('Notification');
        }

        $notification->delete();

        return $this->successResponse(null, 'Notification deleted.');
    }

    // POST /api/v1/notifications/mark-all-read
    public function markAllAsRead(Request $request): JsonResponse
    {
        $updated = Notification::where('user_id', $request->user()->id)
                               ->where('is_read', false)
                               ->update([
                                   'is_read' => true,
                                   'read_at' => now(),
                               ]);

        return $this->successResponse([
            'updated_count' => $updated,
        ], "{$updated} notification(s) marked as read.");
    }

    // DELETE /api/v1/notifications/clear-read
    public function clearRead(Request $request): JsonResponse
    {
        $deleted = Notification::where('user_id', $request->user()->id)
                               ->where('is_read', true)
                               ->delete();

        return $this->successResponse([
            'deleted_count' => $deleted,
        ], "{$deleted} read notification(s) cleared.");
    }
}