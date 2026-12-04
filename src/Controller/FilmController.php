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

    #[Route('/films/genre/{genre}', name: 'film_genre')]
    public function parGenre(string $genre, FilmRepository $filmRepository): Response
    {
        return $this->render('film/index.html.twig', [
            'titre'  => 'Genre : ' . $genre,
            'films'  => $filmRepository->findBy(['genre' => $genre], ['titre' => 'ASC']),
            'compte' => $filmRepository->count(['genre' => $genre]),
        ]);
    }

    #[Route('/films/hasard', name: 'film_hasard')]
    public function hasard(FilmRepository $filmRepository): Response
    {
        $films = $filmRepository->findAll();

        if (count($films) === 0) {
            throw $this->createNotFoundException("La base ne contient aucun film : impossible d'en tirer un au hasard.");
        }

        $film = $films[array_rand($films)];

        return $this->redirectToRoute('film_show', ['id' => $film->getId()]);
    }
}