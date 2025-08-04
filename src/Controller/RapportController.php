<?php

namespace App\Controller;

use App\Entity\Rapport;
use App\Form\RapportTypeForm;
use App\Service\RapportPeriodiqueService;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\String\Slugger\SluggerInterface;

#[Route('/rapport')]
class RapportController extends AbstractController
{
    #[Route('/', name: 'rapport_index')]
    public function index(EntityManagerInterface $entityManager): Response
    {
        $rapports = $entityManager->getRepository(Rapport::class)->findAll();

        return $this->render('rapport/index.html.twig', [
            'rapports' => $rapports,
        ]);
    }

    #[Route('/new', name: 'rapport_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $entityManager, SluggerInterface $slugger): Response
    {
        $rapport = new Rapport();
        $form = $this->createForm(RapportTypeForm::class, $rapport);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            // Gestion de l'upload de photo
            $photoFile = $form->get('photo')->getData();
            if ($photoFile) {
                $originalFilename = pathinfo($photoFile->getClientOriginalName(), PATHINFO_FILENAME);
                $safeFilename = $slugger->slug($originalFilename);
                $newFilename = $safeFilename.'-'.uniqid().'.'.$photoFile->guessExtension();

                try {
                    $photoFile->move(
                        $this->getParameter('uploads_directory').'/images/',
                        $newFilename
                    );
                    $rapport->setPhoto($newFilename);
                } catch (\Exception $e) {
                    $this->addFlash('error', 'Erreur lors de l\'upload de la photo');
                }
            }

            // Gestion de l'upload de PDF
            $pdfFile = $form->get('fichierPdf')->getData();
            if ($pdfFile) {
                $originalFilename = pathinfo($pdfFile->getClientOriginalName(), PATHINFO_FILENAME);
                $safeFilename = $slugger->slug($originalFilename);
                $newFilename = $safeFilename.'-'.uniqid().'.pdf';

                try {
                    $pdfFile->move(
                        $this->getParameter('uploads_directory').'/rapports/',
                        $newFilename
                    );
                    $rapport->setFichierPdf($newFilename);
                } catch (\Exception $e) {
                    $this->addFlash('error', 'Erreur lors de l\'upload du PDF');
                }
            }

            $entityManager->persist($rapport);
            $entityManager->flush();

            $this->addFlash('success', 'Rapport créé avec succès');
            return $this->redirectToRoute('rapport_index');
        }

        return $this->render('rapport/new.html.twig', [
            'rapport' => $rapport,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'rapport_show', methods: ['GET'])]
    public function show(Rapport $rapport): Response
    {
        return $this->render('rapport/show.html.twig', [
            'rapport' => $rapport,
        ]);
    }

    #[Route('/{id}/edit', name: 'rapport_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, Rapport $rapport, EntityManagerInterface $entityManager, SluggerInterface $slugger): Response
    {
        $form = $this->createForm(RapportTypeForm::class, $rapport);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            // Gestion de l'upload de photo
            $photoFile = $form->get('photo')->getData();
            if ($photoFile) {
                $originalFilename = pathinfo($photoFile->getClientOriginalName(), PATHINFO_FILENAME);
                $safeFilename = $slugger->slug($originalFilename);
                $newFilename = $safeFilename.'-'.uniqid().'.'.$photoFile->guessExtension();

                try {
                    $photoFile->move(
                        $this->getParameter('uploads_directory').'/images/',
                        $newFilename
                    );
                    $rapport->setPhoto($newFilename);
                } catch (\Exception $e) {
                    $this->addFlash('error', 'Erreur lors de l\'upload de la photo');
                }
            }

            // Gestion de l'upload de PDF
            $pdfFile = $form->get('fichierPdf')->getData();
            if ($pdfFile) {
                $originalFilename = pathinfo($pdfFile->getClientOriginalName(), PATHINFO_FILENAME);
                $safeFilename = $slugger->slug($originalFilename);
                $newFilename = $safeFilename.'-'.uniqid().'.pdf';

                try {
                    $pdfFile->move(
                        $this->getParameter('uploads_directory').'/rapports/',
                        $newFilename
                    );
                    $rapport->setFichierPdf($newFilename);
                } catch (\Exception $e) {
                    $this->addFlash('error', 'Erreur lors de l\'upload du PDF');
                }
            }

            $entityManager->flush();

            $this->addFlash('success', 'Rapport modifié avec succès');
            return $this->redirectToRoute('rapport_index');
        }

        return $this->render('rapport/edit.html.twig', [
            'rapport' => $rapport,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'rapport_delete', methods: ['POST'])]
    public function delete(Request $request, Rapport $rapport, EntityManagerInterface $entityManager): Response
    {
        if ($this->isCsrfTokenValid('delete'.$rapport->getId(), $request->request->get('_token'))) {
            $entityManager->remove($rapport);
            $entityManager->flush();
            $this->addFlash('success', 'Rapport supprimé avec succès');
        }

        return $this->redirectToRoute('rapport_index');
    }

    #[Route('/generer', name: 'rapport_generer')]
    public function generer(RapportPeriodiqueService $rapportService): Response
    {
        $rapportService->genererRapportMensuel();

        $this->addFlash('success', 'Le rapport mensuel a été généré avec succès');

        return $this->redirectToRoute('rapport_index');
    }

    #[Route('/historique', name: 'rapport_historique')]
    public function historique(EntityManagerInterface $entityManager): Response
    {
        $rapports = $entityManager->getRepository(Rapport::class)
            ->findBy([], ['date' => 'DESC']);

        return $this->render('rapport/historique.html.twig', [
            'rapports' => $rapports,
        ]);
    }
}
