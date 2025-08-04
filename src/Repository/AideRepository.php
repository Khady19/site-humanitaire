<?php

namespace App\Repository;

use App\Entity\Aide;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Aide>
 *
 * @method Aide|null find($id, $lockMode = null, $lockVersion = null)
 * @method Aide|null findOneBy(array $criteria, array $orderBy = null)
 * @method Aide[]    findAll()
 * @method Aide[]    findBy(array $criteria, array $orderBy = null, $limit = null, $offset = null)
 */
class AideRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Aide::class);
    }

    /**
     * @param int|Projet $projet
     * @return Aide[]
     */
    public function findByProjet($projet): array
    {
        return $this->createQueryBuilder('a')
            ->andWhere('a.projet = :projet')
            ->setParameter('projet', $projet instanceof \App\Entity\Projet ? $projet->getId() : $projet)
            ->orderBy('a.date', 'DESC')
            ->getQuery()
            ->getResult();
    }

    /**
     * @param int|Campagne $campagne
     * @return Aide[]
     */
    public function findByCampagne($campagne): array
    {
        return $this->createQueryBuilder('a')
            ->andWhere('a.campagne = :campagne')
            ->setParameter('campagne', $campagne instanceof \App\Entity\Campagne ? $campagne->getId() : $campagne)
            ->orderBy('a.date', 'DESC')
            ->getQuery()
            ->getResult();
    }
} 