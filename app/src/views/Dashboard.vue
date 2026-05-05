<script setup>
import BarreDashboard from '../components/BarreDashboard.vue';
</script>

<template>
    <div class="dashboard">
        <BarreDashboard />
        <div class="droite">
            <router-view />
        </div>
    </div>
</template>

<style scoped>
.bouton {
  display: flex;
  justify-content: flex-end; 
  width: 100%;
  padding: 0 1rem 1rem 0; 
  box-sizing: border-box;
}

.dashboard {
  display: flex;
  flex-direction: row;
  min-height: 100vh;
  width: 100%;
}

.droite {
  flex: 1;
  display: flex;
  flex-direction: column;
  overflow-y: auto;
  padding: 2% 4%;
}

@media (max-width: 768px) {
  .bouton {
    justify-content: center;
    padding: 1rem 0;
  }
}
</style>
