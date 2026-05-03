# ` Backend - Ma Résidence en Main `

[![PHP Version](https://img.shields.io/badge/PHP-8.0%2B-blue.svg)](https://www.php.net/)

[Retour](../README.md)

## Description

Ce backend PHP est une api ayant servant de Gate away entre l'utilisateur (côté frontend) et la base de données (MySql : contenant la logique du projet).
D'un point de vue technique, cette passerelle communique par fichier Json.

Son rôle est de maintenir une sécurité : gestion de droits, vérification des entrées de l'utilisateur ; afin de fournir les ressources demandées.

En résumé le backend joue le rôle d'intermédiaire entre l'application web et la base de données dans l'objectif de fournir sans encombre des données aux clients.


## Table des matières

- [Installation](#installation)
- [Configuration](#configuration-du-port)
- [Structure du projet](#structure-du-backend)
- [Utilisation](#utilisation)
  - [Démarrage du serveur](#démarrage-du-serveur)
  - [Endpoints disponibles](#endpoints-disponibles)
- [Détails des classes](#détails-des-classes)


## Installation

### 1. Cloner le repository

```bash
git clone https://gitlab.sjeannin.com/2026/10/ma-residence-en-main/-/tree/main
```

### 2. Configuration de la base de données

```bash
# Créer la base de données
mysql -u root -p < database/schema.sql
```

## Configuration du port

Vous pouvez utiliser le fichier `.env.local` pour configurer le port du backend :

```env
VITE_API_BASE_URL
```

## Structure du backend

```
.
├── api/
│   ├── core/
│   │   ├── database/
│   │   │   └── DataQuery.php
│   │   │   └── Database.php
│   │   │   └── QueryBuilder.php
│   │   ├── middleware/
│   │   │   └── Error.php
│   │   │   └── Json.php
│   │   │   └── Security.php
│   │   ├── models/
│   │   │   └── Cookie.php
│   │   │   └── Request.php
│   │   │   └── User.php
│   │   └── services/
│   │       └── App.php
│   │       └── Auth.php
│   │       └── Router.php
│   └── public/
│       └── index.php
│       └── .htaccess
├── README.md
├── app/
.
.
.
```

## Utilisation

### Démarrage du serveur

#### Serveur PHP intégré (développement)

```bash
php -S localhost:8000 -t public
```

#### Backend & Frontend

Configurez `vite.config.js` de façon à ce que le proxy pointe vers le port du dossier `api/public/`.
Exemple :

```js
// app/vite.config.js
import { defineConfig } from "vite";
import vue from "@vitejs/plugin-vue";

export default defineConfig(({ mode }) => {
  // MODIFIER le fichier .env.local pour configurer le bon port les guyzz !
  // avec la ligne : VITE_API_BASE_URL=http://localhost:[le bon port]/public
  const apiUrl = process.env.VITE_API_BASE_URL;

  return {
    plugins: [vue()],

    server: {
      proxy: {
        "/api": {
          target: apiUrl,
          changeOrigin: true,
          secure: false,
        },
      },
    },
  };
});
```

## Détails des classes

> ### Dossier : *database/*

 Database :

    - Utilisation de PDO pour se connecter à MySql (maria-db).
    - méthodes fetch, fecthAll (pour effectuer les requêtes).
 
 QueryBuilder

    - Ensembles de fontions basées sur le design pattern Fluent Interface.
    - Objectif : fluidifier le code de DataQuery.

 DataQuery

    - Mediateur permettant de centraliser les dépendances de la bdd.
    - Dépend de `Database` et `QueryBuilder`.

 > ### Dossier : *middleware/*

 Error :

    - Méthode pour renvoyer un json d'erreur au frontend
    - DEV MODE : mode de débug php disponible (à enlever en prod)
 
 Json :

    - Header Json -> array.
    - array -> Header Json.
    - Méthodes pour simplifer le code du `Router`.

 Security :

    - La méthode sanitize permet de prévenir des injections.
    - Méthodes plus spécifiques : nettoyage d'email, mots de passe, ...

> ### Dossier : *models/*

 Cookie :

    - Contient un token de session.
    - Méthode pour set up le cookie de l'utilisateur.
 
 User :

    - Classe tampon qui permet de stocker temporairement les data utilisateur.
    - Permet de limiter le nombre d'appel Sql.

 Request :

    - Permet de récupérer les caractéristiques d'une requête en toute sécurité.
    - Utilisation de Security::sanitize().

> ### Dossier : *services/*

 App :

    - Design Pattern Pipeline pour automatiser la communication.
    - Requête -> Auth -> User -> Router -> Json::send()
 
 Auth :

    - Ensemble de méthodes permettant de déterminer l'identité de l'utilisateur.
    - Méthodes : connection / login /signup

 Router :

    - Mediateur qui centralise toutes les intéractions entre la db et l'utilisateur.
    - Appel Sql via DataQuery.
