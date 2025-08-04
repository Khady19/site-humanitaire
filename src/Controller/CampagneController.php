<?php

namespace App\Controller;

use App\Entity\Campagne;
use App\Form\CampagneForm;
use App\Repository\CampagneRepository;
use App\Repository\ProjetRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\String\Slugger\SluggerInterface;
use App\Repository\AideRepository;

#[Route('/campagnes')]
class CampagneController extends AbstractController
{
    #[Route('/', name: 'campagnes_index', methods: ['GET'])]
    public function index(CampagneRepository $campagneRepository): Response
    {
        return $this->render('campagne/index.html.twig', [
            'campagnes' => $campagneRepository->findAll(),
        ]);
    }

    #[Route('/projet/{id}', name: 'campagne_index', methods: ['GET'])]
    public function indexProjet(CampagneRepository $campagneRepository, int $id): Response
    {
        $campagnes = $campagneRepository->findBy(['projet' => $id]);
        return $this->render('campagne/index.html.twig', [
            'campagnes' => $campagnes,
            'projet_id' => $id
        ]);
    }

    #[Route('/new', name: 'campagnes_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $entityManager, ProjetRepository $projetRepository, SluggerInterface $slugger): Response
    {
        if (count($projetRepository->findAll()) === 0) {
            $this->addFlash('error', 'Vous devez d\'abord créer un projet avant d\'ajouter une campagne.');
            return $this->redirectToRoute('projet_new');
        }
        $campagne = new Campagne();
        $form = $this->createForm(CampagneForm::class, $campagne);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            // Gestion des images
            foreach ($form->get('images') as $imageForm) {
                $imageFile = $imageForm->get('fichier')->getData();
                if ($imageFile) {
                    $originalFilename = pathinfo($imageFile->getClientOriginalName(), PATHINFO_FILENAME);
                    $safeFilename = $slugger->slug($originalFilename);
                    $newFilename = $safeFilename.'-'.uniqid().'.'.$imageFile->guessExtension();
                    try {
                        $imageFile->move(
                            $this->getParameter('campagnes_images_directory'),
                            $newFilename
                        );
                    } catch (\Exception $e) {}
                    $imageCampagne = $imageForm->getData();
                    $imageCampagne->setFichier($newFilename);
                    $imageCampagne->setCampagne($campagne);
                }
            }
            $entityManager->persist($campagne);
            $entityManager->flush();

            return $this->redirectToRoute('campagnes_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->renderForm('campagne/new.html.twig', [
            'campagne' => $campagne,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'campagnes_show', methods: ['GET'])]
    public function show(Campagne $campagne, AideRepository $aideRepository): Response
    {
        $aides = $aideRepository->findByCampagne($campagne);
        return $this->render('campagne/show.html.twig', [
            'campagne' => $campagne,
            'aides' => $aides,
        ]);
    }

    #[Route('/{id}/edit', name: 'campagnes_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, Campagne $campagne, EntityManagerInterface $entityManager, SluggerInterface $slugger): Response
    {
        $form = $this->createForm(CampagneForm::class, $campagne);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            // Gestion des images
            foreach ($form->get('images') as $imageForm) {
                $imageFile = $imageForm->get('fichier')->getData();
                if ($imageFile) {
                    $originalFilename = pathinfo($imageFile->getClientOriginalName(), PATHINFO_FILENAME);
                    $safeFilename = $slugger->slug($originalFilename);
                    $newFilename = $safeFilename.'-'.uniqid().'.'.$imageFile->guessExtension();
                    try {
                        $imageFile->move(
                            $this->getParameter('campagnes_images_directory'),
                            $newFilename
                        );
                    } catch (\Exception $e) {}
                    $imageCampagne = $imageForm->getData();
                    $imageCampagne->setFichier($newFilename);
                    $imageCampagne->setCampagne($campagne);
                }
            }
            $entityManager->flush();

            return $this->redirectToRoute('campagnes_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->renderForm('campagne/edit.html.twig', [
            'campagne' => $campagne,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'campagnes_delete', methods: ['POST'])]
    public function delete(Request $request, Campagne $campagne, EntityManagerInterface $entityManager): Response
    {
        if ($this->isCsrfTokenValid('delete' . $campagne->getId(), $request->request->get('_token'))) {
            $entityManager->remove($campagne);
            $entityManager->flush();
        }

        return $this->redirectToRoute('campagnes_index', [], Response::HTTP_SEE_OTHER);
    }
}
