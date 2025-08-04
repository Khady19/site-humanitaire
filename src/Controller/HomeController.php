<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Doctrine\ORM\EntityManagerInterface;
use App\Entity\Projet;
use App\Entity\ActionRealisee;

class HomeController extends AbstractController
{
    #[Route('/', name: 'app_home')]
    public function index(EntityManagerInterface $entityManager): Response
    {
        // Récupérer les projets phares (les 3 plus récents par exemple)
        $projetsPhares = $entityManager->getRepository(Projet::class)
            ->findBy([], ['dateDebut' => 'DESC'], 3);

        // Témoignages fictifs
        $temoignages = [
            [
                'auteur' => 'Fatou Diop',
                'texte' => "Grâce à Malia Humanitaire, j'ai pu retrouver un emploi et offrir un avenir meilleur à mes enfants."
            ],
            [
                'auteur' => 'Mohamed Sow',
                'texte' => "En tant que bénévole, je suis fier de contribuer à changer des vies chaque jour."
            ],
            [
                'auteur' => 'Aminata Diallo',
                'texte' => "Le soutien de Malia Humanitaire a été crucial pour notre communauté durant cette période difficile."
            ]
        ];

        // Récupérer toutes les actions réalisées, triées par date décroissante
        $actionsRealisees = $entityManager->getRepository(ActionRealisee::class)
            ->findBy([], ['date' => 'DESC']);

        return $this->render('home/index.html.twig', [
            'projetsPhares' => $projetsPhares,
            'temoignages' => $temoignages,
            'actionsRealisees' => $actionsRealisees
        ]);
    }
}
