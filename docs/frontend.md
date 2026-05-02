# Documentation frontend - Ma Résidence en Main _(/app)_

Cette documentation explique comment on a organisé le code pour l'application avec Vue 3 et Vite.

## Structure des dossiers

### `/src/`

C'est le répertoire principal qui contient le code de l'application.

#### Sous-dossiers :

- **`/components/`** : Composants Vue réutilisé dans l'application
- **`/routers/`** : Configuration du routage, défini les différentes routes possible et le view associée
- **`/assets/`** : Ressources statiques (images, styles CSS,favicon, etc.)
- **`/views/`** : Différentes vues de l'application, composées de composants du `/components/`

## Fichiers à la racine

- **`main.js`** : Point d'entrée de l'application, où Vue est initialisé et le routage est configuré
- **`App.vue`** : Composant racine de l'application, qui sert de conteneur pour les autres composants et les vues
- **`store.js`** : Configuration pour Vue, gère l'état global et la connexion de l'application