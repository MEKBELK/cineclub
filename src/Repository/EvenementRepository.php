<?php

namespace App\Repository;

use App\Entity\Evenement;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Evenement>
 */
class EvenementRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Evenement::class);
    }

    /** @return Evenement[] */
    public function findAVenir(): array
    {
        return $this->createQueryBuilder('e')
            ->andWhere('e.dateEvenement >= :maintenant')
            ->setParameter('maintenant', new \DateTimeImmutable())
            ->orderBy('e.dateEvenement', 'ASC')
            ->getQuery()
            ->getResult();
    }
}