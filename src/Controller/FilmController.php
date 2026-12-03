<?php

namespace App\Controller;

use App\Entity\Film;
use App\Repository\FilmRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class FilmController extends AbstractController
{
    #[Route('/films', name: 'film_index')]
    public function index(FilmRepository $filmRepository): Response
    {
        return $this->render('film/index.html.twig', [
            'titre' => 'Tous les films',
            'films' => $filmRepository->findBy([], ['annee' => 'DESC']),
        ]);
    }

    #[Route('/films/{id}', name: 'film_show', requirements: ['id' => '\d+'])]
    public function show(Film $film): Response
    {
        return $this->render('film/show.html.twig', ['film' => $film]);
    }

    // ↓ NOUVELLE méthode, collée ici
    #[Route('/films/genre/{genre}', name: 'film_genre')]
    public function parGenre(string $genre, FilmRepository $filmRepository): Response
    {
        return $this->render('film/index.html.twig', [
            'titre'  => 'Genre : ' . $genre,
            'films'  => $filmRepository->findBy(['genre' => $genre], ['titre' => 'ASC']),
            'compte' => $filmRepository->count(['genre' => $genre]),
        ]);
    }
}   // ← accolade de fin de la classe : la méthode doit être AVANT