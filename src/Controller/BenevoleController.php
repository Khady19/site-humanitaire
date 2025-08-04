<?php

namespace App\Controller;

use App\Entity\Benevole;
use App\Form\BenevoleType;
use App\Repository\BenevoleRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Mailer\MailerInterface;
use Symfony\Component\Mime\Email;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;
use Symfony\Component\Security\Core\Security;
use Symfony\Component\HttpFoundation\Request;

class BenevoleController extends AbstractController
{
    #[Route('/benevole', name: 'app_benevole_index', methods: ['GET'])]
    #[IsGranted('ROLE_ADMIN')]
    public function index(BenevoleRepository $benevoleRepository): Response
    {
        $benevoles = $benevoleRepository->findAll();
        $nbEnAttente = 0;
        foreach ($benevoles as $b) {
            if ($b->getStatut() === 'en_attente') {
                $nbEnAttente++;
            }
        }
        return $this->render('benevole/index.html.twig', [
            'benevoles' => $benevoles,
            'nb_en_attente' => $nbEnAttente,
        ]);
    }

    #[Route('/benevole/new', name: 'app_benevole_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $entityManager, MailerInterface $mailer): Response
    {
        $benevole = new Benevole();
        $form = $this->createForm(BenevoleType::class, $benevole);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($benevole);
            $entityManager->flush();

            // Envoi d'un email à l'admin
            $email = (new Email())
                ->from('noreply@maliahumanitaire.org')
                ->to('diawarakha19@gmail.com')
                ->subject('Nouvelle candidature bénévole')
                ->html('<p>Une nouvelle candidature bénévole a été soumise :</p>' .
                    '<ul>' .
                    '<li><strong>Nom :</strong> ' . htmlspecialchars($benevole->getNom()) . '</li>' .
                    '<li><strong>Prénom :</strong> ' . htmlspecialchars($benevole->getPrenom()) . '</li>' .
                    '<li><strong>Email :</strong> ' . htmlspecialchars($benevole->getEmail()) . '</li>' .
                    '<li><strong>Téléphone :</strong> ' . htmlspecialchars($benevole->getTelephone()) . '</li>' .
                    '<li><strong>Motivation :</strong> ' . htmlspecialchars($benevole->getMotivation()) . '</li>' .
                    '</ul>');
            $mailer->send($email);

            $this->addFlash('success', 'Merci pour votre candidature ! Nous vous contacterons rapidement.');
            return $this->redirectToRoute('app_home');
        }

        return $this->render('benevole/new.html.twig', [
            'benevole' => $benevole,
            'form' => $form->createView(),
        ]);
    }

    #[Route('/benevole/{id}', name: 'app_benevole_show', methods: ['GET'])]
    #[IsGranted('ROLE_ADMIN')]
    public function show(Benevole $benevole): Response
    {
        return $this->render('benevole/show.html.twig', [
            'benevole' => $benevole,
        ]);
    }

    #[Route('/benevole/{id}/edit', name: 'app_benevole_edit', methods: ['GET', 'POST'])]
    #[IsGranted('ROLE_ADMIN')]
    public function edit(Request $request, Benevole $benevole, EntityManagerInterface $entityManager): Response
    {
        $form = $this->createForm(BenevoleType::class, $benevole);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();
            $this->addFlash('success', 'Les informations du benevole ont ete mises a jour avec succes.');
            return $this->redirectToRoute('app_benevole_index');
        }

        return $this->render('benevole/edit.html.twig', [
            'benevole' => $benevole,
            'form' => $form->createView(),
        ]);
    }

    #[Route('/benevole/{id}', name: 'app_benevole_delete', methods: ['POST'])]
    #[IsGranted('ROLE_ADMIN')]
    public function delete(Request $request, Benevole $benevole, EntityManagerInterface $entityManager): Response
    {
        if ($this->isCsrfTokenValid('delete'.$benevole->getId(), $request->request->get('_token'))) {
            $entityManager->remove($benevole);
            $entityManager->flush();
            $this->addFlash('success', 'Le benevole a ete supprime avec succes.');
        }

        return $this->redirectToRoute('app_benevole_index');
    }

    #[Route('/benevole/{id}/valider', name: 'app_benevole_valider', methods: ['POST'])]
    #[IsGranted('ROLE_ADMIN')]
    public function valider(Request $request, Benevole $benevole, EntityManagerInterface $entityManager): Response
    {
        if ($this->isCsrfTokenValid('valider'.$benevole->getId(), $request->request->get('_token'))) {
            $benevole->setStatut('actif');
            $entityManager->flush();
            $this->addFlash('success', 'La candidature du benevole a ete valide avec succes.');
        }

        return $this->redirectToRoute('app_benevole_show', ['id' => $benevole->getId()]);
    }

    #[Route('/benevole/dashboard', name: 'benevole_dashboard')]
    #[IsGranted('ROLE_BENEVOLE')]
    public function dashboard(): Response
    {
        $user = $this->getUser();
        return $this->render('benevole/dashboard.html.twig', [
            'user' => $user,
        ]);
    }
}
