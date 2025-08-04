<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use App\Repository\BenevoleRepository;

class AboutController extends AbstractController
{
    #[Route('/about', name: 'app_about')]
    public function index(BenevoleRepository $benevoleRepository): Response
    {
        $equipe = $benevoleRepository->findActifs();
        $historique = [
            ['annee' => 2018, 'description' => "Création de l'association et premiers projets locaux."],
            ['annee' => 2019, 'description' => "Lancement des campagnes de dons et extension à l'international."],
            ['annee' => 2021, 'description' => "1000 bénéficiaires aidés, nouveaux partenariats."],
            ['annee' => 2023, 'description' => "Déploiement de la plateforme cloud et nouveaux projets innovants."],
        ];
        return $this->render('about/index.html.twig', [
            'equipe' => $equipe,
            'historique' => $historique
        ]);
    }
} 