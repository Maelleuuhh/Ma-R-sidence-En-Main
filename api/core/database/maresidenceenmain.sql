-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1
-- Généré le : mar. 05 mai 2026 à 23:28
-- Version du serveur : 10.4.32-MariaDB
-- Version de PHP : 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de données : `maresidenceenmain`
--

-- --------------------------------------------------------

--
-- Structure de la table `annonces`
--

CREATE TABLE `annonces` (
  `id_annonce` int(11) NOT NULL,
  `titre_annonce` varchar(255) NOT NULL,
  `message_annonce` text NOT NULL,
  `date_mise_en_ligne_annonce` datetime NOT NULL,
  `date_expiration_annonce` datetime NOT NULL,
  `id_copropriete` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `annonces`
--

INSERT INTO `annonces` (`id_annonce`, `titre_annonce`, `message_annonce`, `date_mise_en_ligne_annonce`, `date_expiration_annonce`, `id_copropriete`) VALUES
(1, 'Maintenance annuelle des ascenseurs', 'L’entreprise de maintenance interviendra ce jeudi de 9h à 12h. L’accès aux étages se fera uniquement par les escaliers durant cette période. Merci de votre compréhension.', '2026-04-17 11:51:20', '2026-05-05 23:59:59', 2),
(2, 'Rappel : Tri sélectif et encombrants', 'Nous constatons un relâchement dans le tri des déchets. Merci de respecter les bacs de couleurs et de ne pas entreposer d’encombrants dans les parties communes sous peine de facturation.', '2026-04-17 11:51:20', '2026-05-06 18:00:00', 2),
(3, 'Fête des voisins - 30 Mai', 'La copropriété organise un buffet participatif dans le jardin à partir de 19h. Une feuille d’inscription est disponible à l’accueil pour indiquer ce que vous souhaitez apporter.', '2026-04-17 11:51:20', '2026-05-30 22:00:00', 2),
(4, 'Audit énergétique obligatoire', 'Conformément à la réglementation thermique, un technicien passera dans chaque logement pour évaluer l’isolation. Merci de faciliter l’accès à vos balcons et fenêtres le 15 mai.', '2026-04-17 11:53:19', '2026-05-31 01:00:00', 1),
(5, 'Campagne de dératisation', 'Une intervention de désinsectisation et dératisation des parties communes et des caves aura lieu le 10 mai. Nous vous prions de ne laisser aucun déchet alimentaire dans les couloirs.', '2026-04-17 11:53:19', '2026-06-11 23:00:00', 1),
(6, 'Rappel : Ballons dans le hall', 'Le hall d’entrée n’est pas un terrain d’entraînement. Merci d’utiliser le jardin extérieur pour vos séances de jongles.', '2026-04-17 11:53:19', '2026-07-15 12:00:00', 1),
(7, 'Nissa en Finala', 'Direction la Finale !\nL’OGC Nice tentera de décrocher une 4e Coupe de France Crédit Agricole, le vendredi 22 mai 2026 au Stade de France\nISSA NISSA ❤️🖤 !!!', '2026-05-04 14:39:02', '2026-05-23 00:00:00', 2);

-- --------------------------------------------------------

--
-- Structure de la table `appels_offres`
--

CREATE TABLE `appels_offres` (
  `id_appel_offre` int(11) NOT NULL,
  `titre_appel_offre` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `date_mise_en_ligne` datetime NOT NULL DEFAULT current_timestamp(),
  `date_expiration` datetime NOT NULL,
  `secteur_activité_recherche` int(11) DEFAULT NULL,
  `id_copropriete` int(11) NOT NULL,
  `num_incident` int(11) NOT NULL,
  `id_devis_choisi` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `appels_offres`
--

INSERT INTO `appels_offres` (`id_appel_offre`, `titre_appel_offre`, `description`, `date_mise_en_ligne`, `date_expiration`, `secteur_activité_recherche`, `id_copropriete`, `num_incident`, `id_devis_choisi`) VALUES
(1, 'Remplacement néons parking', 'Recherche électricien pour remplacement de 8 néons industriels au niveau -1. Accès par badge syndic.', '2026-04-17 11:38:20', '2026-05-17 12:00:00', 2, 1, 6, NULL),
(2, 'Réparation blocage ventouse porte', 'La porte principale ne se verrouille plus. Diagnostic et réparation du système magnétique requis.', '2026-04-17 11:38:20', '2026-05-10 18:00:00', 5, 1, 7, NULL),
(3, 'Recherche de fuite et reprise plafond', 'Suite infiltration toit terrasse, expertise nécessaire pour localiser la fuite et devis pour peinture plafond couloir.', '2026-04-17 11:38:20', '2026-06-01 09:00:00', 5, 2, 8, NULL);

-- --------------------------------------------------------

--
-- Structure de la table `archives`
--

CREATE TABLE `archives` (
  `id_archive` int(11) NOT NULL,
  `titre_archive` varchar(255) NOT NULL,
  `date` date NOT NULL,
  `url_fichier` varchar(255) NOT NULL,
  `id_conseil_syndical` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `archives`
--

INSERT INTO `archives` (`id_archive`, `titre_archive`, `date`, `url_fichier`, `id_conseil_syndical`) VALUES
(1, 'PV Assemblée Générale 2025', '2025-06-15', '/devis/cdc.pdf', 1),
(2, 'Rapport financier T4 2025', '2026-01-10', '/devis/cdc.pdf', 2),
(3, 'Contrat maintenance ascenseur', '2025-12-01', '/devis/cdc.pdf', 3),
(4, 'PV Assemblée Générale 2025', '2025-07-01', '/devis/cdc.pdf', 5),
(5, 'Plan de rénovation de la pelouse', '2026-02-20', '/devis/cdc.pdf', 6),
(6, 'Règlement intérieur de la Fan Zone', '2026-03-15', '/devis/cdc.pdf', 5);

-- --------------------------------------------------------

--
-- Structure de la table `conseil_syndical`
--

CREATE TABLE `conseil_syndical` (
  `id_conseil_syndical` int(11) NOT NULL,
  `id_copropriete` int(11) NOT NULL,
  `num_proprietaire` int(11) NOT NULL,
  `id_syndic` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `conseil_syndical`
--

INSERT INTO `conseil_syndical` (`id_conseil_syndical`, `id_copropriete`, `num_proprietaire`, `id_syndic`) VALUES
(1, 2, 5, 1),
(2, 2, 6, 1),
(3, 2, 7, 1),
(4, 2, 8, 1),
(5, 1, 19, 2),
(6, 1, 20, 2);

-- --------------------------------------------------------

--
-- Structure de la table `coproprietes`
--

CREATE TABLE `coproprietes` (
  `id_copropriete` int(11) NOT NULL,
  `nom_copropriete` varchar(255) NOT NULL,
  `num_rue` int(11) NOT NULL,
  `nom_rue` varchar(255) NOT NULL,
  `suffixe` enum('b','t','') NOT NULL,
  `code_postal` int(5) UNSIGNED ZEROFILL NOT NULL,
  `ville` varchar(255) NOT NULL,
  `id_syndic` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `coproprietes`
--

INSERT INTO `coproprietes` (`id_copropriete`, `nom_copropriete`, `num_rue`, `nom_rue`, `suffixe`, `code_postal`, `ville`, `id_syndic`) VALUES
(1, 'Résidence des aiglons', 177, 'Route de Grenoble', '', 06200, 'Nice', 2),
(2, 'Campus Valrose', 28, 'Avenue de Valrose', '', 06000, 'Nice', 1),
(3, 'Neverland', 5420, 'Lindley Avenue', '', 06067, 'Los Angeles', 3),
(10, 'test', 5, 'jhfjlsqfhjlq', '', 06544, 'kfhlsjfhlj', 2),
(11, 'test2', 2, 'rue de deux', 'b', 06222, 'Deux', 2);

-- --------------------------------------------------------

--
-- Structure de la table `devis`
--

CREATE TABLE `devis` (
  `id_devis` int(11) NOT NULL,
  `titre_devis` varchar(255) NOT NULL,
  `message` text DEFAULT NULL,
  `url_devis` varchar(255) NOT NULL,
  `id_entreprise` int(11) NOT NULL,
  `id_appel_offre` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `devis`
--

INSERT INTO `devis` (`id_devis`, `titre_devis`, `message`, `url_devis`, `id_entreprise`, `id_appel_offre`) VALUES
(6, 'Devis Serrurerie - Précision Argent', 'Je peux ajuster la ventouse magnétique avec une précision chirurgicale. Pas besoin d\'outils.', 'devis/cdc.pdf', 14, 2),
(7, 'Devis Maçonnerie & Finitions', 'Je traiterai l\'infiltration et je referai le plafond. Ce sera une véritable œuvre d\'art.', 'devis/69fa0df81d104.pdf', 9, 3),
(8, 'Devis Démolition/Réparation', 'MOI RÉPARER MUR. MOI PAS CASSER PLUS. PROMIS.', 'devis/cdc.pdf', 13, 3),
(13, 'Devis Électricité - Luminosité Max', 'Je m\'occupe de remettre du courant et de changer les néons. Ça va briller comme sous les projecteurs !', '/devis/69fa3333bee5a.pdf', 16, 1),
(14, 'Devis recherche de fuite', 'devis recherche de fuite. Travaille sérieux', '/devis/69fa4bfbd7e76.pdf', 11, 3);

-- --------------------------------------------------------

--
-- Structure de la table `entreprises`
--

CREATE TABLE `entreprises` (
  `id_entreprise` int(11) NOT NULL,
  `nom_entreprise` varchar(255) NOT NULL,
  `ville` varchar(255) NOT NULL,
  `code_postal` int(5) UNSIGNED ZEROFILL NOT NULL,
  `responsable` int(11) NOT NULL,
  `secteur_activité_principal` int(11) DEFAULT NULL,
  `secteur_activité_second` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `entreprises`
--

INSERT INTO `entreprises` (`id_entreprise`, `nom_entreprise`, `ville`, `code_postal`, `responsable`, `secteur_activité_principal`, `secteur_activité_second`) VALUES
(9, 'La Joconde Bâtiment', 'Nice', 06000, 9, 4, 5),
(10, 'Tournesol Déco', 'Antibes', 06600, 10, 4, 9),
(11, 'Sixtine Rénovation', 'Cannes', 06400, 11, 4, 5),
(12, 'Ratatouille Hygiène', 'Beausoleil', 06240, 12, 6, 9),
(13, 'Hulk Démolition', 'Nice', 06300, 13, 5, 6),
(14, 'Edward Jardins d\'Argent', 'Grasse', 06130, 14, 8, 3),
(15, 'Splinter Assainissement', 'Cagnes-sur-Mer', 06800, 15, 6, 3),
(16, 'Cloclo Électricité', 'Menton', 06500, 16, 2, 9),
(17, 'Haram Football Pro', 'Nice', 06300, 24, 5, 3);

-- --------------------------------------------------------

--
-- Structure de la table `incidents`
--

CREATE TABLE `incidents` (
  `num_incident` int(11) NOT NULL,
  `titre` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `url_photo` varchar(255) DEFAULT NULL,
  `statut` enum('résolu','non traité','annulé','en cours') NOT NULL DEFAULT 'non traité',
  `date_signalement` datetime NOT NULL DEFAULT current_timestamp(),
  `id_copropriete` int(11) NOT NULL,
  `celui_qui_signale` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `incidents`
--

INSERT INTO `incidents` (`num_incident`, `titre`, `description`, `url_photo`, `statut`, `date_signalement`, `id_copropriete`, `celui_qui_signale`) VALUES
(6, 'Panne d\'éclairage sous-sol', 'Plusieurs néons sont grillés au niveau -1 du parking, zone box 9 3/4. Visibilité très réduite.', '/incidents/eclairagesoussol.jpg', 'en cours', '2026-04-04 10:57:02', 1, 3),
(7, 'Porte d\'entrée ne ferme plus', 'La ventouse magnétique de la porte principale est encrassée, la porte reste ouverte après passage.', '/incidents/porteentrre.jpg', 'en cours', '2026-05-01 10:57:02', 1, 4),
(8, 'Infiltration d\'eau plafond', 'Trace d\'humidité importante constatée dans le couloir du 2ème étage, provenant probablement du toit terrasse.', '/incidents/infiltration.jpg', 'en cours', '2026-04-27 10:57:02', 2, 1),
(9, 'Interphone défectueux', 'Le module extérieur ne sonne plus chez les résidents, impossible d\'ouvrir à distance.', '/incidents/interphone.jpg', 'résolu', '2026-03-28 06:40:02', 2, 2),
(10, 'Fuite sur vanne générale', 'Goutte à goutte important constaté sur l\'arrivée d\'eau froide dans le local technique.', '/incidents/localtechnique.jpg', 'annulé', '2026-04-10 10:57:02', 2, 1),
(11, 'L\'éclairage du parking de fonctionne plus', 'L\'éclairage du parking de fonctionne plus depuis ce matin. C\'est urgent s\'il vous plaît.', '/incidents/eclairagesoussol.jpg', 'en cours', '2026-05-04 14:57:15', 2, 5),
(18, 'Porte de l\'immeuble vandalisé', 'Ce matin en partant faire mon footing, je suis tombé sur la porte d\'entrée qui a été vendalisé avec des cailloux.', '/incidents/69f9f6a88b67e.png', 'non traité', '2026-05-05 15:54:48', 2, 8);

-- --------------------------------------------------------

--
-- Structure de la table `logements`
--

CREATE TABLE `logements` (
  `num_logement` int(11) NOT NULL,
  `proprietaire` int(11) DEFAULT NULL,
  `locataire` int(11) DEFAULT NULL,
  `id_copropriete` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `logements`
--

INSERT INTO `logements` (`num_logement`, `proprietaire`, `locataire`, `id_copropriete`) VALUES
(1, NULL, 32, 1),
(7, 35, NULL, 1),
(101, 19, 3, 1),
(102, 20, 4, 1),
(201, 5, 1, 2),
(202, 6, 2, 2),
(203, 7, NULL, 2),
(204, 8, NULL, 2),
(301, 34, NULL, 10);

-- --------------------------------------------------------

--
-- Structure de la table `proprietaires`
--

CREATE TABLE `proprietaires` (
  `id_proprietaire` int(11) NOT NULL,
  `partager_contact` tinyint(1) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `proprietaires`
--

INSERT INTO `proprietaires` (`id_proprietaire`, `partager_contact`) VALUES
(5, 1),
(6, 1),
(7, 1),
(8, 1),
(19, 1),
(20, 1),
(34, 0),
(35, 0);

-- --------------------------------------------------------

--
-- Structure de la table `residents`
--

CREATE TABLE `residents` (
  `id_resident` int(11) NOT NULL,
  `partager_contact` tinyint(1) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `residents`
--

INSERT INTO `residents` (`id_resident`, `partager_contact`) VALUES
(1, 1),
(2, 0),
(3, 1),
(4, 0),
(32, 0);

-- --------------------------------------------------------

--
-- Structure de la table `secteurs_activite`
--

CREATE TABLE `secteurs_activite` (
  `id_secteur_activite` int(11) NOT NULL,
  `nom_du_secteur` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `secteurs_activite`
--

INSERT INTO `secteurs_activite` (`id_secteur_activite`, `nom_du_secteur`) VALUES
(1, 'Plomberie'),
(2, 'Electricité'),
(3, 'Serrurerie'),
(4, 'Peinture'),
(5, 'Maçonnerie'),
(6, 'Nettoyage'),
(7, 'Ascenseur'),
(8, 'Jardinage'),
(9, 'Autre');

-- --------------------------------------------------------

--
-- Structure de la table `syndic`
--

CREATE TABLE `syndic` (
  `id_syndic` int(11) NOT NULL,
  `nom_syndic` varchar(255) NOT NULL,
  `ville` varchar(255) NOT NULL,
  `code_postal` int(5) UNSIGNED ZEROFILL NOT NULL,
  `id_responsable` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `syndic`
--

INSERT INTO `syndic` (`id_syndic`, `nom_syndic`, `ville`, `code_postal`, `id_responsable`) VALUES
(1, 'Promenade des Syndics', 'Nice', 06200, 17),
(2, 'Syndic-at de la Paix', 'Antibes', 06600, 18),
(3, 'Syndic Thriller', 'Saint Laurent du Var', 06700, 27);

-- --------------------------------------------------------

--
-- Structure de la table `utilisateurs`
--

CREATE TABLE `utilisateurs` (
  `id` int(11) NOT NULL,
  `nom` varchar(255) NOT NULL,
  `prenom` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `mot_de_passe` varchar(255) NOT NULL,
  `telephone` varchar(20) NOT NULL,
  `date_de_naissance` date NOT NULL,
  `role` varchar(255) DEFAULT NULL,
  `session` text DEFAULT NULL,
  `date_session` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `utilisateurs`
--

INSERT INTO `utilisateurs` (`id`, `nom`, `prenom`, `email`, `mot_de_passe`, `telephone`, `date_de_naissance`, `role`, `session`, `date_session`) VALUES
(1, 'Griezmann', 'Antoine', 'antoine.griezmann@atletico.es', '$argon2id$v=19$m=65536,t=4,p=1$ekw2NmV1bE1pRDY5QTFGdA$o3EIFi5rUPaOqAURe6mg6r++uhOnU2m5iiBcigf6PaI', '0715072018', '1991-03-21', 'resident', NULL, NULL),
(2, 'Mbappé', 'Kylian', 'k.mbappe@president.fr', '$argon2id$v=19$m=65536,t=4,p=1$ekw2NmV1bE1pRDY5QTFGdA$o3EIFi5rUPaOqAURe6mg6r++uhOnU2m5iiBcigf6PaI', '0611223344', '1998-12-20', 'resident', NULL, NULL),
(3, 'Potter', 'Harry', 'harry.potter@poudlard.com', '$argon2id$v=19$m=65536,t=4,p=1$ekw2NmV1bE1pRDY5QTFGdA$o3EIFi5rUPaOqAURe6mg6r++uhOnU2m5iiBcigf6PaI', '0788990011', '1980-07-31', 'resident', NULL, NULL),
(4, 'Zidane', 'Zinedine', 'zizou@legende.fr', '$argon2id$v=19$m=65536,t=4,p=1$ekw2NmV1bE1pRDY5QTFGdA$o3EIFi5rUPaOqAURe6mg6r++uhOnU2m5iiBcigf6PaI', '0610101010', '1972-06-23', 'resident', NULL, NULL),
(5, 'Dode', 'Reese', 'reese.dode@etu.unice.fr', '$argon2id$v=19$m=65536,t=4,p=1$ekw2NmV1bE1pRDY5QTFGdA$o3EIFi5rUPaOqAURe6mg6r++uhOnU2m5iiBcigf6PaI', '0628032005', '2005-03-28', 'proprio', NULL, NULL),
(6, 'Robert', 'Maëlle', 'maelle.robert@etu.unice.fr', '$argon2id$v=19$m=65536,t=4,p=1$ekw2NmV1bE1pRDY5QTFGdA$o3EIFi5rUPaOqAURe6mg6r++uhOnU2m5iiBcigf6PaI', '0717122005', '2005-12-17', 'proprio', NULL, NULL),
(7, 'Santarelli', 'Maxime', 'maxime.santarelli@etu.unice.fr', '$argon2id$v=19$m=65536,t=4,p=1$ekw2NmV1bE1pRDY5QTFGdA$o3EIFi5rUPaOqAURe6mg6r++uhOnU2m5iiBcigf6PaI', '0523022005', '2005-02-23', 'proprio', NULL, NULL),
(8, 'Ciebiera', 'Louis', 'louis.ciebiera@etu.unice.fr', '$argon2id$v=19$m=65536,t=4,p=1$ekw2NmV1bE1pRDY5QTFGdA$o3EIFi5rUPaOqAURe6mg6r++uhOnU2m5iiBcigf6PaI', '0413072004', '2004-07-13', 'proprio', '3d1524c470b7d3fe2931151355775e66675dfeb4c566a192a5377abf318cbbe0', '2026-06-04 22:21:13'),
(9, 'DeVinci', 'Leonard', 'leonard.devinci@renaissance.it', '$argon2id$v=19$m=65536,t=4,p=1$ekw2NmV1bE1pRDY5QTFGdA$o3EIFi5rUPaOqAURe6mg6r++uhOnU2m5iiBcigf6PaI', '0614520000', '1452-04-15', 'entreprise', NULL, NULL),
(10, 'VanGogh', 'Vincent', 'vincent.vangogh@peinture.nl', '$argon2id$v=19$m=65536,t=4,p=1$ekw2NmV1bE1pRDY5QTFGdA$o3EIFi5rUPaOqAURe6mg6r++uhOnU2m5iiBcigf6PaI', '0618530000', '1853-03-30', 'entreprise', NULL, NULL),
(11, 'Ange', 'Michel', 'michel.ange@chapelle.it', '$argon2id$v=19$m=65536,t=4,p=1$ekw2NmV1bE1pRDY5QTFGdA$o3EIFi5rUPaOqAURe6mg6r++uhOnU2m5iiBcigf6PaI', '0614750000', '1475-03-06', 'entreprise', NULL, NULL),
(12, 'Ratatouille', 'Remi', 'remi.ratatouille@gusteau.fr', '$argon2id$v=19$m=65536,t=4,p=1$ekw2NmV1bE1pRDY5QTFGdA$o3EIFi5rUPaOqAURe6mg6r++uhOnU2m5iiBcigf6PaI', '0600000789', '2007-06-29', 'entreprise', NULL, NULL),
(13, 'Banner', 'Bruce', 'bruce.banner@avengers.com', '$argon2id$v=19$m=65536,t=4,p=1$ekw2NmV1bE1pRDY5QTFGdA$o3EIFi5rUPaOqAURe6mg6r++uhOnU2m5iiBcigf6PaI', '0699999999', '1962-05-10', 'entreprise', NULL, NULL),
(14, 'Argent', 'Edward', 'edward.argent@mail.com', '$argon2id$v=19$m=65536,t=4,p=1$ekw2NmV1bE1pRDY5QTFGdA$o3EIFi5rUPaOqAURe6mg6r++uhOnU2m5iiBcigf6PaI', '0612345678', '1990-12-07', 'entreprise', NULL, NULL),
(15, 'Splinter', 'Maitre', 'maitre.splinter@egouts.ny', '$argon2id$v=19$m=65536,t=4,p=1$ekw2NmV1bE1pRDY5QTFGdA$o3EIFi5rUPaOqAURe6mg6r++uhOnU2m5iiBcigf6PaI', '0604040404', '1984-05-01', 'entreprise', NULL, NULL),
(16, 'Francois', 'Claude', 'claude.francois@cloclo.fr', '$argon2id$v=19$m=65536,t=4,p=1$ekw2NmV1bE1pRDY5QTFGdA$o3EIFi5rUPaOqAURe6mg6r++uhOnU2m5iiBcigf6PaI', '0622114433', '1939-02-01', 'entreprise', NULL, NULL),
(17, 'Ronaldo', 'Cristiano', 'cristiano.ronaldo@smadere.pt', '$argon2id$v=19$m=65536,t=4,p=1$ekw2NmV1bE1pRDY5QTFGdA$o3EIFi5rUPaOqAURe6mg6r++uhOnU2m5iiBcigf6PaI', '0607070707', '1985-02-05', 'syndic', NULL, NULL),
(18, 'Messi', 'Lionel', 'lionel.messi@barca.es', '$argon2id$v=19$m=65536,t=4,p=1$ekw2NmV1bE1pRDY5QTFGdA$o3EIFi5rUPaOqAURe6mg6r++uhOnU2m5iiBcigf6PaI', '0610101010', '1987-06-24', 'syndic', NULL, NULL),
(19, 'Haaland', 'Erling', 'erling.haaland@cyborg.uk', '$argon2id$v=19$m=65536,t=4,p=1$ekw2NmV1bE1pRDY5QTFGdA$o3EIFi5rUPaOqAURe6mg6r++uhOnU2m5iiBcigf6PaI', '0609090909', '2000-07-21', 'proprio', NULL, NULL),
(20, 'Neymar', 'Junior', 'neymar.jr@futbol.br', '$argon2id$v=19$m=65536,t=4,p=1$ekw2NmV1bE1pRDY5QTFGdA$o3EIFi5rUPaOqAURe6mg6r++uhOnU2m5iiBcigf6PaI', '0610001000', '1992-03-05', 'proprio', NULL, NULL),
(21, 'Jackson', 'Michael', 'michael.jackson@heehee.com', '$argon2id$v=19$m=65536,t=4,p=1$ekw2NmV1bE1pRDY5QTFGdA$o3EIFi5rUPaOqAURe6mg6r++uhOnU2m5iiBcigf6PaI', '0629082009', '1958-08-29', NULL, NULL, NULL),
(24, 'Simeone', 'Diego', 'diego.simeone@foot.ball', '$argon2id$v=19$m=65536,t=4,p=1$SlVsWDdSM1hKZzk5VkRvWQ$W4hCdS0aTViIMHz0S2TSO/I/2bZgqSSf6hcBdFTtGlQ', '0000000000', '1970-04-28', 'entreprise', NULL, NULL),
(27, 'Jean', 'Billie', 'billie.jean@heehee.com', '$argon2id$v=19$m=65536,t=4,p=1$dGdwcFdEYkozbFdxTi83Mg$LEwz5gqqkpY8XtNzjhf/kuNhgwfhz7+nF8RhLSy3nfs', '0606060606', '1983-01-02', 'syndic', NULL, NULL),
(32, 'Puel', 'Claude', 'claude.puel@ogcnice.com', '$argon2id$v=19$m=65536,t=4,p=1$d3VvMm5lU25BeXI1L1A2aA$LYflBS/HNseNQnAqijx09GjZ649kChTyGlpi3cMiTu0', '0606060606', '1961-01-01', 'resident', NULL, NULL),
(34, 'Jeannin', 'Monsieur', 'adresse.prof@email.dnd', '$argon2id$v=19$m=65536,t=4,p=1$a3dDcDRiODUxZzcyYnczdg$ha1YXMxD4wI7TAepgGJtGZZMNdIo1+4AK3HIMonfhvI', '1234567890', '0001-01-01', 'proprio', NULL, NULL),
(35, 'Santarelli', 'Max', 'max@email.com', '$argon2id$v=19$m=65536,t=4,p=1$UGc3TkZBUEFmdVZUdUM4Qw$Om6XDiRvcQQKFyKiDoL2WNBaKLdlmD2UhQAVJDIbAdQ', '0000000000', '2000-01-01', 'proprio', NULL, NULL);

-- --------------------------------------------------------

--
-- Structure de la table `votes`
--

CREATE TABLE `votes` (
  `id_proprietaire` int(11) NOT NULL,
  `id_devis` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `votes`
--

INSERT INTO `votes` (`id_proprietaire`, `id_devis`) VALUES
(5, 8),
(6, 7),
(8, 7),
(19, 6),
(20, 6),
(20, 13);

-- --------------------------------------------------------

--
-- Structure de la table `votes_incident`
--

CREATE TABLE `votes_incident` (
  `num_incident` int(11) NOT NULL,
  `id_proprietaire` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `votes_incident`
--

INSERT INTO `votes_incident` (`num_incident`, `id_proprietaire`) VALUES
(6, 20),
(7, 19),
(8, 5),
(8, 6),
(8, 7),
(18, 8);

--
-- Index pour les tables déchargées
--

--
-- Index pour la table `annonces`
--
ALTER TABLE `annonces`
  ADD PRIMARY KEY (`id_annonce`),
  ADD KEY `id_copropriete` (`id_copropriete`);

--
-- Index pour la table `appels_offres`
--
ALTER TABLE `appels_offres`
  ADD PRIMARY KEY (`id_appel_offre`),
  ADD KEY `id_copropriete` (`id_copropriete`),
  ADD KEY `num_incident` (`num_incident`),
  ADD KEY `secteur_activité_recherche` (`secteur_activité_recherche`),
  ADD KEY `fk_devis_gagnant` (`id_devis_choisi`);

--
-- Index pour la table `archives`
--
ALTER TABLE `archives`
  ADD PRIMARY KEY (`id_archive`),
  ADD KEY `id_conseil_syndical` (`id_conseil_syndical`);

--
-- Index pour la table `conseil_syndical`
--
ALTER TABLE `conseil_syndical`
  ADD PRIMARY KEY (`id_conseil_syndical`),
  ADD KEY `id_syndic` (`id_syndic`),
  ADD KEY `id_copropriete` (`id_copropriete`),
  ADD KEY `num_proprietaire` (`num_proprietaire`);

--
-- Index pour la table `coproprietes`
--
ALTER TABLE `coproprietes`
  ADD PRIMARY KEY (`id_copropriete`),
  ADD KEY `id_syndic` (`id_syndic`);

--
-- Index pour la table `devis`
--
ALTER TABLE `devis`
  ADD PRIMARY KEY (`id_devis`),
  ADD KEY `id_appel_offre` (`id_appel_offre`),
  ADD KEY `id_entreprise` (`id_entreprise`);

--
-- Index pour la table `entreprises`
--
ALTER TABLE `entreprises`
  ADD PRIMARY KEY (`id_entreprise`),
  ADD KEY `responsable` (`responsable`),
  ADD KEY `entreprises_ibfk_2` (`secteur_activité_second`),
  ADD KEY `secteur_activité_principal` (`secteur_activité_principal`);

--
-- Index pour la table `incidents`
--
ALTER TABLE `incidents`
  ADD PRIMARY KEY (`num_incident`),
  ADD KEY `id_copropriete` (`id_copropriete`),
  ADD KEY `celui_qui_signale` (`celui_qui_signale`);

--
-- Index pour la table `logements`
--
ALTER TABLE `logements`
  ADD PRIMARY KEY (`num_logement`),
  ADD KEY `locataire` (`locataire`),
  ADD KEY `proprietaire` (`proprietaire`),
  ADD KEY `id_copropriete` (`id_copropriete`);

--
-- Index pour la table `proprietaires`
--
ALTER TABLE `proprietaires`
  ADD PRIMARY KEY (`id_proprietaire`);

--
-- Index pour la table `residents`
--
ALTER TABLE `residents`
  ADD PRIMARY KEY (`id_resident`);

--
-- Index pour la table `secteurs_activite`
--
ALTER TABLE `secteurs_activite`
  ADD PRIMARY KEY (`id_secteur_activite`);

--
-- Index pour la table `syndic`
--
ALTER TABLE `syndic`
  ADD PRIMARY KEY (`id_syndic`),
  ADD KEY `fk_syndic_responsable` (`id_responsable`);

--
-- Index pour la table `utilisateurs`
--
ALTER TABLE `utilisateurs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Index pour la table `votes`
--
ALTER TABLE `votes`
  ADD PRIMARY KEY (`id_proprietaire`,`id_devis`),
  ADD KEY `id_devis` (`id_devis`);

--
-- Index pour la table `votes_incident`
--
ALTER TABLE `votes_incident`
  ADD PRIMARY KEY (`num_incident`,`id_proprietaire`),
  ADD KEY `id_proprietaire` (`id_proprietaire`),
  ADD KEY `id_proprietaire_2` (`id_proprietaire`);

--
-- AUTO_INCREMENT pour les tables déchargées
--

--
-- AUTO_INCREMENT pour la table `annonces`
--
ALTER TABLE `annonces`
  MODIFY `id_annonce` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT pour la table `appels_offres`
--
ALTER TABLE `appels_offres`
  MODIFY `id_appel_offre` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT pour la table `archives`
--
ALTER TABLE `archives`
  MODIFY `id_archive` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT pour la table `conseil_syndical`
--
ALTER TABLE `conseil_syndical`
  MODIFY `id_conseil_syndical` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT pour la table `coproprietes`
--
ALTER TABLE `coproprietes`
  MODIFY `id_copropriete` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT pour la table `devis`
--
ALTER TABLE `devis`
  MODIFY `id_devis` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT pour la table `entreprises`
--
ALTER TABLE `entreprises`
  MODIFY `id_entreprise` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT pour la table `incidents`
--
ALTER TABLE `incidents`
  MODIFY `num_incident` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT pour la table `secteurs_activite`
--
ALTER TABLE `secteurs_activite`
  MODIFY `id_secteur_activite` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT pour la table `syndic`
--
ALTER TABLE `syndic`
  MODIFY `id_syndic` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT pour la table `utilisateurs`
--
ALTER TABLE `utilisateurs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=37;

--
-- Contraintes pour les tables déchargées
--

--
-- Contraintes pour la table `annonces`
--
ALTER TABLE `annonces`
  ADD CONSTRAINT `annonces_ibfk_1` FOREIGN KEY (`id_copropriete`) REFERENCES `coproprietes` (`id_copropriete`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Contraintes pour la table `appels_offres`
--
ALTER TABLE `appels_offres`
  ADD CONSTRAINT `appels_offres_ibfk_1` FOREIGN KEY (`id_copropriete`) REFERENCES `coproprietes` (`id_copropriete`) ON UPDATE CASCADE,
  ADD CONSTRAINT `appels_offres_ibfk_2` FOREIGN KEY (`num_incident`) REFERENCES `incidents` (`num_incident`) ON UPDATE CASCADE,
  ADD CONSTRAINT `appels_offres_ibfk_3` FOREIGN KEY (`secteur_activité_recherche`) REFERENCES `secteurs_activite` (`id_secteur_activite`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_devis_gagnant` FOREIGN KEY (`id_devis_choisi`) REFERENCES `devis` (`id_devis`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Contraintes pour la table `archives`
--
ALTER TABLE `archives`
  ADD CONSTRAINT `archives_ibfk_1` FOREIGN KEY (`id_conseil_syndical`) REFERENCES `conseil_syndical` (`id_conseil_syndical`);

--
-- Contraintes pour la table `conseil_syndical`
--
ALTER TABLE `conseil_syndical`
  ADD CONSTRAINT `conseil_syndical_ibfk_1` FOREIGN KEY (`id_syndic`) REFERENCES `syndic` (`id_syndic`),
  ADD CONSTRAINT `conseil_syndical_ibfk_2` FOREIGN KEY (`id_copropriete`) REFERENCES `coproprietes` (`id_copropriete`),
  ADD CONSTRAINT `conseil_syndical_ibfk_3` FOREIGN KEY (`num_proprietaire`) REFERENCES `proprietaires` (`id_proprietaire`);

--
-- Contraintes pour la table `coproprietes`
--
ALTER TABLE `coproprietes`
  ADD CONSTRAINT `coproprietes_ibfk_1` FOREIGN KEY (`id_syndic`) REFERENCES `syndic` (`id_syndic`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Contraintes pour la table `devis`
--
ALTER TABLE `devis`
  ADD CONSTRAINT `devis_ibfk_1` FOREIGN KEY (`id_appel_offre`) REFERENCES `appels_offres` (`id_appel_offre`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `devis_ibfk_2` FOREIGN KEY (`id_entreprise`) REFERENCES `entreprises` (`id_entreprise`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Contraintes pour la table `entreprises`
--
ALTER TABLE `entreprises`
  ADD CONSTRAINT `entreprises_ibfk_1` FOREIGN KEY (`responsable`) REFERENCES `utilisateurs` (`id`),
  ADD CONSTRAINT `entreprises_ibfk_2` FOREIGN KEY (`secteur_activité_second`) REFERENCES `secteurs_activite` (`id_secteur_activite`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `entreprises_ibfk_3` FOREIGN KEY (`secteur_activité_principal`) REFERENCES `secteurs_activite` (`id_secteur_activite`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Contraintes pour la table `incidents`
--
ALTER TABLE `incidents`
  ADD CONSTRAINT `incidents_ibfk_1` FOREIGN KEY (`id_copropriete`) REFERENCES `coproprietes` (`id_copropriete`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `incidents_ibfk_2` FOREIGN KEY (`celui_qui_signale`) REFERENCES `utilisateurs` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Contraintes pour la table `logements`
--
ALTER TABLE `logements`
  ADD CONSTRAINT `logements_ibfk_1` FOREIGN KEY (`locataire`) REFERENCES `residents` (`id_resident`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `logements_ibfk_2` FOREIGN KEY (`proprietaire`) REFERENCES `proprietaires` (`id_proprietaire`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `logements_ibfk_3` FOREIGN KEY (`id_copropriete`) REFERENCES `coproprietes` (`id_copropriete`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Contraintes pour la table `proprietaires`
--
ALTER TABLE `proprietaires`
  ADD CONSTRAINT `proprietaires_ibfk_1` FOREIGN KEY (`id_proprietaire`) REFERENCES `utilisateurs` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Contraintes pour la table `residents`
--
ALTER TABLE `residents`
  ADD CONSTRAINT `residents_ibfk_1` FOREIGN KEY (`id_resident`) REFERENCES `utilisateurs` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Contraintes pour la table `syndic`
--
ALTER TABLE `syndic`
  ADD CONSTRAINT `fk_syndic_responsable` FOREIGN KEY (`id_responsable`) REFERENCES `utilisateurs` (`id`);

--
-- Contraintes pour la table `votes`
--
ALTER TABLE `votes`
  ADD CONSTRAINT `votes_ibfk_1` FOREIGN KEY (`id_devis`) REFERENCES `devis` (`id_devis`) ON UPDATE CASCADE,
  ADD CONSTRAINT `votes_ibfk_2` FOREIGN KEY (`id_proprietaire`) REFERENCES `proprietaires` (`id_proprietaire`) ON UPDATE CASCADE;

--
-- Contraintes pour la table `votes_incident`
--
ALTER TABLE `votes_incident`
  ADD CONSTRAINT `fk_incident_vote` FOREIGN KEY (`num_incident`) REFERENCES `incidents` (`num_incident`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `votes_incident_ibfk_1` FOREIGN KEY (`id_proprietaire`) REFERENCES `proprietaires` (`id_proprietaire`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `votes_incident_ibfk_2` FOREIGN KEY (`num_incident`) REFERENCES `incidents` (`num_incident`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
