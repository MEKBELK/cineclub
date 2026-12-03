Cloner le dépôt et entrer dans le dossier :

```bash
   git clone https://github.com/MEKBELK/cineclub.git
   cd cineclub
```

Démarrer MySQL dans Laragon (« Démarrer tout »).

Créer la base :

```bash
php bin/console doctrine:database:create
```


Créer les tables :

```bash
php bin/console doctrine:migrations:migrate -n
```


Charger les données de test :

```bash
php bin/console doctrine:fixtures:load -n
```


Lancer le serveur :

```bash
symfony serve -d
```


## Repartir de zéro (développement uniquement)

```bash
php bin/console doctrine:database:drop --force
php bin/console doctrine:database:create
php bin/console doctrine:migrations:migrate -n
php bin/console doctrine:fixtures:load -n
```
