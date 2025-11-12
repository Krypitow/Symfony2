<?php

namespace App\Controller;

use App\Entity\Ingredient;
use App\Repository\IngredientRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Form\Extension\Core\Type\DateType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\Extension\Core\Type\NumberType;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Criteria;
use Doctrine\ORM\EntityManagerInterface;
use App\Form\IngredientFormType_v3;
use App\Form\IngredientFormType;
use Symfony\Component\HttpFoundation\JsonResponse;
use Psr\Log\LoggerInterface;




class IngredientController extends AbstractController
{
    private LoggerInterface $logger;
    #[Route('/ingredient', name: 'app_ingredient')]
    public function index(IngredientRepository $IngredientRepository, LoggerInterface $logger): Response
    {
        $logger->info('AFFICHAGE DE TOUS LES INGREDIENTS');
        $ingredients = $IngredientRepository->findAll();
        return $this->render('ingredient/index.html.twig', [
            'ingredients' => $ingredients,
        ]);
        $this->addFlash('success', 'Votre ingrédient a bien été créé avec succès !');
    }
    #[Route('/ingredient/greater_than_100', name: 'app_ingerdient')]
    public function index_only_greater_than_100(IngredientRepository $IngredientRepository): Response
    {
        $ingredients = $IngredientRepository->findAll();
        foreach ($ingredients as $ingredient) {
            if ($ingredient->getPrix() > 100) {
                $ingredient_100[] = $ingredient;
            }
        }
        return $this->render('ingredient/index.html.twig', [
            'ingredients' => $ingredient_100,
        ]);
    }


    #[Route('/ingredient/greater_than_100_v2', name: 'app_ingerdient_v2')]
    public function index_only_greater_than_100_v2(IngredientRepository $IngredientRepository): Response
    {
        $ingredients = $IngredientRepository->findAll();
        $collection_ingredients = new ArrayCollection($ingredients);
        return $this->render('ingredient/index.html.twig', [
            'ingredients' => $collection_ingredients->filter(function ($ingredient) {
                return $ingredient->getPrix() > 100;
            })
        ]);
    }


    #[Route('/ingredient/greater_than_100_v3', name: 'app_ingredient_v3')]
    public function index_only_less_than_100_v3(IngredientRepository $IngredientRepository): Response
    {
        $ingredients = $IngredientRepository->findAll();
        $collection_ingredients = new ArrayCollection($ingredients);


        $criteria = Criteria::create()->where(Criteria::expr()->gt("prix", 100));


        $filtered = $collection_ingredients->matching($criteria);

        return $this->render('ingredient/index.html.twig', [
            'ingredients' => $filtered,
        ]);
    }
    #[Route('/ingredient/greater_than_100_v4', name: 'app_ingredient_v4')]
    public function index_only_less_than_100_v4(IngredientRepository $IngredientRepository): Response
    {
        $ingredient = $IngredientRepository->findGreaterThan100();
        return $this->render('ingredient/index.html.twig', [
            'ingredients' => $ingredient,
        ]);
    }


    #[Route('/ingredient/create_and_store', name: 'ingredient.create_and_store', methods: ['GET', 'POST'])]

    public function new(Request $request, EntityManagerInterface $entityManager): Response
    {
        $ingredients = new ingredient();

        $create_form = $this->createFormBuilder($ingredients)
            ->add('Nom', TextType::class)
            ->add('Prix', NumberType::class)
            ->add('save', SubmitType::class, ['label' => 'Create ingredient'])
            ->getForm();



        $create_form->handleRequest($request);

        if ($create_form->isSubmitted() && $create_form->isValid()) {
            // $entityManager = $this->getDoctrine()->getManager();
            $entityManager->persist($ingredients);
            $entityManager->flush();
            return $this->redirectToRoute('app_ingredient');
        }
        return $this->render('ingredient/create.html.twig', [
            'create_form' => $create_form->createView(),
        ]);
    }


    #[Route('/ingredient/create', name: 'ingredient.create', methods: ['GET'])]
    public function create(): Response
    {
        // On prépare juste le formulaire, sans encore sauvegarder
        $crea_form = $this->createFormBuilder()
            ->add('Nom', TextType::class)
            ->add('Prix', NumberType::class)
            ->setAction($this->generateUrl('ingredient.store'))
            ->setMethod('POST')
            ->add('save', SubmitType::class, ['label' => 'Créer un ingrédient'])
            ->getForm();

        return $this->render('ingredient/create.html.twig', [
            'create_form' => $crea_form->createView(),
        ]);
    }

    #[Route('/ingredient/store', name: 'ingredient.store', methods: ['POST'])]
    public function store(Request $request, EntityManagerInterface $entityManager): Response
    {
        // Récupérer toutes les données envoyées par POST
        $data = $request->request->all();

        // Debug utile si jamais ça ne passe pas
        // dd($data);

        $ingredient = new Ingredient();
        $ingredient->setNom($data['form']['Nom'] ?? 'Inconnu');
        $ingredient->setPrix((float) ($data['form']['Prix'] ?? 0));

        $entityManager->persist($ingredient);
        $entityManager->flush();

        return $this->redirectToRoute('app_ingredient');
    }


    #[Route('/ingredient/create_and_store_v2', name: 'ingredient.create_and_store_v2', methods: ['GET', 'POST'])]
    public function create_v2(Request $request, EntityManagerInterface $entityManager): Response
    {
        $ingredient = new Ingredient();

        // On lie directement l’objet $ingredient au formulaire
        $create_form = $this->createForm(IngredientFormType::class, $ingredient);

        $create_form->handleRequest($request);

        if ($create_form->isSubmitted() && $create_form->isValid()) {
            $entityManager->persist($ingredient);
            $entityManager->flush();

            $this->addFlash('success', 'Votre ingrédient a bien été créé avec succès !');

            return $this->redirectToRoute('app_ingredient');
        }

        return $this->render('ingredient/create_v2.html.twig', [
            'crea_form' => $create_form->createView(),
        ]);
    }

    #[Route('/ingredient/create_and_store_v3', name: 'ingredient.create_and_store_v3', methods: ['GET', 'POST'])]
    public function create_v3(Request $request, EntityManagerInterface $entityManager, LoggerInterface $logger): Response
    {
        $ingredient = new Ingredient();
        $create_form = $this->createForm(IngredientFormType::class, $ingredient); //
        $create_form->handleRequest($request); //

        if ($create_form->isSubmitted() && $create_form->isValid()) { 
            $logger->info('CREATION D’UN NOUVEL INGREDIENT');
            $entityManager->persist($ingredient); 
            $entityManager->flush(); //
            $this->addFlash('success', 'Votre ingrédient a bien été créé avec succès !'); //

            // Si c'est une requête AJAX (fetch), renvoyer une simple confirmation
            if ($request->headers->get('X-Requested-With') === 'XMLHttpRequest') {
                return new JsonResponse(['message' => 'Success'], Response::HTTP_OK);
            }
            
            return $this->redirectToRoute('app_ingredient'); //
        }

        // SI LE FORMULAIRE EST SOUMIS MAIS INVALIDE
        if ($create_form->isSubmitted() && !$create_form->isValid()) {
            // Si c'est une requête AJAX (fetch), renvoyer une erreur 422
            if ($request->headers->get('X-Requested-With') === 'XMLHttpRequest') {
                return new JsonResponse(['message' => 'Validation failed'], Response::HTTP_UNPROCESSABLE_ENTITY);
            }
        }

        return $this->render('ingredient/create_v3.html.twig', [ //
            'crea_form' => $create_form->createView(), //
        ]);
    }

    // src/Controller/IngredientController.php

    #[Route('/ingredient/edit/{id}', name: 'ingredient.edit', methods: ['GET', 'POST'])]
    public function edit(int $id, Request $request, EntityManagerInterface $em, IngredientRepository $ingredientRepository): Response
    {
        $ingredients = $ingredientRepository->find($id); //

        if (!$ingredients) { //
            throw $this->createNotFoundException("L’ingrédient avec l'id $id n’existe pas."); //
        }

        $form = $this->createForm(IngredientFormType_v3::class, $ingredients, ['method' => 'POST']); //
        $form->handleRequest($request); //

        if ($form->isSubmitted() && $form->isValid()) { //
            $em->flush(); //
            $this->addFlash('success', 'Ingrédient modifié avec succès !'); //

            // Si c'est une requête AJAX (fetch), renvoyer une simple confirmation
            if ($request->headers->get('X-Requested-With') === 'XMLHttpRequest') {
                return new JsonResponse(['message' => 'Success'], Response::HTTP_OK);
            }
            
            return $this->redirectToRoute('app_ingredient'); //
        }

        // SI LE FORMULAIRE EST SOUMIS MAIS INVALIDE
        if ($form->isSubmitted() && !$form->isValid()) {
            // Si c'est une requête AJAX (fetch), renvoyer une erreur 422
            if ($request->headers->get('X-Requested-With') === 'XMLHttpRequest') {
                return new JsonResponse(['message' => 'Validation failed'], Response::HTTP_UNPROCESSABLE_ENTITY);
            }
        }

        return $this->render('ingredient/edit.html.twig', [ //
            'form' => $form->createView(), //
            'ingredient' => $ingredients, //
            'id' => $id //
        ]);
    }

    #[Route('/ingredient/delete/{id}', name: 'ingredient.delete', methods: ['GET'])]
    public function delete(int $id, IngredientRepository $ingredientRepository, EntityManagerInterface $manager): Response
    {
        $this->denyAccessUnlessGranted('ROLE_ADMIN');
        $ingredient = $ingredientRepository->find($id);

        if (!$ingredient) {
            throw $this->createNotFoundException("L’ingrédient avec l'id $id n’existe pas.");
        }


        $manager->remove($ingredient);
        $manager->flush();


        $this->addFlash('success', 'Votre ingrédient a été supprimé avec succès !');


        return $this->redirectToRoute('app_ingredient');
    }

    #[Route('/ingredient/tomate', name: 'ingredient.tomate')]
    public function index_ingredient_tomate(IngredientRepository $repository): Response
    {
        // On appelle la nouvelle méthode du repository
        $ingredients = $repository->find_ingredient_tomate();

        // On réutilise la même vue que pour l'index principal
        return $this->render('ingredient/index.html.twig', [
            'ingredients' => $ingredients,
        ]);
    }

    #[Route('/ingredient/tomate_5', name: 'ingredient.tomate_5')]
    public function index_ingredient_tomate_5(IngredientRepository $repository): Response
    {
        // On appelle la méthode que l'on vient de créer
        $ingredients = $repository->find_ingredient_tomate_5();

        return $this->render('ingredient/index.html.twig', [
            'ingredients' => $ingredients,
        ]);
    }

    #[Route('/ingredient/tom', name: 'ingredient.tom')]
    public function index_ingredient_tom(IngredientRepository $repository): Response
    {
        // On appelle notre nouvelle méthode de recherche
        $ingredients = $repository->find_ingredient_tom();

        return $this->render('ingredient/index.html.twig', [
            'ingredients' => $ingredients,
        ]);
    }

    #[Route('/ingredient/by_price/{prix}', name: 'ingredient.by_price')]
    public function index_ingredient_by_price(float $prix, IngredientRepository $repository): Response
    {
        // On passe la variable $prix (qui vient de l'URL)
        // à notre méthode du repository
        $ingredients = $repository->find_ingredient_by_price($prix);

        return $this->render('ingredient/index.html.twig', [
            'ingredients' => $ingredients,
        ]);
    }

    #[Route('/ingredient/by_price/{prix}/by_name/{nom}', name: 'ingredient.by_price_and_name')]
    public function index_ingredient_by_price_and_name(
        float $prix,
        string $nom,
        IngredientRepository $repository
    ): Response {
        // On passe les deux variables venant de l'URL à notre méthode du repository
        $ingredients = $repository->find_ingredient_by_price_and_name($prix, $nom);

        return $this->render('ingredient/index.html.twig', [
            'ingredients' => $ingredients,
        ]);
    }

    #[Route('/ingredient/sql', name: 'ingredient.sql')]
    public function index_sql(IngredientRepository $repository): Response
    {
        // On appelle la nouvelle méthode du repository
        $ingredients = $repository->findAll_sql();

        // On réutilise la même vue que d'habitude
        return $this->render('ingredient/index.html.twig', [
            'ingredients' => $ingredients,
        ]);
    }



    #[Route('/ingredient/tomate_sql', name: 'ingredient.tomate_sql')]
    public function index_ingredient_tomate_sql(IngredientRepository $repository): Response
    {
        $ingredients = $repository->find_ingredient_tomate_sql();

        return $this->render('ingredient/index.html.twig', [
            'ingredients' => $ingredients,
        ]);
    }



    #[Route('/ingredient/tomate_5_sql', name: 'ingredient.tomate_5_sql')]
    public function index_ingredient_tomate_5_sql(IngredientRepository $repository): Response
    {
        $ingredients = $repository->find_ingredient_tomate_5_sql();

        return $this->render('ingredient/index.html.twig', [
            'ingredients' => $ingredients,
        ]);
    }


    #[Route('/ingredient/tom_sql', name: 'ingredient.tom_sql')]
    public function index_ingredient_tom_sql(IngredientRepository $repository): Response
    {
        $ingredients = $repository->find_ingredient_tom_sql();

        return $this->render('ingredient/index.html.twig', [
            'ingredients' => $ingredients,
        ]);
    }


    #[Route('/ingredient/by_price_sql/{prix}', name: 'ingredient.by_price_sql')]
    public function index_ingredient_by_price_sql(float $prix, IngredientRepository $repository): Response
    {
        $ingredients = $repository->find_ingredient_by_price_sql($prix);

        return $this->render('ingredient/index.html.twig', [
            'ingredients' => $ingredients,
        ]);
    }


    #[Route('/ingredient/by_price_sql/{prix}/by_name/{nom}', name: 'ingredient.by_price_and_name_sql')]
    public function index_ingredient_by_price_and_name_sql(
        float $prix,
        string $nom,
        IngredientRepository $repository
    ): Response {
        $ingredients = $repository->find_ingredient_by_price_and_name_sql($prix, $nom);

        return $this->render('ingredient/index.html.twig', [
            'ingredients' => $ingredients,
        ]);
    }

    #[Route('/ingredient/dql', name: 'ingredient.dql')]
    public function index_dql(IngredientRepository $repository): Response
    {
        $ingredients = $repository->findAll_dql();

        return $this->render('ingredient/index.html.twig', [
            'ingredients' => $ingredients,
        ]);
    }

    #[Route('/ingredient/tomate_dql', name: 'ingredient.tomate_dql')]
    public function index_ingredient_tomate_dql(IngredientRepository $repository): Response
    {
        $ingredients = $repository->find_ingredient_tomate_dql();

        return $this->render('ingredient/index.html.twig', [
            'ingredients' => $ingredients,
        ]);
    }

    #[Route('/ingredient/tomate_5_dql', name: 'ingredient.tomate_5_dql')]
    public function index_ingredient_tomate_5_dql(IngredientRepository $repository): Response
    {
        $ingredients = $repository->find_ingredient_tomate_5_dql();

        return $this->render('ingredient/index.html.twig', [
            'ingredients' => $ingredients,
        ]);
    }

    #[Route('/ingredient/tom_dql', name: 'ingredient.tom_dql')]
    public function index_ingredient_tom_dql(IngredientRepository $repository): Response
    {
        $ingredients = $repository->find_ingredient_tom_dql();

        return $this->render('ingredient/index.html.twig', [
            'ingredients' => $ingredients,
        ]);
    }

    #[Route('/ingredient/by_price_dql/{prix}', name: 'ingredient.by_price_dql')]
    public function index_ingredient_by_price_dql(float $prix, IngredientRepository $repository): Response
    {
        $ingredients = $repository->find_ingredient_by_price_dql($prix);

        return $this->render('ingredient/index.html.twig', [
            'ingredients' => $ingredients,
        ]);
    }

    #[Route('/ingredient/by_price_dql/{prix}/by_name/{nom}', name: 'ingredient.by_price_and_name_dql')]
    public function index_ingredient_by_price_and_name_dql(
        float $prix,
        string $nom,
        IngredientRepository $repository
    ): Response {
        $ingredients = $repository->find_ingredient_by_price_and_name_dql($prix, $nom);

        return $this->render('ingredient/index.html.twig', [
            'ingredients' => $ingredients,
        ]);
    }

    #[Route('/ingredient/by_slug/{slug}', name: 'ingredient.show_by_slug')]
    public function show_by_slug(string $slug, IngredientRepository $repository): Response
    {
        $ingredient = $repository->findBySlug($slug);

       
        if (!$ingredient) {
            throw $this->createNotFoundException('L\'ingrédient avec ce slug n\'existe pas.');
        }

        return $this->render('ingredient/show.html.twig', [
            'ingredient' => $ingredient,
        ]);
    }

    #[Route('/ingredient/{id}', name: 'ingredient.show', requirements: ['id' => '\d+'])]
    public function show(int $id, IngredientRepository $repository): Response
    {
        $ingredient = $repository->find($id);

        if (!$ingredient) {
            throw $this->createNotFoundException('L\'ingrédient avec cet ID n\'existe pas.');
        }

        // On réutilise la MÊME vue que pour le slug
        return $this->render('ingredient/show.html.twig', [
            'ingredient' => $ingredient,
        ]);
    }






















}
