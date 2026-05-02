<script setup>
import { ref, computed } from 'vue';
import { useRouter, useRoute } from 'vue-router';
import { etat, creerCopro } from '../store';

const router = useRouter();
const route = useRoute();

const estPremiereCopro = computed(() => route.name === 'PremiereCopro');

const nom_copropriete = ref('');
const num_rue = ref('');
const suffixe = ref('')
const nom_rue = ref('');
const code_postal = ref('');
const ville = ref('');
const messageErreur = ref('');

const ajouterCopro = async () => {
  messageErreur.value = '';
  if (!/^\d{5}$/.test(code_postal.value.trim())) {
    messageErreur.value = "Le code postal doit contenir exactement 5 chiffres (ex: 06700)";
    return;
  }

  if (isNaN(parseInt(num_rue.value, 10))) {
    messageErreur.value = "Le numéro de rue doit être un nombre valide.";
    return;
  }

  // plus tard : avec l'api
  const nouvelleCopro = {
    nom_copropriete: nom_copropriete.value.trim(),
    num_rue: parseInt(num_rue.value.trim(), 10),
    nom_rue: nom_rue.value.trim(),
    suffixe: suffixe.value,
    code_postal: parseInt(code_postal.value.trim(), 10),
    ville: ville.value.trim()
  };

  const res = await creerCopro(nouvelleCopro);
  if (res.succes) {
    console.log("Copropriété créée avec succès");
    router.push('/dashboard');
  } else {
    messageErreur.value = res.message || "Une erreur est survenue lors de la création.";
  }
};

const annuler = () => {
  if (estPremiereCopro.value) {
    alert("Vous devez créer une copropriété pour continuer.");
  } else {
    router.back();
  }
};

</script>

<template>
  <div class="page-formulaire">
    <div class="bloc-connexion font-seasons marronf">
      <form @submit.prevent="ajouterCopro">
        <h1>
          Ajouter une copropriété
        </h1>
        <div class="input-group">
          <label>Nom de la copropriété</label>
          <input v-model="nom_copropriete" type="text" />
        </div>

        <div class="input-row">
          <div class="input-group demi-champ">
            <label>N°</label>
            <input v-model="num_rue" type="text" required class="font-serif" />
          </div>
          <div class="input-group demi-champ">
            <label>Suffixe</label>
            <select v-model="suffixe" class="font-serif">
              <option value="">Aucun</option>
              <option value="b">Bis (b)</option>
              <option value="t">Ter (t)</option>
            </select>
          </div>
        </div>
        <div class="input-group">
          <label>Nom de la rue</label>
          <input v-model="nom_rue" type="text" required class="font-serif" />
        </div>
        <div class="input-row">
          <div class="input-group demi-champ">
            <label>Code Postal</label>
            <input v-model="code_postal" type="text" required class="font-serif" maxlength="5" />
          </div>
          <div class="input-group demi-champ">
            <label>Ville</label>
            <input v-model="ville" type="text" required class="font-serif" />
          </div>
        </div>
        <div v-if="messageErreur" class="alerte-erreur">
          {{ messageErreur }}
        </div>
        <button type="submit" class="font-seasons">Ajouter la copropriété</button>
        <button v-if="!estPremiereCopro" type="button" @click="annuler" class="font-seasons">Annuler</button>
      </form>
    </div>
  </div>
  <div v-if="estPremiereCopro" class="custom-shape-divider-bottom-1773599053">
    <svg data-name="Layer 1" viewBox="0 0 1200 120" preserveAspectRatio="none">
      <path
        d="M0,0V46.29c47.79,22.2,103.59,32.17,158,28,70.36-5.37,136.33-33.31,206.8-37.5C438.64,32.43,512.34,53.67,583,72.05c69.27,18,138.3,24.88,209.4,13.08,36.15-6,69.85-17.84,104.45-29.34C989.49,25,1113-14.29,1200,52.47V0Z"
        opacity=".25" class="shape-fill"></path>
      <path
        d="M0,0V15.81C13,36.92,27.64,56.86,47.69,72.05,99.41,111.27,165,111,224.58,91.58c31.15-10.15,60.09-26.07,89.67-39.8,40.92-19,84.73-46,130.83-49.67,36.26-2.85,70.9,9.42,98.6,31.56,31.77,25.39,62.32,62,103.63,73,40.44,10.79,81.35-6.69,119.13-24.28s75.16-39,116.92-43.05c59.73-5.85,113.28,22.88,168.9,38.84,30.2,8.66,59,6.17,87.09-7.5,22.43-10.89,48-26.93,60.65-49.24V0Z"
        opacity=".5" class="shape-fill"></path>
      <path
        d="M0,0V5.63C149.93,59,314.09,71.32,475.83,42.57c43-7.64,84.23-20.12,127.61-26.46,59-8.63,112.48,12.24,165.56,35.4C827.93,77.22,886,95.24,951.2,90c86.53-7,172.46-45.71,248.8-84.81V0Z"
        class="shape-fill"></path>
    </svg>
  </div>
</template>

<style scoped>
.page-formulaire {
  display: flex;
  justify-content: center;
  align-items: center;
  min-height: 80vh;
  width: 100%;
}

button {
  background-color: #D4B291;
  color: #fffbf3;
  border: none;
  padding: 4% 4%;
  border-radius: 20px;
  cursor: pointer;
  width: 100%;
  margin-top: 6%;
}

.input-group {
  display: flex;
  flex-direction: column;
  margin-bottom: 5%;
  text-align: left;
}

.input-row {
  display: flex;
  gap: 1rem;
  width: 100%;
}

.demi-champ {
  flex: 1;
}

h1 {
  font-weight: normal;
  font-size: 180%;
  margin-top: 1%;
}

.bloc-connexion {
  width: 100%;
  max-width: 400px;
  text-align: center;
}

button:hover {
  background-color: #996633;
}

.svg {
  position: relative;
  display: block;
  width: calc(100% + 1.3px);
  height: 158px;
}

.custom-shape-divider-bottom-1773599053 {
  position: absolute;
  bottom: 0;
  left: 0;
  width: 100%;
  overflow: hidden;
  line-height: 0;
  transform: rotate(180deg);
  z-index: -1;
}

.shape-fill {
  fill: #D4B291;
}

input,
select {
  width: 100%;
  padding: 1%;
  border-radius: 10px;
  border: 1px solid #D4B291;
  box-sizing: border-box;
  color: #996633;
  font-weight: normal;
}

select option {
  background-color: #fffbf3;
  color: #996633;
}

form {
  width: 100%;
  max-width: 90%;
}

.alerte-erreur {
  background-color: #ffdddd;
  color: #cc0000;
  padding: 10px;
  border-radius: 8px;
  margin-bottom: 1rem;
  font-size: 1rem;
  border: 1px solid #ffaaaa;
}

@media (max-width: 768px) {
  .parent-flex {
    flex-direction: column;
    padding: 3.75rem 5% 7.5rem 5%;
    justify-content: flex-start;
  }

  .bloc-droite {
    width: 100%;
  }

  .bloc-connexion {
    max-width: 100%;
  }

  .top-logo {
    max-width: 30%;
  }

  h1 {
    font-size: 1.8rem;
  }
}
</style>