# ` Frontend - Ma Résidence en Main `

[![Vue Version](https://img.shields.io/badge/Vue.js-3.x-4FC08D.svg)](https://vuejs.org/)
[![Node Version](https://img.shields.io/badge/Node.js-18%2B-339933.svg)](https://nodejs.org/)

[Retour](../README.md)


# Documentation frontend - Ma Résidence en Main

Cette documentation explique comment on a organisé le code pour l'application avec Vue 3 et Vite.

## Les fichiers importants

- **`store.js`** : Il gère l'état global(etat), c'est à dire qui est connecté, quel est son role, quelle propriété est active, etc... C'est ici que se trouve toutes les fonctions qui parlent avec l'API
- **`mock.js`** : C'est notre "fausse" base de données, il contient les données pour les tests. Cela permet de travailler sur le frontend sans avoir besoin de la connexion à l'API, pour ne pas être bloqué
- **`main.js`** : Point d'entrée de l'application, où Vue est initialisé et le routage est configuré
- **`App.vue`** : Composant racine de l'application, qui sert de conteneur pour les autres composants et les vues

## Organisation des dossiers

L'affichage est découpé en 4 niveaux de dossiers :

- **`/router/`** : Configuration du routage, défini les différentes routes (URL) possible et la view associée
- **`/components/`** : Composants Vue réutilisé dans l'application
- **`/views/`** : Différentes vues de l'application, composées de composants du `/components/`. Ce sont les pages complètes que l'utilisateur voit. Elle porte souvent le nom de son action (ex: Dashboard.vue, Connexion.vue,etc...)
- **`/assets/`** : Regroupe tout ce qui ne change jamais, c'est à dire les ressources statiques (images, styles CSS de base, favicon, fonts, etc...)


## Chose à savoir

- **Le router** `/router/index.js` décide quelle vue afficher en fonction de l'url. Par exemple, si l'utilisateur va sur "/dashboard", le router affichera la vue `Dashboard.vue`. C'est aussi dans ce fichier que sont définies les règles d'accès, c'est à dire qui peut accéder à quelle page
- **La view** appelle le store pour récuperer les données dont elle a besoin, puis affiche ces données à l'utilisateur. Par exemple, la view "Incidents.vue" peut appeler le store pour récupérer la liste des incidents, puis afficher cette liste à l'utilisateur
- **Le store** est le seul à parler avec l'API, c'est lui qui envoie les requêtes et qui reçoit les réponses. Par exemple, si la view "Incidents.vue" veut récupérer la liste des incidents, elle appellera une fonction du store (ex: `store.recupererIncidents()`) qui enverra une requête à l'API, puis recevra la réponse et mettra à jour la view "Incidents.vue" qui pourra afficher ces données à l'utilisateur
- **Le role** : dans certaines pages, il y'a des élements qui dependent du role qui vient de `etat.role` stocké dans le store

## Détail des composants 

### Composants de la page d'acceuil (Landing Page) :

- **`HeaderLanding.vue`** : Barre de navigation avec logo, liens (Fonctionnalités, Contact) et bouton "Mon espace" avec dropdown (Connexion/Inscription)
- **`MainLanding.vue`** : Contenu principal avec présentation du service + sections détaillées par rôle (Propriétaire, Artisan, Résident, Syndic) avec illustrations
- **`Footer.vue`** : Pied de page avec logo, description, contacts (emails des développeurs) et copyright

### Composants de navigation :

- **`BarreDashboard.vue`** : Menu latéral avec navigation et sélecteur de rôle/corpropriété. Il est accessible par tous les rôles.
- **`Dashboard.vue`** : Structure à deux colonnes (menu latéral **`BarreDashboard`** + contenu dynamique **`<router-view>`**)

### Composants de cartes (page d'accueil du dashboard) :

- **`IncidentsEnCours.vue`** : Carte cliquable affichant le nombre d'incidents "en cours". Accessible par les rôles : Résident, Proprio, Syndic.
- **`IncidentsNonTraite.vue`** : Carte cliquable affichant le nombre d'incidents "non traités". Accessible par les rôles : Résident, Proprio, Syndic.
- **`DevisVoter.vue`** : Carte affichant le nombre de devis en attente de vote. Accessible par le rôle : Proprio.
- **`AppelOffreEnCours.vue`** : Carte affichant le nombre d'appels d'offres correspondants. Accessible par le rôle : Entreprise.
- **`Annonces3.vue`** : Affiche les 3 dernières annonces. Accessible par les rôles : Résident, Proprio.
- **`Annonce1.vue`** : Affiche la dernière annonce. Accessible par le rôle : Syndic.
- **`IncidentsPrioritaires.vue`** : Affiche le top 3 des incidents prioritaires (par votes). Accessible par le rôle : Syndic.
- **`AppelOffreArtisan.vue`** : Affiche les 2 derniers appels d'offres correspondant à l'entreprise. Accessible par le rôle : Entreprise.

### Composants de liste : 

- **`IncidentPourListe.vue`** : Carte individuelle d'un incident (titre, description, photo, état, boutons). Utilisé par **`Incidents.vue`**
- **`AppelOffrePourListe.vue`** : Carte individuelle d'un appel d'offres. Utilisé par **`AppelOffre.vue`**

### Boutons d'action réutilisables : 

- **`BoutonAjouterAnnonce.vue`** : Redirige vers **`/dashboard/ajout-annonce`**. Accessible par le rôle : Syndic.
- **`BoutonAjouterIncident.vue`** : Redirige vers **`/dashboard/ajout-incidents`**. Accessible par les rôles : Résident, Proprio.
- **`BoutonAjouterDevis.vue`** : Redirige vers **`/dashboard/ajout-devis/:id`**. Accessible par le rôle : Entreprise.
- **`BoutonAjouterArchives.vue`** : Redirige vers **`/dashboard/ajout-archives`**. Accessible par le rôle : Syndic.
- **`BoutonMettreEnAppelOffre.vue`** : Redirige vers **`AjoutAppelOffre`** avec l'ID incident en paramètre. Accessible par le rôle : Syndic.
- **`BoutonPrioriserIncident.vue`** : Vote pour prioriser un incident (appelle **`VotePrioriteIncident`** du store). Accessible par le rôle : Proprio.
- **`BoutonPrioriserIncidentAnnuler.vue`** : Bouton pour ne plus prioriser un incident. Accessible par le rôle : Proprio.
- **`BoutonPrioriserIncidentEtat.vue`** : Bouton d'état indiquant "Vous avez priorisé cet incident". Accessible par le rôle : Proprio.
- **`BoutonCopropriete.vue`** : Sélecteur déroulant pour changer de copropriété active. Accessible par le rôle : Syndic.
- **`BoutonRole.vue`** : Sélecteur déroulant pour changer de rôle actif. Accessible par les utilisateurs multi-rôles.
- **`BoutonInscriptionProprietaireResident.vue`** : Redirige vers l'ajout d'un résident ou propriétaire. Accessible par le rôle : Syndic.
- **`BoutonSupprimer.vue`** : Bouton générique de suppression. (Non connecté à l'API)

### Badges d'état (Incidents) :

- **`EtatsIncidentEnCours.vue`** : Affiche le badge "En cours" avec un fond orange (`#ff914d`).
- **`EtatsIncidentNonTraite.vue`** : Affiche le badge "Non traité" avec un fond gris (`#a6a6a6`).
- **`EtatsIncidentResolu.vue`** : Affiche le badge "Résolu" avec un fond vert (`#00bf63`).
- **`EtatsIncidentAnnule.vue`** : Affiche le badge "Annulé" avec un fond rouge (`#ff3131`).

## Détail des vues

### Pages publiques (sans authentification)

- **`LandingPage.vue`** (`/`) : Page d'accueil avec présentation du service. Composée de `HeaderLanding`, `MainLanding` et `Footer`.
- **`Connexion.vue`** (`/connexion`) : Formulaire d'authentification. Appelle `seConnecter()` du store.
- **`Inscription.vue`** (`/inscription`) : Formulaire d'inscription pour les rôles Syndic ou Entreprise. Appelle `sInscrire()` du store.

### Layout principal

- **`Dashboard.vue`** : Structure à deux colonnes (menu latéral `BarreDashboard` + contenu dynamique `<router-view>`). Toutes les pages du dashboard sont imbriquées dans cette vue.

### Pages du dashboard (authentification requise)

#### Accueil

- **`Acceuil.vue`** (`/dashboard`) : Page d'accueil personnalisée selon le rôle. Affiche différentes cartes (IncidentsEnCours, DevisVoter, Annonces3, etc.)

#### Annonces

- **`Annonces.vue`** (`/dashboard/annonces`) : Liste complète des annonces. Accessible par les rôles : Résident, Proprio, Syndic.
- **`AjoutAnnonce.vue`** (`/dashboard/ajout-annonce`) : Formulaire de création d'annonce (titre, description, date d'expiration). Accessible par le rôle : Syndic.

#### Incidents

- **`Incidents.vue`** (`/dashboard/incidents`) : Liste complète des incidents. Accessible par les rôles : Résident, Proprio, Syndic.
- **`AjoutIncident.vue`** (`/dashboard/ajout-incidents`) : Formulaire de signalement d'incident (titre, description, photo). Accessible par les rôles : Résident, Proprio.

#### Appels d'offres

- **`AppelOffre.vue`** (`/dashboard/appels-offres`) : Liste des appels d'offres. Accessible par les rôles : Proprio, Entreprise, Syndic.
- **`AjoutAppelOffre.vue`** (`/dashboard/ajout-appel-offre`) : Formulaire de création d'appel d'offre. Peut être prérempli si l'ID d'un incident est passé en paramètre (`?incident=id`). Accessible par le rôle : Syndic.

#### Devis

- **`Devis.vue`** (`/dashboard/devis`) : Liste des devis. Pour le rôle Proprio : affiche les devis avec formulaire de vote. Pour le rôle Syndic : affiche le classement des votes.
- **`AjoutDevis.vue`** (`/dashboard/ajout-devis/:appel`) : Formulaire de dépôt d'un devis (titre, description, fichier PDF). L'ID de l'appel d'offres est passé dans l'URL. Accessible par le rôle : Entreprise.

#### Archives

- **`Archives.vue`** (`/dashboard/archives`) : Affiche les documents officiels (PDF) et l'historique des travaux (incidents résolus). Accessible par les rôles : Proprio, Syndic.
- **`AjoutArchive.vue`** (`/dashboard/ajout-archives`) : Formulaire d'upload d'un document PDF (titre, fichier). Accessible par le rôle : Syndic.

#### Profil et utilisateurs

- **`Profil.vue`** (`/dashboard/profil`) : Affiche les informations personnelles de l'utilisateur (nom, email, téléphone, etc.) et un bouton de déconnexion. Accessible par tous les rôles.
- **`Voisins.vue`** (`/dashboard/voisins`) : Annuaire des résidents ayant accepté de partager leurs contacts. Accessible par les rôles : Résident, Proprio, Syndic.
- **`AjoutCopro.vue`** (`/dashboard/ajout-copro`) : Formulaire de création d'une nouvelle copropriété (nom, adresse, code postal, ville). Accessible par le rôle : Syndic.
- **`AjoutUtilisateur.vue`** (`/dashboard/ajout-utilisateur`) : Formulaire d'ajout d'un résident ou propriétaire (nom, email, téléphone, numéro d'appartement, mot de passe provisoire). Accessible par le rôle : Syndic.

#### Pages d'erreur

- **`Erreur404.vue`** (catch-all) : Page affichée lorsqu'aucune route ne correspond à l'URL demandée.

## Flux de données typiques

**1. Connexion utilisateur**
`LandingPage` → `Connexion.vue` → `seConnecter()` (store) → API → mise à jour de `etat.user`, `etat.role`, `etat.coproActive` → `Dashboard.vue` → `Acceuil.vue`

**2. Signalement d'un incident**
`Incidents.vue` → `BoutonAjouterIncident` → `AjoutIncident.vue` → `ajouterIncident()` (store) → API → redirection vers `/dashboard/incidents`

**3. Création d'un appel d'offre à partir d'un incident**
`IncidentPourListe.vue` (syndic) → `BoutonMettreEnAppelOffre` → `AjoutAppelOffre.vue` (avec `?incident=id`) → préremplissage automatique du titre et de la description → `ajouterAppelOffre()` (store) → API

**4. Vote pour prioriser un incident**
`IncidentPourListe.vue` (propriétaire) → `BoutonPrioriserIncident` → `VotePrioriteIncident()` (store) → API → mise à jour de l'affichage

**5. Dépôt d'un devis**
`AppelOffreArtisan.vue` → `BoutonAjouterDevis` → `AjoutDevis.vue/:appel` → `ajouterDevis()` (store) → API (upload PDF)

**6. Vote d'un devis (propriétaire)**
`Devis.vue` (proprio) → sélection d'un devis + validation → `voterDevis()` (store) → API → mise à jour des votes

**7. Consultation des classements (syndic)**
`Devis.vue` (syndic) → `recupererDevis()` (store) → API → tri par nombre de votes décroissant → affichage du classement

## Styles et charte graphique

**Couleurs :**
- Marron foncé (`#996633`) : utilisé pour les textes (classe `.marronf`), le menu latéral et les survols
- Marron clair (`#D4B291`) : utilisé pour les fonds des cartes et les boutons principaux (classe `.marronc` ou `.carre-marronc`)
- Blanc cassé (`#fffbf3`) : fond général de l'application
- Blanc (`#ffffff`) : texte sur fond marron (classe `.blanc`)

**Polices :**
- `.font-seasons` : police "Seasons" utilisée pour les titres
- `.font-serif` : police "DM Serif Display" utilisée pour le corps de texte
- `.font-alatsi` : police "Alatsi" utilisée pour certains textes spécifiques

**Classes utilitaires courantes :**
- `.centre` : centre le texte (`text-align: center`)
- `.aligner` : conteneur flex avec espacement et centrage (`display: flex`, `gap: 1.5rem`, `justify-content: center`)

**Responsive :**
L'application est responsive avec un breakpoint principal à 768px. Les cartes passent d'une disposition en ligne à une disposition en colonne. Les tailles de police et les marges sont réduites.

## Gestion des accès par rôle

Le store contient `etat.role` qui détermine ce que l'utilisateur peut voir.

**Rôles existants :**
- `"resident"` : Résident - peut signaler des incidents, voir les annonces et l'annuaire
- `"proprio"` : Propriétaire - peut voter pour les devis, prioriser les incidents, accéder aux archives
- `"syndic"` : Syndic - gère les copropriétés, les appels d'offres, les annonces, les archives
- `"entreprise"` : Entreprise - peut répondre aux appels d'offres et déposer des devis

**Exemple d'utilisation dans un template :**

```html
<div v-if="etat.role === 'syndic'">
  <!-- Contenu réservé aux syndics -->
</div>
```