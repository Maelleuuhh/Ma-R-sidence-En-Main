<script setup></script>

<template>
    <aside class="blanc">
        <div class="profil font-serif">
            <h2 class="font-serif">Prenom</h2>
            <h2 class="font-serif">Nom</h2>
        </div>
        <div class="dashboard font-serif">
            <a href="">Accueil</a>
            <a href="">Incidents</a>
            <a href="">Annonces</a>
        </div>
    </aside>
</template>

<style scoped>
aside {
    background-color: #996633;
    /* color: #fffbf3; */
    width: 25%;
    height: 100vh;
    display: flex;
    flex-direction: column;
    align-items: center;
    /* padding-top: 2%; */
}

.profil {
    text-align: center;
    background-color: #d7ae85;
    width: 100%;
    height: 25%;
    margin: 0;
    display: flex;
    flex-direction: row;
    align-items: center;
    justify-content: space-around;
    /* gap: 5%; */
    font-weight: normal;
}

.dashboard {
    display: flex;
    flex-direction: column;
    align-items: center;
    /* justify-content: space-between; */
    height: 100%;
}

a {
    margin-top: 20%;
    padding: 3%;
    text-decoration: none;
    color: #fffbf3;
    font-size: 1.5rem;
    font-weight: bold;
}
</style>