<?php

namespace App\Repository;

use App\Entity\Ingredient;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;
use Psr\Log\LoggerInterface;


/**
 * @extends ServiceEntityRepository<Ingredient>
 *
 * @method Ingredient|null find($id, $lockMode = null, $lockVersion = null)
 * @method Ingredient|null findOneBy(array $criteria, array $orderBy = null)
 * @method Ingredient[]    findAll()
 * @method Ingredient[]    findBy(array $criteria, array $orderBy = null, $limit = null, $offset = null)
 */
class IngredientRepository extends ServiceEntityRepository
{

    private LoggerInterface $logger;

    public function __construct(ManagerRegistry $registry , LoggerInterface $logger)
    {
        parent::__construct($registry, Ingredient::class);
        $this->logger = $logger;
    }
    /** 
     * @return Ingredient[]
     * */


    public function findGreaterThan100(): array
    {
        return $this->createQueryBuilder('i')
            ->andWhere('i.prix > :prix')
            ->setParameter('prix', 100)
            ->getQuery()->getResult();
    }

    /**
     * Trouve un ingrédient par son slug.
     */
    public function findBySlug(string $slug): ?Ingredient
    {
        return $this->createQueryBuilder('i')
            ->andWhere('i.slug = :val')
            ->setParameter('val', $slug)
            ->getQuery()
            ->getOneOrNullResult() // On veut un seul résultat, ou null
        ;
    }

    /**
     * Trouve les ingrédients dont le nom est exactement "tomate".
     * @return Ingredient[] Returns an array of Ingredient objects
     */
    public function find_ingredient_tomate(): array
    {
        return $this->createQueryBuilder('i') // 'i' est l'alias pour l'entité Ingredient
            ->andWhere('i.nom = :val')         // Ajoute une condition : la propriété 'nom' doit être égale à :val
            ->setParameter('val', 'tomate')    // Lie la valeur 'tomate' au paramètre :val
            ->orderBy('i.id', 'ASC')           // Optionnel : trie les résultats par ID
            ->getQuery()                       // Construit l'objet Query
            ->getResult()                      // Exécute la requête et retourne un tableau de résultats
        ;
    }

    /**
     * Trouve les ingrédients nommés "tomate" avec un prix >= 5.
     * @return Ingredient[] Returns an array of Ingredient objects
     */
    public function find_ingredient_tomate_5(): array
    {
        return $this->createQueryBuilder('i')
            // Première condition sur le nom
            ->andWhere('i.nom = :nom')
            // On ajoute une DEUXIÈME condition sur le prix
            ->andWhere('i.prix >= :prix')
            // On définit la valeur pour chaque paramètre
            ->setParameter('nom', 'tomate')
            ->setParameter('prix', 5)
            ->getQuery()
            ->getResult()
        ;
    }

    /**
     * Trouve les ingrédients dont le nom commence par "tom".
     * @return Ingredient[] Returns an array of Ingredient objects
     */
    public function find_ingredient_tom(): array
    {
        $this->logger->error('ERREUR DANS find_ingredient_tom');
        return $this->createQueryBuilder('i')
            ->andWhere('i.nom LIKE :prefix')
            ->setParameter('prefix', 'tom%')
            ->getQuery()
            ->getResult()
        ;
    }

    /**
     * Trouve les ingrédients ayant un prix spécifique.
     * @param float $price Le prix à rechercher.
     * @return Ingredient[] Returns an array of Ingredient objects
     */
    public function find_ingredient_by_price(float $price): array
    {
        return $this->createQueryBuilder('i')
            ->andWhere('i.prix = :val')
            // On lie le paramètre de la fonction au placeholder de la requête
            ->setParameter('val', $price)
            ->getQuery()
            ->getResult()
        ;
    }

    /**
     * Trouve les ingrédients par prix ET par nom.
     * @param float $price Le prix à rechercher.
     * @param string $name Le nom à rechercher.
     * @return Ingredient[] Returns an array of Ingredient objects
     */
    public function find_ingredient_by_price_and_name(float $price, string $name): array
    {
        return $this->createQueryBuilder('i')
            // Première condition sur le prix
            ->andWhere('i.prix = :prix')
            // Deuxième condition sur le nom
            ->andWhere('i.nom = :nom')
            // On lie chaque paramètre à sa valeur
            ->setParameter('prix', $price)
            ->setParameter('nom', $name)
            ->getQuery()
            ->getResult()
        ;
    }


    /**
     * Récupère tous les ingrédients en utilisant DQL.
     * @return Ingredient[]
     */
    public function findAll_sql(): array
    {
        // On récupère l'Entity Manager qui nous permet de créer des requêtes
        $entityManager = $this->getEntityManager();

        // On crée la requête en DQL
        $query = $entityManager->createQuery(
            'SELECT i
            FROM App\Entity\Ingredient i
            ORDER BY i.id ASC'
        );

        // On exécute la requête et on retourne le résultat (un tableau d'objets Ingredient)
        return $query->getResult();
    }


    /**
     * Trouve les ingrédients nommés "tomate" en utilisant DQL.
     * @return Ingredient[]
     */
    public function find_ingredient_tomate_sql(): array
    {
        $entityManager = $this->getEntityManager();

        $query = $entityManager->createQuery(
            'SELECT i
            FROM App\Entity\Ingredient i
            WHERE i.nom = :nom' // On ajoute la condition
        );

        $query->setParameter('nom', 'tomate'); // On définit la valeur du paramètre

        return $query->getResult();
    }



    /**
     * Trouve les ingrédients nommés "tomate" avec un prix >= 5 en DQL.
     * @return Ingredient[]
     */
    public function find_ingredient_tomate_5_sql(): array
    {
        $entityManager = $this->getEntityManager();

        $query = $entityManager->createQuery(
            'SELECT i
            FROM App\Entity\Ingredient i
            WHERE i.nom = :nom AND i.prix >= :prix' // On ajoute la 2ème condition
        );

        $query->setParameter('nom', 'tomate');
        $query->setParameter('prix', 5); // On définit le 2ème paramètre

        return $query->getResult();
    }




    /**
     * Trouve les ingrédients dont le nom commence par "tom" en DQL.
     * @return Ingredient[]
     */
    public function find_ingredient_tom_sql(): array
    {
        $entityManager = $this->getEntityManager();

        $query = $entityManager->createQuery(
            'SELECT i
            FROM App\Entity\Ingredient i
            WHERE i.nom LIKE :prefix' // Utilisation de LIKE
        );

        // Le joker '%' est ajouté à la valeur du paramètre
        $query->setParameter('prefix', 'tom%');

        return $query->getResult();
    }


    /**
     * Trouve les ingrédients par prix en DQL.
     * @param float $price
     * @return Ingredient[]
     */
    public function find_ingredient_by_price_sql(float $price): array
    {
        $entityManager = $this->getEntityManager();

        $query = $entityManager->createQuery(
            'SELECT i
            FROM App\Entity\Ingredient i
            WHERE i.prix = :prix'
        );

        $query->setParameter('prix', $price); // On utilise la variable $price

        return $query->getResult();
    }



    /**
     * Trouve les ingrédients par prix ET nom en DQL.
     * @param float $price
     * @param string $name
     * @return Ingredient[]
     */
    public function find_ingredient_by_price_and_name_sql(float $price, string $name): array
    {
        $entityManager = $this->getEntityManager();

        $query = $entityManager->createQuery(
            'SELECT i
            FROM App\Entity\Ingredient i
            WHERE i.prix = :prix AND i.nom = :nom'
        );

        $query->setParameter('prix', $price);
        $query->setParameter('nom', $name);

        return $query->getResult();
    }


    /**
     * Récupère tous les ingrédients en utilisant DQL.
     * @return Ingredient[]
     */
    public function findAll_dql(): array
    {
        $entityManager = $this->getEntityManager();

        $query = $entityManager->createQuery(
            'SELECT i
            FROM App\Entity\Ingredient i
            ORDER BY i.id ASC'
        );

        return $query->getResult();
    }


    /**
     * Trouve les ingrédients nommés "tomate" en utilisant DQL.
     * @return Ingredient[]
     */
    public function find_ingredient_tomate_dql(): array
    {
        $entityManager = $this->getEntityManager();

        $query = $entityManager->createQuery(
            'SELECT i
            FROM App\Entity\Ingredient i
            WHERE i.nom = :nom'
        )->setParameter('nom', 'tomate');

        return $query->getResult();
    }

    /**
     * Trouve les ingrédients nommés "tomate" avec un prix >= 5 en DQL.
     * @return Ingredient[]
     */
    public function find_ingredient_tomate_5_dql(): array
    {
        $entityManager = $this->getEntityManager();

        $query = $entityManager->createQuery(
            'SELECT i
            FROM App\Entity\Ingredient i
            WHERE i.nom = :nom AND i.prix >= :prix'
        );

        // On définit les deux paramètres
        $query->setParameter('nom', 'tomate');
        $query->setParameter('prix', 5);

        return $query->getResult();
    }

    /**
     * Trouve les ingrédients dont le nom commence par "tom" en DQL.
     * @return Ingredient[]
     */
    public function find_ingredient_tom_dql(): array
    {
        $entityManager = $this->getEntityManager();

        $query = $entityManager->createQuery(
            'SELECT i
            FROM App\Entity\Ingredient i
            WHERE i.nom LIKE :prefix'
        )->setParameter('prefix', 'tom%');

        return $query->getResult();
    }

    /**
     * Trouve les ingrédients par prix en DQL.
     * @param float $price
     * @return Ingredient[]
     */
    public function find_ingredient_by_price_dql(float $price): array
    {
        $entityManager = $this->getEntityManager();

        $query = $entityManager->createQuery(
            'SELECT i
            FROM App\Entity\Ingredient i
            WHERE i.prix = :prix'
        )->setParameter('prix', $price);

        return $query->getResult();
    }

    /**
     * Trouve les ingrédients par prix ET nom en DQL.
     * @param float $price
     * @param string $name
     * @return Ingredient[]
     */
    public function find_ingredient_by_price_and_name_dql(float $price, string $name): array
    {
        $entityManager = $this->getEntityManager();

        $query = $entityManager->createQuery(
            'SELECT i
            FROM App\Entity\Ingredient i
            WHERE i.prix = :prix AND i.nom = :nom'
        );

        $query->setParameter('prix', $price);
        $query->setParameter('nom', $name);

        return $query->getResult();
    }



































































    //    /**
    //     * @return Ingredient[] Returns an array of Ingredient objects
    //     */
    //    public function findByExampleField($value): array
    //    {
    //        return $this->createQueryBuilder('i')
    //            ->andWhere('i.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->orderBy('i.id', 'ASC')
    //            ->setMaxResults(10)
    //            ->getQuery()
    //            ->getResult()
    //        ;
    //    }

    //    public function findOneBySomeField($value): ?Ingredient
    //    {
    //        return $this->createQueryBuilder('i')
    //            ->andWhere('i.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->getQuery()
    //            ->getOneOrNullResult()
    //        ;
    //    }
}
