import { createRouter, createWebHistory } from "vue-router";

import { etat } from "../store.js";

const routes = [
  {
    path: "/",
    name: "LandingPage",
    component: () => import("../views/LandingPage.vue"),
    meta: { requiresAuth: false },
  },
  {
    path: "/connexion",
    name: "Connexion",
    component: () => import("../views/Connexion.vue"),
    meta: { requiresAuth: false },
  },
  {
    path: "/premiere-copro",
    name: "PremiereCopro",
    component: () => import("../views/AjoutCopro.vue"),
    meta: { requiresAuth: true, rolesAutorises: ["syndic"] },
  },
  {
    path: "/inscription",
    name: "Inscription",
    component: () => import("../views/Inscription.vue"),
    meta: { requiresAuth: false },
  },
  {
    path: "/dashboard",
    name: "Dashboard",
    component: () => import("../views/Dashboard.vue"),
    meta: { requiresAuth: true },
    children: [
      {
        path: "",
        name: "Accueil",
        component: () => import("../components/Acceuil.vue"),
        meta: {
          rolesAutorises: ["resident", "entreprise", "syndic", "proprio"],
        },
      },
      {
        path: "incidents",
        name: "Incidents",
        component: () => import("../components/Incidents.vue"),
        meta: { rolesAutorises: ["resident", "syndic", "proprio"] },
      },
      {
        path: "annonces",
        name: "Annonces",
        component: () => import("../components/Annonces.vue"),
        meta: { rolesAutorises: ["resident", "syndic", "proprio"] },
      },
      {
        path: "devis",
        name: "Devis",
        component: () => import("../components/Devis.vue"),
        meta: { rolesAutorises: ["entreprise", "syndic", "proprio"] },
      },
      {
        path: "appels-offres",
        name: "AppelsOffres",
        component: () => import("../components/AppelOffre.vue"),
        meta: { rolesAutorises: ["entreprise", "syndic", "proprio"] },
      },
      // {
      //     path : 'votes',
      //     name : 'Votes',
      //     component : () => import('../components/Votes.vue'),
      //     meta : { rolesAutorises: ['resident', 'syndic', 'proprio'] }
      // },
      {
        path: "voisins",
        name: "Voisins",
        component: () => import("../components/Voisins.vue"),
        meta: { rolesAutorises: ["resident", "syndic", "proprio"] },
      },
      {
        path: "ajout-incidents",
        name: "AjoutIncident",
        component: () => import("../views/AjoutIncident.vue"),
        meta: { rolesAutorises: ["resident", "syndic", "proprio"] },
      },
      {
        path: "profil",
        name: "Profil",
        component: () => import("../components/Profil.vue"),
        meta: {
          rolesAutorises: ["resident", "entreprise", "syndic", "proprio"],
        },
      },
      {
        path: "archives",
        name: "Archives",
        component: () => import("../components/Archives.vue"),
        meta: {
          rolesAutorises: ["syndic","proprio","resident"],
        },
      },
      {
        path: "ajout-utilisateur",
        name: "AjoutUtilisateur",
        component: () => import("../components/InscriptionProprietaireResident.vue"),
        meta: {
          rolesAutorises: ["syndic"],
        },
      },
      {
        path: "ajout-annonce",
        name: "AjoutAnnonce",
        component: () => import("../views/AjoutAnnonce.vue"),
        meta: {
          rolesAutorises: ["syndic"],
        },
      },
      {
        path: "ajout-copro",
        name: "AjoutCopro",
        component: () => import("../views/AjoutCopro.vue"),
        meta: {
          rolesAutorises: ["syndic"],
        },
      },
      {
        path: "ajout-devis/:id",
        name: "AjoutDevis",
        component: () => import("../views/AjoutDevis.vue"),
        meta: {
          rolesAutorises: ["entreprise"],
        },
      },
      {
        path: "ajout-archives",
        name: "AjoutArchives",
        component: () => import("../views/AjoutArchive.vue"),
        meta: {
          rolesAutorises: ["syndic"],
        },
      },
      {
        path: "ajout-appel-offre",
        name: "AjoutAppelOffre",
        component: () => import("../views/AjoutAppelOffre.vue"),
        meta: {
          rolesAutorises: ["syndic"],
        },
      },
    ],
  },
  // si l'url ne marche pas, redirige vers la landing page
  // { path: '/:pathMatch(.*)*', redirect: '/' }
  {
    path: "/:pathMatch(.*)*",
    name: "Erreur404",
    component: () => import("../components/Erreur404.vue"),
    meta: { requiresAuth: false },
  },
];

// Creer le routeur
const router = createRouter({
  history: createWebHistory(),
  routes,
});

router.beforeEach((to, from, next) => {
  const estConnecte = etat.value.estConnecte;
  const roleUtilisateur = etat.value.role;

  // verif de l'authentification
  if (to.meta.requiresAuth && !estConnecte) {
    return next({ name: "Connexion", query: { redirect: to.fullPath } });
  }

  //empecher un connecté de se connecter ou s'incrire renvoie vers dashbaord
  if (estConnecte && (to.name === "Connexion" || to.name === "Inscription")) {
    return next({ name: "Accueil" });
  }

  // verif du role
  if (
    to.meta.rolesAutorises &&
    !to.meta.rolesAutorises.includes(roleUtilisateur)
  ) {
    alert("Vous n'avez pas la permission d'accéder à cette page."); // à retirer après
    return next({ name:"Accueil"});
  }

  next();
});

// rend le routeur disponible à l'application
export default router;
