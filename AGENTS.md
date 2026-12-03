# AGENTS.md — Musée des réussites de l'Humanité (Nuit de l'Info 2026)

Ce fichier donne à l'agent (Claude Code, Codex, Cursor, etc.) tout le contexte nécessaire
pour construire le site web du musée dans ce projet Symfony. Lis-le en entier avant d'écrire du code.

---

## 1. Contexte du projet

- **Événement** : La Nuit de l'Info 2026 (20ᵉ édition), du jeudi 3 décembre 16h39 au vendredi 4 décembre 8h01.
- **Sujet** : créer le **musée des réussites de l'Humanité** : inventions, découvertes et innovations
  survenues entre **2006 et 2046**, présentées à des visiteurs du présent.
- **Exigences du sujet** : un musée **ouvert à toutes et tous, accessible au plus grand nombre**,
  qui transmet, inspire et donne envie de construire l'avenir. Visites guidées, salles thématiques,
  collections insolites, expositions permanentes ou éphémères sont des pistes bienvenues.
- **Contrainte de temps** : une nuit. Privilégier un site **fonctionnel et beau** plutôt que complet.
  Toujours avoir une version qui tourne (pas de refactor risqué).
- **Contenu** : les œuvres exposées seront choisies plus tard. Le site doit donc fonctionner avec des
  données de démonstration (fixtures) et être facile à alimenter depuis un back-office.

## 2. Stack technique

- **Symfony** (version déjà installée dans `composer.json`, ne pas la changer), PHP 8.2+
- **Doctrine ORM** + migrations
- **Twig** pour les vues
- **Symfony Security** (authentification par formulaire)
- **Symfony Forms**, **Validator**, **Asset Mapper** (ou Webpack Encore si déjà en place)
- CSS : **Bootstrap 5** ou **Tailwind** (choisir ce qui est déjà installé, sinon Bootstrap 5 via CDN pour aller vite)
- Pas de framework JS lourd. Du JavaScript natif / Stimulus suffit.

Avant toute chose, vérifie avec `composer.json`, `config/packages/` et `src/` ce qui est déjà présent.

## 3. Commandes utiles

```bash
composer install
symfony server:start              # ou php -S localhost:8000 -t public
php bin/console doctrine:migrations:diff
php bin/console doctrine:migrations:migrate
php bin/console doctrine:schema:validate
php bin/console make:controller
php bin/console make:crud
php bin/console make:form
php bin/console make:auth
php bin/console make:fixtures
php bin/console doctrine:fixtures:load
php bin/console debug:router
php bin/console cache:clear
```

## 4. Base de données existante (NE PAS RECRÉER)

La base a déjà été modélisée avec `make:entity`. **Lis d'abord `src/Entity/` et `src/Repository/`
pour connaître les noms exacts des classes, propriétés et relations.** En cas de différence entre ce
document et le code, **le code fait foi**. Ne renomme pas les entités et ne casse pas le schéma sans
raison ; si une modification est nécessaire, passe par une migration.

### Entités prévues (d'après le MCD)

| Entité | Champs | Rôle |
|---|---|---|
| `Utilisateur` | `id_utilisateur`, `nom`, `prenom`, `adresseEmail`, `numTel`, `mdp` | Compte (classe mère) |
| `Admin` | hérite de `Utilisateur` | Gère le contenu du musée |
| `Entité 7` (nom à confirmer, probablement `Visiteur`) | hérite de `Utilisateur` | Visiteur inscrit |
| `Oeuvre` | `id_oeuvre`, `nom`, `description`, `photo`, `date_publication` | Pièce exposée |
| `Artiste` | `id_artiste`, `nom`, `prenom`, `description` | Inventeur / créateur / collectif |
| `TypeOeuvre` | `id_type_oeuvre`, `libelle` | Catégorie / salle thématique |

### Points d'attention sur le modèle

1. **Héritage Utilisateur** : le MCD indique `Admin` et `Entité 7` comme sous-types de `Utilisateur`
   (partition). Vérifier la stratégie Doctrine utilisée (`SINGLE_TABLE` ou `JOINED`) dans
   `Utilisateur.php`. Si l'héritage n'est pas encore mappé (`#[ORM\InheritanceType]`,
   `#[ORM\DiscriminatorColumn]`, `#[ORM\DiscriminatorMap]`), le faire proprement ou le simplifier avec
   un champ `roles` (`ROLE_ADMIN`, `ROLE_USER`) si le temps manque. **Priorité : que le login marche.**
2. **Relations manquantes dans le MCD** (aucun lien dessiné entre les classes). Si elles ne sont pas
   déjà dans le code, les ajouter avec migration :
   - `Oeuvre` **ManyToOne** `TypeOeuvre` (obligatoire)
   - `Oeuvre` **ManyToOne** `Artiste` (ou **ManyToMany** si une œuvre a plusieurs créateurs ; choisir ManyToMany si plus simple pour les collectifs)
3. **Mot de passe** : la propriété `mdp` doit contenir un **hash** (jamais de texte clair).
   Utiliser `UserPasswordHasherInterface`. Implémenter `UserInterface` et `PasswordAuthenticatedUserInterface`
   (`getPassword()` retourne `mdp`, `getUserIdentifier()` retourne `adresseEmail`).
4. **Photo** : stocker uniquement le **nom du fichier** (ou une URL). Les uploads vont dans
   `public/uploads/oeuvres/`. Prévoir une image de remplacement si `photo` est vide.
5. **date_publication** : `DateTimeImmutable`. Peut servir à trier les œuvres récentes.
6. `adresseEmail` doit être **unique** (`#[UniqueEntity]`).

## 5. Fonctionnalités à construire

### 5.1 Partie publique (priorité 1)

Le visiteur peut **naviguer librement** pour découvrir les œuvres, sans compte.

| Route | URL | Contenu |
|---|---|---|
| `app_home` | `/` | Page d'accueil immersive : titre du musée, courte présentation (2006 → 2046), œuvres à la une, accès aux salles |
| `app_oeuvre_index` | `/oeuvres` | Galerie de toutes les œuvres (cartes avec photo, nom, type, artiste), **filtre par type**, **recherche par nom**, **pagination** |
| `app_oeuvre_show` | `/oeuvres/{id}` | Fiche détaillée : grande photo, description, artiste, type, date, liens vers œuvres liées |
| `app_type_show` | `/salles/{id}` | « Salle thématique » : œuvres d'un `TypeOeuvre` |
| `app_artiste_index` | `/artistes` | Liste des artistes / inventeurs |
| `app_artiste_show` | `/artistes/{id}` | Fiche artiste + ses œuvres |
| `app_about` | `/a-propos` | Présentation du projet et de l'équipe |

Idées bonus si le temps le permet (dans cet ordre) :
- **Visite guidée** : parcours « œuvre suivante / précédente » dans une salle.
- Œuvre aléatoire (« Surprends-moi »).
- Frise chronologique 2006 → 2046 basée sur `date_publication`.
- Mode sombre / thème « musée » (palette bleu nuit et jaune lune, comme l'identité de l'événement).

### 5.2 Authentification (priorité 2)

- Inscription (`/inscription`), connexion (`/connexion`), déconnexion (`/deconnexion`).
- Hash du mot de passe, validation (email valide, mot de passe ≥ 8 caractères), protection CSRF.
- Un visiteur connecté peut avoir une page profil (`/profil`).

### 5.3 Back-office admin (priorité 2)

Accessible uniquement avec `ROLE_ADMIN` (`#[IsGranted('ROLE_ADMIN')]` + `access_control` sur `^/admin`).

- `/admin/oeuvres` : CRUD complet avec **upload de photo** (validation : jpg/png/webp, taille max 5 Mo).
- `/admin/artistes` : CRUD.
- `/admin/types` : CRUD.
- `/admin/utilisateurs` : liste (lecture seule suffit).

Permet d'ajouter les œuvres choisies plus tard sans toucher au code.

### 5.4 Données de démonstration (priorité 1)

Créer des **fixtures** (`DoctrineFixturesBundle`) :
- 1 compte admin (ex. `admin@musee.test` / mot de passe défini dans la fixture, hashé),
- 1 compte visiteur,
- 4 à 6 types (ex. Santé, Énergie, Espace, Intelligence artificielle, Environnement, Société),
- 5 à 8 artistes fictifs,
- 12 à 20 œuvres d'exemple (inventions imaginaires 2006–2046) avec images (placeholders).

Les œuvres définitives seront ajoutées par l'équipe plus tard. Les fixtures ne sont qu'un support.

## 6. Architecture attendue

```
src/
  Controller/
    HomeController.php
    OeuvreController.php        # public : index, show
    ArtisteController.php
    TypeOeuvreController.php    # salles
    SecurityController.php      # login / logout
    RegistrationController.php
    Admin/
      OeuvreAdminController.php
      ArtisteAdminController.php
      TypeOeuvreAdminController.php
  Entity/        # déjà générées, à ne modifier que si nécessaire
  Repository/    # requêtes de recherche, filtre, pagination ici
  Form/
  DataFixtures/
templates/
  base.html.twig                # layout commun (navbar, footer)
  home/ oeuvre/ artiste/ type_oeuvre/ security/ admin/
public/uploads/oeuvres/
```

Règles :
- **Contrôleurs fins**, logique de requête dans les `Repository` (QueryBuilder).
- Utiliser les **attributs PHP 8** (`#[Route]`, `#[IsGranted]`), pas les annotations.
- Noms de routes explicites et cohérents (voir tableau ci-dessus).
- Un seul `base.html.twig` hérité par toutes les pages, avec `{% block title %}`, `{% block body %}`.
- Navigation commune : Accueil · Œuvres · Salles · Artistes · À propos · Connexion/Profil/Admin selon le rôle.

## 7. Design et accessibilité

Le sujet impose un musée **accessible au plus grand nombre**. Ce n'est pas optionnel.

- HTML sémantique (`header`, `nav`, `main`, `footer`, hiérarchie `h1` → `h3` cohérente).
- Attribut `alt` descriptif sur **toutes** les images d'œuvres (utiliser `nom` + courte description).
- Contraste suffisant (WCAG AA), tailles de police lisibles, focus clavier visible.
- Navigation 100 % utilisable au clavier ; lien « Aller au contenu » en haut de page.
- **Responsive** (mobile d'abord) : la galerie passe de 1 à 2 à 3/4 colonnes.
- Langue de la page : `<html lang="fr">`.
- Respecter `prefers-reduced-motion` pour toute animation.
- Ambiance : musée du futur, palette bleu nuit + jaune lune, typographie claire. Soigner l'accueil, c'est la vitrine.

## 8. Qualité et sécurité

- Valider toutes les entrées (contraintes `Assert` sur les entités et formulaires).
- Protection CSRF sur tous les formulaires et suppressions (`isCsrfTokenValid`).
- Jamais de secrets en dur : tout dans `.env.local` (non commité). Ne pas modifier `.env` avec des identifiants réels.
- Échapper les sorties Twig (par défaut) ; ne pas utiliser `|raw` sur des données utilisateur.
- Upload : renommer les fichiers (slug + uniqid), vérifier le type MIME, ne jamais faire confiance au nom d'origine.
- Vérifier `php bin/console doctrine:schema:validate` après chaque changement de modèle.
- Après chaque modification d'entité : **migration** (`make:migration` ou `doctrine:migrations:diff`), puis `migrate`.

## 9. Méthode de travail pour l'agent

1. **Explorer** : lire `src/Entity/*`, `config/packages/security.yaml`, `composer.json`, état de Git.
2. **Planifier** brièvement, puis implémenter par **petites étapes testables**.
3. Ordre conseillé :
   1. Vérifier / compléter les entités et relations (+ migration)
   2. Fixtures + chargement des données
   3. `base.html.twig` + accueil
   4. Galerie `/oeuvres` + fiche œuvre (le cœur du site : « naviguer pour voir les œuvres »)
   5. Salles (types) et artistes
   6. Sécurité (login / inscription)
   7. Back-office admin
   8. Finitions : design, accessibilité, bonus
4. Après chaque étape : lancer le serveur, tester la page, vérifier `debug:router` et l'absence d'erreurs.
5. Faire des **commits fréquents** avec des messages clairs (ex. `feat: galerie des oeuvres avec filtre par type`).
6. Si une décision de modèle est ambiguë (ex. ManyToOne vs ManyToMany), **choisir la solution la plus simple**
   qui fonctionne et le noter dans le README.
7. Ne pas supprimer de fichiers ni de données existantes sans le dire.
8. En fin de session, mettre à jour le `README.md` : installation, comptes de test, URLs principales.

## 10. Définition de « terminé »

- [ ] `composer install` + `migrate` + `fixtures:load` fonctionnent sur une machine vierge
- [ ] La page d'accueil s'affiche et présente le musée
- [ ] On peut **naviguer dans la galerie**, filtrer par type, rechercher, ouvrir la fiche d'une œuvre
- [ ] Les pages salles et artistes fonctionnent
- [ ] Inscription / connexion / déconnexion fonctionnent
- [ ] Un admin peut ajouter, modifier, supprimer une œuvre (avec photo) sans toucher au code
- [ ] Site responsive et navigable au clavier, images avec `alt`
- [ ] Aucune erreur 500, aucun mot de passe en clair, `schema:validate` OK
- [ ] README à jour

## 11. À ne pas faire

- Ne pas recréer la base ni les entités depuis zéro.
- Ne pas migrer vers une autre version majeure de Symfony ou ajouter des dépendances inutiles.
- Ne pas inventer de contenu définitif : les œuvres réelles seront choisies par l'équipe.
- Ne pas stocker de mot de passe en clair ni de données sensibles dans Git.
