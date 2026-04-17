import { createRouter, createWebHistory } from 'vue-router'

import { role, autorise } from '../store.js'

const routes = [
    {
        path: '/',
        name:'LandingPage',
        component: () => import('../views/LandingPage.vue'),
        meta: { requiresAuth: false }
    },
    {
        path: '/connexion',
        name: 'Connexion',
        component: () => import('../views/Connexion.vue'),
        meta: { requiresAuth: false }
    },
    {
        path: '/inscription',
        name: 'Inscription',
        component: () => import('../views/Inscription.vue'),
        meta: { requiresAuth: false }
    },
    {
        path: '/dashboard',
        name: 'Dashboard',
        component: () => import('../views/Dashboard.vue'),
        meta: { requiresAuth: true },
        children: [
            {
                path: '',
                name: 'Accueil',
                component: () => import('../components/Acceuil.vue'),
                meta : { rolesAutorises: ['resident', 'entreprise', 'syndic', 'proprio'] } 
            },
            {
                path: 'incidents',
                name: 'Incidents',
                component: () => import('../components/Incidents.vue'),
                meta : { rolesAutorises: ['resident', 'syndic', 'proprio'] } 
            },
            {
                path: 'annonces',
                name: 'Annonces',
                component: () => import('../components/Annonces.vue'),
                meta : { rolesAutorises: ['resident', 'syndic', 'proprio'] }
            },
            {
                path: 'devis',
                name: 'Devis',
                component: () => import('../components/Devis.vue'),
                meta : { rolesAutorises: ['entreprise', 'syndic', 'proprio'] }
            },
            {
                path: 'profil',
                name: 'Profil',
                component: () => import('../components/Profil.vue'),
                meta : { rolesAutorises: ['resident', 'entreprise', 'syndic', 'proprio'] }
            },
            {
                path: 'appels-offres',
                name: 'AppelsOffres',
                component: () => import('../components/AppelOffre.vue'),
                meta : { rolesAutorises: ['entreprise', 'syndic', 'proprio'] }
            },
            // {
            //     path : 'votes',
            //     name : 'Votes',
            //     component : () => import('../components/Votes.vue'),
            //     meta : { rolesAutorises: ['resident', 'syndic', 'proprio'] }
            // },
            {
                path : 'voisins',
                name : 'Voisins',
                component : () => import('../components/Voisins.vue'),
                meta : { rolesAutorises: ['resident', 'syndic', 'proprio'] }
            },
            {
                path : 'profil',
                name : 'Profil',
                component : () => import('../components/Profil.vue'),
                meta : { rolesAutorises: ['resident', 'entreprise', 'syndic', 'proprio'] }
            }

        ]
    },
    // si l'url ne marche pas, redirige vers la landing page
    { path: '/:pathMatch(.*)*', redirect: '/' }
]

// Creer le routeur
const router = createRouter({
    history: createWebHistory(),
    routes
})

router.beforeEach((to, from, next) => {
    const estConnecte = autorise.value;
    const roleUtilisateur = role.value;

    // verif de l'authentification
    if (to.meta.requiresAuth && !estConnecte) {
        next({ name: 'LandingPage' });
    }

    if (to.meta.rolesAutorises && !to.meta.rolesAutorises.includes(roleUtilisateur)) {
        alert("Vous n'avez pas la permission d'accéder à cette page.");
        return next(false); // Reste sur la page actuelle
    }

    next();
})

export default router