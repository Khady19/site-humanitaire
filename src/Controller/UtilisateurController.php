<?php

namespace App\Controller;

use App\Entity\Utilisateur;
use App\Form\UtilisateurTypeForm;
use App\Repository\UtilisateurRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

#[Route('/utilisateur')]
class UtilisateurController extends AbstractController
{
    #[Route('/', name: 'app_utilisateur_liste', methods: ['GET'])]
    public function index(UtilisateurRepository $utilisateurRepository): Response
    {
        $utilisateurs = $utilisateurRepository->findAll();

        return $this->render('utilisateur/index.html.twig', [
            'utilisateurs' => $utilisateurs,
        ]);
    }

    #[Route('/creer', name: 'app_utilisateur_creer', methods: ['GET', 'POST'])]
    #[IsGranted('ROLE_ADMIN')]
    public function creer(
        Request $request,
        EntityManagerInterface $entityManager,
        UserPasswordHasherInterface $passwordHasher
    ): Response {
        $utilisateur = new Utilisateur();
        $form = $this->createForm(UtilisateurTypeForm::class, $utilisateur);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            // Récupérer le mot de passe et le hacher
            $plainPassword = $form->get('password')->getData();
            $hashedPassword = $passwordHasher->hashPassword($utilisateur, $plainPassword);
            $utilisateur->setPassword($hashedPassword);

            // Créer le compte lié
            $compte = new \App\Entity\Compte();
            $compte->setLogin($utilisateur->getEmail());
            $compte->setMotdepasse($hashedPassword);
            $compte->setUtilisateur($utilisateur);
            $entityManager->persist($compte);

            // Récupérer et définir les rôles
            $roles = $form->get('roles')->getData();
            $utilisateur->setRoles($roles);

            $entityManager->persist($utilisateur);
            $entityManager->flush();

            $this->addFlash('success', '✅ Utilisateur créé avec succès.');
            return $this->redirectToRoute('app_utilisateur_liste');
        }

        return $this->render('utilisateur/creer.html.twig', [
            'form' => $form->createView(),
        ]);
    }

    #[Route('/profil', name: 'app_utilisateur_profil', methods: ['GET'])]
    public function profil(): Response
    {
        $utilisateur = $this->getUser();
        if (!$utilisateur) {
            throw $this->createAccessDeniedException('Vous devez être connecté pour accéder à votre profil.');
        }

        return $this->render('utilisateur/profil.html.twig', [
            'utilisateur' => $utilisateur,
        ]);
    }

    #[Route('/profil/modifier', name: 'app_utilisateur_profil_modifier', methods: ['GET', 'POST'])]
    public function modifierProfil(
        Request $request,
        EntityManagerInterface $entityManager,
        UserPasswordHasherInterface $passwordHasher
    ): Response {
        $utilisateur = $this->getUser();
        if (!$utilisateur) {
            throw $this->createAccessDeniedException('Vous devez être connecté pour modifier votre profil.');
        }

        $form = $this->createForm(UtilisateurTypeForm::class, $utilisateur);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            // Gérer le changement de mot de passe
            $plainPassword = $form->get('password')->getData();
            if ($plainPassword) {
                $hashedPassword = $passwordHasher->hashPassword($utilisateur, $plainPassword);
                $utilisateur->setPassword($hashedPassword);
                $utilisateur->getCompte()->setMotdepasse($hashedPassword);
            }

            $entityManager->flush();
            $this->addFlash('success', '✅ Votre profil a été mis à jour avec succès.');

            return $this->redirectToRoute('app_utilisateur_profil');
        }

        return $this->render('utilisateur/modifier_profil.html.twig', [
            'form' => $form->createView(),
        ]);
    }

    #[Route('/{id}/changer-role', name: 'app_utilisateur_changer_role', methods: ['POST'])]
    #[IsGranted('ROLE_ADMIN')]
    public function changerRole(
        Request $request,
        Utilisateur $utilisateur,
        EntityManagerInterface $entityManager
    ): Response {
        $role = $request->request->get('role');
        
        if (!$role) {
            $this->addFlash('error', '❌ Le rôle est requis.');
            return $this->redirectToRoute('app_utilisateur_liste');
        }

        try {
            // Vérifier que le rôle est valide
            $validRoles = [
                Utilisateur::ROLE_DONATEUR,
                Utilisateur::ROLE_BENVOLE,
                Utilisateur::ROLE_PARTENAIRE,
                Utilisateur::ROLE_ADMIN
            ];

            if (!in_array($role, $validRoles)) {
                throw new \Exception('Rôle invalide.');
            }

            // Ne pas permettre à un admin de se retirer les droits admin
            if ($utilisateur->getId() === $this->getUser()->getId() && $role !== Utilisateur::ROLE_ADMIN) {
                throw new \Exception('Vous ne pouvez pas vous retirer les droits administrateur.');
            }

            // Changer le rôle
            $utilisateur->setRoles([$role]);
            $entityManager->flush();

            // Créer une notification
            $notification = new \App\Entity\Notification();
            $notification->setMessage("Votre rôle a été changé en " . $role);
            $notification->setUtilisateur($utilisateur);
            $entityManager->persist($notification);
            $entityManager->flush();

            $this->addFlash('success', '✅ Le rôle de l\'utilisateur a été changé avec succès.');
        } catch (\Exception $e) {
            $this->addFlash('error', '❌ ' . $e->getMessage());
        }

        return $this->redirectToRoute('app_utilisateur_liste');
    }

    #[Route('/{id}/modifier', name: 'app_utilisateur_modifier', methods: ['GET', 'POST'])]
    #[IsGranted('ROLE_ADMIN')]
    public function modifier(
        Utilisateur $utilisateur,
        Request $request,
        EntityManagerInterface $entityManager,
        UserPasswordHasherInterface $passwordHasher
    ): Response {
        $form = $this->createForm(UtilisateurTypeForm::class, $utilisateur);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $plainPassword = $form->get('password')->getData();
            if ($plainPassword) {
                $hashedPassword = $passwordHasher->hashPassword($utilisateur, $plainPassword);
                $utilisateur->setPassword($hashedPassword);
            }

            $entityManager->flush();
            $this->addFlash('success', '✅ Utilisateur modifié avec succès.');

            return $this->redirectToRoute('app_utilisateur_liste');
        }

        return $this->render('utilisateur/modifier.html.twig', [
            'form' => $form->createView(),
            'utilisateur' => $utilisateur,
        ]);
    }

    #[Route('/{id}/supprimer', name: 'app_utilisateur_supprimer', methods: ['POST'])]
    #[IsGranted('ROLE_ADMIN')]
    public function supprimer(
        Request $request,
        Utilisateur $utilisateur,
        EntityManagerInterface $entityManager
    ): Response {
        if ($this->isCsrfTokenValid('delete' . $utilisateur->getId(), $request->request->get('_token'))) {
            $entityManager->remove($utilisateur);
            $entityManager->flush();
            $this->addFlash('success', '✅ Utilisateur supprimé avec succès.');
        } else {
            $this->addFlash('error', '❌ Jeton CSRF invalide. Suppression annulée.');
        }

        return $this->redirectToRoute('app_utilisateur_liste');
    }

    #[Route('/profil/devenir-donateur', name: 'app_utilisateur_devenir_donateur', methods: ['POST'])]
    public function devenirDonateur(EntityManagerInterface $entityManager): Response
    {
        $utilisateur = $this->getUser();
        $utilisateur->setAsDonateur();
        $entityManager->flush();
        $this->addFlash('success', 'Vous êtes maintenant donateur.');
        return $this->redirectToRoute('app_utilisateur_profil');
    }

    #[Route('/profil/devenir-benevole', name: 'app_utilisateur_devenir_benevole', methods: ['POST'])]
    public function devenirBenevole(EntityManagerInterface $entityManager): Response
    {
        $utilisateur = $this->getUser();
        $utilisateur->setAsBenevole();
        $entityManager->flush();
        $this->addFlash('success', 'Vous êtes maintenant bénévole.');
        return $this->redirectToRoute('app_utilisateur_profil');
    }

    #[Route('/profil/devenir-partenaire', name: 'app_utilisateur_devenir_partenaire', methods: ['POST'])]
    public function devenirPartenaire(EntityManagerInterface $entityManager): Response
    {
        $utilisateur = $this->getUser();
        $utilisateur->setAsPartenaire();
        $entityManager->flush();
        $this->addFlash('success', 'Vous êtes maintenant partenaire.');
        return $this->redirectToRoute('app_utilisateur_profil');
    }

    #[Route('/profil/devenir-chef-projet', name: 'app_utilisateur_devenir_chef_projet', methods: ['POST'])]
    public function devenirChefProjet(EntityManagerInterface $entityManager): Response
    {
        $utilisateur = $this->getUser();
        $utilisateur->setAsChefProjet();
        $entityManager->flush();
        $this->addFlash('success', 'Vous êtes maintenant chef de projet.');
        return $this->redirectToRoute('app_utilisateur_profil');
    }
}
