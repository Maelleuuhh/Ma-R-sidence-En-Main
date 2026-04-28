<script setup>
import { ref, onMounted } from "vue";
import { useRouter, useRoute } from "vue-router";
import { recupererSecteursActivite, recupererIncidents } from "../store";

const router = useRouter();
const route = useRoute();

const titre_appel_offre = ref("");
const description = ref("");
const secteur_activite = ref("");
const date_expiration = ref("");
const secteurs = ref([]);

onMounted(async () => {
  secteurs.value = await recupererSecteursActivite();

  const incidentId = route.query.incident;
  if (incidentId) {
    const incidents = await recupererIncidents();
    const incidentRecherche = incidents.find((i) => i.id == incidentId);

    if (incidentRecherche) {
      titre_appel_offre.value = `Appel d'offre : ${incidentRecherche.titre}`;
      description.value = `Description de l'incident : ${incidentRecherche.description}`;
    }
  }
});

const ajouterAppelOffre = () => {
  console.log("Appel d'offre créé :", {
    titre: titre_appel_offre.value,
    description: description.value,
    id_secteur: secteur_activite.value,
    date_expiration: date_expiration.value,
  });
  router.push('/dashboard/appels-offres');
};

const annuler = () => {
  router.back();
};

</script>

<template>
  <div class="page-formulaire">
    <div class="bloc-connexion font-seasons marronf">
      <form @submit.prevent="ajouterAppelOffre">
        <h1>
          Ajouter un appel d'offre
        </h1>

        <div class="input-group">
          <label>Titre</label>
          <input v-model="titre_appel_offre" type="text" required />
        </div>

        <div class="input-group">
          <label>Description</label>
          <textarea v-model="description" rows="4" class="champ-texte font-serif" required></textarea>
        </div>

        <div class="input-group">
          <label>Secteur d'activité</label>
          <select v-model="secteur_activite" required>
            <option value="">Sélectionnez un secteur d'activité</option>
            <option v-for="secteur in secteurs" :key="secteur.id_secteur_activite" :value="secteur.id_secteur_activite">
              {{ secteur.nom_du_secteur }}
            </option>
          </select>
        </div>

        <div class="input-group">
          <label>Date d'expiration</label>
          <input v-model="date_expiration" type="date" required />
        </div>

        <button type="submit" class="font-seasons">Publier l'appel d'offre</button>
        <button type="button" class="font-seasons" @click="annuler">Annuler</button>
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
.page-formulaire {
  display: flex;
  justify-content: center;
  align-items: center;
  min-height: 80vh;
  width: 100%;
}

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
  font-size: 180%;
  margin-top: 1%;
}

.bloc-connexion {
  width: 100%;
  max-width: 400px;
  text-align: center;
}

button:hover {
  background-color: #996633;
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
  fill: #D4B291;
}

input,
textarea,
select {
  width: 100%;
  border-radius: 10px;
  padding: 1%;
  border: 1px solid #D4B291;
  color: #996633;
  font-family: DM serif display, serif;
  box-sizing: border-box;
}

textarea {
  resize: vertical;
}

select option {
  font-family: DM serif display, serif;
  background-color: #fffbf3;
  color: #996633;
}

input:focus,
textarea:focus,
select:focus {
  outline: none;
  border-color: #996633;
}

form {
  width: 100%;
}

@media (max-width: 768px) {
  .parent-flex {
    flex-direction: column;
    padding: 3.75rem 5% 7.5rem 5%;
    justify-content: flex-start;
  }


  .bloc-connexion {
    max-width: 100%;
  }

}
</style>