<script setup>
import { ref, onMounted } from 'vue';
import imageParDefaut from '../assets/landing_page/resident.png';
import {  API_BASE_URL, etat, recupererIncidentPrioritaire, recupererIncidents, VotePrioriteIncident } from '../store.js';
// Bouton role
import BoutonMettreEnAppelOffre from '../components/BoutonMettreEnAppelOffre.vue';
import BoutonPrioriserIncident from '../components/BoutonPrioriserIncident.vue';
// etats incidents
import EtatsIncidentEnCours from '../components/EtatsIncidentEnCours.vue'
import EtatsIncidentNonTraite from '../components/EtatsIncidentNonTraite.vue';
import EtatsIncidentAnnule from '../components/EtatsIncidentAnnule.vue';
import EtatsIncidentResolu from '../components/EtatsIncidentResolu.vue';

const incidents = ref([]);
const idIncidentPrioritaire = ref(null);
onMounted(async () => {
  incidents.value = await recupererIncidents();
  idIncidentPrioritaire.value = await recupererIncidentPrioritaire(etat.value.user.id);
});

const gererPriorite = async (incidentId) => {
  const ancienVote = idIncidentPrioritaire.value;
  if (idIncidentPrioritaire.value !== incidentId) {
    idIncidentPrioritaire.value = incidentId;
  } else {
    idIncidentPrioritaire.value = null;
  }
  const res = await VotePrioriteIncident(etat.value.user.id,incidentId);
  
  if (!res){
    idIncidentPrioritaire.value = ancienVote; // Rétablir l'ancien vote en cas d'erreur
    alert("Impossible d'enregistrer votre vote pour le moment. Veuillez réessayer.");
  } else {
    console.log("Nouvel incident prioritaire : ", idIncidentPrioritaire.value);
  }
};

const conversionDate = (dateBDD) => {
  if (!dateBDD) {
    return "";
  } else {
    const date = new Date(dateBDD);
    return date.toLocaleDateString('fr-FR', { day: 'numeric', month: 'long', year: 'numeric' });
  }
};

</script>

<template>
  <div v-for="incident in incidents" :key="incident.num_incident" class="liste-incidents">
    <div class="carre-marronc">
      <div class="bloc-image">
        <img :src="incident.url_photo !== '' ? API_BASE_URL+incident.url_photo : imageParDefaut" alt="Photo incident"
          class="img-illustration" />
      </div>
      <div class="contenu-texte blanc">
        <div class="etat">
          <!-- etat -->
          <EtatsIncidentEnCours v-if="incident.statut === 'en cours'" />
          <EtatsIncidentAnnule v-if="incident.statut === 'annulé'" />
          <EtatsIncidentNonTraite v-if="incident.statut === 'non traité'" />
          <EtatsIncidentResolu v-if="incident.statut === 'résolu'" />

          <!-- role -->
          <BoutonMettreEnAppelOffre v-if="etat.role === 'syndic' && (incident.statut === 'non traité')"  :idIncident="incident.num_incident"/>
          <BoutonPrioriserIncident
            v-if="(etat.role === 'proprio') && (incident.statut === 'non traité' || incident.statut === 'en cours')"
            @click="gererPriorite(incident.num_incident)" :estPrioritaire="idIncidentPrioritaire === incident.num_incident" />
        </div>
        <h1 class="font-seasons">{{ incident.titre }}</h1>
        <h2 class=" font-serif">{{ incident.description }}</h2>
        <div class="bas">
          <div class="font-serif">
            <h3>Signalé le {{ conversionDate(incident.date_signalement) }}</h3>
            <h3>par {{ incident.prenom }} {{ incident.nom }}</h3>
          </div>
          <!-- nb vote -->
          <div v-if="incident.nb_votes > 0" class="compteur-votes font-serif">
            {{ incident.nb_votes }}
            {{ incident.nb_votes > 1 ? 'priorités' : 'priorité' }}
          </div>
        </div>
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
  flex-shrink: 1;
  width: 100%;
  height: auto;
  background-color: #6775d1;
  border-radius: 30px;
  margin: 4% 0% 0% 0%;
  padding: 1rem;
  box-sizing: border-box;
}


.bloc-image {
  flex-shrink: 0;
}

.img-illustration {
  width: 15rem;
  height: 14rem;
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
  margin-top: 0.5;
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
  /* text-align: right; */
  width: 100%;
}

.etat {
  display: flex;
  justify-content: flex-end;
  width: 100%;
  gap: 4%;
}

.bas {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-top: auto;
}

.compteur-votes {
  background-color: #002698;
  /* color: #002698; */
  padding: 8px 15px;
  border-radius: 20px;
  font-size: 0.9rem;
}

@media (max-width: 1024px) {
  .carre-marronc {
    width: 95%;
    height: auto;
    min-height: 16rem;
    margin: 2rem auto;
    flex-direction: column;
    padding: 2rem;
    text-align: center;
  }

  .contenu-texte {
    margin-left: 0;
    margin-top: 1.5rem;
    align-items: center;
  }

  .img-illustration {
    width: 100%;
    max-width: 20rem;
    height: 12rem;
  }

  .etat {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 10px;
    margin-bottom: 1rem;
  }

  h3 {
    text-align: center;
  }

  .bas {
    flex-direction: column;
    gap: 10px;
    align-items: center;
  }
}
</style>