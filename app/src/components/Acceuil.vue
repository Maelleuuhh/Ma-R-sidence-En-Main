<script setup>
    import test1 from '../components/IncidentsEnCours.vue';
    import test2 from '../components/IncidentsNonTraite.vue';
    import test3 from '../components/DevisVoter.vue';

    import test4 from './Annonce1.vue';
    import test5 from './IncidentsPrioritaires.vue';

    import test6 from './Annonces3.vue';
    


</script>

<template>
    <h1 class="marronf font-seasons">Bonjour !</h1>
    <div class="aligner">
        <test1/>
        <test2/>
        <test3/>
    </div>
    <div class="aligner">
        <test4/>
        <test5/>
    </div>
</template>

<style scoped>
h1 {
    font-weight: normal;
    font-size: 2rem;
    margin-bottom: 1rem; 
}

.aligner {
    display: flex;
    flex-direction: row; 
    gap: 1rem;
    align-items: flex-start;
    justify-content: center;
}

@media (max-width: 768px) {
    .aligner {
        flex-direction: column;
        flex-wrap: wrap;
        align-items: center;
    }
}
</style>