<script setup>
import FooterLanding from '../components/Footer.vue';
import HeaderLanding from '../components/HeaderLanding.vue'
import MainLanding from '../components/MainLanding.vue'
</script>

<template>
  <header>
    <HeaderLanding />
  </header>
  <div class="centre">
    <h1 class="titre font-seasons marronf">Ma Résidence en Main</h1>
    <h2 class="soustitre font-serif marronc espace">La gestion de copropriété en toute simplicité.</h2>
  </div>
  <main id="main">
    <MainLanding />
  </main>
  <footer id="footer">
    <FooterLanding />
  </footer>
</template>

<style scoped>
.espace {
  margin-bottom: 16%;
}

h1 {
  font-weight: normal;
  margin-top: 10%;
  margin-bottom: 0%;
  font-size: 6vw;
}

h2 {
  font-weight: normal;
  margin-top: 0%;
  margin-bottom: 0%;
  font-size: 1.5vw;
}

@media (max-width: 768px) {

  h1 {
    font-size: 4rem;
  }

  h2 {
    font-size: 1.4rem;
  }

}
</style>