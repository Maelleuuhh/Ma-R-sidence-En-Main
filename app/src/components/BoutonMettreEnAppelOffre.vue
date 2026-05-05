<script setup>
// import { defineProps } from 'vue';
defineProps({
  idIncident: {
    type: [Number, String],
    required: true
  }
});
</script>

<template>
  <div class="container-action">
    <!-- <button class="font-serif btn-ajouter">Mettre en appel d'offre</button> -->
    <router-link :to="{ name: 'AjoutAppelOffre', query: { incident: idIncident } }" class="font-serif btn-ajouter">
      Mettre en appel d'offre
    </router-link>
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
  text-decoration: none;
  display: inline-block;
}

.btn-ajouter:hover {
  text-decoration: underline;
}
</style>