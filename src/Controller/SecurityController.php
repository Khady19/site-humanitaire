<?php

namespace App\Controller;

use App\Entity\Utilisateur;
use App\Form\RegistrationFormType;
use App\Service\NotificationService;
use App\Service\RoleService;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Form\FormFactoryInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Security\Core\Encoder\UserPasswordEncoderInterface;
use Symfony\Component\Security\Core\Authentication\Token\TokenInterface;
use Symfony\Component\Security\Core\Security;
use Symfony\Component\Validator\ConstraintViolation;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Security\Http\Authentication\AuthenticationUtils;
use Symfony\Component\Form\FormError;

class SecurityController extends AbstractController
{
    #[Route(path: '/login', name: 'app_login')]
    public function login(AuthenticationUtils $authenticationUtils): Response
    {
        // Redirection si l'utilisateur est déjà connecté
        if ($this->getUser()) {
            return $this->redirectToRoute('app_home'); // Ajuste selon ta route principale après connexion
        }

        // Récupération des éventuelles erreurs de connexion
        $error = $authenticationUtils->getLastAuthenticationError();
        $lastUsername = $authenticationUtils->getLastUsername();

        return $this->render('security/login.html.twig', [
            'last_username' => $lastUsername,
            'error' => $error,
        ]);
    }

    #[Route(path: '/logout', name: 'app_logout')]
    public function logout(): void
    {
        // Cette méthode sera interceptée par le mécanisme de déconnexion
        throw new \LogicException('Cette méthode peut être vide. Elle est interceptée par le firewall "logout".');
    }

    #[Route(path: '/register', name: 'app_register')]
    public function register(
        Request $request,
        EntityManagerInterface $entityManager,
        UserPasswordHasherInterface $passwordHasher,
        FormFactoryInterface $formFactory,
        Security $security,
        NotificationService $notificationService,
        RoleService $roleService
    ): Response {
        $user = new Utilisateur();
        $form = $formFactory->create(RegistrationFormType::class, $user);

        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            // Vérifier si les mots de passe correspondent
            $plainPassword = $form->get('password')->getData();
            $confirmPassword = $form->get('confirm_password')->getData();

            if ($plainPassword !== $confirmPassword) {
                $form->get('confirm_password')->addError(new FormError('Les mots de passe ne correspondent pas'));
                return $this->render('security/register.html.twig', [
                    'registrationForm' => $form->createView(),
                ]);
            }

            // Vérifier si l'email existe déjà
            $existingUser = $entityManager
                ->getRepository(Utilisateur::class)
                ->findOneBy(['email' => $form->get('email')->getData()]);

            if ($existingUser) {
                $form->get('email')->addError(new FormError('Cet email est déjà utilisé'));
                return $this->render('security/register.html.twig', [
                    'registrationForm' => $form->createView(),
                ]);
            }

            // Hacher le mot de passe
            $hashedPassword = $passwordHasher->hashPassword($user, $plainPassword);
            $user->setPassword($hashedPassword);

            // Créer un compte pour l'utilisateur
            $compte = new \App\Entity\Compte();
            $compte->setLogin($user->getEmail());
            $compte->setMotdepasse($hashedPassword);
            $compte->setUtilisateur($user);

            // Par défaut, un nouvel utilisateur est un donateur
            $user->setRoles([Utilisateur::ROLE_DONATEUR]);

            // Persister l'utilisateur et le compte
            $entityManager->persist($user);
            $entityManager->persist($compte);
            $entityManager->flush();

            // Créer une notification de bienvenue
            $notificationService->createNotification(
                'Bienvenue sur notre plateforme ! Votre compte a été créé avec succès.',
                $user
            );

            // Rediriger vers la page de connexion
            return $this->redirectToRoute('app_login');
        }

        return $this->render('security/register.html.twig', [
            'registrationForm' => $form->createView(),
        ]);
    }
}
