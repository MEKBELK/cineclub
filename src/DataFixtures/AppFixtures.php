<?php

namespace App\DataFixtures;

use App\Entity\Evenement;
use App\Entity\Film;
use App\Entity\Critique;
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

    private const SOIREES = [
        [
            'titre' => 'Soirée Miyazaki',
            'date' => '2026-10-09 20:00',
            'lieu' => 'Salle des fêtes',
            'places' => 40,
            'description' => "Projection du Voyage de Chihiro, suivie d'un échange.",
            'film' => 'Le Voyage de Chihiro'
        ],

        [
            'titre' => 'Nuit du western',
            'date' => '2026-11-20 19:30',
            'lieu' => 'Cinéma Le Rex',
            'places' => 80,
            'film' => 'Le Bon, la Brute et le Truand'
        ],

        [
            'titre' => 'Soirée La Haine',
            'date' => '2026-12-18 20:30',
            'lieu' => 'Maison des associations',
            'places' => 50,
            'description' => 'Projection et débat sur le film.',
            'film' => 'La Haine'
        ],

        ['titre' => 'Marathon science-fiction', 'date' => '2027-01-22 18:00', 'lieu' => 'Cinéma Le Rex', 'places' => 120],

        [
            'titre' => 'Soirée courts-métrages',
            'date' => '2027-02-12 21:00',
            'lieu' => 'Salle des fêtes',
            'places' => 60,
            'description' => 'Une sélection de courts-métrages primés.'
        ],
    ];

    public function load(ObjectManager $manager): void
    {
        $objetsFilms = [];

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
            $objetsFilms[$donnees['titre']] = $film;
        }

        foreach (self::SOIREES as $donnees) {
            $evenement = new Evenement();
            $evenement->setTitre($donnees['titre'])
                ->setDateEvenement(new \DateTimeImmutable($donnees['date']))
                ->setLieu($donnees['lieu'])
                ->setPlacesMax($donnees['places'])
                ->setDescription($donnees['description'] ?? null);

            if (isset($donnees['film'])) {
                $evenement->setFilm($objetsFilms[$donnees['film']]);
            }

            $manager->persist($evenement);
        }
        $critiques = [
            ['Léa',   9,  "Un chef-d'œuvre, on en sort ému.",         'Parasite'],
            ['Marc',  7,  'Très bon film, un peu long à la fin.',     'Parasite'],
            ['Sofia', 8,  'Visuellement magnifique, à revoir.',       'Interstellar'],
            ['Hugo',  4,  'Une histoire sans grand intérêt, déçu.',   'Interstellar'],
            ['Inès',  10, 'Le meilleur film que nous ayons projeté.', 'Blade Runner'],
            ['Karim', 6,  'Correct, sans plus mais agréable.',        'Blade Runner'],
        ];

        foreach ($critiques as [$auteur, $note, $texte, $titreFilm]) {
            $critique = new Critique();
            $critique->setAuteur($auteur)
                ->setNote($note)
                ->setTexte($texte)
                ->setFilm($objetsFilms[$titreFilm]);   // l'OBJET Film retrouvé grâce à son titre
            $manager->persist($critique);
        }

        $faker = \Faker\Factory::create('fr_FR');
        $genres = ['drame', 'comédie', 'thriller', 'animation', 'western', 'science-fiction', 'action'];

        for ($i = 0; $i < 50; $i++) {
            $film = new Film();
            $film->setTitre(ucfirst($faker->words(3, true)))
                ->setAnnee($faker->numberBetween(1950, 2026))
                ->setRealisateur($faker->name())
                ->setGenre($faker->randomElement($genres))
                ->setNote($faker->numberBetween(1, 10));
            $manager->persist($film);
        }

        $manager->flush();
    }
}
