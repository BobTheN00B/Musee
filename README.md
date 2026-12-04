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

## Défi CESI — Les archives ont leur propre mémoire

### Présentation

Le musée du futur invite à enquêter sur des traces d’archives qui ne s’accordent pas toujours. Une note du conservatoire sur la page « À propos » suggère de comparer les dates des notices et les traces de visite, puis donne accès aux collections.

### Incohérences intégrées (à lire après l’évaluation)

Trois anomalies narratives sont intégrées aux fiches de démonstration :

1. **Poumon urbain régénérant** — œuvre datée de 2008, mais première visite scolaire consignée en 2007. L’indice apparaît sur sa fiche ; il fait penser que les archives précèdent l’objet.
2. **Bibliothèque des langues** — œuvre datée de 2036, mais acquise par le musée en 2034. Le décalage invite à questionner sa provenance.
3. **Agora des futurs** — œuvre datée de 2044, mais notice validée en 2043. Cette validation antérieure interroge le moment où le musée a constitué son catalogue.

Les indices sont des métadonnées de conservation discrètes, visibles uniquement sur les trois fiches concernées. La note « À propos » oriente l’enquête sans dévoiler les réponses. Les incohérences sont fictives et font partie du scénario du défi.

## Défi Capgemini — Archive Breaker

Une interprétation casse-briques intégrée au musée : les blocs représentent des éléments numériques (cache, cookies, archives, données), et la balle remet de l’ordre dans les collections. Le jeu est accessible sur `/defi-capgemini` et depuis l’accueil.

Commandes : flèches ou A/D pour déplacer le plateau, Espace pour lancer / mettre en pause ; boutons tactiles sur mobile. Casse les 45 blocs avec trois vies.
