<script setup>
    import test1 from '../components/AppelOffrePourListe.vue';
    import { etat } from '../store.js';
</script>

<template>
    <h1 class="marronf font-seasons">Liste des appels d'offre</h1>
    <div>
        <test1/>
        <test1/>
    </div>
    <!-- <test2/> -->

    
</template>

<style scoped>
.pagination {
  display: flex;
  justify-content: center;
  align-items: center;
  gap: 0.5rem;
  margin-top: 4%;
}

.page-num, .nav-btn {
  background: white;
  border: 1px solid #D4B291;
  color: #D4B291;
  padding: 8px 14px;
  border-radius: 8px;
  cursor: pointer;
}

.page-num.active {
  background-color: #D4B291;
  color: white;
  font-weight: bold;
}

.page-num:hover:not(.active) {
  background-color: #f5f5f5;
}

.dots {
  color: #D4B291;
}

h1 {
    font-weight: normal;
    font-size: 2rem;
    margin: 0.1rem 0 0 0;
}

</style>