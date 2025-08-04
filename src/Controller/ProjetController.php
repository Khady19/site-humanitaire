<?php

namespace App\Controller;

use App\Entity\Projet;
use App\Entity\CategorieProjet;
use App\Form\ProjetForm;
use App\Repository\ProjetRepository;
use App\Repository\CampagneRepository;
use App\Repository\AideRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\String\Slugger\SluggerInterface;

#[Route('/projet')]
class ProjetController extends AbstractController
{
    #[Route('/projets', name: 'app_projet_index')]
    public function index(ProjetRepository $projetRepository): Response
    {
        return $this->render('projet/index.html.twig', [
            'projets' => $projetRepository->findAll(),
        ]);
    }

    #[Route('/new', name: 'projet_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $entityManager, SluggerInterface $slugger): Response
    {
        $projet = new Projet();
        $form = $this->createForm(ProjetForm::class, $projet);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            // Gestion des images avancées
            foreach ($form->get('images') as $imageForm) {
                $imageFile = $imageForm->get('fichier')->getData();
                if ($imageFile) {
                    $originalFilename = pathinfo($imageFile->getClientOriginalName(), PATHINFO_FILENAME);
                    $safeFilename = $slugger->slug($originalFilename);
                    $newFilename = $safeFilename.'-'.uniqid().'.'.$imageFile->guessExtension();

                    try {
                        $imageFile->move(
                            $this->getParameter('projets_images_directory'),
                            $newFilename
                        );
                    } catch (\Exception $e) {
                        // Gérer l'erreur si besoin
                    }

                    $imageProjet = $imageForm->getData();
                    $imageProjet->setFichier($newFilename);
                    $imageProjet->setProjet($projet);
                }
            }
            // Gestion des images uploadées via le champ 'photos'
            $photos = $form->get('photos')->getData();
            if ($photos) {
                foreach ($photos as $photo) {
                    if ($photo) {
                        $originalFilename = pathinfo($photo->getClientOriginalName(), PATHINFO_FILENAME);
                        $safeFilename = $slugger->slug($originalFilename);
                        $newFilename = $safeFilename.'-'.uniqid().'.'.$photo->guessExtension();
                        try {
                            $photo->move(
                                $this->getParameter('projets_images_directory'),
                                $newFilename
                            );
                        } catch (\Exception $e) {
                            // Gérer l'erreur si besoin
                        }
                        $imageProjet = new \App\Entity\ImageProjet();
                        $imageProjet->setNom($originalFilename);
                        $imageProjet->setFichier($newFilename);
                        $imageProjet->setProjet($projet);
                        $imageProjet->setOrdre(1); // ou calculer l'ordre si besoin
                        $projet->addImage($imageProjet);
                    }
                }
            }
            $entityManager->persist($projet);
            $entityManager->flush();

            return $this->redirectToRoute('app_projet_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->renderForm('projet/new.html.twig', [
            'projet' => $projet,
            'form' => $form,
        ]);
    }

    #[Route('/projet/{id}', name: 'app_projet_show')]
    public function show($id, ProjetRepository $projetRepository, CampagneRepository $campagneRepository, AideRepository $aideRepository): Response
    {
        $projet = $projetRepository->find($id);
        
        if (!$projet) {
            throw $this->createNotFoundException('Le projet demandé n\'existe pas.');
        }
        $campagnes = $campagneRepository->findBy(['projet' => $projet]);
        $aides = $aideRepository->findByProjet($projet);
        
        return $this->render('projet/show.html.twig', [
            'projet' => $projet,
            'campagnes' => $campagnes,
            'aides' => $aides,
        ]);
    }

    #[Route('/{id}/edit', name: 'projet_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, Projet $projet, EntityManagerInterface $entityManager, SluggerInterface $slugger): Response
    {
        $form = $this->createForm(ProjetForm::class, $projet);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            // Gestion des images avancées
            foreach ($form->get('images') as $imageForm) {
                $imageFile = $imageForm->get('fichier')->getData();
                if ($imageFile) {
                    $originalFilename = pathinfo($imageFile->getClientOriginalName(), PATHINFO_FILENAME);
                    $safeFilename = $slugger->slug($originalFilename);
                    $newFilename = $safeFilename.'-'.uniqid().'.'.$imageFile->guessExtension();

                    try {
                        $imageFile->move(
                            $this->getParameter('projets_images_directory'),
                            $newFilename
                        );
                    } catch (\Exception $e) {
                        // Gérer l'erreur si besoin
                    }

                    $imageProjet = $imageForm->getData();
                    $imageProjet->setFichier($newFilename);
                    $imageProjet->setProjet($projet);
                }
            }
            // Gestion des images uploadées via le champ 'photos'
            $photos = $form->get('photos')->getData();
            if ($photos) {
                foreach ($photos as $photo) {
                    if ($photo) {
                        $originalFilename = pathinfo($photo->getClientOriginalName(), PATHINFO_FILENAME);
                        $safeFilename = $slugger->slug($originalFilename);
                        $newFilename = $safeFilename.'-'.uniqid().'.'.$photo->guessExtension();
                        try {
                            $photo->move(
                                $this->getParameter('projets_images_directory'),
                                $newFilename
                            );
                        } catch (\Exception $e) {
                            // Gérer l'erreur si besoin
                        }
                        $imageProjet = new \App\Entity\ImageProjet();
                        $imageProjet->setNom($originalFilename);
                        $imageProjet->setFichier($newFilename);
                        $imageProjet->setProjet($projet);
                        $imageProjet->setOrdre(1); // ou calculer l'ordre si besoin
                        $projet->addImage($imageProjet);
                    }
                }
            }
            $entityManager->flush();

            return $this->redirectToRoute('app_projet_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->renderForm('projet/edit.html.twig', [
            'projet' => $projet,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'projet_delete', methods: ['POST'])]
    public function delete(Request $request, Projet $projet, EntityManagerInterface $entityManager): Response
    {
        if ($this->isCsrfTokenValid('delete'.$projet->getId(), $request->request->get('_token'))) {
            $entityManager->remove($projet);
            $entityManager->flush();
        }

        return $this->redirectToRoute('app_projet_index', [], Response::HTTP_SEE_OTHER);
    }

    #[Route('/projet/{id}/participer', name: 'app_projet_participer', methods: ['POST'])]
    public function participer($id, EntityManagerInterface $entityManager): Response
    {
        $user = $this->getUser();
        if (!$user || !$user->isBenevole()) {
            $this->addFlash('error', 'Seuls les bénévoles peuvent participer à un projet.');
            return $this->redirectToRoute('app_projet_show', ['id' => $id]);
        }
        // Ici, tu peux ajouter la logique d'enregistrement de la participation
        // (ex: lier le bénévole à une mission ou au projet)
        $this->addFlash('success', 'Votre participation a bien été prise en compte !');
        return $this->redirectToRoute('app_projet_show', ['id' => $id]);
    }

    #[Route('/admin/projets', name: 'admin_projet_index')]
    public function adminIndex(EntityManagerInterface $em): Response
    {
        $this->denyAccessUnlessGranted('ROLE_ADMIN');
        $projets = $em->getRepository(Projet::class)->findAll();
        return $this->render('projet/admin_index.html.twig', [
            'projets' => $projets,
        ]);
    }
}
