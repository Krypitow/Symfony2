<?php

namespace App\Repository;

use App\Entity\Recette;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Recette>
 *
 * @method Recette|null find($id, $lockMode = null, $lockVersion = null)
 * @method Recette|null findOneBy(array $criteria, array $orderBy = null)
 * @method Recette[]    findAll()
 * @method Recette[]    findBy(array $criteria, array $orderBy = null, $limit = null, $offset = null)
 */
class RecetteRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Recette::class);
    }


    /**
     * Trouve les X premières recettes avec leurs ingrédients pré-chargés.
     * @param int $limit
     * @return Recette[]
     */
    public function findRecettesWithIngredients(int $limit): array
    {
        // 1. On crée une première requête pour récupérer les IDs des 10 dernières recettes.
        $recetteIdsQuery = $this->createQueryBuilder('r_id')
            ->select('r_id.id')
            ->orderBy('r_id.id', 'DESC')
            ->setMaxResults($limit)
            ->getQuery();
        
        // On exécute et on transforme le résultat en un tableau simple d'IDs.
        $recetteIds = array_column($recetteIdsQuery->getScalarResult(), 'id');

        // Si aucun ID n'est trouvé, on retourne un tableau vide pour éviter une erreur.
        if (empty($recetteIds)) {
            return [];
        }

        // 2. On crée la vraie requête qui récupère les recettes ET leurs ingrédients,
        // mais SEULEMENT pour les IDs qu'on a sélectionnés.
        return $this->createQueryBuilder('r')
            ->select('r', 'i')
            ->join('r.ingredients', 'i')
            ->where('r.id IN (:ids)') // La condition clé est ici !
            ->setParameter('ids', $recetteIds)
            ->orderBy('r.id', 'DESC')
            ->getQuery()
            ->getResult()
        ;
    }

    /**
     * Trouve les recettes qui ont un nombre exact d'ingrédients.
     * @param int $count
     * @return Recette[]
     */
    public function findWithIngredientCount(int $count): array
    {
        return $this->createQueryBuilder('r')
            ->join('r.ingredients', 'i')   // Jointure nécessaire pour compter
            ->groupBy('r.id')              // On groupe par recette...
            ->having('COUNT(i.id) = :count') // ...pour filtrer sur le compte
            ->setParameter('count', $count)
            ->getQuery()
            ->getResult()
        ;
    }


















//    /**
//     * @return Recette[] Returns an array of Recette objects
//     */
//    public function findByExampleField($value): array
//    {
//        return $this->createQueryBuilder('r')
//            ->andWhere('r.exampleField = :val')
//            ->setParameter('val', $value)
//            ->orderBy('r.id', 'ASC')
//            ->setMaxResults(10)
//            ->getQuery()
//            ->getResult()
//        ;
//    }

//    public function findOneBySomeField($value): ?Recette
//    {
//        return $this->createQueryBuilder('r')
//            ->andWhere('r.exampleField = :val')
//            ->setParameter('val', $value)
//            ->getQuery()
//            ->getOneOrNullResult()
//        ;
//    }
}
