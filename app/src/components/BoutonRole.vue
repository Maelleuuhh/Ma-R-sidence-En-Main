<script setup>
import { ref, computed } from 'vue';
import { etat } from '../store.js';

const menuOuvert = ref(false);

const nomsRoles = {
  resident: 'resident',
  proprio: 'proprio',
  syndic: 'syndic',
  artisan: 'entreprise'
};

// récupère les rôles de l'utilisateur. 
// Note : objet user dans le store contient un tableau 'roles'
const rolesUtilisateur = computed(() => {
  return etat.value.user?.roles || ['NULL'];
});

// calcule si l'utilisateur a plus de deux rôles pour afficher le bouton
const aPlusieursRoles = computed(() => rolesUtilisateur.value.length >= 2);

const changerRole = (nouveauRole) => {
  etat.value.role = nouveauRole;
  menuOuvert.value = false;
};
</script>

<template>
  <div v-if="aPlusieursRoles" class="selection-role">
    <button @click="menuOuvert = !menuOuvert" class="btn-principal font-seasons">
      <span class="label">Rôle :</span>
      <span class="role-actuel">{{ nomsRoles[etat.role] }}</span>
      <span :class="['fleche', { 'ouvert': menuOuvert }]">▼</span>
    </button>

    <transition name="slide-fade">
      <div v-if="menuOuvert" class="dropdown-menu">
        <button 
          v-for="role in rolesUtilisateur.filter(r => r !== etat.role)" 
          :key="role"
          @click="changerRole(role)"
          class="btn-secondaire font-serif"
        >
          {{ nomsRoles[role] }}
        </button>
      </div>
    </transition>
  </div>
</template>

<style scoped>
.selection-role {
  position: relative;
  display: inline-block;
  z-index: 50;
}

.btn-principal {
  background-color: #fdfbf7;
  color: #48559b;
  border: 1px solid #6775d1;
  padding: 0.6rem 1.2rem;
  border-radius: 12px;
  cursor: pointer;
  display: flex;
  align-items: center;
  gap: 10px;
  min-width: 180px;
  justify-content: space-between;
  transition: all 0.3s ease;
}

.btn-principal:hover {
  background-color: #f5f5f5;
}

.label {
  font-size: 0.8rem;
  opacity: 0.8;
}

.role-actuel {
  font-weight: bold;
}

.fleche {
  font-size: 0.7rem;
  transition: transform 0.3s ease;
}

.fleche.ouvert {
  transform: rotate(180deg);
}

.dropdown-menu {
  position: absolute;
  top: 110%;
  right: 0;
  width: 100%;
  background-color: white;
  border: 1px solid #6775d1;
  border-radius: 12px;
  overflow: hidden;
  box-shadow: 0 4px 15px rgba(0,0,0,0.1);
}

.btn-secondaire {
  width: 100%;
  padding: 0.8rem;
  background: none;
  border: none;
  color: #48559b;
  cursor: pointer;
  text-align: left;
  transition: background 0.2s;
}

.btn-secondaire:hover {
  background-color: #fdf5eb;
}

.slide-fade-enter-active, .slide-fade-leave-active {
  transition: all 0.3s ease-out;
}

.slide-fade-enter-from, .slide-fade-leave-to {
  transform: translateY(-10px);
  opacity: 0;
}
</style>