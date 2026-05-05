<div>
    <h1 align="center">Université Nice Côte d'Azur</h1>
    <h2>Projet SLE : Ma Résidence en Main</h2>
    <h3>Reese Dode</h3>
    <h3>Maëlle Robert</h3>
    <h3>Maxime Santarelli</h3>
    <h3>Louis Ciebiera</h3>
</div>

<br>

## Sommaire 

- [Documentation du Frontend](./app/README.md)
- [Documentation du Backend](./api/README.md)

<br>

## Démarrage

**> Via lignes de commande**

Téléchargement du projet
```shell
git clone https://gitlab.sjeannin.com/2026/10/ma-residence-en-main/-/tree/main
```

Installation de la Base de donnée d'essaie
```shell
mysql -u root -p < maresidenceenmain.sql
```

Lancement du server php (à placer dans le dossier du projet)
```shell
php -S localhost:8000 -t public
# Commande différente en fonction de l'OS.
sudo systemctl start mysql 
```

Lancement du server Vue.js (Node js)
Installer les dépendances : [tutoriel](https://cli.vuejs.org/guide/installation.html)
```shell
cd app
npm run dev
```


**> En utilisant XAMPP**
Téléchargement du projet
```shell
cd /XAMPP/htdocs
# MacOS : cd /Application/XAMPP/htdocs
git clone https://gitlab.sjeannin.com/2026/10/ma-residence-en-main.git
cd ma-residence-en-main
```

Intaller la base de données `maresidenceenmain.sql` via PhpMyAdmin.

Activer le server php et MySql depuis l'interface XAMPP

Lancement du server Vue.js (Node js)
Installer les dépendances : [tutoriel](https://cli.vuejs.org/guide/installation.html)
```shell
cd app
npm run dev
```
Pour tester les profils que nous avons déjà créer il faut chercher l'email dans la table `utilisateurs` et le mot de passe est `beelouis`.

<br>

## Contact


- [reese.dode@etu.univ-cotedazur.fr](mailto:reese.dode@etu.univ-cotedazur.fr)

    \> Github : [github.com/Reese06](https://github.com/Reese06)

---

- [maelle.robert@etu.univ-cotedazur.fr](mailto:maelle.robert@etu.univ-cotedazur.fr)

    \> Github : [github.com/Maelleuuhh](https://github.com/Maelleuuhh)

---

- [maxime.santarelli@etu.univ-cotedazur.fr](mailto:maxime.santarelli@etu.univ-cotedazur.fr)

    \> Site personnel : [sntrl.dev](https://sntrl.dev) 

    \> Github : [github.com/Xk04](https://github.com/Xk04)

---

- [louis.ciebiera@etu.univ-cotedazur.fr](mailto:louis.ciebiera@etu.univ-cotedazur.fr)

    \> Github : [github.com/Louiscieb](https://github.com/Louiscieb)


(ceci n'est surtout pas une pub)