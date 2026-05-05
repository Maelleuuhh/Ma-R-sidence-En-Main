<script setup>
import { ref, onMounted } from 'vue';
import { recupererNombreIncidentsParStatut } from '../store.js'; // import fonction
import { useRouter } from 'vue-router';

const router = useRouter();

const nombreNonTraites = ref(0); // variable reactive
 
onMounted(async () => {
    nombreNonTraites.value = await recupererNombreIncidentsParStatut('non traité');
});
</script>

<template>
    <div class="carre-marronc" @click="router.push('/dashboard/incidents')" style="cursor: pointer;">
        <h1 class="font-serif centre titre-fin blanc">Incidents non traités</h1>
        <h2 class="centre font-serif chiffre-gras blanc">{{ nombreNonTraites }}</h2>
    </div>
</template>

<style scoped>
.carre-marronc {
  display: flex;
  flex-direction: column;
  justify-content: center;
  align-items: center;
  width: 90%;
  max-width: 17rem;
  min-height: 9rem;
  
  background-color: #6775d1; 
  border-radius: 30px;
  margin: 1rem 0;
  padding: 1rem;
  box-sizing: border-box;
}

.carre-marronc:hover {
    background-color : #48559b; 
    transition: 0.3s ease-in-out;
}

h1 {
    font-weight: normal;
    font-size: 1.5rem;
    margin: 0;
    text-align: center;
}

h2 {
    font-weight: bold;
    font-size: 3.5rem;
    margin: 0.5rem 0 0 0;
}

@media (max-width: 480px) {
  h1 {
    font-size: 1.2rem;
  }
  h2 {
    font-size: 2.8rem;
  }
  .carre-marronc {
    border-radius: 20px;
  }
}
</style>