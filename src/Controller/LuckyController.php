<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Annotation\Route;

class LuckyController extends AbstractController
{
    #[Route('/lucky', name: 'app_lucky')]
    public function index(): Response
    {
        return $this->render('lucky/index.html.twig', [
            'controller_name' => 'LuckyController',
        ]);
    }

    #[Route('/lucky/number', name: 'app_lucky_number')]
    public function show_number(): Response 
    {
        $number = random_int(0, 100);

        return new Response('Le nombre est : ' . $number);
    }

   #[Route('/lucky/number_for_username', name: 'app_lucky_number')]
    public function show_number_v2(): Response 
    {
        $number = random_int(0, 100);

        $request = Request::createFromGlobals();
        
        $username = $request->query->get('username');
        
        return new Response('Le nombre est : ' . $number . " pour " . $username);
    }

    #[Route('/lucky/number_for_view', name: 'app_lucky_number_for_view')]
    public function show_number_v3(): Response 
    {
        $number = [];
        for ($i = 1; $i <= 10; $i++) {

        array_push($number, random_int(0, 100));

        }
        return $this->render('lucky/number.html.twig', [
            'controller_name'=> 'LuckyController',
            'number' => $number,
            ]);
    }


}
