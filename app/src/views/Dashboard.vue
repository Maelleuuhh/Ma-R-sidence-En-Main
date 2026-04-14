<script setup>
import { ref, shallowRef } from 'vue';
import BarreDashboard from '../components/BarreDashboard.vue';
import Acceuil from '../components/Acceuil.vue';
import Incidents from '../components/Incidents.vue'
import Annonces from '../components/Annonces3.vue'
import AppelsOffres from '../components/AppelOffreRecent.vue'
import Devis from '../components/DevisVoter.vue'
import Voisins from '../components/Voisins.vue'

const componentActif = shallowRef(Acceuil);

const naviguer = (nomPage) => {
    if (nomPage === 'Accueil') {
        componentActif.value = Acceuil;
    } else if (nomPage === 'Incidents') {
        componentActif.value = Incidents;
    } else if (nomPage === 'Annonces') {
        componentActif.value = Annonces;
    } else if (nomPage === 'Appels d\'offres') {
        componentActif.value = AppelsOffres;
    } else if (nomPage === 'Devis') {
        componentActif.value = Devis;
    } else if (nomPage === 'Votes') {
        // componentActif.value = Votes;
    } else if (nomPage === 'Voisins') {
        componentActif.value = Voisins;
    } else {
        componentActif.value = Acceuil; // Par défaut
    }
};

</script>

<template>
    <div class="dashboard">
        <BarreDashboard @changer-page="naviguer" />
        <div class="droite">
            <component :is="componentActif" />
        </div>
    </div>
</template>

<style scoped>
.dashboard {
    display: flex;
    flex-direction: row;
    min-height: 100vh;
    width: 100%;
}

.droite {
    flex: 1;
    overflow-y: auto;
    padding: 4%;
}
</style>