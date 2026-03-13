<script setup>
import HeaderLanding from '../components/HeaderLanding.vue'
import Footer from '../components/Footer.vue'
</script>

<template>
  <HeaderLanding />
  <main>
    <h1>Ma Résidence en Main</h1>
    <h2>La gestion de copropriété en toute simplicité.</h2>
  </main>
  <Footer />
</template>

<style scoped>
  h1 {
    font-family: 'TheSeasons', 'DMSerifDisplay';
    font-size: 6em;
    font-weight: normal;
    color: #996633;
    text-align: center;
  }
  h2 {
    font-size: 1.5em;
    font-family: 'DMSerifDisplay', serif;
    font-style: normal;
    color: #d7ae85;
    text-align: center;
    margin-top: -2em;
  }
</style>
