<script setup>
import { ref, onMounted } from 'vue';
import test1 from '../components/AppelOffrePourListe.vue';
import { recupererAppelsOffresParSecteurEtDepartement } from '../store.js';

// Référence réactive pour stocker les appels d'offres
const listeAppels = ref([]);

// Récupération des données au montage du composant
onMounted(async () => {
    listeAppels.value = await recupererAppelsOffresParSecteurEtDepartement();
});
</script>

<template>
    <h1 class="marronf font-seasons">Liste des appels d'offre :</h1>
    <div class="page-container">
        
        <div class="liste-container">
            <test1 
                v-for="appel in listeAppels" 
                :key="appel.ID_appel_offre" 
                :appel="appel" 
            />

            <p v-if="listeAppels.length === 0" class="marronf font-serif centre">
                Aucun appel d'offre ne correspond à votre profil pour le moment.
            </p>
        </div>
    </div>
</template>

<style scoped>
.page-container {
    display: flex;
    flex-direction: column;
    align-items: center;
    width: 100%;
}

.liste-container {
    display: flex;
    flex-direction: column;
    align-items: center;
    width: 100%;
}

.pagination {
  display: flex;
  justify-content: center;
  align-items: center;
  gap: 0.5rem;
  margin-top: 4%;
}

.page-num, .nav-btn {
  background: #f5f5f5;
  border: 1px solid #6775d1;
  color: #6775d1;
  padding: 8px 14px;
  border-radius: 8px;
  cursor: pointer;
}

.page-num.active {
  background-color: #6775d1;
  color: #f5f5f5;
  font-weight: bold;
}

.page-num:hover:not(.active) {
  background-color: #f5f5f5;
}

.dots {
  color: #6775d1;
}

h1 {
    font-weight: normal;
    font-size: 2rem;
    margin-top: 2rem;
}

.centre {
    text-align: center;
    margin-top: 2rem;
}
</style>