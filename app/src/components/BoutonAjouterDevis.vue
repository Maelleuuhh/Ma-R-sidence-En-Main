<script setup>
import { useRouter } from 'vue-router';
// import { defineProps } from 'vue';
const props = defineProps({
  idAppel: {
    type: Number,
    required: true
  }
});
const router = useRouter();

const allerAjoutDevis = () => {
  router.push({
    name: 'AjoutDevis',
    params: { id: props.idAppel }
  });
};
</script>

<template>
  <div class="container-action">
    <button class="font-serif btn-ajouter" @click="allerAjoutDevis">Ajouter un devis en lien avec cet appel
      d'offre</button>
  </div>
</template>

<style scoped>
.container-action {
  display: flex;
  justify-content: flex-end;
}

.btn-ajouter {
  background-color: #48559b;
  color: #fffbf3;
  border: none;
  border-radius: 25px;
  padding: 2%;
  font-size: 0.9rem;
  cursor: pointer;
  white-space: nowrap;
}

.btn-ajouter:hover {
  text-decoration: underline;
}
</style>