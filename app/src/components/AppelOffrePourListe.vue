<script setup>
// import { defineProps } from 'vue';
import { etat, API_BASE_URL } from '../store.js';
import imageParDefaut from '../assets/landing_page/resident.png';
import BoutonAjouterDevis from '../components/BoutonAjouterDevis.vue';

const props = defineProps({
    appel: {
        type: Object,
        required: true,
        default: () => ({
            id_appel_offre: null,
            titre_appel_offre: "Titre non spécifié",
            description: "Aucune description fournie.",
            secteur_activité_recherche: "Général",
            date_mise_en_ligne: null,
            date_expiration: null,
            url_photo: null
        })
    }
});

const formaterDate = (dateString) => {
    if (!dateString) return "[Date inconnue]";
    const date = new Date(dateString);
    return date.toLocaleDateString('fr-FR', { day: 'numeric', month: 'long', year: 'numeric' });
};
</script>

<template>
    <div class="carre-marronc">
        <div class="bloc-image">
            <img :src="props.appel.url_photo !== '' ? API_BASE_URL+props.appel.url_photo : imageParDefaut" alt="Photo incident"
                class="img-illustration" />
        </div>

        <div class="contenu-texte blanc">
            <div class="zone-bouton">
                <BoutonAjouterDevis v-if="etat.role === 'entreprise'" :idAppel="props.appel.id_appel_offre" />
            </div>

            <h1 class="font-seasons">{{ props.appel.titre_appel_offre }}</h1>

            <p class="font-serif description-longue">
                {{ props.appel.description }}
            </p>

            <div class="infos-footer font-serif">
                <h3>Secteur : {{ props.appel.nom_du_secteur }}</h3>
                <h3>Mise en ligne : {{ formaterDate(props.appel.date_mise_en_ligne) }}</h3>
                <h3>Expiration : {{ formaterDate(props.appel.date_expiration) }}</h3>
            </div>
        </div>
    </div>
</template>

<style scoped>
.carre-marronc {
    display: flex;
    flex-direction: row;
    justify-content: flex-start;
    align-items: stretch;
    /* Permet au cadre de s'étirer selon le texte */
    width: 58rem;
    /* On enlève height: 18rem pour que ça s'agrandisse */
    min-height: 18rem;
    height: auto;
    background-color: #6775d1;
    border-radius: 30px;
    margin: 2rem 0;
    padding: 1.5rem;
    box-sizing: border-box;
}

.bloc-image {
    flex-shrink: 0;
    display: flex;
    align-items: flex-start;
    /* Image calée en haut */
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
    margin-left: 2rem;
    flex: 1;
    /* Prend l'espace restant */
}

.zone-bouton {
    display: flex;
    justify-content: flex-end;
}

h1 {
    font-weight: normal;
    font-size: 1.9rem;
    margin: 0.5rem 0;
}

.description-longue {
    font-size: 1.1rem;
    line-height: 1.5;
    margin-bottom: 2rem;
    white-space: pre-wrap;
    /* Pour garder les retours à la ligne */
}

.infos-footer {
    margin-top: auto;
    /* Pousse les dates tout en bas du carré */
}

h3 {
    font-weight: normal;
    font-size: 0.85rem;
    margin: 0.2rem 0;
    text-align: right;
    opacity: 0.9;
}

.blanc {
    color: white;
}

/* Responsive simple pour éviter les débordements sur petits écrans */
@media (max-width: 1024px) {
    .carre-marronc {
        width: 95%;
        flex-direction: column;
        align-items: center;
    }

    .contenu-texte {
        margin-left: 0;
        margin-top: 1rem;
    }
}
</style>