<?php

namespace App\Repository;

use App\Entity\MissionBeneficiaire;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

class MissionBeneficiaireRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, MissionBeneficiaire::class);
    }

    public function findEnAttente(): array
    {
        return $this->createQueryBuilder('mb')
            ->where('mb.statut = :statut')
            ->setParameter('statut', 'en_attente')
            ->orderBy('mb.dateAssignment', 'DESC')
            ->getQuery()
            ->getResult();
    }

    public function findAcceptes(): array
    {
        return $this->createQueryBuilder('mb')
            ->where('mb.statut = :statut')
            ->setParameter('statut', 'accepte')
            ->orderBy('mb.dateAssignment', 'DESC')
            ->getQuery()
            ->getResult();
    }
}
