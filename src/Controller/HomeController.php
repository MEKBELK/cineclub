<?php

namespace App\Controller;

use App\Repository\EvenementRepository;   // ← nouveau use
use App\Repository\FilmRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class HomeController extends AbstractController
{
    #[Route('/', name: 'app_home')]
    public function index(
        FilmRepository $filmRepository,
        EvenementRepository $evenementRepository,   // ← nouvel argument
    ): Response {
        return $this->render('home/index.html.twig', [
            'club'      => 'CinéClub',
            'slogan'    => 'Le cinéma, ça se partage.',
            'nbFilms'   => $filmRepository->count([]),
            'top'       => $filmRepository->findBy([], ['note' => 'DESC', 'titre' => 'ASC'], 3),
            'derniers'  => $filmRepository->findBy([], ['id' => 'DESC'], 3),
            'prochaine' => $evenementRepository->findOneBy([], ['dateEvenement' => 'ASC']),   // ← nouvelle variable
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
