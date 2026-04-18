<script setup>
</script>

<template>

<div class="bloc-connexion bloc-droite font-seasons marronf">
    <form @submit.prevent="gererConnexion">
      <h2>
        Ajouter un résident ou un propriétaire
      </h2>
      <div class="input-group">
        <label>Nom</label>
        <input 
          v-model="adresse_mail" 
          type="text" 
        />
      </div>
      <div class="input-group">
        <label>Prénom</label>
        <input 
          v-model="adresse_mail" 
          type="text" 
        />
      </div>
      <div class="input-group">
        <label>Adresse mail </label>
        <input 
          v-model="adresse_mail" 
          type="text" 
        />
      </div>

      <div class="input-group">
        <label>Copropriété rattachée</label>
        <input 
          v-model="copro" 
          type="text" 
        />
      </div>

      <div class="input-group">
        <label>Mot de passe </label>
        <input 
          v-model="mot_de_passe" 
          type="text" 
        />
      </div>


      <div>
        <div>
          <div class="radio-group"> <label class="radio-item">
            <input type="radio" v-model="profilSelectionne" value="syndic" name="role">
            <span class="custom-circle"></span>
            Résident
          </label>

          <label class="radio-item">
            <input type="radio" v-model="profilSelectionne" value="artisan" name="role">
            <span class="custom-circle"></span>
            Propriétaire
          </label>
          </div>
        </div>
      </div>
      
      <button type="submit" class="font-seasons">Ajouter</button>
    </form>
</div>
</template>

<style scoped>

button {
  background-color: #D4B291;
  color: #fffbf3;
  border: none;
  padding: 4% 4%;
  border-radius: 20px;
  cursor: pointer;
  width: 100%;
  margin-top: 6%;
}

.input-group {
  display: flex;
  flex-direction: column;
  margin-bottom: 5%;
  text-align: left;
}


h1 {
  font-weight: normal;
  font-size: 250%;
}

h2 {
  font-weight: normal;
  font-size: 180%;
  margin-top: 1%;
}

h3 {
  font-weight: normal;
  font-size: 80%;
  margin-top: 1%;
}

.bloc-droite {
  flex: 1;
  display: flex;
  justify-content: center;
  align-items: center;
}

.bloc-connexion {
  width: 100%;
  max-width: 400px;
  margin-top: 7%; 
}

button:hover {
    background-color: #996633;
}

input {
  width: 100%;
  padding: 1%;
  border-radius: 10px;
  border: 1px solid #D4B291;
}

form {
  width: 100%;
  max-width: 90%;
}

.radio-group {
  display: flex;
  justify-content: flex-start;
  gap: 20px;
  margin-bottom: 5%;
}

.radio-item {
  display: flex;
  align-items: center;
  cursor: pointer;
}

@media (max-width: 768px) {

  .bloc-droite {
    width: 100%;
  }

  .bloc-connexion {
    max-width: 100%;
  }


  h1 {
    font-size: 1.8rem;
  }
}

</style>