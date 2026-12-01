<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class HomeController extends AbstractController
{
    #[Route('/', name: 'app_home')]
    public function index(): Response
    {
        return $this->render('home/index.html.twig', [
            'club'   => 'CinéClub',
            'slogan' => 'Le cinéma, ça se partage.',
        ]);
    }

    #[Route('/bonjour/{prenom}', name: 'app_bonjour', defaults: ['prenom' => null])]
    public function bonjour(?string $prenom): Response
    {
        return $this->render('home/bonjour.html.twig', [
            'prenom' => $prenom,
        ]);
    }
}
