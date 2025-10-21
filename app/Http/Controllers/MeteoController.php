<?php

namespace App\Http\Controllers;

use App\Models\WeatherHistory as Meteo;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class MeteoController extends Controller
{
    /**
     * Affiche la liste des enregistrements météo (option: filtrer par user, date, lat/lon).
     */
    public function index(Request $request)
    {
        $query = Meteo::query();

        // filtres optionnels
        if ($request->has('user_id')) {
            $query->where('user_id', $request->input('user_id'));
        }
        if ($request->has('from')) {
            $query->whereDate('date', '>=', $request->input('from'));
        }
        if ($request->has('to')) {
            $query->whereDate('date', '<=', $request->input('to'));
        }
        if ($request->has('lat') && $request->has('lon')) {
            // petite tolérance possible si tu veux
            $query->where('lat', $request->input('lat'))
                  ->where('lon', $request->input('lon'));
        }

        $perPage = (int) $request->input('per_page', 50);
        $results = $query->orderBy('date', 'desc')->paginate($perPage);

        return response()->json($results);
    }

    /**
     * Crée un nouvel enregistrement météo.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'user_id'     => ['nullable','exists:users,id'],
            'date'        => ['required','date'],
            'temperature' => ['nullable','numeric'],
            'humidite'    => ['nullable','numeric'],
            'wind_speed'  => ['nullable','numeric'],
            'pluie'       => ['nullable','boolean'],
            'description' => ['nullable','string'],
            'lat'         => ['nullable','numeric'],
            'lon'         => ['nullable','numeric'],
            'raw_data'    => ['nullable','json'],
        ]);

        $meteo = Meteo::create($validated);

        return response()->json([
            'message' => 'Enregistrement météo créé.',
            'data' => $meteo
        ], 201);
    }

    /**
     * Affiche un enregistrement météo précis.
     */
    public function show($id)
    {
        $meteo = Meteo::findOrFail($id);
        return response()->json($meteo);
    }

    /**
     * Met à jour un enregistrement météo.
     */
    public function update(Request $request, $id)
    {
        $meteo = Meteo::findOrFail($id);

        $validated = $request->validate([
            'user_id'     => ['nullable','exists:users,id'],
            'date'        => ['nullable','date'],
            'temperature' => ['nullable','numeric'],
            'humidite'    => ['nullable','numeric'],
            'wind_speed'  => ['nullable','numeric'],
            'pluie'       => ['nullable','boolean'],
            'description' => ['nullable','string'],
            'lat'         => ['nullable','numeric'],
            'lon'         => ['nullable','numeric'],
            'raw_data'    => ['nullable','json'],
        ]);

        $meteo->update($validated);

        return response()->json([
            'message' => 'Enregistrement météo mis à jour.',
            'data' => $meteo
        ]);
    }

    /**
     * Supprime un enregistrement météo.
     */
    public function destroy($id)
    {
        $meteo = Meteo::findOrFail($id);
        $meteo->delete();

        return response()->json(['message' => 'Enregistrement météo supprimé.']);
    }
}