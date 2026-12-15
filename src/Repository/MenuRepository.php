<?php

namespace App\Repository;

use App\Entity\Menu\Menu;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Menu>
 */
class MenuRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Menu::class);
    }


    public function findByFilters(?int $minPrice,?int $maxPrice,?string $theme, ?string $regime, ?int $guest): array
    {
        $qb = $this->createQueryBuilder('m');

        if ($minPrice !== null) {
            $qb->andWhere('m.prixParPersonne >= :minPrice')
                ->setParameter('minPrice', $minPrice);
        }

        if ($maxPrice !== null) {
            $qb->andWhere('m.prixParPersonne <= :maxPrice')
                ->setParameter('maxPrice', $maxPrice);
        }

        if ($theme !== null) {
            $qb->innerJoin('m.themes', 't')
                ->andWhere('t.nom = :theme')
                ->setParameter('theme', $theme)
                ->distinct();
        }

        if ($regime !== null) {
            $qb->innerJoin('m.regimes', 'r')
                ->andWhere('r.libelle = :regime')
                ->setParameter('regime', $regime)
                ->distinct();
        }
        if ($guest !== null) {
            $qb->andWhere('m.nombrePersonneMinimum >= :guest')
                ->setParameter('guest', $guest);
        }


        return $qb
            ->getQuery()
            ->getResult();
    }
//    /**
//     * @return Menu[] Returns an array of Menu objects
//     */
//    public function findByExampleField($value): array
//    {
//        return $this->createQueryBuilder('m')
//            ->andWhere('m.exampleField = :val')
//            ->setParameter('val', $value)
//            ->orderBy('m.id', 'ASC')
//            ->setMaxResults(10)
//            ->getQuery()
//            ->getResult()
//        ;
//    }

//    public function findOneBySomeField($value): ?Menu
//    {
//        return $this->createQueryBuilder('m')
//            ->andWhere('m.exampleField = :val')
//            ->setParameter('val', $value)
//            ->getQuery()
//            ->getOneOrNullResult()
//        ;
//    }
}
