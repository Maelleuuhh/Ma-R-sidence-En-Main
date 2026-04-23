<script setup>
import { useRouter } from 'vue-router';
const router = useRouter();
const allerVersAnnonces = ()=>{
    router.push('/dashboard/annonces')
};
</script>

<template>
    <div class="page-container">
        <h1 class="marronf font-seasons">Dernières annonces :</h1>
    <div class="carre-marronc">
        <h2 class="font-serif centre titre-fin blanc">Réunion</h2>
        <h3 class="centre font-serif chiffre-gras blanc">blablablablala llalallalallalall alallalala lal ala lla lalal</h3>
    </div>
    <button class="marronf font-serif" @click="allerVersAnnonces">Voir toutes les annonces</button>    
    </div>
</template>

<style scoped>
button {
  background: none;
  border: none;
  color:#fffbf3;
  cursor: pointer;
  font-size: 1.2rem;
  margin-top: 8%;
  background-color: #963;
  border-radius: 15px;
  padding: 2%;
}

button:hover {
  text-decoration: underline;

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
    margin-top: 10%;
    margin-bottom: 8%;  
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

.page-container {
  display: flex;
  flex-direction: column;
  align-items: center;
}

@media (max-width: 400px) {
  h1 { font-size: 1.5rem; }
  h2 { font-size: 1.4rem; }

  .carre-marronc {
        max-width: 90%;
    }
}

</style>