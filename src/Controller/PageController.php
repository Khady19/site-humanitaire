<?php

namespace App\Controller;

use App\Repository\ProjetRepository;
use App\Repository\CampagneRepository;
use App\Repository\MissionRepository;
use App\Repository\ActionRealiseeRepository;
use App\Repository\RapportRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class PageController extends AbstractController
{
    #[Route('/', name: 'app_home')]
    public function home(
        ProjetRepository $projetRepository,
        CampagneRepository $campagneRepository,
        MissionRepository $missionRepository,
        ActionRealiseeRepository $actionRealiseeRepository,
        RapportRepository $rapportRepository
    ): Response {
        // Récupérer les 3 derniers projets
        $projetsEnCours = $projetRepository->findBy([], ['dateDebut' => 'DESC'], 3);

        // Récupérer les 3 dernières campagnes créées
        $prochainesCampagnes = $campagneRepository->findBy([], ['id' => 'DESC'], 3);

        // Récupérer les missions récentes
        $missionsRecentes = $missionRepository->findBy([], ['date' => 'DESC'], 3);

        // Récupérer les actions réalisées récentes (3 dernières)
        $actionsRealisees = $actionRealiseeRepository->findBy([], ['dateDebut' => 'DESC'], 3);

        // Récupérer les 3 derniers rapports
        $rapports = $rapportRepository->findBy([], ['date' => 'DESC'], 3);

        return $this->render('page/home.html.twig', [
            'projetsEnCours' => $projetsEnCours,
            'prochainesCampagnes' => $prochainesCampagnes,
            'missionsRecentes' => $missionsRecentes,
            'actionsRealisees' => $actionsRealisees,
            'rapports' => $rapports
        ]);
    }
}
