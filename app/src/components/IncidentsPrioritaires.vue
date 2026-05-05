<script setup>
import { ref, onMounted } from 'vue';
import { recupererIncidentsPrioritaires } from '../store.js';
import { useRouter } from 'vue-router';

const prioritaires = ref([]);
onMounted(async () => {
    prioritaires.value = await recupererIncidentsPrioritaires();
});
 
const obtenirRang = (index) => {
    const noms = ["Premier", "Deuxième", "Troisième"];
    return noms[index] || "Incident";
};

const router = useRouter();
const allerAuxIncidents = () => {
    router.push('/dashboard/incidents');
};
</script>

<template>
    <div class="page-container">
        <h1 class="marronf font-seasons">Incidents Prioritaires :</h1>
        <div class="carre-marronc">
            <div v-for="(incident, index) in prioritaires" :key="incident.id" class="item-incident">
                <h2 class="font-serif blanc">{{ obtenirRang(index) }} incident :</h2>
                <h3 class="font-serif blanc">{{ incident.titre }} ({{ incident.totalVotes }} vote<span v-if="incident.totalVotes > 1">s</span>)</h3>
            </div>

            <p v-if="prioritaires.length === 0" class="blanc centre">Aucun incident prioritaire.</p>
            <button class="marronf font-serif" @click="allerAuxIncidents">
            Voir tous
            </button>
        </div>
    </div>
</template>

<style scoped>
button {
  width: fit-content;
  background: none;
  border: none;
  color:#fffbf3;
  cursor: pointer;
  font-size: 1.2rem;
  margin-top: auto;
  background-color:#48559b;
  border-radius: 15px;
  padding: 0.5rem;
  align-self: center;
}

button:hover {
  text-decoration: underline;

}

.carre-marronc {
  display: flex;
  flex-direction: column;
  width: 30rem;
  min-height: 18rem;
  height: auto;
  background-color: #6775d1; 
  border-radius: 30px;
  margin: 4% 0% 0% 0%;
  padding: 1.5rem;
  box-sizing: border-box;
}

h1 {
    font-weight: normal;
    font-size: 1.9rem;
    margin-bottom: 0.5rem;
    text-align: center;
    width: 100%;
}

.item-incident {
  margin-bottom: 1rem;
  width: 100%;
}

h2 {
    font-weight: normal;
    font-size: 1.3rem;
    margin: 0;
}

h3 {
    font-weight: normal;
    font-size: 1.2rem;
    margin: 0 0 0.5rem 0;
}

@media (max-width: 768px) {
  h1 {
    text-align: center;
  }

  .page-container {
    display: flex;
    flex-direction: column;
    align-items: center;
    padding: 0 1rem;
  }

  .carre-marronc {
    width: 100%; 
    max-width: 35rem;
    height: auto;
    min-height: 18rem; 
    padding: 2rem 1.5rem;
    box-sizing: border-box;
  }

  h2 {
    font-size: 1.3rem;
    margin-top: 1rem;
  }

  button {
    padding: 3% 8%;
    margin-bottom: 1rem;
  }
}
</style>