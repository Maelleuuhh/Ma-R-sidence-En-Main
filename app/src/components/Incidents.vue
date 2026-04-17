<script setup>
    import test1 from '../components/IncidentPourListe.vue';
    import test2 from '../components/BoutonAjouterIncident.vue';
    import { role } from '../store.js';
</script>

<template>
    <h1 class="marronf font-seasons">Liste des incidents</h1>
    <div>
        <test1/>
        <test1/>
    </div>
    <test2/>

    <div class="pagination">
    <button class="nav-btn">&lt;</button>
    
    <button class="page-num active">1</button>
    <button class="page-num">2</button>
    <button class="page-num">3</button>
    <span class="dots">...</span>
    <button class="page-num">12</button>
    
    <button class="nav-btn">&gt;</button>
  </div>
</template>

<style scoped>
.pagination {
  display: flex;
  justify-content: center;
  align-items: center;
  gap: 0.5rem;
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