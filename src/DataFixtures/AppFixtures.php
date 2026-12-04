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
            'note' => 9,
            'duree' => 125,
            'synopsis' => "Une fillette se retrouve piégée dans un monde peuplé d'esprits.\nPour sauver ses parents, elle doit travailler dans des bains mystérieux."
        ],

        [
            'titre' => 'Parasite',
            'annee' => 2019,
            'realisateur' => 'Bong Joon-ho',
            'genre' => 'thriller',
            'note' => 9,
            'duree' => 132,
            'synopsis' => "Une famille pauvre s'infiltre peu à peu chez une famille riche.\nLes apparences vont se fissurer."
        ],

        [
            'titre' => 'Interstellar',
            'annee' => 2014,
            'realisateur' => 'Christopher Nolan',
            'genre' => 'science-fiction',
            'note' => 8,
            'duree' => 169,
            'synopsis' => "Des astronautes traversent un trou de ver pour chercher une nouvelle planète habitable.\nLe temps devient leur pire ennemi."
        ],

        [
            'titre' => 'Le Bon, la Brute et le Truand',
            'annee' => 1966,
            'realisateur' => 'Sergio Leone',
            'genre' => 'western',
            'note' => 8,
            'duree' => 161,
            'synopsis' => "Trois hommes se disputent un trésor caché pendant la guerre de Sécession.\nIls doivent s'allier sans jamais se faire confiance."
        ],

        [
            'titre' => 'La Haine',
            'annee' => 1995,
            'realisateur' => 'Mathieu Kassovitz',
            'genre' => 'drame',
            'note' => 9,
            'duree' => 98,
            'synopsis' => "Vingt-quatre heures dans la vie de trois amis de banlieue, au lendemain d'une nuit d'émeutes.\nLa tension monte à chaque heure qui passe."
        ],

        [
            'titre' => 'Blade Runner',
            'annee' => 1982,
            'realisateur' => 'Ridley Scott',
            'genre' => 'science-fiction',
            'note' => 7,
            'duree' => 117,
            'synopsis' => "Dans un Los Angeles sombre et pluvieux, un policier traque des androïdes en fuite.\nIl se demande ce qui distingue un humain d'une machine."
        ],

        // Films ajoutés : durée seulement, pas encore de synopsis
        [
            'titre' => 'Matrix',
            'annee' => 1999,
            'realisateur' => 'Lana et Lilly Wachowski',
            'genre' => 'science-fiction',
            'note' => 8,
            'duree' => 136
        ],

        [
            'titre' => "Le Fabuleux Destin d'Amélie Poulain",
            'annee' => 2001,
            'realisateur' => 'Jean-Pierre Jeunet',
            'genre' => 'comédie',
            'note' => 8,
            'duree' => 122
        ],

        [
            'titre' => 'Les Sept Samouraïs',
            'annee' => 1954,
            'realisateur' => 'Akira Kurosawa',
            'genre' => 'drame',
            'note' => 9,
            'duree' => 207
        ],

        [
            'titre' => 'Mad Max: Fury Road',
            'annee' => 2015,
            'realisateur' => 'George Miller',
            'genre' => 'action',
            'note' => 8,
            'duree' => 120
        ],

        [
            'titre' => 'Pulp Fiction',
            'annee' => 1994,
            'realisateur' => 'Quentin Tarantino',
            'genre' => 'thriller',
            'note' => 9,
            'duree' => 154
        ],

        [
            'titre' => 'Le Parrain',
            'annee' => 1972,
            'realisateur' => 'Francis Ford Coppola',
            'genre' => 'drame',
            'note' => 9,
            'duree' => 175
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
                ->setNote($donnees['note'])
                ->setSynopsis($donnees['synopsis'] ?? null)
                ->setDuree($donnees['duree'] ?? null);

            $manager->persist($film);
        }

        $manager->flush();
    }
}
