<script setup>
import { ref } from 'vue'
const montrerRect = ref(false)
const changerRect = () => {
    montrerRect.value = !montrerRect.value
}
// menu burger
const montrerHappyMeal = ref(false)
const basculerMenuMobile = () => {
    montrerHappyMeal.value = !montrerHappyMeal.value
}
</script>

<template>
    <header>
        <img src="../assets/logo/logoMRM.png" alt="Logo" class="logo" />
        <button class="burger-btn" @click="basculerMenuMobile">
            <svg viewBox="0 0 24 24" fill="none" stroke="#002698" stroke-width="2" stroke-linecap="round"
                stroke-linejoin="round">
                <line x1="3" y1="12" x2="21" y2="12"></line>
                <line x1="3" y1="6" x2="21" y2="6"></line>
                <line x1="3" y1="18" x2="21" y2="18"></line>
            </svg>
        </button>
        <Transition name="burger">
            <nav v-show="montrerHappyMeal" class="menu-principal">
                <a href="#main" class="features font-serif">Fonctionnalités</a>
                <a href="#footer" class="contacts font-serif">Contact</a>
                <!-- <a href="" class="espace font-serif">Mon espace</a> -->
                <div class="connexion">
                    <a href="#" @click.prevent="changerRect"
                        :class="['espace', 'font-serif', { 'ouvert': montrerRect }]">
                        Mon espace
                    </a>
                    <Transition name="menu">
                        <div v-if="montrerRect" class="rect">
                            <router-link to="/connexion" class="font-serif blanc">Me connecter</router-link>
                            <div class="separateur"></div>
                            <router-link to="/inscription" class="font-serif blanc">M'inscrire</router-link>
                        </div>
                    </Transition>
                </div>
            </nav>
        </Transition>
    </header>
</template>

<style scoped>
header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 0;
    margin: 2% 2%;
}

nav {
    display: flex;
    align-items: center;
}

nav a {
    text-decoration: none;
    color: #002698;
    margin: 0 1.25rem;
    /* justify-content: space-around; */
    font-size: 1.25em;
}

nav a:hover {
    text-decoration: underline 1.3px #002698;
}

a.espace {
    background-color: #002698;
    color: #fffbf3;
    display: flex;
    justify-content: center;
    align-items: center;
    width: 100%;
    height: 2.8em;
    margin: 0 !important;
    /* padding: 0.5em 1.5em; */
    border-radius: 4rem;
    white-space: nowrap;
    transition: all 0.2s ease;
    box-sizing: border-box;
}

a.espace.ouvert {
    border-radius: 0.9rem 0.9rem 0 0;
    /* width: 100%; */
}

.logo {
    width: 5%;
    /* max-width: 8%; */
    height: auto;
    display: block;
    margin-bottom: 0
}

.connexion {
    width: 11.25rem;
    min-width: 10rem;
    position: relative;
    display: inline-block;
    vertical-align: middle;
}

.rect {
    position: absolute;
    top: 2.8rem;
    right: 0;
    left: 0;
    background-color: #002698;
    padding: 0.6rem 0;
    display: flex;
    flex-direction: column;
    align-items: center;
    /* min-width: 160px; */
    border-radius: 0 0 0.9rem 0.9rem;
}

.rect a {
    color: #fffbf3;
    padding: 4% 1%;
    text-decoration: none;
    width: 80%;
    text-align: center;
    /* font-size: 0.9em; */
    box-sizing: border-box;
    margin: 0 !important;
    border-radius: 0.9rem;
}

.rect a:hover {
    text-decoration: underline 1.5px #fffbf3;
    color: #fffbf3;
    transition: all 0.2s ease;
}

.separateur {
    width: 67%;
    height: 1px;
    background-color: #fffbf3;
    margin: 5px auto;
}


/* C'est du vue, pour les transitions */
.menu-enter-active,
.menu-leave-active {
    transition: opacity 0.2s ease-out, transform 0.2s ease-out;
}

.menu-enter-from,
.menu-leave-to {
    opacity: 0;
    transform: translateY(-0.6rem);
}

.burger-enter-active,
.burger-leave-active {
    transition: all 0.3s ease-out;
}

.burger-enter-from,
.burger-leave-to {
    opacity: 0;
    transform: translateY(-0.6rem);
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

@media (min-width: 769px) {
    .menu-principal {
        /* annule le v-show="false" sur les grands écrans */
        display: flex !important;
    }
}

@media (max-width: 768px) {

    header {
        position: relative;
    }

    .burger-btn {
        display: block;
    }

    .logo {
        width: 15%;
        min-width: 3.75rem;
    }

    /* nav {
        display: none;
        /* Caché par défaut sur mobile 
        position: absolute;
        top: 100%;
        left: 0;
        width: 100%;
        background-color: #fffbf3;
        flex-direction: column;
        padding: 1.5rem 0;
        z-index: 99;
        transition: max-height 0.4s ease, opacity 0.3s ease, padding 0.3s ease;
    } */

    .menu-principal {
        position: absolute;
        top: 100%;
        left: 0;
        width: 100%;
        height: 100%;
        background-color: #fffbf330;
        backdrop-filter: blur(4px);
        flex-direction: column;
        padding: 1.5rem 0;
        z-index: 99;
        border-radius: 0 0 0.9rem 0.9rem;
    }

    /* nav.nav-ouvert {
        display: flex;
    } */

    nav a {
        margin: 0.8rem 0;
        font-size: 1.3rem;
    }

    .connexion {
        margin: 1rem auto 0 auto;
        width: 80%;
        max-width: 18.75rem;
    }

    .rect {
        position: relative;
        top: 0;
        border-radius: 0 0 0.9rem 0.9rem;
        width: 100%;
    }

    a.espace.ouvert {
        border-radius: 0.9rem 0.9rem 0 0;
    }
}
</style>