<script setup>
</script>

<template>
    <div class="carre-marronc">
        <h1 class="font-serif centre titre-fin blanc">Incidents en cours</h1>
        <h2 class="centre font-serif chiffre-gras blanc">32</h2>
    </div>
</template>

<style scoped>
.carre-marronc {
  display: flex;
  flex-direction: column;
  justify-content: center;
  align-items: center;
  width: 17rem;
  height: 9rem;
  background-color: #D4B291; 
  border-radius: 30px;
  margin: 4% 0% 0% 0%;
  padding: 1rem;
}

h1 {
    font-weight: normal;
    font-size: 1.9rem;
    margin: 0;
}

h2 {
    font-weight: bold;
    font-size: 4rem;
    margin: 0.5rem 0 0 0;
}

.centre {
    text-align: center;
}
</style>