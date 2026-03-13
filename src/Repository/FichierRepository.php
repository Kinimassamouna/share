<?php

namespace App\Repository;

use App\Entity\Fichier;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Fichier>
 */
class FichierRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Fichier::class);
    }
    
    public function fichiersCountByCategorie(): array
    {
        $q = $this->createQueryBuilder('f')
            ->select('c.libelle AS Categorie, COUNT(DISTINCT f.id) AS count')
            // on utilise DISTINCT car un fichier peut appartenir à plusieurs sous-catégories
            ->leftJoin('f.scategories', 's') 
            // on relie Fichier -> Scategorie parce que dans Fichier.php, on a ManyToMany avec Scategorie
            ->leftJoin('s.categorie', 'c')
            // on relie Scategorie -> Categorie parce que dans Scategorie.php, on a ManyToOne avec Categorie donc on récupère la catégorie de la scatégorie
            ->groupBy('c.id')
            ->orderBy('c.libelle', 'ASC')
            ->getQuery() ;
        return $q->getArrayResult();
    }

    public function findAllOrderByScategorie()
    {
    return $this->createQueryBuilder('f')
        ->leftJoin('f.scategories', 's')
        ->addSelect('s')
        ->orderBy('s.libelle', 'ASC')
        ->addOrderBy('f.dateEnvoi', 'DESC')
        ->getQuery()
        ->getResult();
    }

    //    /**
    //     * @return Fichier[] Returns an array of Fichier objects
    //     */
    //    public function findByExampleField($value): array
    //    {
    //        return $this->createQueryBuilder('f')
    //            ->andWhere('f.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->orderBy('f.id', 'ASC')
    //            ->setMaxResults(10)
    //            ->getQuery()
    //            ->getResult()
    //        ;
    //    }

    //    public function findOneBySomeField($value): ?Fichier
    //    {
    //        return $this->createQueryBuilder('f')
    //            ->andWhere('f.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->getQuery()
    //            ->getOneOrNullResult()
    //        ;
    //    }
}
