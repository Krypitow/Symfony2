<?php

namespace App\DataFixtures;

use App\Entity\Ingredient;
use App\Entity\User;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use App\Entity\Recette;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Faker\Factory;

class AppFixtures extends Fixture
{


    private UserPasswordHasherInterface $hasher;


    public function __construct(UserPasswordHasherInterface $hasher)
    {
        $this->hasher = $hasher;
    }


    public function load(ObjectManager $manager): void
    {
        
        $faker = Factory::create('fr_FR');

        // --- ÉTAPE 3 : Création de l'Administrateur ---
        $admin = new User();
        $admin->setNom($faker->lastName())
            ->setPrenom($faker->firstName())
            ->setVille($faker->city())
            ->setCp($faker->postcode())
            ->setEmail('admin@a.com')
            ->setRoles(['ROLE_ADMIN']) 
            ->setPassword(
                $this->hasher->hashPassword($admin, '1234') 
            );
        $manager->persist($admin);


        // --- ÉTAPE 4 : Création des 20 Utilisateurs ---
        for ($i = 0; $i < 20; $i++) {
            $user = new User();
            $user->setNom($faker->lastName())
                ->setPrenom($faker->firstName())
                ->setVille($faker->city())
                ->setCp($faker->postcode())
                ->setEmail($faker->email()) 
                ->setRoles(['ROLE_USER'])   
                ->setPassword(
                    $this->hasher->hashPassword($user, '1234') 
                );
            $manager->persist($user);
        }


        // --- Création des Ingrédients (code existant) ---
        $ingredients = [];
        for ($i = 0; $i < 100; $i++) {
          
            $ingredient = new Ingredient();
            $ingredient->setNom('ingr_' . $faker->unique()->word());
            $ingredient->setPrix($faker->randomFloat(2, 1, 200));
            $ingredient->setSlug('test slug');

            $ingredients[] = $ingredient;
            $manager->persist($ingredient);
        }

        // --- Création des Recettes (code existant) ---
        for ($i = 0; $i < 50; $i++) {
            
            $recette = new Recette();
            $recette->setNom($faker->sentence(3));
            $recette->setTemps($faker->numberBetween(10, 1440));
            $recette->setDescription($faker->realText(300));
            $recette->setPrix($faker->randomFloat(2, 5, 500));
            $recette->setDifficulte($faker->numberBetween(1, 5));

            $nbIngredients = mt_rand(2, 10);
            for ($j = 0; $j < $nbIngredients; $j++) {
                $recette->addIngredient($ingredients[mt_rand(0, count($ingredients) - 1)]);
            }

            $manager->persist($recette);
        }

        
        $manager->flush();
    }
}
