<script setup>
import { ref } from 'vue';
import { useRoute, useRouter } from 'vue-router';
import { ajouterDevis } from '../store.js';

const route = useRoute();
const router = useRouter();
const idAppelConcerne = route.params.id;

const titre_devis = ref('');
const description_devis = ref('');
const nomFichierSelectionne = ref('');
const fichier_devis = ref(null);

const annuler = () => {
  router.back();
};

const gererFichier = (event) => {
  const file = event.target.files[0];
  if (file) {
    fichier_devis.value = file;
    nomFichierSelectionne.value = file.name;
  }
};

const envoieDevis = async () => {
  if (!titre_devis.value || !fichier_devis.value) {
    alert("Le titre et le fichier PDF sont obligatoires.");
    return;
  }

  // on utilise FormData pour envoyer un fichier
  const infosDevis = new FormData();
  infosDevis.append('id_appel_offre', idAppelConcerne);
  infosDevis.append('id_devis', idAppelConcerne);
  infosDevis.append('titre_devis', titre_devis.value);
  infosDevis.append('message', description_devis.value);
  infosDevis.append('devis', fichier_devis.value);

  const reponse = await ajouterDevis(infosDevis);

  if (reponse.succes) {
    alert("Votre devis a bien été envoyé !");
    router.push('/dashboard/appels-offres');
  } else {
    alert("Erreur : " + reponse.message);
  }
};

</script>

<template>
  <div class="page-formulaire">
    <div class="bloc-connexion font-seasons marronf">
      <form @submit.prevent="envoieDevis">
        <h1>
          Ajouter un devis
        </h1>
        <div class="input-group">
          <label>Titre</label>
          <input v-model="titre_devis" type="text" />
        </div>
        <div class="input-group">
          <label>Description</label>
          <textarea v-model="description_devis" rows="4"></textarea>
        </div>

        <div class="input-group">
          <label>Pdf de votre devis</label>
          <label for="file-upload" class="drop-zone">
            <span class="drop-zone-text font-seasons">
              {{ nomFichierSelectionne || "Glissez le pdf ici ou cliquez" }}
            </span>
            <input type="file" id="file-upload" @change="gererFichier" accept=".pdf" />
          </label>
        </div>

        <button type="submit" class="font-seasons">Valider</button>
        <button type="button" @click="annuler" class="font-seasons">Annuler</button>
      </form>
    </div>
  </div>
  <div class="custom-shape-divider-bottom-1773599053">
    <svg data-name="Layer 1" viewBox="0 0 1200 120" preserveAspectRatio="none">
      <path
        d="M0,0V46.29c47.79,22.2,103.59,32.17,158,28,70.36-5.37,136.33-33.31,206.8-37.5C438.64,32.43,512.34,53.67,583,72.05c69.27,18,138.3,24.88,209.4,13.08,36.15-6,69.85-17.84,104.45-29.34C989.49,25,1113-14.29,1200,52.47V0Z"
        opacity=".25" class="shape-fill"></path>
      <path
        d="M0,0V15.81C13,36.92,27.64,56.86,47.69,72.05,99.41,111.27,165,111,224.58,91.58c31.15-10.15,60.09-26.07,89.67-39.8,40.92-19,84.73-46,130.83-49.67,36.26-2.85,70.9,9.42,98.6,31.56,31.77,25.39,62.32,62,103.63,73,40.44,10.79,81.35-6.69,119.13-24.28s75.16-39,116.92-43.05c59.73-5.85,113.28,22.88,168.9,38.84,30.2,8.66,59,6.17,87.09-7.5,22.43-10.89,48-26.93,60.65-49.24V0Z"
        opacity=".5" class="shape-fill"></path>
      <path
        d="M0,0V5.63C149.93,59,314.09,71.32,475.83,42.57c43-7.64,84.23-20.12,127.61-26.46,59-8.63,112.48,12.24,165.56,35.4C827.93,77.22,886,95.24,951.2,90c86.53-7,172.46-45.71,248.8-84.81V0Z"
        class="shape-fill"></path>
    </svg>
  </div>
</template>

<style scoped>
.drop-zone {
  width: 100%;
  height: 100px;
  border: 2px dashed #6775d1;
  border-radius: 15px;
  display: flex;
  align-items: center;
  justify-content: center;
  cursor: pointer;
  background-color: #ffff;
  transition: background ease;
  margin-top: 5px;
}

.drop-zone:hover {
  background-color: #fcf1e5;
}

.drop-zone-text {
  color: #002698;
  font-size: 0.9rem;
}

input[type="file"] {
  display: none;
}

.page-formulaire {
  display: flex;
  justify-content: center;
  align-items: center;
  min-height: 80vh;
  width: 100%;
}

button {
  background-color: #6775d1;
  color: #ffff;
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
  font-size: 180%;
  margin-top: 1%;
}

.bloc-connexion {
  width: 100%;
  max-width: 400px;
  text-align: center;
}

button:hover {
  background-color: #002698;
}

.svg {
  position: relative;
  display: block;
  width: calc(100% + 1.3px);
  height: 158px;
}

.custom-shape-divider-bottom-1773599053 {
  position: absolute;
  bottom: 0;
  left: 0;
  width: 100%;
  overflow: hidden;
  line-height: 0;
  transform: rotate(180deg);
  z-index: -1;
}

.shape-fill {
  fill: #6775d1;
}

input,
textarea {
  width: 100%;
  padding: 1%;
  border-radius: 10px;
  border: 1px solid #6775d1;
  color: #002698;
}

textarea {
  resize: vertical;
}

input:focus,
textarea:focus {
  outline: none;
  border-color: 5px solid #002698;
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
  .parent-flex {
    flex-direction: column;
    padding: 3.75rem 5% 7.5rem 5%;
    justify-content: flex-start;
  }

  .bloc-gauche {
    padding-right: 0;
    margin-bottom: 2.5rem;
    width: 100%;
  }

  .bloc-droite {
    width: 100%;
  }

  .bloc-connexion {
    max-width: 100%;
  }

  .top-logo {
    max-width: 30%;
  }

  h1 {
    font-size: 1.8rem;
  }
}
</style>