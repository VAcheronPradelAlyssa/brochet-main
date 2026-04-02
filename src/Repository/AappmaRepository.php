<?php

namespace App\Repository;

use App\Entity\Aappma;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Aappma>
 *
 * @method Aappma|null find($id, $lockMode = null, $lockVersion = null)
 * @method Aappma|null findOneBy(array $criteria, array $orderBy = null)
 * @method Aappma[]    findAll()
 * @method Aappma[]    findBy(array $criteria, array $orderBy = null, $limit = null, $offset = null)
 */
class AappmaRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Aappma::class);
    }

    //    /**
    //     * @return Aappma[] Returns an array of Aappma objects
    //     */
    //    public function findByExampleField($value): array
    //    {
    //        return $this->createQueryBuilder('a')
    //            ->andWhere('a.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->orderBy('a.id', 'ASC')
    //            ->setMaxResults(10)
    //            ->getQuery()
    //            ->getResult()
    //        ;
    //    }

    //    public function findOneBySomeField($value): ?Aappma
    //    {
    //        return $this->createQueryBuilder('a')
    //            ->andWhere('a.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->getQuery()
    //            ->getOneOrNullResult()
    //        ;
    //    }
}
