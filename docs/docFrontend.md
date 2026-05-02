# Documentation frontend - Ma Résidence en Main

Cette documentation explique comment on a organisé le code pour l'application avec Vue 3 et Vite.

## Les fichiers importants

- **`store.js`** : Il gère l'état global(etat), c'est à dire qui est connecté, quel est son role, etc... C'est ici que se trouve toutes les fonctions qui parlent avec l'API.
- **`mock.js`** : C'est notre "fausse" base de données, il contient les données pour les tests. Cela permet de travailler sur le frontend sans avoir besoin de la connexion à l'API, pour ne pas être bloqué.
- **`main.js`** : Point d'entrée de l'application, où Vue est initialisé et le routage est configuré
- **`App.vue`** : Composant racine de l'application, qui sert de conteneur pour les autres composants et les vues

## Organisation des dossiers

L'affichage est découpé en 4 niveaux de dossiers :

- **`/router/`** : Configuration du routage, défini les différentes routes (URL) possible et la view associée
- **`/components/`** : Composants Vue réutilisé dans l'application
- **`/views/`** : Différentes vues de l'application, composées de composants du `/components/`. Ce sont les pages complètes que l'utilisateur voit. Elle porte souvent le nom de son action (ex: Dashboard.vue, Connexion.vue,etc...)
- **`/assets/`** : Regroupe tout ce qui ne change jamais, c'est à dire les ressources statiques (images, styles CSS de base, favicon, fonts, etc...)


## Chose à savoir

- **Le router** `/router/index.js` décide quelle vue afficher en fonction de l'url. Par exemple, si l'utilisateur va sur "/dashboard", le router affichera la vue `Dashboard.vue`. C'est aussi dans ce fichier que sont définies les règles d'accès, c'est à dire qui peut accéder à quelle page.
- **La view** appelle le store pour récuperer les données dont elle a besoin, puis affiche ces données à l'utilisateur. Par exemple, la view "Incidents.vue" peut appeler le store pour récupérer la liste des incidents, puis afficher cette liste à l'utilisateur. 
- **Le store** est le seul à parler avec l'API, c'est lui qui envoie les requêtes et qui reçoit les réponses. Par exemple, si la view "Incidents.vue" veut récupérer la liste des incidents, elle appellera une fonction du store (ex: `store.recupererIncidents()`) qui enverra une requête à l'API, puis recevra la réponse et mettra à jour la view "Incidents.vue" qui pourra afficher ces données à l'utilisateur.
- **Le role** : dans certaine pages, il y'a des élements qui dependent du role qui vient de `etat.role` stocké dans le store.
