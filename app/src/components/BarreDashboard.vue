<script setup>
import { ref, computed, onMounted } from 'vue';
import { etat, recupererProfil } from '../store.js';
import BoutonCopropriete from './BoutonCopropriete.vue';

const profil = ref([]);
onMounted(async () => {
    profil.value = await recupererProfil();
});

// menu burger
const montrerMenu = ref(false);
const basculerMenuMobile = () => {
    montrerMenu.value = !montrerMenu.value
};


// modules: Accueil, Incidents, Annonces, Appels d'offres, Devis, Votes, Voisins
const module = [{
    titre: 'Accueil',
    path: '/dashboard',
    roles: ['resident', 'entreprise', 'syndic', 'proprio']
},
{
    titre: 'Incidents',
    path: '/dashboard/incidents',
    roles: ['resident', 'syndic', 'proprio']
},
{
    titre: 'Annonces',
    path: '/dashboard/annonces',
    roles: ['resident', 'proprio', 'syndic']
},
{
    titre: 'Appels d\'offres',
    path: '/dashboard/appels-offres',
    roles: ['proprio', 'entreprise', 'syndic']
},
{
    titre: 'Devis',
    path: '/dashboard/devis',
    roles: ['proprio', 'syndic']
},
{
    titre: 'Archives',
    path: '/dashboard/archives',
    roles: ['syndic', 'proprio']
},
{
    titre: 'Voisins',
    path: '/dashboard/voisins',
    roles: ['resident', 'syndic', 'proprio']
},
];
const modulesDispo = computed(() => {
    return module.filter(m => m.roles.includes(etat.value.role));
});
</script>

<template>
    <button class="burger-btn" @click="basculerMenuMobile">
        <svg v-if="!montrerMenu" viewBox="0 0 24 24" fill="none" stroke="#996633" stroke-width="2">
            <line x1="3" y1="12" x2="21" y2="12"></line>
            <line x1="3" y1="6" x2="21" y2="6"></line>
            <line x1="3" y1="18" x2="21" y2="18"></line>
        </svg>
        <svg v-else viewBox="0 0 24 24" fill="none" stroke="#996633" stroke-width="2">
            <line x1="18" y1="6" x2="6" y2="18"></line>
            <line x1="6" y1="6" x2="18" y2="18"></line>
        </svg>
    </button>
    <aside class="blanc" :class="{ 'ouvert': montrerMenu }">
        <div class="profil font-serif">
            <router-link to="/dashboard/profil" class="avatar" @click="montrerMenu = false">
                <svg viewBox="0 0 24 24" fill="none" stroke="#996633" stroke-width="2" stroke-linecap="round"
                    stroke-linejoin="round">
                    <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                    <circle cx="12" cy="7" r="4"></circle>
                </svg>
            </router-link>
            <div class="noms">
                <!-- <h2 class="font-serif">{{ profil.prenom }}</h2> -->
                <!-- <h2 class="font-serif">{{ profil.nom }}</h2> -->
                <h2 class="font-serif">{{ etat.user.prenom }}</h2>
                <h2 class="font-serif">{{ etat.user.nom }}</h2>
            </div>
        </div>
        <div v-if="etat.role === 'syndic'" class="conteneur-selecteur blanc font-serif">
            <BoutonCopropriete />
        </div>
        <div class="dashboard">
            <router-link v-for="m in modulesDispo" :key="m.titre" :to="m.path" class="blanc"
            @click="montrerMenu = false">
            {{ m.titre }}
        </router-link>
    </div>
    </aside>
</template>

<style scoped>
aside {
    background-color: #996633;
    width: 25%;
    min-width: 250px;
    /* max-width: 350px; */
    height: 100vh;
    display: flex;
    flex-direction: column;
    align-items: start;
    position: sticky;
    top: 0;
    gap: 1rem;
    align-items: center;
    justify-content: flex-start;
    /* overflow-y: auto */
}


.profil {
    /* text-align: center; */
    background-color: #d7ae85;
    width: 100%;
    height: 25%;
    margin: 0;
    display: flex;
    flex-direction: row;
    align-items: center;
    justify-content: space-evenly;
    /* gap: 5%; */
    font-weight: normal;
}

.avatar {
    width: 5rem;
    height: 5rem;
    background-color: #fffbf3;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    border: #996633 0.25rem solid;
    cursor: pointer;

    display: flex;
    align-items: center;
    justify-content: center;
    padding: 0;
    overflow: hidden;
}

.avatar svg {
    width: 67%;
    height: 67%;
    display: block;
}

.noms {
    text-align: center;
}

.noms h2 {
    margin: 0;
}

.conteneur-selecteur {
    width: 100%;
    display: flex;
    justify-content: center;
    z-index: 50;
    /* background-color: pink;*/
}

.dashboard {
    /* padding-top: 0.5rem; */
    display: flex;
    flex-direction: column;
    align-items: start;
    height: 100%;
    width: 100%;
}

a {
    width: 100%;
    padding: 0.8rem 2rem;
    text-decoration: none;
    text-align: left;
    font-size: 1.5rem;
    font-weight: bold;
    box-sizing: border-box;
}

a:hover {
    text-decoration: underline;
}

.router-link-exact-active:not(.avatar) {
    /* background-color: #d7ae85; */
    color: #fffbf3;
    font-style: italic;
    text-decoration: 0.13rem solid #fffbf3 underline;
}

/*======================== Responsive ========================*/
.burger-btn {
    /* Invisible sur grand écran */
    display: none;
    background: transparent;
    border: none;
    cursor: pointer;
    width: 3rem;
    height: 3rem;
    padding: 0.5rem;
}

@media (max-width: 768px) {
    aside {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100vh;
        transform: translateX(100%);
        transition: transform 0.3s ease-in-out;
        z-index: 1000;
        /* justify-content: center; */
    }

    .burger-btn {
        display: block;
    }

    .burger-btn {
        display: block;
        position: fixed;
        top: 1rem;
        right: 1rem;
        z-index: 2005;
        /*pour être au dessus du aside*/
    }

    aside.ouvert {
        transform: translateX(0);
    }

    .profil {
        flex-direction: column;
        padding: 1.5rem 0;
        /* align-items: center; */
        /* justify-content: space-evenly; */
    }

    .noms {
        width: 50%;
        text-align: center;
        display: flex;
        justify-content: center;
        gap: 1rem;
    }

    .dashboard {
        padding: 1.5rem 0;
        flex-direction: column;
        gap: 1.5rem;
        align-items: center;
        /* justify-content: space-evenly; */
    }

    a {
        font-size: 2rem;
        margin-top: 0;
        text-align: center;
        padding: 1rem;
    }

    a:hover {
        text-decoration: underline;
    }
}
</style>