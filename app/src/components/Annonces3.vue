<script setup>
</script>

<template>
    <div class="page-container">
        <h1 class="marronf font-seasons">Dernières annonces :</h1>
    <div class="aligner">
    <div class="carre-marronc">
        <h2 class="font-serif centre titre-fin blanc">Réunion</h2>
        <h3 class="centre font-serif chiffre-gras blanc">blablablablala llalallalallalall alallalala lal ala lla lalal</h3>
    </div>
    <div class="carre-marronc">
        <h2 class="font-serif centre titre-fin blanc">Soirée</h2>
        <h3 class="centre font-serif chiffre-gras blanc">blablab lablalallalallalallal allalallalala lalalall alalal</h3>
    </div>
    <div class="carre-marronc">
        <h2 class="font-serif centre titre-fin blanc">Attention</h2>
        <h3 class="centre font-serif chiffre-gras blanc">blab lab la bla la ll alall alall ala llalal lala lal alala lla lalal blab lab la bla la ll alall alall ala llalal lala lal alala lla lalal blab lab la bla la ll alall alall ala llalal lala lal alala lla lalal</h3>
    </div>
    </div>
    <div class="aligner">
    <button class="marronf font-serif">Voir toutes les annonces</button>    
    </div>
    </div>
</template>

<style scoped>

button {
  background: none;
  border: none;
  color: #D4B291;
  text-decoration: underline;
  cursor: pointer;
  font-size: 1.2rem;
  margin-top: 5%;
}

button:hover {
  color: #963;
}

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

h1{
    font-weight: normal;
    font-size: 1.9rem;
    margin-top: 5%;
    margin-bottom: 0%;  
}

h2 {
    font-weight: normal;
    font-size: 1.9rem;
    margin: 0;
}

h3 {
    font-weight: normal;
    font-size: 1rem;
    margin: 0.5rem 0 0 0;
}


.centre {
    text-align: center;
}

.aligner {
  display: flex;
  flex-direction: row;
  gap: 2rem;
  align-items: flex-start;
  justify-content: center;
}
</style>