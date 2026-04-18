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
/* Conteneur principal */
.page-container {
  display: flex;
  flex-direction: column;
  align-items: center; /* Centre tout le contenu de la page */
  padding: 1rem;
}

h1 {
  font-weight: normal;
  font-size: 1.9rem;
  margin-top: 5%;
  margin-bottom: 1rem;
  text-align: center;
}

/* La zone qui contient tes carrés */
.aligner {
  display: flex;
  flex-direction: row;
  flex-wrap: wrap;       /* PERMET DE PASSER À LA LIGNE SUR MOBILE */
  gap: 2rem;
  align-items: stretch;  /* Aligne les carrés à la même hauteur si possible */
  justify-content: center;
  width: 100%;
}

.carre-marronc {
  display: flex;
  flex-direction: column;
  justify-content: center;
  align-items: center;
  
  /* ADAPTATIF */
  width: 100%;           /* Prend toute la largeur sur mobile */
  max-width: 17rem;      /* Garde ta taille d'origine sur PC */
  min-height: 9rem;      /* Hauteur minimum (au lieu de height fixe) */
  height: auto;          /* S'agrandit si le texte est très long */
  
  background-color: #D4B291; 
  border-radius: 30px;
  padding: 1.5rem;
  box-sizing: border-box; /* Évite que le padding ne fasse déborder le carré */
}

h2 {
  font-weight: normal;
  font-size: 1.7rem;
  margin: 0;
}

h3 {
  font-weight: normal;
  font-size: 1rem;
  margin: 0.5rem 0 0 0;
  line-height: 1.3;
}

.centre {
  text-align: center;
}

button {
  background: none;
  border: none;
  color: #D4B291;
  text-decoration: underline;
  cursor: pointer;
  font-size: 1.2rem;
  margin-top: 2rem;
  width: fit-content;
}

button:hover {
  color: #963;
}

@media (max-width: 768px) {
  .aligner {
    flex-direction: column; /* Force l'empilement vertical */
    align-items: center;
  }
  
  .carre-marronc {
    max-width: 90%; /* Prend plus de place sur smartphone */
  }
}
</style>