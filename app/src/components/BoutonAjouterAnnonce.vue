<script setup>
import { useRouter } from 'vue-router';
const router = useRouter();
const allerAjoutAnnonce = () => {
  router.push('/dashboard/ajout-annonce');
};
</script>

<template>
  <div class="container-action">
    <button class="font-serif btn-ajouter" @click="allerAjoutAnnonce">Ajouter une annonce</button>
  </div>
</template>

<style scoped>
.container-action {
  display: flex;
  justify-content: flex-end;
  width: 100%;
  margin-top: 2rem;
}

.btn-ajouter {
  background-color: #48559b;
  color: #fffbf3;
  border: none;
  border-radius: 25px;
  padding: 1%;
  font-size: 1rem;
  cursor: pointer;
}

.btn-ajouter:hover {
  background-color: #6775d1;
  text-decoration: underline;
}

@media (max-width: 1024px) {
  .btn-ajouter {
    margin-bottom: 1.8rem;
    padding: 1.5%;
  }

  .container-action {
    display: flex;
    flex-direction: column;
    align-items: center;
    text-align: center;
    box-sizing: border-box;
  }
}
</style>