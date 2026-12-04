# @musee/litha-espresso-loader

Modal de chargement Litha Espresso, autonome et sans dépendance de framework. Le composant ajoute son CSS automatiquement, respecte `prefers-reduced-motion` et accepte un chargement indéterminé ou une progression réelle.

## Installation

```sh
npm install @musee/litha-espresso-loader
```

Le package est prêt à être publié avec `npm run build` puis `npm publish --access public` depuis ce dossier. Le nom de package doit être réservé sur npm avant publication.

## Utilisation

```js
import { LithaLoader } from '@musee/litha-espresso-loader';

const loader = new LithaLoader({ title: 'Votre café arrive', message: 'Extraction en cours…' });
loader.start();                 // durée indéterminée
loader.setProgress(42);         // progression 0–100
loader.setProgress(100);
loader.stop();                  // masquer
loader.destroy();               // retirer et libérer les écouteurs
```

`start({ progress: 20, message: 'Étape 1…' })` affiche directement une progression déterminée. Le bouton × et Échap arrêtent le loader. Le constructeur peut recevoir `title`, `message` et `closeOnEscape`.

## Personnalisation

La palette repose sur les propriétés CSS `--litha-cream`, `--litha-ink`, `--litha-red` et `--litha-gold` de `.litha-loader`. Les styles sont injectés une seule fois. La boîte est responsive, utilisable au clavier et annoncée avec `role="status"`.

## Démo

Ouvrir `/defi-litha` sur l'application Musée. Les sources du composant sont dans `src/`.
