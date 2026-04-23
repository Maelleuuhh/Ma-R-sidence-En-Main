<script setup>
import { ref, onMounted } from 'vue';
import { etat, recupererAnnonces } from '../store.js';

const annonces = ref([]);
onMounted(async () => {
    annonces.value = await recupererAnnonces();
});

const conversionDate = (dateBDD) => {
    if (!dateBDD) {
        return "";
    } else {
        const date = new Date(dateBDD);
        return date.toLocaleDateString('fr-FR', { day: 'numeric', month: 'long', year: 'numeric' });
    }
};

</script>

<template>
    <h1 class="marronf font-seasons">Annonces :</h1>
    <div class="annonces">
        <div v-for="annonce in annonces" :key="annonce.id" class="annonce">
            <h2 class="font-seasons blanc">{{ annonce.titre }} :</h2>
            <p class="font-serif blanc">{{ annonce.message }}</p>
            <div class="bas">
                <p class="font-serif blanc">Mise en ligne : {{ conversionDate(annonce.date_mise_en_ligne) }}</p>
                <p class="font-serif blanc">Expiration : {{ conversionDate(annonce.date_expiration) }}</p>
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
</template>

<style scoped>
.annonces {
    display: flex;
    flex-direction: column;
    gap: 1rem;
    margin: 1rem 0;
}

.annonce {
    background-color: #D4B291;
    border-radius: 10px;
    padding: 1rem;
    width: 100%;
    transition: 0.3s ease-in-out;
}

.annonce:hover {
    background-color: #996633;
}

.annonce h2 {
    margin: 0;
    font-size: 2rem;
    font-weight: normal;
    text-decoration: 2px underline;
}

.annonce p {
    margin: 0.5rem 0;
    font-size: 1.2rem;
    font-weight: normal;
}

.bas p {
    margin: 0;
    font-size: 0.8rem;
    font-weight: normal;
}

.bas {
    display: flex;
    justify-content: space-between;
    margin-top: 1rem;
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

h1 {
    font-weight: normal;
    font-size: 2rem;
    margin: 0.1rem 0 0 0;
}

@media (max-width: 768px) {
    h1 {
        text-align: center;
        margin-bottom: 1.5rem;
    }

    .annonces {
        padding: 0 1rem;
    }

    .annonce {
        padding: 1.5rem;
        box-sizing: border-box;
    }

    .annonce p {
        font-size: 1rem;
        line-height: 1.4;
    }

    .bas {
        flex-direction: column;
        gap: 0.5rem;
        align-items: flex-start;
    }

    .pagination {
        gap: 0.3rem;
    }

    .page-num,
    .nav-btn {
        padding: 6px 10px;
        font-size: 0.9rem;
    }

    @media (max-width: 400px) {
        .dots {
            display: none;
        }
    }
}
</style>