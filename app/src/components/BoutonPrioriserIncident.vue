<script setup>
// import { defineProps } from 'vue';

defineProps({
  estPrioritaire: Boolean
});
</script>

<template>
  <div class="container-action">
    <button class="font-serif btn-ajouter" :class="{ 'actif': estPrioritaire }">
      {{ estPrioritaire ? 'Prioritaire' : 'Prioriser cet incident' }}
    </button>
  </div>
</template>

<style scoped>
.container-action {
  display: flex; 
  justify-content: flex-end;
}

.btn-ajouter {
  background-color: #48559b;
  color: #fffbf3;
  border: none;
  border-radius: 25px;
  padding: 4%;
  font-size: 0.9rem;
  cursor: pointer;
  white-space: nowrap;
}

.btn-ajouter:hover {
  text-decoration: underline;
}

.actif {
  background-color: #0984e3 !important;
  transform: scale(1.05);
}
</style>