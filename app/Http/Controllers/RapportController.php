<?php

namespace App\Http\Controllers;

use App\Models\Report as Rapport;
use App\Models\Sale as Vente;
use Illuminate\Http\Request;
use App\Services\AiReportService;
use App\Services\WeatherService;
use Illuminate\Support\Facades\Log;

class RapportController extends Controller
{
    protected $aiService;
    protected $weatherService;

    public function __construct(AiReportService $aiService, WeatherService $weatherService)
    {
        $this->aiService = $aiService;
        $this->weatherService = $weatherService;
    }

    public function index()
    {
        return response()->json(Rapport::latest()->get());
    }

    public function store(Request $request)
    {
        $request->validate([
            'titre' => 'required|string|max:255',
            'periode' => 'required|string',
        ]);

        try {
            // 🔹 Données météo
            $city = env('DEFAULT_CITY', 'Lome');
            $weather = $this->weatherService->getWeather($city);

            // 🔹 Données de ventes
            $ventes = Vente::whereBetween('created_at', $this->getDateRange($request->periode))->get();

            // 🔹 Rapport IA généré à partir des ventes + météo
            $contenu = $this->aiService->generateReport($ventes, $weather);

            // 🔹 Sauvegarde du rapport
            $rapport = Rapport::create([
                'titre' => $request->titre,
                'periode' => $request->periode,
                'contenu' => $contenu,
                'temperature' => $weather['temperature'] ?? null,
                'humidite' => $weather['humidite'] ?? null,
                'conditions' => $weather['conditions'] ?? null,
            ]);

            return response()->json($rapport, 201);
        } catch (\Exception $e) {
            Log::error('Erreur de génération de rapport : ' . $e->getMessage());
            return response()->json(['message' => 'Erreur lors de la génération du rapport'], 500);
        }
    }

    private function getDateRange($periode)
    {
        switch ($periode) {
            case 'jour':
                return [now()->startOfDay(), now()->endOfDay()];
            case 'semaine':
                return [now()->startOfWeek(), now()->endOfWeek()];
            case 'mois':
                return [now()->startOfMonth(), now()->endOfMonth()];
            default:
                return [now()->subMonth(), now()];
        }
    }

    public function show($id)
    {
        $rapport = Rapport::findOrFail($id);
        return response()->json($rapport);
    }

    public function destroy($id)
    {
        Rapport::findOrFail($id)->delete();
        return response()->json(['message' => 'Rapport supprimé avec succès']);
    }
}