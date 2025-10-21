<?php

namespace App\Jobs;

use App\Services\AiReportService;
use App\Models\Report as Rapport;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class GenerateReportJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $data;

    /**
     * Crée une nouvelle instance du Job
     *
     * @param array $data
     */
    public function __construct(array $data)
    {
        $this->data = $data;
    }

    /**
     * Exécute le Job.
     */
    public function handle(AiReportService $aiReportService)
    {
        // Génération du rapport par l’IA
        $rapportGenere = $aiReportService->generateReport($this->data);

        // Sauvegarde du rapport dans la base de données
        Rapport::create([
            'titre' => 'Rapport automatique du ' . now()->format('d/m/Y H:i'),
            'contenu' => $rapportGenere['resume'],
            'total_ventes' => $rapportGenere['total_ventes'],
            'total_depenses' => $rapportGenere['total_depenses'],
            'benefice' => $rapportGenere['benefice'],
            'etat' => $rapportGenere['etat'],
            'date_generation' => $rapportGenere['date_generation'],
        ]);
    }
}