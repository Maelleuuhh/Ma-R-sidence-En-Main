<script setup>
import { ref, onMounted } from 'vue';
import { useRouter } from 'vue-router';
import imageParDefaut from '../assets/landing_page/resident.png';
import { recupererAppelsOffresParSecteurEtDepartement } from '../store.js';

const router = useRouter();
const appelsOffres = ref([]);

onMounted(async () => {
    appelsOffres.value = await recupererAppelsOffresParSecteurEtDepartement();
});

const allerAuDepotDevis = (idAppel) => {
    router.push(`/dashboard/ajout-devis/${idAppel}`);
};

const voirTout = () => {
    router.push('/dashboard/appels-offres');
};
</script>

<template>
    <div class="page-container">
        <h1 class="marronf font-seasons titre-droite">Appels d'offres correspondants :</h1>

        <div class="liste-appels">
            <div v-for="appel in appelsOffres.slice(0, 2)" :key="appel.id_appel_offre" class="carre-marronc">
                <div class="contenu-horizontal">
                    <div class="partie-photo">
                        <img :src="appel.url_photo === '' ? appel.url_photo : imageParDefaut" alt="Photo incident"
                            class="photo-appel" />
                    </div>
                    <div class="partie-texte centre">
                        <h2 class="font-serif blanc">{{ appel.titre_appel_offre }}</h2>
                        <p class="font-serif blanc description-tronquee">
                            {{ appel.description }}
                        </p>
                        <button class="bouton-devis font-serif" @click="allerAuDepotDevis(appel.id_appel_offre)">
                            Déposer un devis
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <p v-if="appelsOffres.length === 0" class="marronf centre">Aucun appel d'offre ne correspond à votre secteur
            pour le moment.</p>
        <div class="centre">
            <button v-if="appelsOffres.length > 0" class="bouton-voir-tout font-serif" @click="voirTout">
                Voir tous
            </button>
        </div>
    </div>
</template>

<style scoped>
.page-container {
    display: flex;
    flex-direction: column;
    width: 100%;
}

.liste-appels {
    display: flex;
    flex-direction: row;
    justify-content: center;
    gap: 2rem;
    width: 100%;
    flex-wrap: wrap;
}

.carre-marronc {
    display: flex;
    width: 100%;
    min-height: 15rem;
    height: auto;
    background-color: #6775d1;
    border-radius: 30px;
    padding: 1.5rem;
    box-sizing: border-box;
}

.contenu-horizontal {
    display: flex;
    width: 100%;
    gap: 1.5rem;
}

.partie-texte {
    flex: 2;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    text-align: left;
}

.partie-photo {
    flex: 1;
    display: flex;
    align-items: center;
    justify-content: center;
}

.photo-appel {
    width: 100%;
    height: 9rem;
    object-fit: cover;
    border-radius: 20px;
}

h1 {
    font-weight: normal;
    font-size: 1.9rem;
    margin-bottom: 2rem;
    align-self: right;
}

h2 {
    font-weight: normal;
    font-size: 1.4rem;
    margin-bottom: 0.5rem;
}

.description-tronquee {
    font-size: 0.85rem;
    line-height: 1.4;
    display: -webkit-box;
    -webkit-line-clamp: 5;
    line-clamp: 5;
    -webkit-box-orient: vertical;
    overflow: hidden;
    text-overflow: ellipsis;
    margin-bottom: 1rem;
}

.bouton-devis {
    width: fit-content;
    background-color: #48559b;
    color: white;
    border: none;
    padding: 0.5rem 0.5rem;
    border-radius: 12px;
    cursor: pointer;
}

.bouton-voir-tout {
    background: none;
    border: none;
    color: #fffbf3;
    cursor: pointer;
    font-size: 1.2rem;
    margin-top: 2rem;
    background-color: #48559b;
    border-radius: 15px;
    padding: 0.5rem 1rem;
}

.blanc {
    color: white;
}

.marronf {
    color: #48559b;
}

.centre {
    text-align: center;
}

button:hover {
    text-decoration: underline;
}

@media (max-width: 1100px) {
    .carre-marronc {
        width: 45%;
        min-width: 200px;
    }
}

@media (max-width: 768px) {
    .liste-appels {
        flex-direction: column;
        align-items: center;
    }

    .carre-marronc {
        width: 100%;
        max-width: 400px;
        min-height: auto;
    }

    .contenu-horizontal {
        flex-direction: column;
        text-align: center;
    }

    .partie-texte {
        align-items: center;
        text-align: center;
    }

    .photo-appel {
        height: 12rem;
    }

    h1 {
        font-size: 1.5rem;
    }
}
</style>