<script setup>
import { ref, computed } from 'vue';
import BoutonAjouterCopro from '../components/BoutonAjouterCopropriete.vue';
import { etat, changerCoproActive } from '../store.js';

const menuOuvert = ref(false);

// La liste copropriétés
const coproprietes = computed(() => etat.value.user?.mesCopros || []);
const plusieursCopros = computed(() => coproprietes.value.length > 1);
const basculerMenu = () => {
  menuOuvert.value = !menuOuvert.value;
};

const changerCopro = async (copro) => {
  // On formate en [id, "nom"]
  const formatTableau = [copro.id_copropriete, copro.nom_copropriete];
  await changerCoproActive(formatTableau);
  menuOuvert.value = false;
};
</script>

<template>
  <div class="selection-copro">
    <button @click="basculerMenu" class="btn-principal font-seasons blanc">
      <!-- S'il y a 0 copro, on l'affiche clairement -->
      {{ etat.user?.coproActive?.[1] || (coproprietes.length === 0 ? 'Aucune copropriété' : 'Chargement...') }}
      <span :class="['fleche', { 'ouvert': menuOuvert }]">▼</span>
    </button>

    <transition name="slide-fade">
      <div v-if="menuOuvert" class="dropdown-menu">
        <!-- index 0 correspond à l'id_copropriete -->
        <button v-for="copro in coproprietes.filter(c => c.id_copropriete !== etat.user?.coproActive?.[0])"
          :key="copro.id_copropriete" @click="changerCopro(copro)" class="btn-secondaire font-serif">
          {{ copro?.nom_copropriete }}
        </button>

        <BoutonAjouterCopro @click="menuOuvert = false" />
      </div>
    </transition>
  </div>
</template>

<style scoped>
.selection-copro {
  position: relative;
  width: 85%;
  display: inline-block;
  /* margin-bottom: 2rem; */
  z-index: 200;
}

.btn-principal {
  background-color: #D4B291;
  padding: 0.8rem 1.5rem;
  border-radius: 15px;
  border: 1px solid #fffbf3;
  cursor: pointer;
  display: flex;
  align-items: center;
  gap: 10px;
  width: 100%;
  justify-content: space-between;
}

.curseur-auto {
  cursor: default !important;
}

.fleche {
  font-size: 0.8rem;
  transition: transform 0.3s ease;
}

.fleche.ouvert {
  transform: rotate(180deg);
}

.dropdown-menu {
  position: absolute;
  top: 110%;
  left: 0;
  width: 100%;
  background-color: white;
  border: 1px solid #D4B291;
  border-radius: 15px;
  overflow: hidden;
  box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
  padding-bottom: 0;
}

.btn-secondaire {
  width: 100%;
  padding: 0.8rem;
  background: none;
  border: none;
  color: #002698;
  text-align: left;
  cursor: pointer;
  transition: background 0.2s;
}

.btn-secondaire:hover {
  background-color: #fcf6f0;
}

.slide-fade-enter-active {
  transition: all 0.3s ease-out;
}

.slide-fade-leave-active {
  transition: all 0.2s cubic-bezier(1, 0.5, 0.8, 1);
}

.slide-fade-enter-from,
.slide-fade-leave-to {
  transform: translateY(-10px);
  opacity: 0;
}
</style>