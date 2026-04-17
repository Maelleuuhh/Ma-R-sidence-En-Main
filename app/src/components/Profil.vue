<script setup>
import { ref, inject } from 'vue';

//role: resident, entreprise, syndic, proprio
// const role = inject('role', 'ERREUR => role pas trouve');
import { role } from '../store.js';

const conversionDate = (dateBDD) => {
    if (!dateBDD) {
        return "";
    } else {
        const date = new Date(dateBDD);
        return date.toLocaleDateString('fr-FR', { day: 'numeric', month: 'long', year: 'numeric' });
    }
};

const profil = ref({
    nom: "Griezmann",
    prenom: "Antoine",
    email: "antoine.griezmann@champion.fr",
    telephone: "07 21 03 19 91",
    date_de_naissance: "1991-03-21",

    // pour tester avec diff role
    // role: proprio,resident
    partager_contact: true,
    // role: entreprise
    entreprise: "Atletico de Madrid",
    activite1: "Jardinage",
    activite2: "Nettoyage",
});

// const modeEdition = ref(false);

</script>

<template>
    <div class="bloc-profil">
        <h1 class="marronf font-seasons centre">Mon Profil</h1>
        <div class="carre-profil">
            <h2 class="font-seasons blanc"><strong>Nom :</strong> {{ profil.nom }}</h2>
            <h2 class="font-seasons blanc"><strong>Prenom :</strong> {{ profil.prenom }}</h2>
            <div class="infos-commune blanc">
                <p class="font-serif "><strong>Email :</strong> {{ profil.email }}</p>
                <p class="font-serif "><strong>Téléphone :</strong> {{ profil.telephone }}</p>
                <p class="font-serif "><strong>Date de naissance :</strong> {{
                    conversionDate(profil.date_de_naissance) }}</p>
            </div>

            <div class="infos-role blanc">
                <h3 class="font-seasons">Informations Spécifiques à votre rôle :</h3>

                <div v-if="role === 'entreprise'" class="details-role">
                    <p class="font-serif"><strong>Entreprise :</strong> {{ profil.entreprise }}</p>
                    <p class="font-serif"><strong>Secteurs d'activité :</strong> {{ profil.activite1 }}, {{
                        profil.activite2 }}</p>
                </div>

                <div v-if="role === 'resident' || role === 'proprio'" class="details-role">
                    <p class="font-serif">
                        <strong>Partage des coordonnées avec les voisins :</strong>
                        {{ profil.partager_contact ? 'Oui' : 'Non' }}
                    </p>
                </div>
            </div>
        </div>
    </div>
</template>

<style scoped>
.bloc-profil {
    display: flex;
    flex-direction: column;
    align-items: center;
    padding: 2rem;
}

h1 {
    font-weight: normal;
    font-size: 4rem;
    margin: 0.1rem 0 0 0;
}

.carre-profil {
    /* display: flex;
    flex-direction: row;
    flex-wrap: wrap;
    justify-content: space-between;
    align-items: flex-start; */
    background-color: #D4B291;
    width: 80%;
    padding: 2rem;
    border-radius: 20px;
    margin-top: 2rem;
}

.infos-commune {
    display: flex;
    flex-direction: row;
    flex-wrap: wrap;
    flex-shrink: 1;
    align-items: flex-start;
    justify-content: space-between;
    gap: 0.5rem;
}

.infos-commune p {
    font-size: 1rem;
    /* width: 50%; */
}

.info-role {
    margin-top: 1rem;
}
</style>