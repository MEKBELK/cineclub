Oui. Twig sait lire un tableau comme un objet. Pour `film.titre`, il essaie la clé d'un tableau, une propriété publique, puis la méthode `getTitre()`. Les propriétés de `Film` étant privées, c'est `getTitre()` qui est appelée. Idem pour `annee`, `genre`, `note` et `id`. `films|length` marche aussi sur un tableau d'objets, et `path('film_show', {id: film.id})` appelle `getId()`.

« La table `film` contient déjà des lignes qui n'ont ni synopsis ni durée. Une colonne `NOT NULL` sans valeur par défaut ne peut pas être ajoutée à une table non vide : la migration échouerait. Rendre les champs nullable permet aux films existants de valoir `null` en attendant qu'on les remplisse. De plus, ces informations sont réellement facultatives. »

## 16/12/2026 Partie make:CRUD

### Exercice 2 : cinq différences entre CritiqueController et FilmController

1. `#[Route('/critique')]` est placé sur la classe : toutes les URL commencent par /critique, il suffit d'écrire `/new` sur chaque méthode.
2. `methods: ['GET', 'POST']` : une route refuse les autres méthodes HTTP, ce qui la protège.
3. `Response::HTTP_SEE_OTHER` : la redirection est un code 303, conseillé après un envoi de formulaire.
4. La suppression se fait par un formulaire POST avec un jeton CSRF, au lieu d'un lien : ouvrir l'URL ne suffit pas à supprimer.
5. Les routes s'appellent `app_critique_*` et les formulaires sont séparés en `_form` et `_delete_form` partagés, ce qui évite de répéter du code.

### Exercice 2 : pourquoi retirer creeLe du formulaire

Cette date est remplie automatiquement par le constructeur : l'utilisateur ne doit ni la choisir ni la falsifier.

### Exercice 3 : pourquoi vider la table critique avant la relation

La colonne film_id est obligatoire : les critiques déjà présentes n'ont pas de film, et MySQL refuse la migration (Cannot add or update a child row).

### Exercice 6 : suppression d'un film critiqué

Message : SQLSTATE[23000]: Integrity constraint violation: 1451 Cannot delete or update a parent row: a foreign key constraint fails.
La base refuse de supprimer le film car des critiques pointent encore vers lui.
CASCADE ici : une critique n'a pas de sens sans son film. SET NULL pour une soirée : elle peut exister sans film (« film à venir »).

### Questions de fin de journée

1. make:crud met un préfixe de route sur la classe, restreint les méthodes HTTP (methods), redirige en 303, supprime par un formulaire POST avec jeton CSRF, et découpe les templates en _form et _delete_form.
2. En base, une colonne film_id (clé étrangère) dans la table critique. En PHP, un objet : $critique->getFilm() renvoie un Film complet.
3. Parce que la relation est portée par le côté ManyToOne (critique.film_id) : le côté OneToMany (Film::$critiques) n'est qu'un moyen de retrouver les critiques, il ne crée aucune colonne.
4. 'choice_label' => 'titre' dans les options de l'EntityType.
5. CASCADE si l'enfant n'a pas de sens sans le parent ; SET NULL s'il peut exister seul (relation nullable) ; rien si on veut interdire la suppression du parent.


### 17/12/2026 : Mission 3 du TP test de trois profils:

| Profil                 | `/films/nouveau`         | `/films/N/supprimer`               |
| ---------------------- | -------------------------- | ------------------------------------ |
| Visiteur non connecté | redirection vers`/login` | redirection vers`/login`           |
| Membre (`ROLE_USER`) | formulaire affiché        | **erreur 403**(accès refusé) |
| Admin                  | formulaire affiché        | film supprimé                       |
