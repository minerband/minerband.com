<?php

namespace App\Repository;

use App\Entity\User;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\ORM\NonUniqueResultException;
use Doctrine\Persistence\ManagerRegistry;
use Symfony\Component\Security\Core\Exception\UnsupportedUserException;
use Symfony\Component\Security\Core\User\PasswordAuthenticatedUserInterface;
use Symfony\Component\Security\Core\User\PasswordUpgraderInterface;

/**
 * @extends ServiceEntityRepository<User>
 *
 * @method User|null find($id, $lockMode = null, $lockVersion = null)
 * @method User|null findOneBy(array $criteria, array $orderBy = null)
 * @method User[]    findAll()
 * @method User[]    findBy(array $criteria, array $orderBy = null, $limit = null, $offset = null)
 */
class UserRepository extends ServiceEntityRepository implements PasswordUpgraderInterface
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, User::class);
    }

    public function add(User $entity, bool $flush = false): void
    {
        $this->getEntityManager()->persist($entity);

        if ($flush) {
            $this->getEntityManager()->flush();
        }
    }

    public function remove(User $entity, bool $flush = false): void
    {
        $this->getEntityManager()->remove($entity);

        if ($flush) {
            $this->getEntityManager()->flush();
        }
    }

    /**
     * Used to upgrade (rehash) the user's password automatically over time.
     */
    public function upgradePassword(PasswordAuthenticatedUserInterface $user, string $newHashedPassword): void
    {
        if (!$user instanceof User) {
            throw new UnsupportedUserException(sprintf('Instances of "%s" are not supported.', \get_class($user)));
        }

        $user->setPassword($newHashedPassword);

        $this->add($user, true);
    }

    /**
     * @throws NonUniqueResultException
     */
    public function countByMonth($year, $month)
    {
        $qb = $this->createQueryBuilder('p')
            ->select('COUNT(u.id)')
            ->from('App\Entity\User', 'u')
            ->where("YEAR(u.createdAt) = $year")
            ->andWhere("MONTH(u.createdAt) = $month")
            ->getQuery()
            ->getOneOrNullResult();

        return $qb[1] / 7;


//        $qb = $this->createQueryBuilder('p')
//            ->select('COUNT(u.id), MONTH(u.createdAt) as elouan')
//            ->from('App\Entity\User', 'u')
//            ->where("YEAR(u.createdAt) = '2022'")
//            ->groupBy("elouan");
//
//        $query = $qb->getQuery();
//
//        dd($query->execute());


//        $conn = $this->getEntityManager();
//
////        $sql = "SELECT CONCAT(YEAR(p.created_at), '-', MONTH(p.created_at)) AS month, COUNT(p.id) AS total FROM user AS p GROUP BY YEAR(p.created_at), MONTH(p.created_at)";
//        $sql = "SELECT COUNT(created_at) WHERE YEAR(created_at) = '2022' GROUP BY MONTH(created_at);";
//        $stmt = $conn->createQuery($sql);
//
//        dd($stmt->getResult());
    }
//    /**
//     * @return User[] Returns an array of User objects
//     */
//    public function findByExampleField($value): array
//    {
//        return $this->createQueryBuilder('u')
//            ->andWhere('u.exampleField = :val')
//            ->setParameter('val', $value)
//            ->orderBy('u.id', 'ASC')
//            ->setMaxResults(10)
//            ->getQuery()
//            ->getResult()
//        ;
//    }

//    public function findOneBySomeField($value): ?User
//    {
//        return $this->createQueryBuilder('u')
//            ->andWhere('u.exampleField = :val')
//            ->setParameter('val', $value)
//            ->getQuery()
//            ->getOneOrNullResult()
//        ;
//    }
}
