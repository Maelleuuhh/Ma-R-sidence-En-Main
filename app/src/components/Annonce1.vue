<script setup>
import { ref, onMounted } from 'vue';
import { useRouter } from 'vue-router';
import { recupererAnnonces, recupererAnnoncesRecentes } from '../store.js';

const router = useRouter();
const derniereAnnonce = ref(null);

const allerVersAnnonces = () => {
    router.push('/dashboard/annonces');
};

onMounted(async () => {
    const annonces = await recupererAnnoncesRecentes(1);
    if (annonces.length > 0) {
        derniereAnnonce.value = annonces[0];
    }
});
</script>

<template>
    <div class="page-container">
        <h1 class="marronf font-seasons">Dernière annonce :</h1>
        <div v-if="derniereAnnonce" class="carre-marronc">
            <h2 class="font-serif centre titre-fin blanc">{{ derniereAnnonce.titre_annonce }}</h2>
            <h3 class="centre font-serif message-annonce blanc">
                {{ derniereAnnonce.message_annonce }}
            </h3>
        </div>
        <div v-else class="carre-marronc">
            <h2 class="font-serif centre titre-fin blanc">Chargement...</h2>
        </div>
        <button class="marronf font-serif" @click="allerVersAnnonces">
            Voir toutes les annonces
        </button>
    </div>
</template>

<style scoped>
.message-annonce {
    font-weight: normal;
    font-size: 1rem;
    color: #ffff;
    text-align: center;
    margin-top: 0.5rem;
    display: -webkit-box;
    -webkit-line-clamp: 4;
    -webkit-box-orient: vertical;
    overflow: hidden;
    text-overflow: ellipsis;
}

button {
    background: none;
    border: none;
    color: #ffff;
    cursor: pointer;
    font-size: 1.2rem;
    margin-top: 8%;
    background-color: #48559b;
    border-radius: 15px;
    padding: 2%;
}

button:hover {
    text-decoration: underline;

}

.carre-marronc {
    display: flex;
    flex-direction: column;
    justify-content: center;
    align-items: center;
    width: 17rem;
    height: 9rem;
    background-color: #6775d1;
    border-radius: 30px;
    margin: 4% 0% 0% 0%;
    padding: 1rem;
}

h1 {
    font-weight: normal;
    font-size: 1.9rem;
    margin-top: 6%;
    margin-bottom: 5%;
}

h2 {
    font-weight: normal;
    font-size: 1.9rem;
    margin: 0;
}

h3 {
    font-weight: normal;
    font-size: 1rem;
    margin: 0.5rem 0 0 0;
}

.page-container {
    display: flex;
    flex-direction: column;
    align-items: center;
}

@media (max-width: 400px) {
    h1 {
        font-size: 1.5rem;
    }

    h2 {
        font-size: 1.4rem;
    }

    .carre-marronc {
        max-width: 90%;
    }
}
</style>