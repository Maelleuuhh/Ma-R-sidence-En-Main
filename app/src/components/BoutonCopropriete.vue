<script setup>
import { ref } from 'vue';

const menuOuvert = ref(false);

// La liste copropriétés
const coproprietes = ref([
  { id: 1, nom: 'Copropriété 1' },
  { id: 2, nom: 'Copropriété 2' },
  { id: 3, nom: 'Copropriété 3' },
  { id: 4, nom: 'Copropriété 4' },
]);

const coproSelectionnee = ref(coproprietes.value[0]);

const changerCopro = (copro) => {
  coproSelectionnee.value = copro;
  menuOuvert.value = false;
};
</script>

<template>
  <div class="selection-copro">
    <button @click="menuOuvert = !menuOuvert" class="btn-principal font-seasons">
      {{ coproSelectionnee.nom }}
      <span :class="['fleche', { 'ouvert': menuOuvert }]">▼</span>
    </button>

    <transition name="slide-fade">
      <div v-if="menuOuvert" class="dropdown-menu">
        <button 
          v-for="copro in coproprietes.filter(c => c.id !== coproSelectionnee.id)" 
          :key="copro.id"
          @click="changerCopro(copro)"
          class="btn-secondaire font-serif"
        >
          {{ copro.nom }}
        </button>
      </div>
    </transition>
  </div>

  </template>

<style scoped>
.selection-copro {
  position: relative;
  display: inline-block;
  margin-bottom: 2rem;
  z-index: 100;
}

.btn-principal {
  background-color: #996633;
  color: white;
  padding: 0.8rem 1.5rem;
  border-radius: 15px;
  border: none;
  cursor: pointer;
  display: flex;
  align-items: center;
  gap: 10px;
  min-width: 200px;
  justify-content: space-between;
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
  box-shadow: 0 4px 15px rgba(0,0,0,0.1);
}

.btn-secondaire {
  width: 100%;
  padding: 0.8rem;
  background: none;
  border: none;
  color: #996633;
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
.slide-fade-enter-from, .slide-fade-leave-to {
  transform: translateY(-10px);
  opacity: 0;
}

</style>