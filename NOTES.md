## 1. Où écrire les contrôleurs et les templates ?

- Contrôleurs : `src/Controller/`
- Templates (Twig) : `templates/`

## 2. À quoi sert `public/` ? Quel fichier PHP s'y trouve ?

`public/` est le seul dossier accessible depuis le navigateur (la racine web,
ou « document root »). Il contient aussi les ressources publiques (images,
CSS/JS compilés). Le fichier PHP qui s'y trouve est `index.php` : c'est le
contrôleur frontal (front controller). Toutes les requêtes passent par lui,
il démarre le noyau de Symfony (Kernel) qui route ensuite la requête vers le
bon contrôleur.

## 3. À quoi servent `var/` et `vendor/` ? Pourquoi dans le `.gitignore` ?

- `var/` : fichiers générés pendant l'exécution, surtout le cache
  (`var/cache/`) et les logs (`var/log/`).
- `vendor/` : les bibliothèques tierces (Symfony lui-même, Twig, Doctrine…)
  installées par Composer.
- Ils sont dans le `.gitignore` car ils sont générés automatiquement et
  régénérables (`composer install` recrée `vendor/`, Symfony recrée le cache).
  Ils sont lourds, propres à chaque machine, et ne font pas partie du code
  source du projet.

## 4. Que contient la variable `APP_ENV` dans `.env` ?

Elle définit l'environnement d'exécution de l'application. Par défaut :
`APP_ENV=dev` (développement). Les autres valeurs courantes sont `prod`
(production) et `test` (tests automatisés). L'environnement change le
comportement : en `dev`, le mode debug est actif, les erreurs sont détaillées
et le profiler est affiché ; en `prod`, le cache est optimisé et les erreurs
sont masquées à l'utilisateur.

## 5. La web debug toolbar et le profiler

La barre noire en bas de page est la web debug toolbar. En cliquant dessus,
on ouvre le profiler, qui détaille la requête qui vient d'être traitée :

- la route et le contrôleur appelés,
- la requête et la réponse HTTP (en-têtes, paramètres, code de statut),
- les performances (temps d'exécution, mémoire, timeline),
- les logs,
- les templates Twig rendus,
- les requêtes SQL de Doctrine,
- la sécurité (utilisateur connecté, rôles), les formulaires, les événements,
  la configuration


# Exercice 2

## Erreur volontaire (sans return)

Sans `return`, la méthode renvoie null, or un contrôleur Symfony doit toujours
renvoyer un objet Response : Symfony affiche donc une erreur disant que le
contrôleur doit retourner un objet Response mais a retourné null.
