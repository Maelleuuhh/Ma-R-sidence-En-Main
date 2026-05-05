<script setup>

</script>

<template>
    <div class="erreur centre">
        <h1 class="marronf font-seasons">Erreur 404 - Page non trouvée</h1>
        <p class="marronf font-seasons">Désolé, il semblerait que vous vous soyez perdu dans les couloirs de la
            résidence</p>
        <router-link to="/dashboard" class="retour-dashboard blanc font-seasons">
            Retourner au dashboard
        </router-link>
    </div>
</template>

<style scoped>
.erreur {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    height: 100vh;
    text-align: center;
}

h1 {
    font-weight: normal;
    font-size: 2.5rem;
}

p {
    font-size: 1.2rem;
}

.retour-dashboard {
    background-color: #6775d1;
    color: #ffff;
    border: none;
    padding: 0.8rem 1.5rem;
    border-radius: 20px;
    text-decoration: none;
    cursor: pointer;
    font-size: 1.5rem;
    margin-top: 2%;
    transition: background-color 0.3s ease;
}

.retour-dashboard:hover {
    background-color: #002698;
}
</style>
