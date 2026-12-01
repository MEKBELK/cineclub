<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class FilmController extends AbstractController
{
    private const FILMS = [
        ['id' => 1, 'titre' => 'Le Voyage de Chihiro', 'annee' => 2001,
         'realisateur' => 'Hayao Miyazaki', 'genre' => 'animation', 'note' => 9],
        ['id' => 2, 'titre' => 'Parasite', 'annee' => 2019,
         'realisateur' => 'Bong Joon-ho', 'genre' => 'thriller', 'note' => 9],
        ['id' => 3, 'titre' => 'Interstellar', 'annee' => 2014,
         'realisateur' => 'Christopher Nolan', 'genre' => 'science-fiction', 'note' => 8],
        ['id' => 4, 'titre' => 'Le Bon, la Brute et le Truand', 'annee' => 1966,
         'realisateur' => 'Sergio Leone', 'genre' => 'western', 'note' => 8],
        ['id' => 5, 'titre' => 'La Haine', 'annee' => 1995,
         'realisateur' => 'Mathieu Kassovitz', 'genre' => 'drame', 'note' => 9],
        ['id' => 6, 'titre' => 'Blade Runner', 'annee' => 1982,
         'realisateur' => 'Ridley Scott', 'genre' => 'science-fiction', 'note' => 7],
    ];

    #[Route('/films', name: 'film_index')]
    public function index(): Response
    {
        return $this->render('film/index.html.twig', [
            'titre' => 'Tous les films',
            'films' => self::FILMS,
        ]);
    }

    #[Route('/films/{id}', name: 'film_show', requirements: ['id' => '\d+'])]
    public function show(int $id): Response
    {
        $film = $this->trouverFilm($id);

        if ($film === null) {
            throw $this->createNotFoundException('Film introuvable');
        }

        return $this->render('film/show.html.twig', [
            'film' => $film,
        ]);
    }

    private function trouverFilm(int $id): ?array
    {
        foreach (self::FILMS as $film) {
            if ($film['id'] === $id) {
                return $film;
            }
        }

        return null;
    }
}