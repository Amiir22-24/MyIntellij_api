<?php

namespace App\Http\Controllers;

use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;

class NotificationController extends Controller
{
    /**
     * Liste des notifications pour l'utilisateur (ou pour l'admin : toutes).
     */
    public function index(Request $request)
    {
        $user = Auth::user();
        $query = Notification::query();

        if ($user->role !== 'admin') {
            $query->where('user_id', $user->id);
        }

        if ($request->has('unread')) {
            $query->whereNull('read_at');
        }

        $perPage = (int) $request->input('per_page', 30);
        $results = $query->orderBy('created_at', 'desc')->paginate($perPage);

        return response()->json($results);
    }

    /**
     * Crée une notification (utilisé par le système / admin).
     * fields: user_id (nullable -> broadcast to all), title, body, data (json)
     */
    public function store(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'user_id' => 'nullable|exists:users,id',
            'title'   => 'required|string|max:255',
            'body'    => 'nullable|string',
            'data'    => 'nullable|array',
        ]);

        $notification = Notification::create([
            'user_id' => $validated['user_id'] ?? null,
            'title' => $validated['title'],
            'body' => $validated['body'] ?? null,
            'data' => isset($validated['data']) ? json_encode($validated['data']) : null,
            'sent_at' => now(),
        ]);

        // Optionnel: envoyer push via FCM si user a token (service externe)
        try {
            // Example pseudo-call:
            // app('fcm')->sendToUser($validated['user_id'], $validated['title'], $validated['body'], $validated['data'] ?? []);
        } catch (\Throwable $e) {
            Log::error('Erreur envoi notification push: ' . $e->getMessage());
        }

        return response()->json(['message' => 'Notification créée', 'data' => $notification], 201);
    }

    /**
     * Marquer une notification comme lue.
     */
    public function markRead($id)
    {
        $notification = Notification::findOrFail($id);
        $user = Auth::user();

        if ($user->role !== 'admin' && $notification->user_id !== $user->id) {
            return response()->json(['message' => 'Accès refusé'], 403);
        }

        $notification->read_at = now();
        $notification->save();

        return response()->json(['message' => 'Notification marquée comme lue', 'data' => $notification]);
    }

    /**
     * Supprimer une notification.
     */
    public function destroy($id)
    {
        $notification = Notification::findOrFail($id);
        $user = Auth::user();

        if ($user->role !== 'admin' && $notification->user_id !== $user->id) {
            return response()->json(['message' => 'Accès refusé'], 403);
        }

        $notification->delete();
        return response()->json(['message' => 'Notification supprimée']);
    }
}