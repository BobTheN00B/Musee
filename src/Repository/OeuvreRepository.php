<?php

namespace App\Repository;

use App\Entity\Oeuvre;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Oeuvre>
 */
class OeuvreRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Oeuvre::class);
   }

//    /**
//     * @return Oeuvre[] Returns an array of Oeuvre objects
//     */
//    public function findByExampleField($value): array
//    {
//        return $this->createQueryBuilder('o')
//            ->andWhere('o.exampleField = :val')
//            ->setParameter('val', $value)
//            ->orderBy('o.id', 'ASC')
//            ->setMaxResults(10)
//            ->getQuery()
//            ->getResult()
//        ;
//    }

//    public function findOneBySomeField($value): ?Oeuvre
//    {
//        return $this->createQueryBuilder('o')
//            ->andWhere('o.exampleField = :val')
//            ->setParameter('val', $value)
//            ->getQuery()
//            ->getOneOrNullResult()
//        ;
//    }

    public function search(?string $query, ?int $typeId, int $limit = 0): array
    {
        $qb = $this->createQueryBuilder('o')
            ->leftJoin('o.TypeOeuvre', 't')->addSelect('t')
            ->leftJoin('o.artistes', 'a')->addSelect('a')
            ->andWhere('o.existe = :exists')->setParameter('exists', true)
            ->orderBy('o.date_publication', 'DESC');

        if ($query) {
            $qb->andWhere('LOWER(o.nom) LIKE :query')
                ->setParameter('query', '%' . strtolower($query) . '%');
        }
        if ($typeId) {
            $qb->andWhere('t.id = :typeId')->setParameter('typeId', $typeId);
        }
        if ($limit > 0) {
            $qb->setMaxResults($limit);
        }
        return $qb->getQuery()->getResult();
    }

    public function findRandom(): ?Oeuvre
    {
        $items = $this->createQueryBuilder('o')
            ->andWhere('o.existe = :exists')->setParameter('exists', true)
            ->getQuery()->getResult();
        return $items ? $items[array_rand($items)] : null;
    }
}
