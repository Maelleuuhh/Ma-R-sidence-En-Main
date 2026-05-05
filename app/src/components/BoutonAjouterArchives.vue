<script setup>
import { useRouter } from 'vue-router';
const router = useRouter();
const allerAjoutArchives = () => {
  router.push('/dashboard/ajout-archives');
};
</script>

<template>
  <div class="container-action">
    <button class="font-serif btn-ajouter" @click="allerAjoutArchives">Ajouter une archive</button>
  </div>
</template>

<style scoped>
.container-action {
  display: flex; 
  justify-content: flex-end;
  margin-top: 2rem;
}

.btn-ajouter {
  background-color: #48559b;
  color: #fffbf3;
  border: none;
  border-radius: 25px;
  padding: 2%;
  font-size: 0.9rem;
  cursor: pointer;
  white-space: nowrap;
}

.btn-ajouter:hover {
  text-decoration: underline;
}
</style>