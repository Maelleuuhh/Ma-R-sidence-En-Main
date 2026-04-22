<script setup>
import { ref, inject } from 'vue';

import { etat } from '../store.js'
console.log(etat.value.role) // 'proprio'

//role: syndic, proprio
// const role = ref('proprio');
// const role = inject('role');

const appelsDOffres = ref([
    {
        id: 1,
        titre: "Peinture dans le hall d'entrée",
        date_mise_en_ligne: "2026-04-01 10:00:00",
        date_expiration: "2026-05-15 23:59:59",
        choixProprio: 103,
        devis: [
            {
                id: 101,
                titre_devis: "Devis Peinture",
                nom: "De Vinci",
                fichier: "../assets/images/devis/cdc.pdf",
                votes: 2
            },
            {
                id: 102,
                titre_devis: "Devis peinture hall",
                nom: "Van Gogh",
                fichier: "../assets/images/devis/cdc.pdf",
                votes: 37
            },
            {
                id: 103,
                titre_devis: "Devis peinture et décoration du hall",
                nom: "Michel-Ange",
                fichier: "../assets/images/devis/cdc.pdf",
                votes: 16
            }
        ]
    },
    {
        id: 2,
        titre: "Entretien annuel des espaces verts",
        date_mise_en_ligne: "2026-04-10 09:30:00",
        date_expiration: "2026-06-20 18:00:00",
        choixProprio: null,
        devis: [
            {
                id: 201,
                titre_devis: "Devis entretien des espaces verts",
                nom: "Edward Jardin d'argent",
                fichier: "../assets/images/devis/cdc.pdf",
                votes: 20
            },
            {
                id: 202,
                titre_devis: "Devis entretien et elagage des espaces verts",
                nom: "Hulk Jardin",
                fichier: "../assets/images/devis/cdc.pdf",
                votes: 20
            }
        ]
    },
    {
        id: 3,
        titre: "Réparation de l'ascenseur",
        date_mise_en_ligne: "2026-04-12 14:15:00",
        date_expiration: "2026-08-30 23:59:59",
        choixProprio: null,
        devis: [
            {
                id: 301,
                titre_devis: "devis réparation express",
                nom: "AscenSoeurs",
                fichier: "../assets/images/devis/cdc.pdf",
                votes: 5
            },
            {
                id: 302,
                titre_devis: "devis intervention rapide",
                nom: "KONE Ascenseurs",
                fichier: "../assets/images/devis/cdc.pdf",
                votes: 32
            },
            {
                id: 303,
                titre_devis: "devis réparation ascenseur",
                nom: "Claude François Elec",
                fichier: "../assets/images/devis/cdc.pdf",
                votes: 0
            }
        ]
    },
    {
        id: 4,
        titre: "Deratisation du local poubelles",
        date_mise_en_ligne: "2026-03-11 11:11:11",
        date_expiration: "2026-11-11 11:11:11",
        choixProprio: null,
        devis: [
            {
                id: 401,
                titre_devis: "Devis deratisation local poubelles",
                nom: "Ratatouille Services",
                fichier: "../assets/images/devis/cdc.pdf",
                votes: 18
            },
            {
                id: 402,
                titre_devis: "Devis deratisation et désinfection local poubelles",
                nom: "Maitre Splinters",
                fichier: "../assets/images/devis/cdc.pdf",
                votes: 25
            }
        ]
    }
]);

const classerDevis = (listeDevis) => {
    return [...listeDevis].sort((a, b) => b.votes - a.votes);
};

</script>

<template>
    <h1 class="marronf font-seasons">Liste des devis :</h1>
    <div class="liste-appel-d-offres">
        <div v-for="appel in appelsDOffres" :key="appel.id" class="appel-d-offres blanc">
            <div class="haut">
                <h2 class="font-seasons">{{ appel.titre }}</h2>
                <div class="voir-devis">
                    <a v-for="(devis, index) in appel.devis" :key="devis.id" :href="devis.fichier" target="_blank"
                        class="font-serif marronf">Ouvrir {{ devis.titre_devis }} ({{ devis.nom }})</a>
                </div>
                <div class="haut-footer">
                    <p class="font-serif">Date de mise en ligne : {{ appel.date_mise_en_ligne }}</p>
                    <p class="font-serif">Date d'expiration : {{ appel.date_expiration }}</p>
                </div>
            </div>
            <div class="bas">
                <form v-if="etat.role === 'proprio'" class="vote-devis" @submit.prevent="gererVote">
                    <h3 class="font-seasons marronf centre">Choisir un devis</h3>

                    <div class="vote">
                        <div class="groupe-deviss">
                            <div class="groupe-devis" v-for="devis in appel.devis" :key="devis.id">
                                <label class="radio-item font-serif marronf">
                                    <input type="radio" :name="'vote-' + appel.id" :value="devis.id"
                                        v-model="appel.choixProprio" />
                                    {{ devis.titre_devis }} proposé par {{ devis.nom }}
                                </label>
                            </div>
                        </div>

                        <button type="submit" class="accepter-devis font-seasons">Accepter ce devis</button>
                    </div>
                </form>

                <div v-else-if="etat.role === 'syndic'" class="vue-syndic marronc">
                    <h3 class="font-seasons marronf centre">Classement des votes</h3>
                    <div class="classement">
                        <div class="classement-devis" v-for="(devis) in classerDevis(appel.devis)" :key="devis.id">
                            <div class="infos-devis">
                                <p class="marronf">{{ devis.titre_devis }} <span class="entreprise marronc">par {{
                                    devis.nom }}</span></p>
                                <p class="nb-vote blanc">{{ devis.votes }} vote<span v-if="devis.votes > 1">s</span></p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="pagination">
            <button class="nav-btn">&lt;</button>

            <button class="page-num active">1</button>
            <button class="page-num">2</button>
            <button class="page-num">3</button>
            <span class="dots">...</span>
            <button class="page-num">12</button>

            <button class="nav-btn">&gt;</button>
        </div>
    </div>
</template>

<style scoped>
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
    /* border-bottom: #996633 2px dashed; */
}

.haut {
    display: flex;
    flex-direction: column;
    width: 100%;
    gap: 0.5rem;
    padding: 1rem;
    border-radius: 30px;
    background-color: #D4B291;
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
    /* background-color: #996633; */
    /* color: #fffbf3; */
    padding: 0.5rem;
    border-radius: 20px;
    text-decoration: none;
}

.voir-devis a:hover {
    background-color: #996633;
    color: #fffbf3;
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
    background-color: #996633;
    color: #fffbf3;
    border: none;
    padding: 0.5rem;
    border-radius: 20px;
    cursor: pointer;
    /* width: 100%; */
    /* height: 3rem; */
    /* margin-top: 0.8rem; */
}

.accepter-devis:hover {
    background-color: #D4B291;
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
    border: 1px solid #D4B291;
    color: #D4B291;
    padding: 8px 14px;
    border-radius: 8px;
    cursor: pointer;
}

.page-num.active {
    background-color: #D4B291;
    color: white;
    font-weight: bold;
}

.page-num:hover:not(.active) {
    background-color: #f5f5f5;
}

.dots {
    color: #D4B291;
}

.classement {
    display: flex;
    flex-direction: column;
}

.classement-devis {
    border-bottom: 1px solid #d4b291;
    /* padding: 0.5rem 0; */
}

.classement-devis:last-child, .liste-appel-d-offres:last-child {
    border-bottom: #996633 1px solid;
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
    background-color: #996633;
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

    .carre-marronc, .appel-d-offres .haut {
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
        border: 1px solid #996633;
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

    .page-num, .nav-btn {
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