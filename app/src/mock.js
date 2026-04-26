// fausse donnée pour Profil.vue
export const mockProfil = {
  nom: "Griezmann",
  prenom: "Antoine",
  email: "antoine.griezmann@champion.fr",
  telephone: "07 21 03 19 91",
  date_de_naissance: "1991-03-21",
  partager_contact: true,
  entreprise: "Atletico de Madrid",
  activite1: "Jardinage",
  activite2: "Nettoyage",
};

//fausse données pour Voisins.vue
export const mockVoisins = [
  {
    id: 4,
    prenom: "Maxime",
    nom: "Santarelli",
    appartement: "F23",
    telephone: "05 02 23 20 05",
    email: "maxime.santarelli@etu.unice.fr",
  },
  {
    id: 1,
    prenom: "Louis",
    nom: "Ciebiera",
    appartement: "J13",
    telephone: "04 13 07 20 04",
    email: "louis.ciebiera@etu.unice.fr",
  },
  {
    id: 3,
    prenom: "Maëlle",
    nom: "Robert",
    appartement: "D17",
    telephone: "07 17 12 20 05",
    email: "maelle.robert@etu.unice.fr",
  },
  {
    id: 2,
    prenom: "Reese",
    nom: "Dode",
    appartement: "M28",
    telephone: "06 28 03 20 05",
    email: "reese.dode@etu.unice.fr",
  },
  {
    id: 7,
    prenom: "Antoine",
    nom: "Griezmann",
    appartement: "M21",
    telephone: "07 15 07 20 18",
    email: "antoine.griezmann@champion.fr",
  },
];

//fausse données pour Annonces.vue
export const mockAnnonces = [
  {
    id: 4,
    titre: "Nissa en Finala",
    message:
      "Le Gym s'est qualifié pour la finale de la Coupe de France, à l'issue d'un gros match contre Strasbourg (0-2).Nice s’est qualifié pour sa première finale de Coupe de France depuis l’édition 2022 où il s’était incliné contre Nantes (0-1). L’OGC Nice devient la neuvième équipe seulement à se qualifier dans plus d’une finale de Coupe de France au 21e siècle après le Paris SG (15), Lyon, Rennes, Auxerre et Marseille (3), et Guingamp, Monaco et Nantes (2)",
    date_mise_en_ligne: "2026-04-23",
    date_expiration: "2026-05-22",
  },
  {
    id: 1,
    titre: "Coupure d'eau",
    message:
      "En raison de travaux sur le réseau principal, l'eau sera coupée dans le bâtiment B ce jeudi de 14h à 16h. Merci de prendre vos dispositions.",
    date_mise_en_ligne: "2026-04-05",
    date_expiration: "2026-12-25",
  },
  {
    id: 2,
    titre: "Fête des voisins",
    message:
      "Rappel ! La fête des voisins aura lieu dans la cour intérieure vendredi prochain. Chacun ramène un petit quelque chose à manger ou à boire !",
    date_mise_en_ligne: "2026-04-06",
    date_expiration: "2026-12-31",
  },

  {
    id: 3,
    titre: "Remplacement Vigik",
    message:
      "Les nouveaux badges d'accès sont disponibles chez le gardien. Veuillez vous présenter avec une pièce d'identité avant la fin du mois.",
    date_mise_en_ligne: "2026-04-07",
    date_expiration: "2027-01-01",
  },
];

// fausse données pour Devis.vue
export const mockDevis = [
  {
    id: 1,
    titre: "Peinture dans le hall d'entrée",
    date_mise_en_ligne: "2026-04-01 10:00:00",
    date_expiration: "2026-05-15 23:59:59",
    choixProprio: 103,
    devis: [
      {
        id: 101,
        titre_devis: "Devis Peinture",
        nom: "De Vinci",
        fichier: "../assets/images/devis/cdc.pdf",
        votes: 2,
      },
      {
        id: 102,
        titre_devis: "Devis peinture hall",
        nom: "Van Gogh",
        fichier: "../assets/images/devis/cdc.pdf",
        votes: 37,
      },
      {
        id: 103,
        titre_devis: "Devis peinture et décoration du hall",
        nom: "Michel-Ange",
        fichier: "../assets/images/devis/cdc.pdf",
        votes: 16,
      },
    ],
  },
  {
    id: 2,
    titre: "Entretien annuel des espaces verts",
    date_mise_en_ligne: "2026-04-10 09:30:00",
    date_expiration: "2026-06-20 18:00:00",
    choixProprio: null,
    devis: [
      {
        id: 201,
        titre_devis: "Devis entretien des espaces verts",
        nom: "Edward Jardin d'argent",
        fichier: "../assets/images/devis/cdc.pdf",
        votes: 20,
      },
      {
        id: 202,
        titre_devis: "Devis entretien et elagage des espaces verts",
        nom: "Hulk Jardin",
        fichier: "../assets/images/devis/cdc.pdf",
        votes: 20,
      },
    ],
  },
  {
    id: 3,
    titre: "Réparation de l'ascenseur",
    date_mise_en_ligne: "2026-04-12 14:15:00",
    date_expiration: "2026-08-30 23:59:59",
    choixProprio: null,
    devis: [
      {
        id: 301,
        titre_devis: "devis réparation express",
        nom: "AscenSoeurs",
        fichier: "../assets/images/devis/cdc.pdf",
        votes: 5,
      },
      {
        id: 302,
        titre_devis: "devis intervention rapide",
        nom: "KONE Ascenseurs",
        fichier: "../assets/images/devis/cdc.pdf",
        votes: 32,
      },
      {
        id: 303,
        titre_devis: "devis réparation ascenseur",
        nom: "Claude François Elec",
        fichier: "../assets/images/devis/cdc.pdf",
        votes: 0,
      },
    ],
  },
  {
    id: 4,
    titre: "Deratisation du local poubelles",
    date_mise_en_ligne: "2026-03-11 11:11:11",
    date_expiration: "2026-11-11 11:11:11",
    choixProprio: null,
    devis: [
      {
        id: 401,
        titre_devis: "Devis deratisation local poubelles",
        nom: "Ratatouille Services",
        fichier: "../assets/images/devis/cdc.pdf",
        votes: 18,
      },
      {
        id: 402,
        titre_devis: "Devis deratisation et désinfection local poubelles",
        nom: "Maitre Splinters",
        fichier: "../assets/images/devis/cdc.pdf",
        votes: 25,
      },
    ],
  },
];

// fausse données pour Incidents.vue
export const mockIncidents = [
  {
    id: 1,
    titre: "Fuite d'eau au parking",
    description:
      "Il y a une flaque d'eau qui s'agrandit au niveau de la place numéro 12 au 1er sous-sol. L'eau semble couler du plafond.",
    date_signalement: "2026-04-20",
    signale_par: "Maxime Santarelli",
    statut: "en cours",
    url_photo: "",
    nb_votes: 2,
  },
  {
    id: 2,
    titre: "Panne de l'ascenseur B",
    description:
      "L'ascenseur du bâtiment B est bloqué au 6ème étage, les portes ne s'ouvrent plus depuis ce matin.",
    date_signalement: "2026-04-23",
    signale_par: "Maëlle Robert",
    statut: "non traité",
    url_photo: "",
    nb_votes: 7,
  },
  {
    id: 3,
    titre: "Ampoule grillée hall d'entrée",
    description:
      "L'ampoule au-dessus des boîtes aux lettres du bâtiment A est morte, il fait très sombre le soir.",
    date_signalement: "2026-04-15",
    signale_par: "Antoine Griezmann",
    statut: "résolu",
    url_photo: "",
    nb_votes: 0,
  },
  {
    id: 4,
    titre: "Porte du local poubelle cassée",
    description:
      "La poignée du local poubelle est arrachée, on ne peut plus fermer la porte correctement.",
    date_signalement: "2026-04-24",
    signale_par: "Louis Ciebiera",
    statut: "annulé",
    url_photo: "",
    nb_votes: 1,
  },
];

// export const mockIncidents = [
//   {
//     id: 1,
//     titre: "Fuite d'eau cave",
//     description: "Une fuite importante a été détectée dans la cave numéro 5. L'eau commence à stagner.",
//     url_photo: "../assets/images/incidents/fuite.jpg",
//     statut: "non traité",
//     id_copro: 10,
//     id_resident: 7
//   },
//   {
//     id: 2,
//     titre: "Ampoule grillée ascenseur",
//     description: "L'ampoule principale de l'ascenseur B est grillée depuis hier soir.",
//     url_photo: null,
//     statut: "non traité",
//     id_copro: 10,
//     id_resident: 4
//   },
//   {
//     id: 3,
//     titre: "Interphone cassé",
//     description: "Le combiné de l'entrée principale ne répond plus.",
//     url_photo: "../assets/images/incidents/interphone.png",
//     statut: "en cours",
//     id_copro: 10,
//     id_resident: 1
//   }
// ];

export const mockVotesDevis = [
  { id_devis: 101, id_proprio: 4 },
  { id_devis: 103, id_proprio: 1 },
  { id_devis: 201, id_proprio: 4 },
  { id_devis: 101, id_proprio: 7 },
];

export const mockVotesIncidents = [
  { id_incident: 1, id_proprio: 4 },
  { id_incident: 1, id_proprio: 1 },
  { id_incident: 2, id_proprio: 4 },
  { id_incident: 3, id_proprio: 7 },
];

//fausse données pour Archives.vue
export const mockArchives = [
    {
        id_archive: 1,
        titre_archive: "Compte-rendu AG 2025",
        date: "2025-03-15",
        url_fichier: "/uploads/ag_2025.pdf"
    },
    {
        id_archive: 2,
        titre_archive: "Budget Prévisionnel 2026",
        date: "2026-01-10",
        url_fichier: "/uploads/budget.pdf"
    }
];

// fausse données pour AjoutAppelOffre.vue, ...
export const mockSecteursActivite = [
  { id_secteur_activite: 1, nom_du_secteur: "Plomberie" },
  { id_secteur_activite: 2, nom_du_secteur: "Electricité" },
  { id_secteur_activite: 3, nom_du_secteur: "Serrurerie" },
  { id_secteur_activite: 4, nom_du_secteur: "Peinture" },
  { id_secteur_activite: 5, nom_du_secteur: "Maçonnerie" },
  { id_secteur_activite: 6, nom_du_secteur: "Nettoyage" },
  { id_secteur_activite: 7, nom_du_secteur: "Ascenseur" },
  { id_secteur_activite: 8, nom_du_secteur: "Jardinage" },
  { id_secteur_activite: 9, nom_du_secteur: "Autre" }
];