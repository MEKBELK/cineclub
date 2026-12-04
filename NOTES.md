Oui. Twig sait lire un tableau comme un objet. Pour `film.titre`, il essaie la clé d'un tableau, une propriété publique, puis la méthode `getTitre()`. Les propriétés de `Film` étant privées, c'est `getTitre()` qui est appelée. Idem pour `annee`, `genre`, `note` et `id`. `films|length` marche aussi sur un tableau d'objets, et `path('film_show', {id: film.id})` appelle `getId()`.


« La table `film` contient déjà des lignes qui n'ont ni synopsis ni durée. Une colonne `NOT NULL` sans valeur par défaut ne peut pas être ajoutée à une table non vide : la migration échouerait. Rendre les champs nullable permet aux films existants de valoir `null` en attendant qu'on les remplisse. De plus, ces informations sont réellement facultatives. »
