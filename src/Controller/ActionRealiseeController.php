<?php

namespace App\Controller;

use App\Entity\ActionRealisee;
use App\Form\ActionRealiseeType;
use App\Repository\ActionRealiseeRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\File\UploadedFile;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/actions-realisees')]
class ActionRealiseeController extends AbstractController
{
    #[Route('/', name: 'actionrealisee_index', methods: ['GET'])]
    public function index(ActionRealiseeRepository $repo): Response
    {
        $actions = $repo->findBy([], ['dateDebut' => 'DESC']);
        return $this->render('actionrealisee/index.html.twig', [
            'actions' => $actions,
        ]);
    }

    #[Route('/{id}', name: 'actionrealisee_show', requirements: ['id' => '\\d+'], methods: ['GET'])]
    public function show(ActionRealisee $action): Response
    {
        return $this->render('actionrealisee/show.html.twig', [
            'action' => $action,
        ]);
    }

    #[Route('/ajouter', name: 'actionrealisee_new', methods: ['GET', 'POST'])]
    #[IsGranted('ROLE_ADMIN')]
    public function new(Request $request, EntityManagerInterface $em): Response
    {
        $action = new ActionRealisee();
        $form = $this->createForm(ActionRealiseeType::class, $action);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            /** @var UploadedFile[] $photos */
            $photos = $form['photos']->getData();
            $photoFilenames = [];
            if ($photos) {
                foreach ($photos as $photo) {
                    if ($photo instanceof UploadedFile) {
                        $newFilename = uniqid().'.'.$photo->guessExtension();
                        $photo->move($this->getParameter('kernel.project_dir').'/public/uploads/images', $newFilename);
                        $photoFilenames[] = $newFilename;
                    }
                }
                $action->setPhotos($photoFilenames);
            }
            $em->persist($action);
            $em->flush();
            $this->addFlash('success', 'Action enregistrée avec succès.');
            return $this->redirectToRoute('actionrealisee_index');
        }
        return $this->render('actionrealisee/new.html.twig', [
            'form' => $form->createView(),
        ]);
    }

    #[Route('/{id}/modifier', name: 'actionrealisee_edit', requirements: ['id' => '\\d+'], methods: ['GET', 'POST'])]
    #[IsGranted('ROLE_ADMIN')]
    public function edit(Request $request, ActionRealisee $action, EntityManagerInterface $em): Response
    {
        $form = $this->createForm(ActionRealiseeType::class, $action);
        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            /** @var UploadedFile[] $photos */
            $photos = $form['photos']->getData();
            $photoFilenames = $action->getPhotos() ?: [];
            if ($photos) {
                foreach ($photos as $photo) {
                    if ($photo instanceof UploadedFile) {
                        $newFilename = uniqid().'.'.$photo->guessExtension();
                        $photo->move($this->getParameter('kernel.project_dir').'/public/uploads/images', $newFilename);
                        $photoFilenames[] = $newFilename;
                    }
                }
                $action->setPhotos($photoFilenames);
            }
            $em->flush();
            $this->addFlash('success', 'Action modifiée avec succès.');
            return $this->redirectToRoute('actionrealisee_index');
        }
        return $this->render('actionrealisee/edit.html.twig', [
            'form' => $form->createView(),
            'action' => $action,
        ]);
    }

    #[Route('/{id}/supprimer', name: 'actionrealisee_delete', requirements: ['id' => '\\d+'], methods: ['POST'])]
    #[IsGranted('ROLE_ADMIN')]
    public function delete(Request $request, ActionRealisee $action, EntityManagerInterface $em): Response
    {
        if ($this->isCsrfTokenValid('delete'.$action->getId(), $request->request->get('_token'))) {
            $em->remove($action);
            $em->flush();
            $this->addFlash('success', 'Action supprimée.');
        }
        return $this->redirectToRoute('actionrealisee_index');
    }
} 