<script setup>
</script>

<template>
    <header>
        <img src="../assets/logo/Logo.png" alt="Logo de Ma Résidence en Main" class="logo" />
        <nav>
            <a href="" class="features">Fonctionalités</a>
            <a href="" class="contact">Contact</a>
            <a href="" class="espace">Mon Espace</a>
        </nav>
    </header>
</template>

<style scoped>
header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 3%;
}
nav a {
    text-decoration: none;
    color: #996633;
    margin: 0 15px;
    /* display: flex; */
    /* flex-direction: row; */
    justify-content: space-around;
    font-family: "DMSerifDisplay", serif;
    font-style: normal;
    font-size: 1.8em;
}

a.espace {
    background-color: #996633;
    color: #fffbf3;
    padding: 10px 20px;
    border-radius: 64px;
}

img.logo {
    width: 180px;
    height: auto;
}
</style>