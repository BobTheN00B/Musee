# Musée des réussites de l’Humanité

Application Symfony du musée fictif consacré aux réussites humaines de 2006 à 2046.

## Installation

```powershell
composer install
php bin/console doctrine:migrations:migrate
php bin/console doctrine:fixtures:load --no-interaction
php -S localhost:8000 -t public
```

Configurer une base locale dans `.env.local` avec `DATABASE_URL`. Ne jamais committer ce fichier.

## Comptes de démonstration

- Administrateur : `admin@musee.test` / `admin1234`
- Visiteur : `visiteur@musee.test` / `visiteur1234`

## URLs principales

- `/` — accueil
- `/oeuvres` — galerie, recherche et filtres
- `/oeuvres/{id}` — fiche détaillée
- `/salles` — salles thématiques
- `/artistes` — artistes
- `/a-propos` — présentation
- `/inscription` — création de compte
- `/connexion` — connexion
- `/profil` — profil utilisateur
- `/admin` — tableau de bord administrateur

## Administration

Les administrateurs peuvent gérer les œuvres, artistes, salles et consulter les utilisateurs. Les photos doivent être au format JPG, PNG ou WebP avec une taille maximale de 5 Mo.
