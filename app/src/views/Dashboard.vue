<script setup>
import { ref, shallowRef, provide } from 'vue';
import BarreDashboard from '../components/BarreDashboard.vue';
import Acceuil from '../components/Acceuil.vue';
import Incidents from '../components/Incidents.vue'
import Annonces from '../components/Annonces.vue'
import AppelOffre from '../components/AppelOffre.vue'
import Devis from '../components/Devis.vue'
import Voisins from '../components/Voisins.vue'
import AjoutIncident from '../views/AjoutIncident.vue';
import AjoutDevis from '../views/AjoutDevis.vue';
import BoutonCopropriete from '../components/BoutonCopropriete.vue';

//role: resident, entreprise, syndic, proprio
const role = ref('proprio');
provide('role', role);

const componentActif = shallowRef(Acceuil);

const naviguer = (nomPage) => {
    if (nomPage === 'Accueil') {
        componentActif.value = Acceuil;
    } else if (nomPage === 'Incidents') {
        componentActif.value = Incidents;
    } else if (nomPage === 'Annonces') {
        componentActif.value = Annonces;
    } else if (nomPage === 'Appels d\'offres') {
        componentActif.value = AppelOffre;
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
    } else {
        componentActif.value = Acceuil; // Par défaut
    }
};

provide('naviguer', naviguer);

</script>

<template>
    <div class="dashboard">
        <BarreDashboard @changer-page="naviguer" />
        <div class="droite">
            <div class="bouton"><BoutonCopropriete/></div>
            
            <component :is="componentActif" />
        </div>
    </div>
</template>

<style scoped>
.bouton {
  display: flex;
  justify-content: flex-end; 
  width: 100%;
  padding: 0 1rem 1rem 0; 
  box-sizing: border-box;
}

.dashboard {
  display: flex;
  flex-direction: row;
  min-height: 100vh;
  width: 100%;
}

.droite {
  flex: 1;
  display: flex;
  flex-direction: column; /* Force les éléments à s'empiler verticalement */
  overflow-y: auto;
  padding: 2% 4%; /* Réduction du padding haut pour que le bouton soit bien en haut */
}

@media (max-width: 768px) {
  .bouton {
    justify-content: center; /* On le recentre sur mobile pour plus d'ergonomie */
    padding: 1rem 0;
  }
}

</style>
