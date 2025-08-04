<?php

namespace App\Controller;

use App\Entity\SeuilAlerte;
use App\Service\AlerteService;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

#[Route('/alerte')]
class AlerteController extends AbstractController
{
    #[Route('/', name: 'alerte_index')]
    public function index(EntityManagerInterface $entityManager): Response
    {
        $seuils = $entityManager->getRepository(SeuilAlerte::class)->findAll();

        return $this->render('alerte/index.html.twig', [
            'seuils' => $seuils,
        ]);
    }

    #[Route('/verifier', name: 'alerte_verifier')]
    public function verifier(AlerteService $alerteService): Response
    {
        $alerteService->verifierAlertes();

        $this->addFlash('success', 'Les alertes ont été vérifiées avec succès');

        return $this->redirectToRoute('alerte_index');
    }

    #[Route('/ajouter', name: 'alerte_ajouter')]
    public function ajouter(EntityManagerInterface $entityManager): Response
    {
        $seuil = new SeuilAlerte();
        $entityManager->persist($seuil);
        $entityManager->flush();

        return $this->redirectToRoute('alerte_index');
    }

    #[Route('/supprimer/{id}', name: 'alerte_supprimer')]
    public function supprimer(EntityManagerInterface $entityManager, SeuilAlerte $seuil): Response
    {
        $entityManager->remove($seuil);
        $entityManager->flush();

        $this->addFlash('success', 'Le seuil d\'alerte a été supprimé avec succès');

        return $this->redirectToRoute('alerte_index');
    }
}
