<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Models\User;

class SimpleAuth
{
    public function handle(Request $request, Closure $next)
    {
        $token = $request->header('Authorization');

        if (!$token) {
            return response()->json([
                'message' => 'Unauthorized: Token missing.'
            ], 401);
        }

        // Supprime le préfixe "Bearer " si présent
        $token = str_replace('Bearer ', '', $token);

        // Vérifie si le token correspond à un utilisateur
        $user = User::where('api_token', $token)->first();

        if (!$user) {
            return response()->json([
                'message' => 'Unauthorized: Invalid token.'
            ], 401);
        }

        // Ajoute l'utilisateur authentifié à la requête
        $request->merge(['auth_user' => $user]);

        return $next($request);
    }
}