<script setup>
import { computed } from 'vue';
import { useRoute } from 'vue-router';
import './assets/css/typography.css';

const route = useRoute();

const pagesSansFond = ['LandingPage', 'Connexion', 'Inscription'];

const aBesoinDuFond = computed(() => {
  return !pagesSansFond.includes(route.name);
});
</script>

<template>
  <div :class="{ 'app-container': aBesoinDuFond }">
    <router-view />
  </div>
</template>

<style>
html, body {
  margin: 0 !important;
  padding: 0 !important;
  width: 100%;
  height: 100%;
}

.app-container {
  background-image: url("./assets/images/paysage.jpg");
  background-size: cover;
  background-position: center;
  background-repeat: no-repeat;
  background-attachment: fixed;
  background-color: rgba(255, 255, 255, 0.8);
  background-blend-mode: lighten;
  
  min-height: 100vh;
  width: 100%;
  margin: 0;
  padding: 0;
}
</style>