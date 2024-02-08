<?php

namespace App\Repository;

use App\Entity\Log;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Log>
 *
 * @method Log|null find($id, $lockMode = null, $lockVersion = null)
 * @method Log|null findOneBy(array $criteria, array $orderBy = null)
 * @method Log[]    findAll()
 * @method Log[]    findBy(array $criteria, array $orderBy = null, $limit = null, $offset = null)
 */
class LogRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Log::class);
    }

//    /**
//     * @return Logs[] Returns an array of Logs objects
//     */
//    public function findByExampleField($value): array
//    {
//        return $this->createQueryBuilder('l')
//            ->andWhere('l.exampleField = :val')
//            ->setParameter('val', $value)
//            ->orderBy('l.id', 'ASC')
//            ->setMaxResults(10)
//            ->getQuery()
//            ->getResult()
//        ;
//    }

//    public function findOneBySomeField($value): ?Logs
//    {
//        return $this->createQueryBuilder('l')
//            ->andWhere('l.exampleField = :val')
//            ->setParameter('val', $value)
//            ->getQuery()
//            ->getOneOrNullResult()
//        ;
//    }
    public function findBest($route, $include = [], $exclude = []): array
    {
        $qb = $this->createQueryBuilder('m')
            ->select('MAX(m.id) as id')
            ->where('m.url LIKE :val')
            ->groupBy('m.url')
            ->setParameter('val', '%' . $route . '%');

        foreach ($include as $key => $value) {
            $qb->andWhere('m.url LIKE :include' . $key)
                ->setParameter('include' . $key, '%' . $value . '%');
        }

        foreach ($exclude as $key => $value) {
            $qb->andWhere('m.url NOT LIKE :exclude' . $key)
                ->setParameter('exclude' . $key, '%' . $value . '%');
        }

        $subQuery = $qb->getQuery()
            ->getResult();

        // Transformez le résultat en un tableau d'IDs
        $ids = array_map(function ($entry) {
            return $entry['id'];
        }, $subQuery);

        if (empty($ids)) {
            return []; // Retourne un tableau vide si aucun ID n'a été trouvé
        }

        // Utilisez les IDs obtenus pour sélectionner les entités correspondantes
        return $this->createQueryBuilder('m')
            ->andWhere('m.id IN (:ids)')
            ->setParameter('ids', $ids)
            ->orderBy('m.date', 'DESC')
            ->getQuery()
            ->getResult();
    }
}
