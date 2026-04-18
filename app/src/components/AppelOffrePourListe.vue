<script setup>
    import test1 from '../components/BoutonAjouterDevis.vue';
</script>

<template>
    <div class="carre-marronc">
        <div class="bloc-image">
          <img src="../assets/landing_page/resident.png" alt="Illustration" class="img-illustration" />
        </div>
        <div class="contenu-texte blanc">
          <test1/>
        <h1 class="font-seasons">Titre de l'incident</h1>
        <h2 class=" font-serif">gros texte de description de l'incident gros texte de description de l'incident gros texte de description de l'incident gros texte de description de l'incident gros texte de description de l'incident</h2>
        <div class="font-serif">
        <h3>secteur d'activité : [blabla]</h3>
        <h3>date de mise en ligne : [blabla]</h3>
        <h3>date d'expiration : [blabla]</h3>
        </div>
        </div>
    </div>
</template>

<style scoped>

.carre-marronc {
  display: flex;
  flex-direction: row;
  justify-content: center;
  align-items: center;
  width: 58rem;
  height: 18rem;
  background-color: #D4B291; 
  border-radius: 30px;
  margin: 4% 0% 0% 0%;
  padding: 1rem;
  box-sizing: border-box;
}


.bloc-image {
  flex-shrink: 0;
}

.img-illustration {
  width: 16rem;
  height: 16rem;
  object-fit: cover;
  border-radius: 15px;
}

.contenu-texte {
  display: flex;
  flex-direction: column;
  text-align: left;
  overflow: hidden;
  margin-left: 2rem;
}

h1 {
    font-weight: normal;
    font-size: 1.9rem;
    margin: 0;
}

h2 {
    font-weight: normal;
    font-size: 1rem;
    margin: 0.5rem 0 1rem 0;
}

h3 {
    font-weight: normal;
    font-size: 0.8rem;
    margin: 0 0 0 0;
    text-align: right;
    width: 100%;
}

.etat {
    display: flex;
    justify-content: flex-end;
    width: 100%;
    gap: 4%;
}


@media (max-width: 1024px) {
  .carre-marronc {
    width: 95%;
    height: auto;
    min-height: 18rem;
    margin: 20px auto;
  }
}

@media (max-width:1024px) {
  .carre-marronc {
    flex-direction: column;
    padding: 2rem;
    height: auto;
  }

  .bloc-image {
    margin-bottom: 1rem;
  }

  .img-illustration {
    width: 100%;
    max-width: 15rem;
    height: 15rem;
  }

  .contenu-texte {
    margin-left: 0;
    align-items: center;
    text-align: center;
  }

  h2 {
    font-size: 0.95rem;
  }

  h3 {
    text-align: center;
    margin-top: 0.3rem;
  }
}

</style>