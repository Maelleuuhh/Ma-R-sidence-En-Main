<script setup>
import { ref, computed, inject } from 'vue'
const emit = defineEmits(['changer-page']);
// menu burger
const montrerMenu = ref(false)
const basculerMenuMobile = () => {
    montrerMenu.value = !montrerMenu.value
};

//role: resident, entreprise, syndic, proprio
// const role = ref('syndic');
const role = inject('role');

// modules: Accueil, Incidents, Annonces, Appels d'offres, Devis, Votes, Voisins
const module = [{
    titre: 'Accueil',
    href: '',
    roles: ['resident', 'entreprise', 'syndic', 'proprio']
},
{
    titre: 'Incidents',
    href: '',
    roles: ['resident', 'syndic', 'proprio']
},
{
    titre: 'Annonces',
    href: '',
    roles: ['resident', 'proprio', 'syndic']
},
{
    titre: 'Appels d\'offres',
    href: '',
    roles: ['proprio', 'entreprise', 'syndic']
},
{
    titre: 'Devis',
    href: '',
    roles: ['proprio', 'syndic']
},
{
    titre: 'Votes',
    href: '',
    roles: ['syndic']
},
{
    titre: 'Voisins',
    href: '',
    roles: ['resident', 'syndic', 'proprio']
}
];
const modulesDispo = computed(() => {
    return module.filter(m => m.roles.includes(role.value));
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
            <div class="avatar" @click.prevent="$emit('changer-page', 'Profil')">
                <svg viewBox="0 0 24 24" fill="none" stroke="#996633" stroke-width="2" stroke-linecap="round"
                    stroke-linejoin="round">
                    <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                    <circle cx="12" cy="7" r="4"></circle>
                </svg>
            </div>
            <div class="noms">
                <h2 class="font-serif">Antoine</h2>
                <h2 class="font-serif">Griezmann</h2>
            </div>
        </div>
        <div class="dashboard font-serif">
            <a v-for="m in modulesDispo" :key="m.titre" href="#" @click.prevent="$emit('changer-page', m.titre)"
                class="blanc">{{ m.titre }}</a>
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
}

.avatar svg {
    width: 4rem;
    height: 4rem;
}

.noms {
    text-align: center;
}

.noms h2 {
    margin: 0;
}

.dashboard {
    padding-top: 0.5rem;
    display: flex;
    flex-direction: column;
    align-items: start;
    height: 100%;
    width: 100%;
}

a {
    width: 100%;
    padding: 1rem 2rem;
    text-decoration: none;
    text-align: left;
    font-size: 1.5rem;
    font-weight: bold;
    box-sizing: border-box;
}

a:hover {
    text-decoration: underline;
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