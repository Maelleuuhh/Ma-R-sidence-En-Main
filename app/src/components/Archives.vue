<script setup>
import { ref, onMounted, computed } from 'vue';
import imageParDefaut from '../assets/landing_page/resident.png';
import { etat, recupererArchives, recupererIncidents } from '../store.js';
import IncidentPourListe from '../components/IncidentPourListe.vue';
import BoutonAjouterArchives from './BoutonAjouterArchives.vue';
// etats incidents
import EtatsIncidentAnnule from '../components/EtatsIncidentAnnule.vue';
import EtatsIncidentResolu from '../components/EtatsIncidentResolu.vue';

const incidents = ref([]);
const archivesDocuments = ref([]);
onMounted(async () => {
    incidents.value = await recupererIncidents();
    archivesDocuments.value = await recupererArchives();
});

// pour avoir les incidents résolu seulement
const historiqueTravaux = computed(() => {
    return incidents.value.filter(i => i.statut === 'résolu');
});


const conversionDate = (dateBDD) => {
    if (!dateBDD) {
        return "";
    } else {
        const date = new Date(dateBDD);
        return date.toLocaleDateString('fr-FR', { day: 'numeric', month: 'long', year: 'numeric' });
    }
};

const ouvrirDocument = (url) => {
    window.open(url, '_blank');
};

</script>

<template>
    <div class="archives">
        <h1 class="marronf font-seasons">Archives de la copropriété :</h1>
        <div class="archive-envoyer">
            <h2 class="marronf">Documents officiels :</h2>
            <div class="liste-docs blanc">
                <div v-for="doc in archivesDocuments" :key="doc.id_archive" class="carte-doc">
                    <div class="doc-infos">
                        <p class="doc-nom font-seasons">{{ doc.titre_archive }}</p>
                        <p class="doc-details font-serif">Archive du {{ conversionDate(doc.date) }}</p>
                    </div>
                    <button @click="ouvrirDocument(doc.url_fichier)" class="bouton-voir blanc font-serif">Voir le document</button>
                </div>
            </div>
        </div>
        <div class="archive-travaux">
            <h2 class="marronf">Historique des travaux :</h2>
            <div v-if="historiqueTravaux.length > 0">
                <div v-for="incident in historiqueTravaux" :key="incident.id" class="carre-marronc">
                    <div class="bloc-image">
                        <img :src="incident.url_photo !== '' ? incident.url_photo : imageParDefaut" alt="Photo incident"
                            class="img-illustration" />
                    </div>
                    <div class="contenu-texte blanc">
                        <div class="etat">
                            <EtatsIncidentAnnule v-if="incident.statut === 'annulé'" />
                            <EtatsIncidentResolu v-if="incident.statut === 'résolu'" />
                        </div>
                        <h1 class="font-seasons">{{ incident.titre }}</h1>
                        <h2 class="font-serif">{{ incident.description }}</h2>
                        <div class="bas">
                            <div class="font-serif">
                                <h3>Signalé le {{ conversionDate(incident.date_signalement) }}</h3>
                                <h3>par {{ incident.signale_par }}</h3>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div v-else class="vide font-serif centre">
                Aucun historique de travaux disponible pour le moment...
            </div>
        </div>
        <!-- <BoutonAjouterArchives class="centre" v-if="etat.role === 'syndic' || (estConseilSyndical && etat.role === 'proprio')" /> -->
        <BoutonAjouterArchives class="centre" v-if="etat.role === 'syndic'" />
    </div>
</template>

<style scoped>
h1 {
    font-weight: normal;
    font-size: 2rem;
    margin-bottom: 1rem;
}

h2 {
    /* border-bottom: 2px solid #D4B291; */
    font-weight: normal;
    padding-bottom: 0.5rem;
    margin-bottom: 1.5rem;
}

.carre-marronc {
    display: flex;
    flex-direction: row;
    justify-content: center;
    align-items: center;
    flex-shrink: 1;
    width: 100%;
    height: auto;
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

.contenu-texte h2 {
    font-weight: normal;
    font-size: 1rem;
    margin: 0.5rem 0 1rem 0;
}

.archive-travaux h3 {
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

.vide {
    font-style: italic;
    color: #996633;
    padding: 1rem 0;
}

.liste-docs {
    display: flex;
    flex-direction: column;
    gap: 10px;
    margin-bottom: 2rem;
}

.carte-doc {
    display: flex;
    justify-content: space-between;
    align-items: center;
    background-color: #D4B291;
    /* border-left: 5px solid #996633; */
    padding: 1rem 1.5rem;
    border-radius: 20px;
}

.doc-nom {
    margin: 0;
    font-size: 1.3rem;
}

.doc-details {
    font-size: 0.8rem;
    margin: 5px 0 0 0;
}

.bouton-voir {
    background-color: #996633;
    border: none;
    padding: 8px 15px;
    border-radius: 20px;
    cursor: pointer;
    font-size: 0.8rem;
}

.bouton-voir:hover {
    text-decoration: underline;
}

@media (max-width: 1024px) {

    h1 {
        font-weight: normal;
        font-size: 1.7rem;
    }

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

    .carte-doc {
        flex-direction: column;
        gap: 15px;
        text-align: center;
        padding: 1.5rem;
    }

    .doc-nom {
        font-size: 1.1rem;
    }

    .bouton-voir {
        width: 100%;
    }
}
</style>