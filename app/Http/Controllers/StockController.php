<?php

namespace App\Http\Controllers;

use App\Models\Stock;
use Illuminate\Http\Request;

class StockController extends Controller
{
    public function index()
    {
        return response()->json(Stock::with('user')->get());
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
            'produit' => 'required|string|max:255',
            'quantite' => 'required|numeric|min:0',
            'unite' => 'required|string|max:50',
            'date_entree' => 'required|date',
            'date_sortie' => 'nullable|date',
            'statut' => 'required|string|max:50',
        ]);

        $stock = Stock::create($validated);
        return response()->json(['message' => 'Stock ajouté avec succès', 'data' => $stock], 201);
    }

    public function show($id)
    {
        return response()->json(Stock::with('user')->findOrFail($id));
    }

    public function update(Request $request, $id)
    {
        $stock = Stock::findOrFail($id);

        $validated = $request->validate([
            'produit' => 'string|max:255',
            'quantite' => 'numeric|min:0',
            'unite' => 'string|max:50',
            'date_entree' => 'date',
            'date_sortie' => 'nullable|date',
            'statut' => 'string|max:50',
        ]);

        $stock->update($validated);
        return response()->json(['message' => 'Stock mis à jour', 'data' => $stock]);
    }

    public function destroy($id)
    {
        Stock::findOrFail($id)->delete();
        return response()->json(['message' => 'Stock supprimé']);
    }
}