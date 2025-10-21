<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class AuthController extends Controller
{
    /**
     * Inscription utilisateur
     */
    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:6',
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => bcrypt($request->password),
            'role' => 'user',
            'api_token' => Str::random(60),
        ]);

        return response()->json([
            'message' => 'Inscription réussie',
            'user' => $user,
            'token' => $user->api_token
        ], 201);
    }

    /**
     * Connexion utilisateur
     */
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        $user = User::where('email', $request->email)->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            return response()->json(['message' => 'Identifiants invalides'], 401);
        }

        // Génération d’un nouveau token à chaque login
        $user->api_token = Str::random(60);
        $user->save();

        return response()->json([
            'message' => 'Connexion réussie',
            'user' => $user,
            'token' => $user->api_token
        ], 200);
    }

    /**
     * Déconnexion utilisateur
     */
    public function logout(Request $request)
    {
        $token = $request->header('Authorization');

        if (!$token) {
            return response()->json(['message' => 'Token manquant'], 401);
        }

        $user = User::where('api_token', $token)->first();

        if (!$user) {
            return response()->json(['message' => 'Token invalide'], 401);
        }

        $user->api_token = null;
        $user->save();

        return response()->json(['message' => 'Déconnexion réussie'], 200);
    }
}