<script setup>
import { useRouter } from 'vue-router';

const router = useRouter();

const allerAAjout = () => {
  router.push('/dashboard/ajout-copro');
};
</script>

<template>
  <button @click="allerAAjout" class="btn-ajouter-copro font-serif">
    Ajouter une copropriété
  </button>
</template>

<style scoped>
.btn-ajouter-copro {
  width: 100%;
  padding: 0.4rem;
  background-color:#48559b;
  border-radius: 15px;
  border: 1px solid #fffbf3;
  color:#fffbf3;
  cursor: pointer;
  align-items: center;
  justify-content: center;
  font-size: 1rem;
  transition: all 0.2s ease;
}

.btn-ajouter-copro:hover {
  text-decoration: underline;
  background-color: #6775d1;
}
</style>