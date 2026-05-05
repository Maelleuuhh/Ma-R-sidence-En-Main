<script setup>
import { ref, inject, onMounted } from 'vue';
import { API_BASE_URL, etat, recupererDevis, envoyerVoteDevis } from '../store.js';
import EtatRefuseDevis from '../components/EtatRefuseDevis.vue';
import BoutonFinAppelOffre from '../components/BoutonFinAppelOffre.vue';

const appelsDOffres = ref([]);
onMounted(async () => {
    appelsDOffres.value = await recupererDevis();
});

const conversionDate = (dateBDD) => {
    if (!dateBDD) {
        return "";
    } else {
        const date = new Date(dateBDD);
        return date.toLocaleDateString('fr-FR', { day: 'numeric', month: 'long', year: 'numeric' });
    }
};

const classerDevis = (listeDevis) => {
    return [...listeDevis].sort((a, b) => b.votes - a.votes);
};

const gererVote = async (appel) => {
    // On récupère l'ID du devis sélectionné par le bouton radio
    const idDevisSelected = appel.choixProprio;

    if (!idDevisSelected) {
        alert("Veuillez d'abord sélectionner un devis !");
        return;
    }

    console.log("Le proprietaire vote pour le devis n° :", idDevisSelected);

    // On appelle notre nouvelle fonction du store
    const succes = await envoyerVoteDevis(idDevisSelected);

    if (succes) {
        console.log("Votre vote a bien été pris en compte !");
        // On recharge la liste des devis depuis la BDD pour mettre à jour l'affichage
        appelsDOffres.value = await recupererDevis();
    } else {
        console.log("Une erreur est survenue lors du vote.");
    }
};

</script>

<template>
    <h1 class="marronf font-seasons">Liste des devis :</h1>

    <div v-if="appelsDOffres.length === 0" class="marronf font-serif chargement">
        <p>Chargement des devis en cours...</p>
    </div>

    <div v-else class="liste-appel-d-offres">
        <div v-for="appel in appelsDOffres" :key="appel.id_appel_offre" class="appel-d-offres blanc">
            <div class="haut">
                <div class="titre-action">
                    <h2 class="font-seasons">{{ appel.titre_appel_offre }}</h2>
                    <BoutonFinAppelOffre v-if="etat.role === 'syndic'" :idIncident="appel.id_appel_offre"
                        :idDevis="classerDevis(appel.devis)[0]?.id_devis" />
                </div>
                <div class="voir-devis">
                    <a v-for="(devis, index) in appel.devis" :key="devis.id_devis" :href="API_BASE_URL + devis.fichier"
                        target="_blank" class="font-serif marronf">Ouvrir {{ devis.titre_devis }} ({{
                        devis.nom_entreprise }})</a>
                </div>
                <div class="haut-footer">
                    <p class="font-serif">Date de mise en ligne : {{ appel.date_mise_en_ligne }}</p>
                    <p class="font-serif">Date d'expiration : {{ appel.date_expiration }}</p>
                </div>
            </div>
            <div class="bas">
                <form v-if="(etat.role === 'proprio') && !appel.a_vote" class="vote-devis"
                    @submit.prevent="gererVote(appel)">
                    <h3 class="font-seasons marronf centre">Choisir un devis</h3>
                    <div class="vote">
                        <div class="groupe-deviss">
                            <div class="groupe-devis" v-for="devis in appel.devis" :key="devis.id_devis">
                                <label class="radio-item font-serif marronf">
                                    <input type="radio" :name="'vote-' + appel.id_appel_offre" :value="devis.id_devis"
                                        v-model="appel.choixProprio" />
                                    {{ devis.titre_devis }} proposé par {{ devis.nom_entreprise }}
                                </label>
                            </div>
                        </div>
                        <button type="submit" class="accepter-devis font-seasons">Accepter ce devis</button>
                    </div>
                </form>

                <div v-else-if="etat.role === 'syndic'" class="vue-syndic marronc">
                    <h3 class="font-seasons marronf centre">Classement des votes</h3>
                    <div class="classement">
                        <div class="classement-devis" v-for="(devis, index) in classerDevis(appel.devis)"
                            :key="devis.id_devis">
                            <div class="infos-devis">
                                <p class="marronf">{{ devis.titre_devis }} <span class="entreprise marronc">par {{
                                    devis.nom_entreprise }}</span></p>
                                <EtatRefuseDevis v-if="index > 0" />
                                <p class="nb-vote blanc">{{ devis.votes }} vote<span v-if="devis.votes > 1">s</span></p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<style scoped>
.chargement {
    font-size: 1.5rem;
}

.titre-action {
    display: flex;
    justify-content: space-between;
    align-items: center;
    width: 100%;
    gap: 1rem;
}

h1 {
    font-weight: normal;
    font-size: 2rem;
    margin: 0.1rem 0 0 0;
}

h2 {
    /* font-weight: normal; */
    font-size: 2rem;
}

.liste-appel-d-offres {
    display: flex;
    flex-direction: column;
    gap: 1.5rem;
    margin-top: 1rem;
}

.appel-d-offres {
    padding: 1.5rem 0 2.5rem 0;
    /* border-bottom: #48559b 2px dashed; */
}

.haut {
    display: flex;
    flex-direction: column;
    width: 100%;
    gap: 0.5rem;
    padding: 1rem;
    border-radius: 30px;
    background-color: #6775d1;
}

.haut-footer {
    display: flex;
    gap: 2rem;
    justify-content: space-between;
}

.voir-devis {
    width: 100%;
    display: flex;
    flex-direction: row;
    flex-wrap: wrap;
    justify-content: flex-start;
    align-items: center;
    gap: 0.5rem;
}

.voir-devis a {
    padding: 0.5rem;
    border-radius: 20px;
    text-decoration: none;
}

.voir-devis a:hover {
    background-color: #48559b;
    color: #ffff;
}

.bas {
    padding: 0 1rem 1.5rem 1rem;
}

.vote {
    display: flex;
    flex-direction: row;
    gap: 1rem;
    justify-content: space-between;
    align-items: center;
}

form {
    width: 100%;
}

.radio-item {
    display: flex;
    align-items: center;
    cursor: pointer;
}

.accepter-devis {
    background-color: #48559b;
    color: #ffff;
    border: none;
    padding: 0.5rem;
    border-radius: 20px;
    cursor: pointer;
    /* width: 100%; */
    /* height: 3rem; */
    /* margin-top: 0.8rem; */
}

.accepter-devis:hover {
    background-color: #6775d1;
}


.pagination {
    display: flex;
    justify-content: center;
    align-items: center;
    gap: 0.5rem;
    margin: 1rem 0;
}

.page-num,
.nav-btn {
    background: white;
    border: 1px solid #6775d1;
    color: #6775d1;
    padding: 8px 14px;
    border-radius: 8px;
    cursor: pointer;
}

.page-num.active {
    background-color: #6775d1;
    color: white;
    font-weight: bold;
}

.page-num:hover:not(.active) {
    background-color: #f5f5f5;
}

.dots {
    color: #6775d1;
}

.classement {
    display: flex;
    flex-direction: column;
}

.classement-devis {
    border-bottom: 1px solid #6775d1;
    /* padding: 0.5rem 0; */
}

.classement-devis:last-child,
.liste-appel-d-offres:last-child {
    border-bottom: #48559b 1px solid;
}

.infos-devis {
    display: flex;
    justify-content: space-between;
    align-items: center;
    font-size: 1rem;
}

/* .infos-devis p {
    margin: 0;
} */

.entreprise {
    font-style: italic;
}

.nb-vote {
    font-weight: bold;
    background-color: #48559b;
    padding: 0.3rem 0.6rem;
    border-radius: 20px;
}

.classement-devis:first-child .infos-devis {
    font-size: 1.1rem;
}

.classement-devis:first-child .nb-vote {
    transform: scale(1.1);
}

@media (max-width: 992px) {
    .haut-footer {
        flex-direction: column;
        gap: 0.5rem;
    }

    .vote {
        flex-direction: column;
        align-items: flex-start;
        gap: 1.5rem;
    }

    .accepter-devis {
        width: 100%;
        padding: 0.8rem;
    }
}

@media (max-width: 768px) {

    .carre-marronc,
    .appel-d-offres .haut {
        max-width: 85%;
        margin-left: auto;
        margin-right: auto;
        padding: 1rem;
        border-radius: 20px;
    }

    h1 {
        font-size: 1.6rem;
        text-align: center;
    }

    .haut {
        border-radius: 20px;
        padding: 1.2rem;
    }

    .haut h2 {
        font-size: 1.3rem;
    }

    .voir-devis {
        flex-direction: column;
        align-items: flex-start;
    }

    .voir-devis a {
        width: 100%;
        background-color: rgba(153, 102, 51, 0.1);
        border: 1px solid #48559b;
        box-sizing: border-box;
    }

    .infos-devis {
        flex-direction: column;
        align-items: flex-start;
        gap: 0.5rem;
        padding: 0.8rem 0;
    }

    .nb-vote {
        align-self: flex-end;
    }

    .pagination {
        flex-wrap: wrap;
        gap: 0.3rem;
    }

    .page-num,
    .nav-btn {
        padding: 6px 10px;
        font-size: 0.9rem;
    }
}

@media (max-width: 480px) {
    .haut-footer p {
        font-size: 0.85rem;
    }

    .radio-item {
        font-size: 0.9rem;
    }
}
</style>