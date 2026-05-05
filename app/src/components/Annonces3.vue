<script setup>
import { ref, onMounted } from 'vue';
import { recupererAnnonces, recupererAnnoncesRecentes } from '../store.js';
import { useRouter } from 'vue-router';

const listeAnnonces = ref([]);
onMounted(async () => {
  listeAnnonces.value = await recupererAnnoncesRecentes(3);
});

const router = useRouter();
const allerAuxAnnonces = () => {
  router.push('/dashboard/annonces');
};
</script>

<template>
  <div class="page-container">
    <h1 class="marronf font-seasons">Dernières annonces :</h1>

    <div class="aligner">
      <div v-for="annonce in listeAnnonces" :key="annonce.id" class="carre-marronc">
        <h2 class="font-serif centre titre-fin blanc">{{ annonce.titre_annonce }}</h2>
        <h3 class="centre font-serif message-annonce blanc">
          {{ annonce.message_annonce }}
        </h3>
      </div>

      <div v-if="listeAnnonces.length === 0" class="marronf font-serif">
        Chargement des annonces...
      </div>
    </div>

    <div class="aligner">
      <button class="marronf font-serif" @click="allerAuxAnnonces">
        Voir toutes les annonces
      </button>
    </div>
  </div>
</template>

<style scoped>
.page-container {
  display: flex;
  flex-direction: column;
  align-items: center;
  padding: 1rem;
}

h1 {
  font-weight: normal;
  font-size: 1.9rem;
  margin-top: 5%;
  margin-bottom: 1rem;
  text-align: center;
}

.aligner {
  display: flex;
  flex-direction: row;
  /* flex-wrap: wrap; */
  gap: 2rem;
  align-items: stretch;
  justify-content: center;
  width: 100%;
}


.carre-marronc {
  display: flex;
  flex-direction: column;
  justify-content: center;
  align-items: center;
  width: 100%;
  max-width: 17rem;
  min-height: 11rem;
  height: auto;
  background-color: #6775d1;
  border-radius: 30px;
  padding: 1.5rem;
  box-sizing: border-box;
  margin: 1rem 0;
}

.message-annonce {
  font-weight: normal;
  font-size: 0.95rem;
  margin-top: 0.5rem;
  text-align: center;
  line-height: 1.3;
  display: -webkit-box;
  -webkit-line-clamp: 4;
  -webkit-box-orient: vertical;
  overflow: hidden;
  text-overflow: ellipsis;
}

h2 {
  font-weight: normal;
  font-size: 1.4rem;
  text-align: center;
}

h3 {
  font-weight: normal;
  font-size: 1rem;
  margin: 0.5rem 0 0 0;
  line-height: 1.3;
}

.centre {
  text-align: center;
}

button {
  background: none;
  border: none;
  color: #6775d1;
  text-decoration: underline;
  cursor: pointer;
  font-size: 1.2rem;
  margin-top: 2rem;
  width: fit-content;
}

button:hover {
  color: #48559b;
}

@media (max-width: 768px) {
  .aligner {
    flex-direction: column;
    flex-wrap: wrap;
    align-items: center;
  }

  .carre-marronc {
    max-width: 90%;
  }
}
</style>