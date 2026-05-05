<script setup>
import { etat } from '../store.js';

import IncidentsEnCours from '../components/IncidentsEnCours.vue';
import IncidentsNonTraite from '../components/IncidentsNonTraite.vue';
import IncidentsPrioritaires from './IncidentsPrioritaires.vue';
import DevisVoter from '../components/DevisVoter.vue';
import Annonce1 from './Annonce1.vue';
import Annonces3 from './Annonces3.vue';
import AppelOffreEnCours from './AppelOffreEnCours.vue';
import AppelOffreArtisan from './AppelOffreArtisan.vue';

const nomUtilisateur = etat.value?.user?.nom || '';
const prenomUtilisateur = etat.value?.user?.prenom || 'et bon retour';
</script>

<template>
    <div class="fond">
        <h1 class="marronf font-seasons">Bonjour {{ prenomUtilisateur }} !</h1>

        <div>
            <template v-if="etat.role === 'resident'">
                <div class="aligner">
                    <IncidentsEnCours />
                    <IncidentsNonTraite />
                </div>
                <Annonces3 />
            </template>

            <template v-else-if="etat.role === 'proprio'">
                <div class="aligner">
                    <IncidentsEnCours />
                    <IncidentsNonTraite />
                    <DevisVoter />
                </div>
                <Annonces3 />
            </template>

            <template v-else-if="etat.role === 'syndic'">
                <div class="aligner">
                    <IncidentsEnCours />
                    <IncidentsNonTraite />

                </div>
                <div class="aligner">
                    <Annonce1 />
                    <IncidentsPrioritaires />
                </div>
            </template>

            <template v-else-if="etat.role === 'entreprise'">
                <div class="aligner">
                    <AppelOffreEnCours />
                </div>
                <AppelOffreArtisan />
            </template>

            <div v-else class="marronf">
                Chargement du profil... (Rôle actuel : {{ etat.role }})
            </div>
        </div>
    </div>
</template>

<style scoped>
.fond {
    background-image: url("../assets/images/fond.jpg");
    /* width: 100%; */
    background-size: 100%;
    background-color: rgba(255, 255, 255, 0.8);
    background-blend-mode: lighten;
    /* opacity: 30%; */
}

h1 {
    font-weight: normal;
    font-size: 2rem;
    margin-bottom: 2rem;
}

.aligner {
    display: flex;
    /* flex-wrap: wrap; */
    gap: 1.5rem;
    justify-content: center;
    width: 100%;
    margin-left: auto;
}

@media (max-width: 768px) {
    .aligner {
        flex-direction: column;
        flex-wrap: wrap;
        align-items: center;
    }
}
</style>