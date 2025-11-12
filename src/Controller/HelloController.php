<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use App\Taxe\CalculatorTaxe;
use App\Service\SendMailService;
use Symfony\Component\Mailer\Mailer;
use App\Form\ContactFormType; // <-- Ajoutez ceci
use Symfony\Component\HttpFoundation\Request; // <-- Ajoutez ceci
use Psr\Log\LoggerInterface; // <-- Ajoutez ceci (optionnel, pour les logs)

class HelloController extends AbstractController
{
    #[Route('/hello', name: 'app_hello')]
    public function index(): Response
    {

              
        return $this->render('hello/index.html.twig', [
            'controller_name' => 'HelloController',
            
        ]);

        
    }

    #[Route('/hello/hello_world', name:'app_hello')]
    public function hello(CalculatorTaxe $calculator , SendMailService $mailer): Response
    {
        $prixHT = 360;
        $tva = $calculator->calculerTVA($prixHT);
        $ttc = $calculator->calculerTTC($prixHT);

        $message = "notre service de calcul de taxe est capable de calculer la TVA et le TTC. " .
                   "Pour un prix de $prixHT EUR HT, le service a calculé que la TVA était de $tva et le TTC de $ttc.";
        
        
        
        $prenom = 'Raphaël';
        $nom = 'Admin';
        $mailer->send(
            'no-reply@monsite.net',
            'destinataire@monsite.net', 
            'Titre de mon message',
            'test', 
            ['prenom' => $prenom, 'nom' => $nom]
        );

        return new Response("Calculs OK. Un e-mail de test a été envoyé.");
        return new Response($message);  

        return $this->render('hello/hello_world.html.twig', [
            'controller_name'=> 'HelloController',
            'message' => $message,
            ]);
    }

    #[Route('/contact', name: 'app_contact')]
    public function contact(Request $request, SendMailService $mailer, LoggerInterface $logger): Response
    {
        // Crée le formulaire
        $form = $this->createForm(ContactFormType::class);
        // Gère la requête
        $form->handleRequest($request);

        // Vérifie si le formulaire est soumis et valide
        if ($form->isSubmitted() && $form->isValid()) {
            // Récupère les données du formulaire
            $data = $form->getData();
            $nom = $data['nom'];
            $userEmail = $data['email'];
            $sujet = $data['sujet'];
            $message = $data['message'];

            // Prépare le contexte pour l'e-mail
            $context = [
                'nom_expediteur' => $nom,
                'email_expediteur' => $userEmail,
                'sujet_message' => $sujet,
                'contenu_message' => $message,
            ];

            // Envoie l'e-mail via notre service
            $adminEmail = 'admin@votresite.com'; // Remplacez par le vrai e-mail admin
            $mailer->send(
                'no-reply@votresite.com', // Adresse expéditeur (peut être ce que vous voulez)
                $adminEmail,
                'Nouveau message de contact : ' . $sujet,
                'contact_admin', // Le nouveau template d'e-mail que nous allons créer
                $context
            );

            // Ajoute un message flash et redirige
            $this->addFlash('success', 'Votre message a bien été envoyé !');
            $logger->info("Message de contact envoyé de $userEmail à $adminEmail"); // Log optionnel

            return $this->redirectToRoute('app_contact'); // Redirige vers la page de contact
        }

        // Affiche la vue du formulaire
        return $this->render('hello/contact.html.twig', [
            'contact_form' => $form->createView(),
        ]);
    }
}
