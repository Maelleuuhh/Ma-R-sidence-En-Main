<script setup>
</script>

<template>
  <div>
    <h1 class="marronf font-seasons">Appels d'offres récents :</h1>
    
    <div class="aligner">
      <div class="carre-marronc">
        <div class="bloc-image">
          <img src="../assets/landing_page/resident.png" alt="Illustration" class="img-illustration" />
        </div>
        <div class="contenu-texte">
          <h2 class="font-serif blanc">Titre1</h2>
          <h3 class="font-serif blanc">blablablablala llalallalallalall alallalala lal ala lla lalal</h3>
        </div>
      </div>

      <div class="carre-marronc">
        <div class="bloc-image">
          <img src="../assets/landing_page/resident.png" alt="Illustration" class="img-illustration" />
        </div>
        <div class="contenu-texte">
          <h2 class="font-serif blanc">Titre2</h2>
          <h3 class="font-serif blanc">blablab lablalallalallalallal allalallalala lalalall alalal</h3>
        </div>
      </div>
    </div>

    <div class="aligner">
      <button class="font-serif bouton-bas">Voir toutes les annonces</button>    
    </div>
  </div>
</template>

<style scoped>
.carre-marronc {
  display: flex;
  flex-direction: row;
  justify-content: flex-start; 
  align-items: center;
  width: 28rem;
  height: 14rem;
  background-color: #6775d1; 
  border-radius: 30px;
  margin-top: 4%;
  padding: 1.5rem;
  gap: 1.5rem;
  box-sizing: border-box;
}

.bloc-image {
  flex-shrink: 0;
}

.img-illustration {
  width: 7rem;
  height: 7rem;
  object-fit: cover;
  border-radius: 15px;
}

.contenu-texte {
  display: flex;
  flex-direction: column;
  text-align: left;
  overflow: hidden;
}

h2 {
  font-weight: normal;
  font-size: 1.7rem;
  margin: 0;
}

h3 {
  font-weight: normal;
  font-size: 0.9rem;
  margin: 0.5rem 0 0 0;
  line-height: 1.2;
}

.bouton-bas {
  background: none;
  border: none;
  color: #6775d1;
  text-decoration: underline;
  cursor: pointer;
  font-size: 1.2rem;
  margin-top: 3rem;
  padding: 0.5rem;
}

.bouton-bas:hover {
  color: #48559b;
}

.aligner {
  display: flex;
  flex-direction: row;
  gap: 2rem;
  justify-content: center;
  flex-wrap: wrap;
}

h1 {
  font-weight: normal;
  font-size: 1.9rem;
  margin-top: 5%;
  text-align: left;
}
</style>