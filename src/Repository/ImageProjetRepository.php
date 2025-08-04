<?php

namespace App\Repository;

use App\Entity\ImageProjet;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<ImageProjet>
 *
 * @method ImageProjet|null find($id, $lockMode = null, $lockVersion = null)
 * @method ImageProjet|null findOneBy(array $criteria, array $orderBy = null)
 * @method ImageProjet[]    findAll()
 * @method ImageProjet[]    findBy(array $criteria, array $orderBy = null, $limit = null, $offset = null)
 */
class ImageProjetRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, ImageProjet::class);
    }

    public function save(ImageProjet $entity, bool $flush = false): void
    {
        $this->getEntityManager()->persist($entity);

        if ($flush) {
            $this->getEntityManager()->flush();
        }
    }

    public function remove(ImageProjet $entity, bool $flush = false): void
    {
        $this->getEntityManager()->remove($entity);

        if ($flush) {
            $this->getEntityManager()->flush();
        }
    }

    public function findByProjetOrdered($projetId): array
    {
        return $this->createQueryBuilder('i')
            ->andWhere('i.projet = :projetId')
            ->setParameter('projetId', $projetId)
            ->orderBy('i.ordre', 'ASC')
            ->getQuery()
            ->getResult();
    }
} 