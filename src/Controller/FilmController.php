<?php

namespace App\Controller;

use App\Entity\Film;
use App\Form\FilmType;
use Symfony\Component\Security\Http\Attribute\IsGranted;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpFoundation\Request;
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
    #[Route('/films/nouveau', name: 'film_new')]
    #[IsGranted('ROLE_USER')]
    public function new(Request $request, EntityManagerInterface $em): Response
    {
        $film = new Film();
        $form = $this->createForm(FilmType::class, $film);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->persist($film);
            $em->flush();
            $this->addFlash('success', 'Film ajouté');

            return $this->redirectToRoute('film_show', ['id' => $film->getId()]);
        }

        return $this->render('film/new.html.twig', [
            'form' => $form,
        ]);
    }
    #[Route('/films/{id}/modifier', name: 'film_edit', requirements: ['id' => '\d+'])]
    #[IsGranted('ROLE_USER')]
    public function edit(Film $film, Request $request, EntityManagerInterface $em): Response
    {
        $form = $this->createForm(FilmType::class, $film);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->flush();
            $this->addFlash('success', 'Film modifié');
            return $this->redirectToRoute('film_show', ['id' => $film->getId()]);
        }

        return $this->render('film/edit.html.twig', [
            'form' => $form,
            'film' => $film,
        ]);
    }
    #[Route('/films/{id}/supprimer', name: 'film_delete', requirements: ['id' => '\d+'])]
    #[IsGranted('ROLE_ADMIN')]
    public function delete(Film $film, EntityManagerInterface $em): Response
    {
        $em->remove($film);
        $em->flush();
        $this->addFlash('success', 'Film supprimé');
        return $this->redirectToRoute('film_index');
    }
}
