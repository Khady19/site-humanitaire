<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use App\Repository\MessageEquipeRepository;
use App\Repository\CampagneRepository;
use App\Repository\EvenementRepository;
use App\Repository\RapportRepository;

class BlogController extends AbstractController
{
    #[Route('/blog', name: 'app_blog_index')]
    public function index(
        MessageEquipeRepository $messageEquipeRepository,
        CampagneRepository $campagneRepository,
        EvenementRepository $evenementRepository,
        RapportRepository $rapportRepository
    ): Response {
        $articles = [];
        $categories = [];
        $articlesPopulaires = [];
        $messagesEquipe = $messageEquipeRepository->findBy([], ['date' => 'DESC'], 3);
        $campagnes = $campagneRepository->findBy([], ['id' => 'DESC'], 3);
        $evenements = $evenementRepository->findBy([], ['date' => 'ASC'], 3);
        $rapports = $rapportRepository->findBy([], ['date' => 'DESC'], 3);
        return $this->render('blog/index.html.twig', [
            'articles' => $articles,
            'categories' => $categories,
            'articlesPopulaires' => $articlesPopulaires,
            'messagesEquipe' => $messagesEquipe,
            'campagnes' => $campagnes,
            'evenements' => $evenements,
            'rapports' => $rapports,
        ]);
    }
} 