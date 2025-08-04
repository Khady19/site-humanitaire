<?php

namespace App\Controller;

use App\Entity\Projet;
use App\Service\ExportPdfService;
use App\Service\RapportPeriodiqueService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

#[Route('/export')]
class ExportController extends AbstractController
{
    #[Route('/rapport-projet/{id}', name: 'export_rapport_projet')]
    public function rapportProjet(Projet $projet, ExportPdfService $exportPdfService): Response
    {
        $filename = $exportPdfService->genererRapportProjet($projet);

        return $this->file($filename, sprintf('rapport_projet_%s.pdf', $projet->getId()));
    }

    #[Route('/rapport-mensuel', name: 'export_rapport_mensuel')]
    public function rapportMensuel(ExportPdfService $exportPdfService): Response
    {
        $filename = $exportPdfService->genererRapportMensuel();

        return $this->file($filename, sprintf('rapport_mensuel_%s.pdf', date('Y-m')));
    }

    #[Route('/rapport-periodique', name: 'export_rapport_periodique')]
    public function rapportPeriodique(RapportPeriodiqueService $rapportPeriodiqueService): Response
    {
        $rapportPeriodiqueService->genererRapportMensuel();

        return $this->redirectToRoute('dashboard_index');
    }
}
