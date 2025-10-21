<?php

namespace App\Services;

use OpenAI;

class AiReportService
{
    protected $client;

    public function __construct()
    {
        // ✅ On récupère la clé depuis le fichier .env
        $apiKey = env('OPENAI_API_KEY');

        // ✅ On initialise le client OpenAI avec la clé sécurisée
        $this->client = OpenAI::client($apiKey);
    }

    public function generateReport($ventes, $weather)
    {
        // ✅ Formatage propre des données de ventes
        $resumeVentes = $ventes->map(fn($v) => "{$v->produit}: {$v->quantite} unités, {$v->montant}€")->implode("\n");

        // ✅ Construction du prompt
        $prompt = "
Analyse les ventes suivantes et rédige un rapport professionnel en français.
Inclue aussi les données météo pour la période :
Température : {$weather['temperature']}°C, humidité : {$weather['humidite']}%, conditions : {$weather['conditions']}.
Ventes :
$resumeVentes
";

        // ✅ Envoi de la requête à OpenAI
        $response = $this->client->chat()->create([
            'model' => 'gpt-4o-mini', // ou 'gpt-4o' si tu veux plus de précision
            'messages' => [
                ['role' => 'system', 'content' => 'Tu es un expert en analyse financière et agricole.'],
                ['role' => 'user', 'content' => $prompt],
            ],
        ]);

        // ✅ Retour du résultat généré
        return $response['choices'][0]['message']['content'] ?? 'Aucun contenu généré.';
    }
}