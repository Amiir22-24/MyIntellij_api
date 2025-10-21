<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    // Email et mot de passe prédéfinis de l’admin
    private $adminEmail = 'adminamiir@agrifarm.com';
    private $adminPassword = 'Admin4321'; // à changer pour la prod !

    /**
     * Login de l’administrateur
     */
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|string'
        ]);

        if ($request->email === $this->adminEmail && $request->password === $this->adminPassword) {
            // Génère un token pour admin (similaire utilisateur)
            $token = bin2hex(random_bytes(30));
            session(['admin_token' => $token]);

            return response()->json([
                'message' => 'Admin connecté avec succès',
                'token' => $token
            ], 200);
        }

        return response()->json(['message' => 'Identifiants admin invalides'], 401);
    }

    /**
     * Dashboard de l’admin
     */
    public function dashboard(Request $request)
    {
        // Vérifie la session
        if (session('admin_token') !== $request->header('Authorization')) {
            return response()->json(['message' => 'Unauthorized'], 401);
        }

        $usersCount = User::count();
        $sectionsCount = [
            'cultures' => \App\Models\Culture::count(),
            'recoltes' => \App\Models\Recolte::count(),
            'stocks' => \App\Models\Stock::count(),
            'meteo' => \App\Models\Meteo::count(),
            'rapports' => \App\Models\Rapport::count(),
            'ventes' => \App\Models\Vente::count(),
            'notifications' => \App\Models\Notification::count(),
        ];

        return response()->json([
            'users_count' => $usersCount,
            'sections_count' => $sectionsCount
        ], 200);
    }

    /**
     * Liste tous les utilisateurs
     */
    public function getUsers(Request $request)
    {
        if (session('admin_token') !== $request->header('Authorization')) {
            return response()->json(['message' => 'Unauthorized'], 401);
        }

        $users = User::all();
        return response()->json($users, 200);
    }

    /**
     * Créer un nouvel utilisateur
     */
    public function storeUser(Request $request)
    {
        if (session('admin_token') !== $request->header('Authorization')) {
            return response()->json(['message' => 'Unauthorized'], 401);
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:6',
            'role' => 'required|string|in:user,admin',
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => bcrypt($request->password),
            'role' => $request->role,
        ]);

        return response()->json(['message' => 'Utilisateur créé', 'user' => $user], 201);
    }

    /**
     * Afficher un utilisateur spécifique
     */
    public function showUser(Request $request, $id)
    {
        if (session('admin_token') !== $request->header('Authorization')) {
            return response()->json(['message' => 'Unauthorized'], 401);
        }

        $user = User::find($id);
        if (!$user) return response()->json(['message' => 'Utilisateur non trouvé'], 404);

        return response()->json($user, 200);
    }

    /**
     * Mettre à jour un utilisateur
     */
    public function updateUser(Request $request, $id)
    {
        if (session('admin_token') !== $request->header('Authorization')) {
            return response()->json(['message' => 'Unauthorized'], 401);
        }

        $user = User::find($id);
        if (!$user) return response()->json(['message' => 'Utilisateur non trouvé'], 404);

        $request->validate([
            'name' => 'sometimes|required|string|max:255',
            'email' => 'sometimes|required|email|unique:users,email,'.$id,
            'password' => 'sometimes|required|string|min:6',
            'role' => 'sometimes|required|string|in:user,admin',
        ]);

        if ($request->has('name')) $user->name = $request->name;
        if ($request->has('email')) $user->email = $request->email;
        if ($request->has('password')) $user->password = bcrypt($request->password);
        if ($request->has('role')) $user->role = $request->role;

        $user->save();

        return response()->json(['message' => 'Utilisateur mis à jour', 'user' => $user], 200);
    }

    /**
     * Supprimer un utilisateur
     */
    public function deleteUser(Request $request, $id)
    {
        if (session('admin_token') !== $request->header('Authorization')) {
            return response()->json(['message' => 'Unauthorized'], 401);
        }

        $user = User::find($id);
        if (!$user) return response()->json(['message' => 'Utilisateur non trouvé'], 404);

        $user->delete();

        return response()->json(['message' => 'Utilisateur supprimé'], 200);
    }
}