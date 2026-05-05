<script setup>
import { ref } from 'vue';
import { resoudreIncident } from '../store.js';

const props = defineProps({
  idIncident: {
    type: Number,
    required: true
  },
  idDevis: {
    type: Number,
    required: false
  }
});

const enCours = ref(false);

const terminerIncident = async () => {

  if (!props.idDevis) {
    alert("Impossible de résoudre l'incident : aucun devis n'est disponible.");
    return;
  }

  if (!confirm("Voulez-vous résoudre cet appel d'offres avec ce devis ?")) return;

  enCours.value = true;

  const succes = await resoudreIncident(props.idIncident, props.idDevis);

  enCours.value = false;

  if (succes) {
    alert("L'appel d'offre a été résolu");
    window.location.reload();
  } else {
    alert("Erreur lors de la clôture.");
  }
};

</script>

<template>
  <div class="container-action">
    <button class="btn-ajouter" @click="terminerIncident" :disabled="enCours">
      {{ enCours ? 'En cours...' : 'Résoudre cet incident' }}
    </button>
  </div>
</template>

<style scoped>
.container-action {
  display: flex;
  justify-content: flex-end;
}

.btn-ajouter {
  background-color: #48559b;
  color: #ffff;
  border: none;
  border-radius: 25px;
  padding: 0.4rem;
  font-size: 0.9rem;
  cursor: pointer;
  white-space: nowrap;
  text-decoration: none;
  display: inline-block;
}

.btn-ajouter:hover {
  text-decoration: underline;
}

.btn-ajouter:disabled {
  cursor: not-allowed;
}
</style>