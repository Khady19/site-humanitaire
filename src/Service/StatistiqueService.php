<?php

namespace App\Service;

use App\Entity\Projet;
use App\Entity\Campagne;
use App\Entity\Benevole;
use App\Entity\Don;
use App\Entity\Mission;
use Doctrine\ORM\EntityManagerInterface;

class StatistiqueService
{
    private $entityManager;

    public function __construct(EntityManagerInterface $entityManager)
    {
        $this->entityManager = $entityManager;
    }

    public function getStatistiquesGenerales(): array
    {
        $stats = [
            'projets' => $this->getStatistiquesProjets(),
            'campagnes' => $this->getStatistiquesCampagnes(),
            'benevoles' => $this->getStatistiquesBenevoles(),
            'dons' => $this->getStatistiquesDons(),
            'missions' => $this->getStatistiquesMissions(),
        ];

        return $stats;
    }

    private function getStatistiquesProjets(): array
    {
        $repository = $this->entityManager->getRepository(Projet::class);
        $projets = $repository->findAll();

        return [
            'total' => count($projets),
            'en_cours' => count(array_filter($projets, function($projet) {
                return $projet->getDateFin() > new \DateTime();
            })),
            'termine' => count(array_filter($projets, function($projet) {
                return $projet->getDateFin() < new \DateTime();
            })),
        ];
    }

    private function getStatistiquesCampagnes(): array
    {
        $repository = $this->entityManager->getRepository(Campagne::class);
        $campagnes = $repository->findAll();

        return [
            'total' => count($campagnes),
            'actives' => count(array_filter($campagnes, function($campagne) {
                return $campagne->getStatut() === 'active';
            })),
        ];
    }

    private function getStatistiquesBenevoles(): array
    {
        $repository = $this->entityManager->getRepository(Benevole::class);
        $benevoles = $repository->findAll();

        return [
            'total' => count($benevoles),
            'actifs' => count(array_filter($benevoles, function($benevole) {
                return $benevole->getStatut() === 'actif';
            })),
        ];
    }

    private function getStatistiquesDons(): array
    {
        $repository = $this->entityManager->getRepository(Don::class);
        $dons = $repository->findAll();
        $montantTotal = array_reduce($dons, function($carry, $don) {
            return $carry + $don->getMontant();
        }, 0);

        return [
            'total' => count($dons),
            'montant_total' => $montantTotal,
            'moyen' => $dons ? $montantTotal / count($dons) : 0,
        ];
    }

    private function getStatistiquesMissions(): array
    {
        $repository = $this->entityManager->getRepository(Mission::class);
        $missions = $repository->findAll();

        return [
            'total' => count($missions),
            'en_cours' => count(array_filter($missions, function($mission) {
                return $mission->getDateFin() > new \DateTime();
            })),
        ];
    }
}
