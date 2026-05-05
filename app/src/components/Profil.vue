<script setup>
import { ref, inject, onMounted } from 'vue';
import { etat, recupererProfil, seDeconnecter } from '../store.js';
import { useRouter } from 'vue-router';

const router = useRouter();

const deconnexion = async () => {
    await seDeconnecter();
    router.push('/connexion');
}

const conversionDate = (dateBDD) => {
    if (!dateBDD) {
        return "";
    } else {
        const date = new Date(dateBDD);
        return date.toLocaleDateString('fr-FR', { day: 'numeric', month: 'long', year: 'numeric' });
    }
};


const profil = ref(null);
onMounted(async () => {
    profil.value = await recupererProfil();
});
</script>

<template>
    <div class="bloc-profil">
        <h1 class="marronf font-seasons centre">Mon Profil</h1>
        <div v-if="!profil" class="carre-profil">
            <h2 class="font-seasons blanc centre">Chargement de vos informations...</h2>
        </div>
        <div v-else class="carre-profil">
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

                <div v-if="etat.role === 'entreprise'" class="details-role">
                    <p class="font-serif"><strong>Entreprise :</strong> {{ profil.entreprise }}</p>
                    <p class="font-serif"><strong>Secteurs d'activité :</strong> {{ profil.activite1 }}, {{
                        profil.activite2 }}</p>
                </div>

                <div v-if="etat.role === 'resident' || etat.role === 'proprio'" class="details-role">
                    <p class="font-serif">
                        <strong>Partage des coordonnées avec les voisins :</strong>
                        {{ profil.partager_contact ? 'Oui' : 'Non' }}
                    </p>
                </div>
                <div v-if="etat.role === 'syndic'" class="detail-role">
                    <p class="font-serif"><strong>Nom du Syndic :</strong> {{ profil.nom_syndic }}</p>
                    <!-- <p class="font-serif"><strong>Adresse :</strong> {{ profil.num_rue }} {{ profil.nom_rue }}</p> -->
                    <p class="font-serif"><strong>Ville :</strong> {{ profil.ville }}</p>
                    <p class="font-serif"><strong>Code Postal :</strong> {{ profil.code_postal }}</p>
                </div>
            </div>
        </div>
        <button @click="deconnexion" class="btn-deconnexion font-seasons">
            Se déconnecter
        </button>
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
    background-color: #6775d1;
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

.btn-deconnexion {
    background-color: #6775d1;
    color: #fffbf3;
    border: none;
    padding: 0.8rem 1.5rem;
    border-radius: 20px;
    text-decoration: none;
    cursor: pointer;
    font-size: 1.5rem;
    margin-top: 2%;
    transition: background-color 0.3s ease;
}

.btn-deconnexion:hover {
    background-color: #002698;
}
</style>