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

// fausse données pour .vue 