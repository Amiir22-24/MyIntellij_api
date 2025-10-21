<?php

namespace App\Http\Controllers;

use App\Models\Crops as Culture;
use Illuminate\Http\Request;

class CultureController extends Controller
{
    public function index()
    {
        return response()->json(Culture::with('user')->get());
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
            'nom' => 'required|string|max:255',
            'type' => 'required|string|max:100',
            'date_plantation' => 'required|date',
            'surface' => 'required|numeric|min:0',
            'etat' => 'required|string|max:100',
        ]);

        $culture = Culture::create($validated);
        return response()->json(['message' => 'Culture enregistrée avec succès', 'data' => $culture], 201);
    }

    public function show($id)
    {
        return response()->json(Culture::with('user')->findOrFail($id));
    }

    public function update(Request $request, $id)
    {
        $culture = Culture::findOrFail($id);

        $validated = $request->validate([
            'nom' => 'string|max:255',
            'type' => 'string|max:100',
            'date_plantation' => 'date',
            'surface' => 'numeric|min:0',
            'etat' => 'string|max:100',
        ]);

        $culture->update($validated);
        return response()->json(['message' => 'Culture mise à jour', 'data' => $culture]);
    }

    public function destroy($id)
    {
        Culture::findOrFail($id)->delete();
        return response()->json(['message' => 'Culture supprimée']);
    }
}