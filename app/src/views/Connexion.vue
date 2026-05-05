<script setup>
import { ref } from 'vue'
import { useRouter, useRoute } from 'vue-router'
import { etat, seConnecter } from '../store';

const router = useRouter();
const route = useRoute();

// fonction pour aller au dashboard (temporaire)
const gererConnexion = async () => {

  //a decommenter après
  const connexionReussi = await seConnecter(adresse_mail.value, mot_de_passe.value);

  // test
  // const connexionReussi = true;
  // etat.value.estConnecte = true;
  // etat.value.role = 'syndic';

  if (connexionReussi) {
    const redirection = route.query.redirect || '/dashboard';
    router.push(redirection);
  }
};

const allerVersInscription = () => {
  router.push('/inscription')
};


const adresse_mail = ref('');
const mot_de_passe = ref('');
</script>

<template>
  <div class="parent-flex">
    <div class="marronf bloc-gauche centre">
      <h1 class="font-serif">
        Vous revoilà sur
      </h1>
      <div>
        <img src="../assets/logo/LogoMRM.png" alt="Logo" class="top-logo" />
        <h2 class="font-seasons">
          Ma Résidence en Main
        </h2>
      </div>
    </div>

    <div class="container bloc-droite centre font-seasons marronf style-connexion">
      <form @submit.prevent="gererConnexion">
        <h2>
          Connexion
        </h2>
        <div class="input-group">
          <label>Adresse mail </label>
          <input v-model="adresse_mail" type="text" required />
        </div>

        <div class="input-group">
          <label>Mot de passe </label>
          <input v-model="mot_de_passe" type="password" required />
        </div>
        <div v-if="etat.messageErreur" class="alerte-erreur font-serif centre">
          {{ etat.messageErreur }}
        </div>
        <button type="submit" class="font-seasons">
          <span v-if="etat.chargement">Connexion en cours...</span>
          <span v-else>Se connecter</span>
        </button>
        <!-- <button type="submit" class="font-seasons" >Créer un nouveau compte</button> -->
        <button type="button" class="font-seasons" @click="allerVersInscription">Créer un nouveau compte</button>
      </form>
    </div>
    <div class="custom-shape-divider-bottom-1773599053">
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
  </div>
</template>

<style scoped>
button {
  background-color: #D4B291;
  color: #fffbf3;
  border: none;
  padding: 4% 4%;
  border-radius: 20px;
  cursor: pointer;
  width: 100%;
  margin-top: 6%;
  transition: background-color 0.3s ease-in-out;
}

.alerte-erreur {
  background-color: #ffdddd;
  color: #cc0000;
  padding: 10px;
  border-radius: 8px;
  margin-bottom: 1rem;
  font-size: 0.9rem;
  border: 1px solid #ffaaaa;
  text-align: left;
}

.input-group {
  display: flex;
  flex-direction: column;
  margin-bottom: 5%;
  text-align: left;
}

.top-logo {
  max-width: 20%;
  height: auto;
}

h1 {
  font-weight: normal;
  font-size: 250%;
}

h2 {
  font-weight: normal;
  font-size: 180%;
  margin-top: 1%;
}

.parent-flex {
  display: flex;
  justify-content: space-between;
  align-items: center;
  min-height: 100vh;
  width: 100%;
  position: relative;
  padding: 40px 5% 150px 5%;
  box-sizing: border-box;
}

.bloc-gauche {
  width: 38%;
}

button:hover {
  background-color: #002698;
}

.bloc-droite {
  width: 55%;
  display: flex;
  justify-content: center;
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

form {
  width: 100%;
  max-width: 60%;
}

input {
  width: 100%;
  padding: 1%;
  border-radius: 10px;
  border: 1px solid #D4B291;
  box-sizing: border-box;
  color: #002698;
  padding-left: 10px;
  font-family: inherit;
}

input:focus {
  outline: none;
  border-color: #002698;
  transition: all 0.3s ease;
}

input::placeholder {
  color: #0026988a;
}

.erreur {
  color: red;
  margin-top: 1rem;
}

/*======================== Responsive ========================*/
@media (max-width: 768px) {
  .parent-flex {
    flex-direction: column;
    justify-content: flex-start;
    padding: 3.75rem 5% 7.5rem 5%;
  }

  .bloc-gauche {
    width: 100%;
    margin-bottom: 1.875rem;
  }

  .bloc-droite {
    width: 100%;
  }

  form {
    max-width: 90%;
  }

  .top-logo {
    max-width: 35%;
  }

  h1 {
    font-size: 1.8rem;
  }
}
</style>