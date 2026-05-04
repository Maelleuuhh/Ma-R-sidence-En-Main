<script setup>
import { ref } from 'vue';
import IncidentPourListe from '../components/IncidentPourListe.vue';
import BoutonAjouterIncident from '../components/BoutonAjouterIncident.vue';
import { etat } from '../store.js';


</script>

<template>
  <h1 class="marronf font-seasons">Liste des incidents</h1>
  <div>
    <IncidentPourListe />
  </div>
  <div v-if="(etat.role === 'proprio') || (etat.role === 'resident')" class="bouton-role">
    <BoutonAjouterIncident class="centre" />
  </div>


</template>

<style scoped>
h1 {
  font-weight: normal;
  font-size: 2rem;
  margin: 0.1rem 0 0 0;
}
</style>x