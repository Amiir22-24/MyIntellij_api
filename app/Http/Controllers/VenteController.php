<?php

namespace App\Http\Controllers;

use App\Models\Sale as Vente;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class VenteController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        $query = Vente::query();

        if ($user->role !== 'admin') {
            $query->where('user_id', $user->id);
        }

        if ($request->has('from')) {
            $query->whereDate('date_vente', '>=', $request->input('from'));
        }
        if ($request->has('to')) {
            $query->whereDate('date_vente', '<=', $request->input('to'));
        }

        $perPage = (int) $request->input('per_page', 20);
        $results = $query->orderBy('date_vente', 'desc')->paginate($perPage);

        return response()->json($results);
    }

    public function store(Request $request)
    {
        $user = Auth::user();
        $validated = $request->validate([
            'produit' => 'required|string|max:255',
            'quantite' => 'required|numeric|min:0.01',
            'prix_unitaire' => 'required|numeric|min:0',
            'acheteur' => 'nullable|string|max:255',
            'date_vente' => 'nullable|date',
        ]);

        $validated['user_id'] = $user->id;
        $vente = Vente::create($validated);

        return response()->json(['message' => 'Vente enregistrée', 'data' => $vente], 201);
    }

    public function show($id)
    {
        $vente = Vente::findOrFail($id);
        $user = Auth::user();

        if ($user->role !== 'admin' && $vente->user_id !== $user->id) {
            return response()->json(['message' => 'Accès refusé'], 403);
        }

        return response()->json($vente);
    }

    public function update(Request $request, $id)
    {
        $vente = Vente::findOrFail($id);
        $user = Auth::user();

        if ($user->role !== 'admin' && $vente->user_id !== $user->id) {
            return response()->json(['message' => 'Accès refusé'], 403);
        }

        $validated = $request->validate([
            'produit' => 'sometimes|string|max:255',
            'quantite' => 'sometimes|numeric|min:0.01',
            'prix_unitaire' => 'sometimes|numeric|min:0',
            'acheteur' => 'nullable|string|max:255',
            'date_vente' => 'nullable|date',
        ]);

        $vente->update($validated);

        return response()->json(['message' => 'Vente mise à jour', 'data' => $vente]);
    }

    public function destroy($id)
    {
        $vente = Vente::findOrFail($id);
        $user = Auth::user();

        if ($user->role !== 'admin' && $vente->user_id !== $user->id) {
            return response()->json(['message' => 'Accès refusé'], 403);
        }

        $vente->delete();

        return response()->json(['message' => 'Vente supprimée']);
    }
}