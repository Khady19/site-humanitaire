<?php

namespace App\Controller;

use App\Entity\MessageEquipe;
use App\Form\MessageEquipeForm;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/message/equipe')]
final class MessageEquipeController extends AbstractController
{
    #[Route(name: 'app_message_equipe_index', methods: ['GET'])]
    public function index(EntityManagerInterface $entityManager): Response
    {
        $messageEquipes = $entityManager
            ->getRepository(MessageEquipe::class)
            ->findAll();

        return $this->render('message_equipe/index.html.twig', [
            'message_equipes' => $messageEquipes,
        ]);
    }

    #[Route('/new', name: 'app_message_equipe_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $entityManager): Response
    {
        $messageEquipe = new MessageEquipe();
        $form = $this->createForm(MessageEquipeForm::class, $messageEquipe);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($messageEquipe);
            $entityManager->flush();

            return $this->redirectToRoute('app_message_equipe_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('message_equipe/new.html.twig', [
            'message_equipe' => $messageEquipe,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_message_equipe_show', methods: ['GET'])]
    public function show(MessageEquipe $messageEquipe): Response
    {
        return $this->render('message_equipe/show.html.twig', [
            'message_equipe' => $messageEquipe,
        ]);
    }

    #[Route('/{id}/edit', name: 'app_message_equipe_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, MessageEquipe $messageEquipe, EntityManagerInterface $entityManager): Response
    {
        $form = $this->createForm(MessageEquipeForm::class, $messageEquipe);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();

            return $this->redirectToRoute('app_message_equipe_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('message_equipe/edit.html.twig', [
            'message_equipe' => $messageEquipe,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_message_equipe_delete', methods: ['POST'])]
    public function delete(Request $request, MessageEquipe $messageEquipe, EntityManagerInterface $entityManager): Response
    {
        if ($this->isCsrfTokenValid('delete'.$messageEquipe->getId(), $request->getPayload()->getString('_token'))) {
            $entityManager->remove($messageEquipe);
            $entityManager->flush();
        }

        return $this->redirectToRoute('app_message_equipe_index', [], Response::HTTP_SEE_OTHER);
    }
}
