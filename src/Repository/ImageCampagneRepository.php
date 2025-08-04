<?php

namespace App\Repository;

use App\Entity\ImageCampagne;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<ImageCampagne>
 *
 * @method ImageCampagne|null find($id, $lockMode = null, $lockVersion = null)
 * @method ImageCampagne|null findOneBy(array $criteria, array $orderBy = null)
 * @method ImageCampagne[]    findAll()
 * @method ImageCampagne[]    findBy(array $criteria, array $orderBy = null, $limit = null, $offset = null)
 */
class ImageCampagneRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, ImageCampagne::class);
    }
} 