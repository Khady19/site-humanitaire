<?php

namespace App\Controller;

use App\Entity\Don;
use App\Entity\Utilisateur;
use App\Entity\Transaction;
use App\Form\DonType;
use App\Repository\DonRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/don')]
final class DonController extends AbstractController
{
    #[Route(name: 'app_don_index', methods: ['GET'])]
    public function index(DonRepository $donRepository): Response
    {
        return $this->render('don/index.html.twig', [
            'dons' => $donRepository->findAll(),
        ]);
    }

    #[Route('/projet/{id}', name: 'don_index', methods: ['GET'])]
    public function indexProjet(DonRepository $donRepository, int $id): Response
    {
        $dons = $donRepository->findBy(['projet' => $id]);
        return $this->render('don/index.html.twig', [
            'dons' => $dons,
            'projet_id' => $id
        ]);
    }

    #[Route('/new', name: 'app_don_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $entityManager): Response
    {
        $don = new Don();
        $projetId = $request->query->get('projet');
        if ($projetId) {
            $projet = $entityManager->getRepository(\App\Entity\Projet::class)->find($projetId);
            if ($projet) {
                $don->setProjet($projet);
            }
        }
        $form = $this->createForm(DonType::class, $don);
        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($don);
            $entityManager->flush();
            return $this->redirectToRoute('app_don_thankyou');
        }
        return $this->render('don/new.html.twig', [
            'form' => $form->createView(),
        ]);
    }

    #[Route('/{id}/edit', name: 'app_don_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, Don $don, EntityManagerInterface $entityManager): Response
    {
        $form = $this->createForm(DonType::class, $don);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();

            return $this->redirectToRoute('app_don_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('don/edit.html.twig', [
            'don' => $don,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_don_delete', methods: ['POST'])]
    public function delete(Request $request, Don $don, EntityManagerInterface $entityManager): Response
    {
        if ($this->isCsrfTokenValid('delete'.$don->getId(), $request->getPayload()->getString('_token'))) {
            $entityManager->remove($don);
            $entityManager->flush();
        }

        return $this->redirectToRoute('app_don_index', [], Response::HTTP_SEE_OTHER);
    }

    #[Route('/merci', name: 'app_don_thankyou', methods: ['GET'])]
    public function thankyou(): Response
    {
        return $this->render('don/thankyou.html.twig');
    }

    #[Route('/mes-dons', name: 'app_don_mydons', methods: ['GET'])]
    public function myDons(DonRepository $donRepository): Response
    {
        $user = $this->getUser();
        if (!$user) {
            return $this->redirectToRoute('app_login');
        }
        $dons = $donRepository->findBy(['donateur' => $user]);
        return $this->render('don/mydons.html.twig', [
            'dons' => $dons,
        ]);
    }
}
