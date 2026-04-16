<script setup>
  import { inject } from 'vue';
  const naviguer = inject("naviguer");
</script>

<template>
  <div class="container-action">
    <button class="font-serif btn-ajouter" @click="naviguer('AjoutDevis')">Ajouter un devis en lien avec cet appel d'offre</button>
  </div>
</template>

<style scoped>
.container-action {
  display: flex; 
  justify-content: flex-end;
}

.btn-ajouter {
  background-color: #963;
  color: #fffbf3;
  border: none;
  border-radius: 25px;
  padding: 1%;
  font-size: 0.9rem;
  cursor: pointer;
  white-space: nowrap;
}

.btn-ajouter:hover {
  text-decoration: underline;
}
</style>