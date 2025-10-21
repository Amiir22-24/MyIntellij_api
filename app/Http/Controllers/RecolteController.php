<?php

namespace App\Http\Controllers;

use App\Models\Harvest as Recolte;
use Illuminate\Http\Request;

class RecolteController extends Controller
{
    public function index()
    {
        return response()->json(Recolte::with(['user', 'culture'])->get());
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
            'culture_id' => 'required|exists:cultures,id',
            'date_recolte' => 'required|date',
            'quantite' => 'required|numeric|min:0',
            'qualite' => 'required|string|max:100',
            'observation' => 'nullable|string',
        ]);

        $recolte = Recolte::create($validated);
        return response()->json(['message' => 'Récolte enregistrée', 'data' => $recolte], 201);
    }

    public function show($id)
    {
        return response()->json(Recolte::with(['user', 'culture'])->findOrFail($id));
    }

    public function update(Request $request, $id)
    {
        $recolte = Recolte::findOrFail($id);

        $validated = $request->validate([
            'quantite' => 'numeric|min:0',
            'qualite' => 'string|max:100',
            'observation' => 'nullable|string',
        ]);

        $recolte->update($validated);
        return response()->json(['message' => 'Récolte mise à jour', 'data' => $recolte]);
    }

    public function destroy($id)
    {
        Recolte::findOrFail($id)->delete();
        return response()->json(['message' => 'Récolte supprimée']);
    }
}