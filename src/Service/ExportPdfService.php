<?php

namespace App\Service;

use App\Entity\Projet;
use App\Entity\Rapport;
use App\Entity\Don;
use Knp\Snappy\Pdf;
use Doctrine\ORM\EntityManagerInterface;

class ExportPdfService
{
    private $entityManager;
    private $pdf;

    public function __construct(EntityManagerInterface $entityManager, Pdf $pdf)
    {
        $this->entityManager = $entityManager;
        $this->pdf = $pdf;
    }

    public function genererRapportProjet(Projet $projet): string
    {
        $rapports = $projet->getRapports()->toArray();
        $dons = $projet->getDons()->toArray();
        $budgets = $projet->getBudgets()->toArray();

        $html = $this->renderTemplate('pdf/rapport_projet.html.twig', [
            'projet' => $projet,
            'rapports' => $rapports,
            'dons' => $dons,
            'budgets' => $budgets,
        ]);

        $filename = sprintf('rapport_projet_%s.pdf', $projet->getId());
        $this->pdf->generateFromHtml($html, $filename);

        return $filename;
    }

    public function genererRapportMensuel(): string
    {
        $dateDebut = new \DateTime('first day of this month');
        $dateFin = new \DateTime('last day of this month');

        $projets = $this->entityManager->getRepository(Projet::class)
            ->findBy(['dateDebut' => $dateDebut]);

        $rapports = $this->entityManager->getRepository(Rapport::class)
            ->findBy(['date' => $dateDebut]);

        $dons = $this->entityManager->getRepository(Don::class)
            ->findBy(['date' => $dateDebut]);

        $html = $this->renderTemplate('pdf/rapport_mensuel.html.twig', [
            'dateDebut' => $dateDebut,
            'dateFin' => $dateFin,
            'projets' => $projets,
            'rapports' => $rapports,
            'dons' => $dons,
        ]);

        $filename = sprintf('rapport_mensuel_%s.pdf', date('Y-m'));
        $this->pdf->generateFromHtml($html, $filename);

        return $filename;
    }

    private function renderTemplate(string $template, array $parameters): string
    {
        // Ici, vous devrez utiliser votre moteur de template (Twig)
        // pour rendre le template en HTML
        // C'est à vous d'implémenter cette méthode selon votre configuration
        return '';
    }
}
