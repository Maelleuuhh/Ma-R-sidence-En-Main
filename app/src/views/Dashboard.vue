<script setup>
import BarreDashboard from '../components/BarreDashboard.vue';
</script>

<template>
    <div class="dashboard">
        <BarreDashboard />
        <div class="droite">
            <router-view />
        </div>
    </div>
</template>

<style scoped>
.dashboard {
    display: flex;
    flex-direction: row;
    min-height: 100vh;
    width: 100%;
}

.droite {
    flex: 1;
    overflow-y: auto;
    padding: 4%;
}
</style>
