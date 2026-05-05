<script setup>
import { ref } from 'vue';
import { useRouter } from 'vue-router';
import { etat, ajouterUtilisateur } from '../store.js';

const router = useRouter();

const nom = ref("");
const prenom = ref("");
const adresse_mail = ref("");
const telephone = ref("");
const date_de_naissance = ref("");
const appartement = ref("");
const copro = ref("");
const mot_de_passe = ref("");
const profilSelectionne = ref("resident");
const messageErreur = ref("");

const ajoutProprietaireResident = async () => {
  messageErreur.value = "";

  const donneesNouveauUser = {
    nom: nom.value.trim(),
    prenom: prenom.value.trim(),
    email: adresse_mail.value.trim(),
    telephone: telephone.value.trim(),
    date_de_naissance: date_de_naissance.value,
    num_logement: appartement.value,
    id_copropriete: copro.value,
    mot_de_passe: mot_de_passe.value,
    role: profilSelectionne.value
  };

  // On appelle la fonction du store
  const succes = await ajouterUtilisateur(donneesNouveauUser);

  if (succes) {
    router.push('/dashboard');
  } else {
    messageErreur.value = etat.value.messageErreur || "Erreur lors de l'ajout de l'utilisateur.";
  }
};
</script>

<template>

  <div class="page-formulaire">
    <div class="bloc-connexion bloc-droite font-seasons marronf">
      <form @submit.prevent="ajoutProprietaireResident">
        <h2 class="centre">
          Ajouter un résident ou un propriétaire
        </h2>
        <div class="input-row">
          <div class="input-group demi-champ">
            <label>Nom</label>
            <input v-model="nom" type="text" placeholder="Nom" required />
          </div>
          <div class="input-group demi-champ">
            <label>Prénom</label>
            <input v-model="prenom" type="text" placeholder="Prénom" required />
          </div>
        </div>

        <div class="input-row">
          <div class="input-group demi-champ">
            <label>Adresse mail</label>
            <input v-model="adresse_mail" type="email" placeholder="votre@email.com" required />
          </div>
          <div class="input-group demi-champ">
            <label>Téléphone</label>
            <input v-model="telephone" type="tel" placeholder="06 12 34 56 78" required />
          </div>
        </div>

        <div class="input-row">
          <div class="input-group demi-champ">
            <label>Date de naissance</label>
            <input v-model="date_de_naissance" type="date" required />
          </div>
          <div class="input-group demi-champ">
            <label>N° Appartement</label>
            <input v-model.number="appartement" type="number" placeholder="Ex: 404" required />
          </div>
        </div>

        <div class="input-group">
          <label>Copropriété rattachée</label>
          <select v-model="copro" required>
            <option value="" disabled>Sélectionner une copropriété...</option>
            <option v-for="c in etat.user.mesCopros" :key="c.id_copropriete" :value="c.id_copropriete">
              {{ c.nom_copropriete }}
            </option>
          </select>
        </div>

        <div class="input-group">
          <label>Mot de passe provisoire</label>
          <input v-model="mot_de_passe" type="text" placeholder="Ex: Accueil06!" required />
          <span class="texte-aide font-serif marronf centre">Communiquez ce mot de passe au résident. Il pourra le
            modifier plus tard.</span>
        </div>

        <div>
          <div>
            <div class="radio-group"> <label class="radio-item">
                <input type="radio" v-model="profilSelectionne" value="resident" name="role">
                <span class="custom-circle"></span>
                Résident
              </label>

              <label class="radio-item">
                <input type="radio" v-model="profilSelectionne" value="proprio" name="role">
                <span class="custom-circle"></span>
                Propriétaire
              </label>
            </div>
          </div>
        </div>
        <div v-if="messageErreur" class="alerte-erreur font-serif">
          {{ messageErreur }}
        </div>
        <button type="submit" class="font-seasons">Ajouter</button>
        <button type="button" class="font-seasons" @click="router.back()">Annuler</button>
      </form>
    </div>
  </div>
</template>

<style scoped>
button {
  background-color: #6775d1;
  color: #fffbf3;
  border: none;
  padding: 4% 4%;
  border-radius: 20px;
  cursor: pointer;
  width: 100%;
  margin-top: 6%;
}

.alerte-erreur {
  background-color: #ffdddd;
  color: #cc0000;
  padding: 10px;
  border-radius: 8px;
  margin-bottom: 1rem;
  font-size: 0.9rem;
  border: 1px solid #ffaaaa;
  text-align: left;
}

.texte-aide {
  font-size: 0.8rem;
  margin-top: 5px;
}

.input-group {
  display: flex;
  flex-direction: column;
  margin-bottom: 5%;
  text-align: left;
}

.page-formulaire {
  display: flex;
  justify-content: center;
  align-items: center;
  min-height: 80vh;
  width: 100%;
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
  max-width: 450px;
  margin-top: 7%;
}

button:hover {
  background-color: #002698;
}


.input-row {
  display: flex;
  gap: 1rem;
  width: 100%;
}

.demi-champ {
  flex: 1;
}

input,
select {
  width: 100%;
  padding: 0.28rem;
  border-radius: 10px;
  border: 1px solid #6775d1;
  box-sizing: border-box;
  color: #002698;
  font-weight: normal;
  font-family: inherit;
}

select option {
  background-color: #fffbf3;
  color: #002698;
}

input::placeholder {
  color: #0026988a;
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