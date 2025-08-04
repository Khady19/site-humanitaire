<?php

namespace App\Service;

use App\Entity\Projet;
use App\Entity\Rapport;
use App\Entity\Don;
use App\Entity\Benevole;
use App\Entity\Mission;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Mailer\MailerInterface;
use Symfony\Component\Mime\Email;

class RapportPeriodiqueService
{
    private $entityManager;
    private $mailer;
    private $exportPdfService;

    public function __construct(
        EntityManagerInterface $entityManager,
        MailerInterface $mailer,
        ExportPdfService $exportPdfService
    ) {
        $this->entityManager = $entityManager;
        $this->mailer = $mailer;
        $this->exportPdfService = $exportPdfService;
    }

    public function genererRapportMensuel(): void
    {
        $dateDebut = new \DateTime('first day of this month');
        $dateFin = new \DateTime('last day of this month');

        $stats = [
            'projets' => $this->getStatistiquesProjets($dateDebut, $dateFin),
            'dons' => $this->getStatistiquesDons($dateDebut, $dateFin),
            'benevoles' => $this->getStatistiquesBenevoles($dateDebut, $dateFin),
            'missions' => $this->getStatistiquesMissions($dateDebut, $dateFin),
        ];

        // Génération du PDF
        $filename = $this->exportPdfService->genererRapportMensuel();

        // Envoi par email
        $email = (new Email())
            ->from('rapports@maliahumanitaire.org')
            ->to($this->getAdministrateurs())
            ->subject('Rapport mensuel - ' . date('F Y'))
            ->attachFromPath($filename)
            ->text($this->renderResume($stats));

        $this->mailer->send($email);
    }

    private function getStatistiquesProjets(\DateTime $dateDebut, \DateTime $dateFin): array
    {
        $repository = $this->entityManager->getRepository(Projet::class);
        $projets = $repository->findBy([
            'dateDebut' => $dateDebut
        ]);

        return [
            'total' => count($projets),
            'budget_total' => array_reduce($projets, function($carry, $projet) {
                return $carry + $projet->getBudgetTotal();
            }, 0)
        ];
    }

    private function getStatistiquesDons(\DateTime $dateDebut, \DateTime $dateFin): array
    {
        $repository = $this->entityManager->getRepository(Don::class);
        $dons = $repository->findBy([
            'date' => $dateDebut
        ]);

        return [
            'total' => count($dons),
            'montant' => array_reduce($dons, function($carry, $don) {
                return $carry + $don->getMontant();
            }, 0)
        ];
    }

    private function getStatistiquesBenevoles(\DateTime $dateDebut, \DateTime $dateFin): array
    {
        $repository = $this->entityManager->getRepository(Benevole::class);
        $benevoles = $repository->findBy([
            'dateInscription' => $dateDebut
        ]);

        return [
            'nouveaux' => count($benevoles),
            'actifs' => count(array_filter($benevoles, function($benevole) {
                return $benevole->getStatut() === 'actif';
            }))
        ];
    }

    private function getStatistiquesMissions(\DateTime $dateDebut, \DateTime $dateFin): array
    {
        $repository = $this->entityManager->getRepository(Mission::class);
        $missions = $repository->findBy([
            'dateDebut' => $dateDebut
        ]);

        return [
            'total' => count($missions),
            'heures' => array_reduce($missions, function($carry, $mission) {
                return $carry + $mission->getDuree();
            }, 0)
        ];
    }

    private function getAdministrateurs(): array
    {
        return $this->entityManager->getRepository(Utilisateur::class)
            ->findBy(['roles' => 'ROLE_ADMIN']);
    }

    private function renderResume(array $stats): string
    {
        $resume = "Rapport mensuel - " . date('F Y') . "\n\n";
        $resume .= "Projets: " . $stats['projets']['total'] . " (Budget: " . number_format($stats['projets']['budget_total'], 2) . "€)\n";
        $resume .= "Dons: " . $stats['dons']['total'] . " (Montant: " . number_format($stats['dons']['montant'], 2) . "€)\n";
        $resume .= "Bénévoles: " . $stats['benevoles']['nouveaux'] . " nouveaux, " . $stats['benevoles']['actifs'] . " actifs\n";
        $resume .= "Missions: " . $stats['missions']['total'] . " (Heures: " . $stats['missions']['heures'] . ")\n";

        return $resume;
    }
}
