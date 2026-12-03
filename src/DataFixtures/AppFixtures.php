<?php

namespace App\DataFixtures;

use App\Entity\Film;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class AppFixtures extends Fixture
{
    private const FILMS = [
        [
            'titre' => 'Le Voyage de Chihiro',
            'annee' => 2001,
            'realisateur' => 'Hayao Miyazaki',
            'genre' => 'animation',
            'note' => 9
        ],
        [
            'titre' => 'Parasite',
            'annee' => 2019,
            'realisateur' => 'Bong Joon-ho',
            'genre' => 'thriller',
            'note' => 9
        ],
        [
            'titre' => 'Interstellar',
            'annee' => 2014,
            'realisateur' => 'Christopher Nolan',
            'genre' => 'science-fiction',
            'note' => 8
        ],
        [
            'titre' => 'Le Bon, la Brute et le Truand',
            'annee' => 1966,
            'realisateur' => 'Sergio Leone',
            'genre' => 'western',
            'note' => 8
        ],
        [
            'titre' => 'La Haine',
            'annee' => 1995,
            'realisateur' => 'Mathieu Kassovitz',
            'genre' => 'drame',
            'note' => 9
        ],
        [
            'titre' => 'Blade Runner',
            'annee' => 1982,
            'realisateur' => 'Ridley Scott',
            'genre' => 'science-fiction',
            'note' => 7
        ],
        // 4 films ajoutés (question 5)
        [
            'titre' => 'Matrix',
            'annee' => 1999,
            'realisateur' => 'Lana et Lilly Wachowski',
            'genre' => 'science-fiction',
            'note' => 8
        ],
        [
            'titre' => "Le Fabuleux Destin d'Amélie Poulain",
            'annee' => 2001,
            'realisateur' => 'Jean-Pierre Jeunet',
            'genre' => 'comédie',
            'note' => 8
        ],
        [
            'titre' => 'Les Sept Samouraïs',
            'annee' => 1954,
            'realisateur' => 'Akira Kurosawa',
            'genre' => 'drame',
            'note' => 9
        ],
        [
            'titre' => 'Mad Max: Fury Road',
            'annee' => 2015,
            'realisateur' => 'George Miller',
            'genre' => 'action',
            'note' => 8
        ],
    ];

    public function load(ObjectManager $manager): void
    {
        foreach (self::FILMS as $donnees) {
            $film = new Film();
            $film->setTitre($donnees['titre'])
                ->setAnnee($donnees['annee'])
                ->setRealisateur($donnees['realisateur'])
                ->setGenre($donnees['genre'])
                ->setNote($donnees['note']);

            $manager->persist($film);
        }

        $manager->flush();
    }
}
