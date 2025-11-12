<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use App\Repository\RecetteRepository;
use App\Entity\Recette;
use App\Form\RecetteFormType;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpFoundation\Request;

class RecetteController extends AbstractController
{
    #[Route('/recette', name: 'app_recette')]
    public function index(RecetteRepository $repository): Response
    {
        // 1. On utilise le repository pour récupérer toutes les recettes
        $recettes = $repository->findAll();

        // 2. On envoie la variable 'recettes' au template
        return $this->render('recette/index.html.twig', [
            'recettes' => $recettes,
        ]);
    }

    #[Route('/recette/ingredient', name: 'recette.ingredient_dql')]
    public function indexWithIngredients(RecetteRepository $repository): Response
    {
        $recettes = $repository->findRecettesWithIngredients(10);

        return $this->render('recette/index.html.twig', [
            'recettes' => $recettes,
            'page_title' => '10 dernières recettes et leurs ingrédients (DQL)'
        ]);
    }

    #[Route('/recette/avec_5_ingredients', name: 'recette.avec_5_ingredients_dql')]
    public function indexWithFiveIngredients(RecetteRepository $repository): Response
    {
        $recettes = $repository->findWithIngredientCount(5);

        return $this->render('recette/index.html.twig', [
            'recettes' => $recettes,
            'page_title' => 'Recettes avec exactement 5 ingrédients (DQL)'
        ]);
    }

    #[Route('/recette/create', name: 'recette.create', methods: ['GET', 'POST'])]
    public function create(Request $request, EntityManagerInterface $manager): Response
    {
        $recette = new Recette();
        $form = $this->createForm(RecetteFormType::class, $recette);

        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {

            // L'entité $recette est déjà mise à jour par le formulaire !
            // y compris les createdAt/updatedAt grâce au constructeur

            $manager->persist($recette);
            $manager->flush();

            $this->addFlash(
                'success',
                'La recette "' . $recette->getNom() . '" a été créée avec succès !'
            );

            return $this->redirectToRoute('app_recette');
        }

        return $this->render('recette/create.html.twig', [
            'form' => $form->createView()
        ]);
    }
}
