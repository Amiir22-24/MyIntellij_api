<?php

namespace App\Http\Controllers;

use App\Models\Profile;
use Illuminate\Http\Request;

class ProfileController extends Controller
{
    public function index()
    {
        return response()->json(Profile::with('user')->get());
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'address' => 'required|string|max:255',
            'farm_name' => 'nullable|string|max:255',
        ]);

        $profile = Profile::create($validated);
        return response()->json(['message' => 'Profil créé avec succès', 'data' => $profile], 201);
    }

    public function show($id)
    {
        return response()->json(Profile::with('user')->findOrFail($id));
    }

    public function update(Request $request, $id)
    {
        $profile = Profile::findOrFail($id);

        $validated = $request->validate([
            'name' => 'string|max:255',
            'phone' => 'string|max:20',
            'address' => 'string|max:255',
            'farm_name' => 'nullable|string|max:255',
        ]);

        $profile->update($validated);
        return response()->json(['message' => 'Profil mis à jour', 'data' => $profile]);
    }

    public function destroy($id)
    {
        Profile::findOrFail($id)->delete();
        return response()->json(['message' => 'Profil supprimé']);
    }
}