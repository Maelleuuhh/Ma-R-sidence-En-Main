<script setup>
import { ref, onMounted } from 'vue';
import { etat, recupererVoisins } from '../store.js';
import BoutonInscriptionProprietaireResident from './BoutonInscriptionProprietaireResident.vue';

const voisins = ref([]);

onMounted(async () => {
    voisins.value = await recupererVoisins();
});

</script>

<template>
    <div class="centre">
        <div class="en-tete">
            <h1 class="font-seasons marronf">Annuaire de la résidence</h1>
            <p class="font-serif marronf">Retrouvez ici les contacts des voisins ayant accepté de partager leurs
                contacts
            </p>
        </div>
        <div class="liste-voisins">
            <div v-for="voisin in voisins" :key="voisin.id" class="carre-marronc">

                <div class="bloc-image">
                    <div class="cercle font-seasons blanc">
                        {{ voisin.prenom.charAt(0) }}{{ voisin.nom.charAt(0) }}
                    </div>
                </div>
                <div class="contenu-texte blanc">
                    <h2 class="font-seasons nom-voisin">{{ voisin.prenom }} {{ voisin.nom }}</h2>
                    <div class="bloc-badge">
                        <span class="badge font-serif"
                            :class="voisin.statut === 'Propriétaire' ? 'badge-proprio' : 'badge-resident'">
                            {{ voisin.statut || 'Résident' }}
                        </span>
                    </div>
                    <div class="infos-detaille">
                        <p class="font-serif">Appartement : {{ voisin.num_logement }}</p>
                        <p class="font-serif" v-if="voisin.telephone">Téléphone : {{ voisin.telephone }}</p>
                        <p class="font-serif" v-else>Téléphone : Non partagé</p>
                        <p class="font-serif email" v-if="voisin.email">Email : {{ voisin.email }}</p>
                        <p class="font-serif email" v-else>Email : Non partagé</p>
                    </div>
                </div>

            </div>
        </div>
        <BoutonInscriptionProprietaireResident v-if="etat.role === 'syndic'" />
    </div>

</template>

<style scoped>
.en-tete h1 {
    font-size: 3rem;
    font-weight: normal;
}

.en-tete p {
    font-size: 1.2rem;
    margin-bottom: 2rem;
    font-weight: normal;
}

.liste-voisins {
    width: 100%;
    display: flex;
    flex-direction: row;
    flex-wrap: wrap;
    gap: 2rem;
    align-items: center;
    justify-content: space-evenly;
}

.carre-marronc {
    display: flex;
    flex-direction: row;
    align-items: center;
    justify-content: space-between;
    width: 45%;
    height: 180px;
    background-color: #6775d1;
    border-radius: 30px;
    padding: 1rem;
    box-sizing: border-box;
}

.cercle {
    width: 6rem;
    height: 8rem;
    background-color: #002698;
    border-radius: 25px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 2.5rem;
    text-transform: uppercase;
    flex-shrink: 0;
}

.contenu-texte {
    display: flex;
    flex-direction: column;
    justify-content: center;
    align-items: flex-start;
    text-align: left;
    margin-left: 1.5rem;
    width: 100%;
    height: 100%;
}

.nom-voisin {
    display: flex;
    align-items: center;
    flex-wrap: wrap;
    gap: 0.5rem;
    margin-bottom: 0.5rem;
    margin-top: 0;
}

.bloc-badge {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    margin-bottom: 0.5rem;
}

.badge {
    font-size: 0.7rem;
    padding: 0.2rem 0.6rem;
    border-radius: 15px;
    font-weight: bold;
    text-transform: uppercase;
}

.badge-proprio {
    background-color: #002698;
    /* Un marron très foncé pour les proprios */
    color: #fffbf3;
}

.badge-resident {
    background-color: #fffbf3;
    color: #002698;
}

.infos-detaille {
    display: flex;
    flex-direction: column;
    gap: 0.3rem;
}

.infos-detaille p {
    margin: 0;
    font-size: 0.85rem;
}

.email {
    font-size: 0.8rem;
}

/*======================== Responsive ========================*/
@media (max-width: 768px) {
    .en-tete h1 {
        font-size: 2rem;
        margin-top: 4rem;
    }

    .carre-marronc {
        width: 100%;
        min-width: 100%;
        height: auto;
        flex-direction: row;
        padding: 1rem;
    }

    .cercle {
        width: 5rem;
        height: 6rem;
        font-size: 1.8rem;
    }

    .contenu-texte {
        margin-left: 1rem;
    }
}
</style>