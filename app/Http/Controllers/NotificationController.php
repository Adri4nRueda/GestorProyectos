<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class NotificationController extends Controller
{
    /**
     * Obtener notificaciones del usuario autenticado
     */
    public function index()
    {
        $userId = Auth::id();

        $notifications = DB::select("
            SELECT *
            FROM notifications
            WHERE user_id = ?
            ORDER BY created_at DESC
            LIMIT 50
        ", [$userId]);

        return response()->json($notifications);
    }

    /**
     * Obtener notificaciones no leídas del usuario
     */
    public function unread()
    {
        $userId = Auth::id();

        $notifications = DB::select("
            SELECT *
            FROM notifications
            WHERE user_id = ? AND read = 0
            ORDER BY created_at DESC
        ", [$userId]);

        return response()->json([
            'notifications' => $notifications,
            'count' => count($notifications)
        ]);
    }

    /**
     * Marcar notificación como leída
     */
    public function markAsRead($id)
    {
        $userId = Auth::id();

        $updated = DB::update("
            UPDATE notifications
            SET read = 1, read_at = ?, updated_at = ?
            WHERE id = ? AND user_id = ?
        ", [now(), now(), $id, $userId]);

        if ($updated) {
            return response()->json(['success' => true]);
        }

        return response()->json(['success' => false], 404);
    }

    /**
     * Marcar todas las notificaciones como leídas
     */
    public function markAllAsRead()
    {
        $userId = Auth::id();

        DB::update("
            UPDATE notifications
            SET read = 1, read_at = ?, updated_at = ?
            WHERE user_id = ? AND read = 0
        ", [now(), now(), $userId]);

        return response()->json(['success' => true]);
    }

    /**
     * Eliminar notificación
     */
    public function destroy($id)
    {
        $userId = Auth::id();

        $deleted = DB::delete("
            DELETE FROM notifications
            WHERE id = ? AND user_id = ?
        ", [$id, $userId]);

        if ($deleted) {
            return response()->json(['success' => true]);
        }

        return response()->json(['success' => false], 404);
    }
}
