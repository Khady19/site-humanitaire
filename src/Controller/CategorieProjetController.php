<?php

namespace App\Controller;

use App\Entity\CategorieProjet;
use App\Form\CategorieProjetForm;
use App\Repository\CategorieProjetRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\HttpFoundation\Request;

#[Route('/categorieprojet')]
class CategorieProjetController extends AbstractController
{
    #[Route('/', name: 'categorieprojet_index', methods: ['GET'])]
    public function index(CategorieProjetRepository $categorieProjetRepository): Response
    {
        return $this->render('categorieprojet/index.html.twig', [
            'categories' => $categorieProjetRepository->findAll(),
        ]);
    }

    #[Route('/new', name: 'categorieprojet_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $entityManager): Response
    {
        $categorie = new CategorieProjet();
        $form = $this->createForm(CategorieProjetForm::class, $categorie);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($categorie);
            $entityManager->flush();

            return $this->redirectToRoute('categorieprojet_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->renderForm('categorieprojet/new.html.twig', [
            'categorie' => $categorie,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'categorieprojet_show', methods: ['GET'])]
    public function show(CategorieProjet $categorie): Response
    {
        return $this->render('categorieprojet/show.html.twig', [
            'categorie' => $categorie,
        ]);
    }

    #[Route('/{id}/edit', name: 'categorieprojet_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, CategorieProjet $categorie, EntityManagerInterface $entityManager): Response
    {
        $form = $this->createForm(CategorieProjetForm::class, $categorie);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();

            return $this->redirectToRoute('categorieprojet_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->renderForm('categorieprojet/edit.html.twig', [
            'categorie' => $categorie,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'categorieprojet_delete', methods: ['POST'])]
    public function delete(Request $request, CategorieProjet $categorie, EntityManagerInterface $entityManager): Response
    {
        if ($this->isCsrfTokenValid('delete' . $categorie->getId(), $request->request->get('_token'))) {
            $entityManager->remove($categorie);
            $entityManager->flush();
        }

        return $this->redirectToRoute('categorieprojet_index', [], Response::HTTP_SEE_OTHER);
    }
}
