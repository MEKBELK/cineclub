<?php

namespace App\DataFixtures;

use App\Entity\Critique;
use App\Entity\Evenement;
use App\Entity\Film;
use App\Entity\User;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

class AppFixtures extends Fixture
{
    // ------------------------------------------------------------------
    // DONNÉES
    // ------------------------------------------------------------------

    private const COMPTES = [
        // [email, pseudo, rôles, mot de passe EN CLAIR (il sera haché)]
        ['admin@cineclub.fr', 'Admin', ['ROLE_ADMIN'], 'admin1234'],
        ['lea@cineclub.fr',   'Léa',   [],              'membre1234'],
        ['marc@cineclub.fr',  'Marc',  [],              'membre1234'],
    ];

    private const FILMS = [
        [
            'titre' => 'Le Voyage de Chihiro',
            'annee' => 2001,
            'realisateur' => 'Hayao Miyazaki',
            'genre' => 'animation',
            'note' => 9,
            'duree' => 125,
            'synopsis' => "Une fillette se retrouve piégée dans un monde peuplé d'esprits.\nPour sauver ses parents, elle doit travailler dans des bains mystérieux.",
        ],
        [
            'titre' => 'Parasite',
            'annee' => 2019,
            'realisateur' => 'Bong Joon-ho',
            'genre' => 'thriller',
            'note' => 9,
            'duree' => 132,
            'synopsis' => "Une famille pauvre s'infiltre peu à peu chez une famille riche.\nLes apparences vont se fissurer.",
        ],
        [
            'titre' => 'Interstellar',
            'annee' => 2014,
            'realisateur' => 'Christopher Nolan',
            'genre' => 'science-fiction',
            'note' => 8,
            'duree' => 169,
            'synopsis' => "Des astronautes traversent un trou de ver pour chercher une nouvelle planète habitable.\nLe temps devient leur pire ennemi.",
        ],
        [
            'titre' => 'Le Bon, la Brute et le Truand',
            'annee' => 1966,
            'realisateur' => 'Sergio Leone',
            'genre' => 'western',
            'note' => 8,
            'duree' => 161,
            'synopsis' => "Trois hommes se disputent un trésor caché pendant la guerre de Sécession.\nIls doivent s'allier sans jamais se faire confiance.",
        ],
        [
            'titre' => 'La Haine',
            'annee' => 1995,
            'realisateur' => 'Mathieu Kassovitz',
            'genre' => 'drame',
            'note' => 9,
            'duree' => 98,
            'synopsis' => "Vingt-quatre heures dans la vie de trois amis de banlieue, au lendemain d'une nuit d'émeutes.\nLa tension monte à chaque heure qui passe.",
        ],
        [
            'titre' => 'Blade Runner',
            'annee' => 1982,
            'realisateur' => 'Ridley Scott',
            'genre' => 'science-fiction',
            'note' => 7,
            'duree' => 117,
            'synopsis' => "Dans un Los Angeles sombre et pluvieux, un policier traque des androïdes en fuite.\nIl se demande ce qui distingue un humain d'une machine.",
        ],
        [
            'titre' => 'Matrix',
            'annee' => 1999,
            'realisateur' => 'Lana et Lilly Wachowski',
            'genre' => 'science-fiction',
            'note' => 8,
            'duree' => 136,
        ],
        [
            'titre' => "Le Fabuleux Destin d'Amélie Poulain",
            'annee' => 2001,
            'realisateur' => 'Jean-Pierre Jeunet',
            'genre' => 'comédie',
            'note' => 8,
            'duree' => 122,
        ],
        [
            'titre' => 'Les Sept Samouraïs',
            'annee' => 1954,
            'realisateur' => 'Akira Kurosawa',
            'genre' => 'drame',
            'note' => 9,
            'duree' => 207,
        ],
        [
            'titre' => 'Mad Max: Fury Road',
            'annee' => 2015,
            'realisateur' => 'George Miller',
            'genre' => 'action',
            'note' => 8,
            'duree' => 120,
        ],
        [
            'titre' => 'Pulp Fiction',
            'annee' => 1994,
            'realisateur' => 'Quentin Tarantino',
            'genre' => 'thriller',
            'note' => 9,
            'duree' => 154,
        ],
        [
            'titre' => 'Le Parrain',
            'annee' => 1972,
            'realisateur' => 'Francis Ford Coppola',
            'genre' => 'drame',
            'note' => 9,
            'duree' => 175,
        ],
    ];

    private const SOIREES = [
        [
            'titre' => 'Soirée Miyazaki',
            'date' => '2026-10-09 20:00',
            'lieu' => 'Salle des fêtes',
            'places' => 40,
            'description' => "Projection du Voyage de Chihiro, suivie d'un échange.",
            'film' => 'Le Voyage de Chihiro',
        ],
        [
            'titre' => 'Nuit du western',
            'date' => '2026-11-20 19:30',
            'lieu' => 'Cinéma Le Rex',
            'places' => 80,
            'film' => 'Le Bon, la Brute et le Truand',
        ],
        [
            'titre' => 'Soirée La Haine',
            'date' => '2026-12-18 20:30',
            'lieu' => 'Maison des associations',
            'places' => 50,
            'description' => 'Projection et débat sur le film.',
            'film' => 'La Haine',
        ],
        [
            'titre' => 'Marathon science-fiction',
            'date' => '2027-01-22 18:00',
            'lieu' => 'Cinéma Le Rex',
            'places' => 120,
        ],
        [
            'titre' => 'Soirée courts-métrages',
            'date' => '2027-02-12 21:00',
            'lieu' => 'Salle des fêtes',
            'places' => 60,
            'description' => 'Une sélection de courts-métrages primés.',
        ],
    ];

    private const CRITIQUES = [
        // [email du membre, note, texte, titre du film]
        ['lea@cineclub.fr',   9,  "Un chef-d'œuvre, on en sort ému.",          'Le Voyage de Chihiro'],
        ['marc@cineclub.fr',  7,  'Très bon film, un peu long à la fin.',      'Le Voyage de Chihiro'],
        ['lea@cineclub.fr',   8,  'Visuellement magnifique, à revoir.',        'Parasite'],
        ['marc@cineclub.fr',  4,  'Une histoire sans grand intérêt, déçu.',    'Parasite'],
        ['admin@cineclub.fr', 10, 'Le meilleur film que nous ayons projeté.',  'Interstellar'],
        ['lea@cineclub.fr',   6,  'Correct, sans plus mais agréable.',         'Interstellar'],
        ['marc@cineclub.fr',  9,  'Un film coup de poing, toujours actuel.',   'La Haine'],
        ['admin@cineclub.fr', 8,  'Un classique de la science-fiction.',       'Blade Runner'],
    ];

    // ------------------------------------------------------------------
    // CONSTRUCTEUR : Symfony nous donne l'outil qui hache les mots de passe
    // ------------------------------------------------------------------

    public function __construct(private UserPasswordHasherInterface $hasher) {}

    // ------------------------------------------------------------------
    // REMPLISSAGE DE LA BASE
    // ------------------------------------------------------------------

    public function load(ObjectManager $manager): void
    {
        // 1. Les comptes ------------------------------------------------
        $objetsUsers = [];

        foreach (self::COMPTES as [$email, $pseudo, $roles, $motDePasse]) {
            $user = new User();
            $user->setEmail($email)
                ->setPseudo($pseudo)
                ->setRoles($roles)
                ->setPassword($this->hasher->hashPassword($user, $motDePasse)); // mot de passe HACHÉ

            $manager->persist($user);
            $objetsUsers[$email] = $user;   // retrouvable par son email
        }

        // 2. Les films --------------------------------------------------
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
            $objetsFilms[$donnees['titre']] = $film;   // retrouvable par son titre
        }

        // 3. Les soirées ------------------------------------------------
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

        // 4. Les critiques ----------------------------------------------
        foreach (self::CRITIQUES as [$emailMembre, $note, $texte, $titreFilm]) {
            $membre = $objetsUsers[$emailMembre];   // l'OBJET User, pas un pseudo

            $critique = new Critique();
            $critique->setMembre($membre)

                ->setNote($note)
                ->setTexte($texte)
                ->setFilm($objetsFilms[$titreFilm]); // l'OBJET Film

            $manager->persist($critique);
        }

        // 5. Des films aléatoires avec Faker ----------------------------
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

        // 6. Un seul envoi en base, à la toute fin ----------------------
        $manager->flush();
    }
}
