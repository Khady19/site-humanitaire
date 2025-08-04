<?php

namespace App\Service;

use App\Entity\Projet;
use App\Entity\Budget;
use App\Entity\SeuilAlerte;
use App\Entity\Notification;
use App\Entity\Utilisateur;
use App\Entity\Don;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Mailer\MailerInterface;
use Symfony\Component\Mime\Email;

class AlerteService
{
    private $entityManager;
    private $mailer;
    private $notificationService;

    public function __construct(
        EntityManagerInterface $entityManager,
        MailerInterface $mailer,
        NotificationService $notificationService
    ) {
        $this->entityManager = $entityManager;
        $this->mailer = $mailer;
        $this->notificationService = $notificationService;
    }

    public function verifierAlertes(): void
    {
        $this->verifierAlertesBudget();
        $this->verifierAlertesDelai();
        $this->verifierAlertesBenevoles();
    }

    private function verifierAlertesBudget(): void
    {
        $projets = $this->entityManager->getRepository(Projet::class)->findAll();
        $seuils = $this->entityManager->getRepository(SeuilAlerte::class)
            ->findBy(['type' => 'budget', 'actif' => true]);

        foreach ($projets as $projet) {
            $budgets = $projet->getBudgets();
            $depenses = array_reduce($budgets->toArray(), function($carry, $budget) {
                return $carry + ($budget->getType() === 'reel' ? floatval($budget->getMontant()) : 0);
            }, 0);

            foreach ($seuils as $seuil) {
                if ($depenses >= $seuil->getValeur()) {
                    $this->envoyerAlerte(
                        $projet,
                        sprintf('Alerte Budget - Projet %s', $projet->getNom()),
                        sprintf(
                            'Le projet %s a atteint le seuil de budget de %.2f€',
                            $projet->getNom(),
                            $seuil->getValeur()
                        )
                    );
                }
            }
        }
    }

    private function verifierAlertesDelai(): void
    {
        $projets = $this->entityManager->getRepository(Projet::class)->findAll();
        $seuils = $this->entityManager->getRepository(SeuilAlerte::class)
            ->findBy(['type' => 'delai', 'actif' => true]);

        $dateActuelle = new \DateTime();

        foreach ($projets as $projet) {
            $delai = $projet->getDateFin()->diff($dateActuelle)->days;

            foreach ($seuils as $seuil) {
                if ($delai <= $seuil->getValeur()) {
                    $this->envoyerAlerte(
                        $projet,
                        sprintf('Alerte Délai - Projet %s', $projet->getNom()),
                        sprintf(
                            'Le projet %s approche de sa date limite (%d jours restants)',
                            $projet->getNom(),
                            $delai
                        )
                    );
                }
            }
        }
    }

    private function verifierAlertesBenevoles(): void
    {
        $projets = $this->entityManager->getRepository(Projet::class)->findAll();
        $seuils = $this->entityManager->getRepository(SeuilAlerte::class)
            ->findBy(['type' => 'benevoles', 'actif' => true]);

        foreach ($projets as $projet) {
            $missions = $projet->getMissions();
            $benevoles = array_reduce($missions->toArray(), function($carry, $mission) {
                return $carry + $mission->getBenevoles()->count();
            }, 0);

            foreach ($seuils as $seuil) {
                if ($benevoles < $seuil->getValeur()) {
                    $this->envoyerAlerte(
                        $projet,
                        sprintf('Alerte Bénévoles - Projet %s', $projet->getNom()),
                        sprintf(
                            'Le projet %s a besoin de plus de bénévoles (actuellement %d)',
                            $projet->getNom(),
                            $benevoles
                        )
                    );
                }
            }
        }
    }

    private function envoyerAlerte(Projet $projet, string $sujet, string $message): void
    {
        // Envoi par email
        $email = (new Email())
            ->from('alertes@maliahumanitaire.org')
            ->to($this->getAdministrateurs())
            ->subject($sujet)
            ->text($message);

        $this->mailer->send($email);

        // Création de notification
        foreach ($this->getAdministrateurs() as $admin) {
            $this->notificationService->createNotification(
                $message,
                $admin
            );
        }
    }

    private function getAdministrateurs(): array
    {
        return $this->entityManager->getRepository(Utilisateur::class)
            ->findBy(['roles' => 'ROLE_ADMIN']);
    }
}
