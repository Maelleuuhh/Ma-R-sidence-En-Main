<script setup>
import { ref, shallowRef, provide } from 'vue';
import BarreDashboard from '../components/BarreDashboard.vue';
import Acceuil from '../components/Acceuil.vue';
import Incidents from '../components/Incidents.vue'
import Annonces from '../components/Annonces.vue'
import AppelsOffres from '../components/AppelOffreRecent.vue'
import Devis from '../components/Devis.vue'
import Voisins from '../components/Voisins.vue'
import AjoutIncident from '../views/AjoutIncident.vue';
import AjoutDevis from '../views/AjoutDevis.vue';
import Profil from '../components/Profil.vue';

//role: resident, entreprise, syndic, proprio
const role = ref('entreprise');
provide('role', role);

const componentActif = shallowRef(Acceuil);

const naviguer = (nomPage) => {
    localStorage.setItem('dernierePage', nomPage);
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
    } else if (nomPage === 'AjoutIncident') {
        componentActif.value = AjoutIncident;
    } else if (nomPage === 'AjoutDevis') {
        componentActif.value = AjoutDevis;
    } else if (nomPage === 'Voisins') {
        componentActif.value = Voisins;
    } else if (nomPage === 'Profil') {
        componentActif.value = Profil;
    } else {
        componentActif.value = Acceuil; // Par défaut
    }
};

provide('naviguer', naviguer);

const pageSauvegardee = localStorage.getItem('dernierePage');
if (pageSauvegardee) {
    naviguer(pageSauvegardee);
}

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
