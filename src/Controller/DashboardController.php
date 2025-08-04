<?php

namespace App\Controller;

use App\Service\StatistiqueService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Routing\Annotation\Route;

#[Route('/dashboard')]
class DashboardController extends AbstractController
{
    #[Route('/', name: 'dashboard_index')]
    public function index(StatistiqueService $statistiqueService)
    {
        $stats = $statistiqueService->getStatistiquesGenerales();

        return $this->render('dashboard/index.html.twig', [
            'stats' => $stats,
        ]);
    }

    #[Route('/projets', name: 'dashboard_projets')]
    public function projets(StatistiqueService $statistiqueService)
    {
        $stats = $statistiqueService->getStatistiquesProjets();

        return $this->render('dashboard/projets.html.twig', [
            'stats' => $stats,
        ]);
    }

    #[Route('/dons', name: 'dashboard_dons')]
    public function dons(StatistiqueService $statistiqueService)
    {
        $stats = $statistiqueService->getStatistiquesDons();

        return $this->render('dashboard/dons.html.twig', [
            'stats' => $stats,
        ]);
    }

    #[Route('/benevoles', name: 'dashboard_benevoles')]
    public function benevoles(StatistiqueService $statistiqueService)
    {
        $stats = $statistiqueService->getStatistiquesBenevoles();

        return $this->render('dashboard/benevoles.html.twig', [
            'stats' => $stats,
        ]);
    }
}
