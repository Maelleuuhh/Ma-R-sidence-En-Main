<script>

</script>

<template>
  <div class="centre espace" id="header">
    <img src="../assets/logo/logoMRM.png" alt="Logo" class="top-logo" />
    <h1 class="font-seasons marronf titre">
      Ma Résidence en Main
    </h1>
  </div>
    <div>
    <p class="font-serif gauche marronf marge paragraphe">
      Une plateforme pensée pour simplifier votre quotidien.
    </p>
    <div id="separation"></div>
    <div class="font-alatsi gauche marronf paragraphe">
      <p class="marge">
        Contact :
      </p>
      <p class="marge">
        louis.ciebiera@etu.unice.fr 
      </p>
      <p class="marge">
        reese.dode@etu.unice.fr
      </p>
      <p class="marge">
        maelle.robert@etu.unice.fr
      </p>
      <p class="marge">
        maxime.santarelli@etu.unice.fr
      </p>
    </div>

    <div id="footer" class="centre">
      <p class="font-serif marronf paragraphe bottom">
        © 2026 Ma Résidence en Main - Tous droits réservés
      </p>
    </div>
  </div>

</template>

<style scoped>

.top-logo {
  max-width: 7%;
  height: auto;
  display: block;
  margin-bottom: 0

}

.espace {
  margin-top: 5%;
}

#separation {
    width: 93%;
    height: 4px;
    background-color: #2e5ff3;
    margin: 10px auto;
    border-radius: 2px;
}

.gauche {
  text-align: left;
  width: 100%;
  padding-left: 4%;
  box-sizing: border-box;
}

.marge {
  margin-top: 0;
  margin-bottom: 0;
}

.paragraphe {
  margin-top: 0%;
  margin-bottom: 0%;
  font-size: 1.5rem;
}

.titre {
  margin-top: 0%;
  margin-bottom: 8%;
  font-size: 3rem;
}

.bottom {
  margin-bottom: 3%;
  margin-top: 2%;
}

h1 {
  font-weight: normal;
}

/*======================== Responsive ========================*/
@media (max-width: 768px) {
  .titre {
    font-size: 1.8rem;
    margin-bottom: 2rem;
  }

  .paragraphe {
    font-size: 1rem;
  }

  .gauche {
    text-align: center;
    padding: 0;
  }

  #separation {
    width: 95%;
    margin: 0.5rem auto;
  }

  div#footer p {
    font-size: 0.8rem;
    margin-top: 2rem;
  }

}

</style>