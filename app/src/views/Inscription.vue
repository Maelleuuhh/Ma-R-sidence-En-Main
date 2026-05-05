<script setup>
import { ref, onMounted } from 'vue';
import { useRouter } from 'vue-router';
import { etat, sInscrire, recupererSecteursActivite } from '../store.js';

const router = useRouter();

const allerVersConnexion = () => {
  router.push('/connexion')
};

const profilSelectionne = ref('syndic'); // Par défaut sur syndic

// var par defaut
const nom = ref('');
const prenom = ref('');
const adresse_mail = ref('');
const telephone = ref('');
const date_de_naissance = ref('');
const mot_de_passe = ref('');

// var pour entreprise
const nom_entreprise = ref('');
const ville_entreprise = ref('');
const codePostal_entreprise = ref('');
const secteur_principal = ref('');
const secteur_secondaire = ref('');

// var pour syndic
const nom_syndic = ref('');
const ville_syndic = ref('');
const code_postal_syndic = ref('');

const messageErreur = ref('');
const num_erreur = ref('');
const secteursListe = ref([]);

onMounted(async () => {
  secteursListe.value = await recupererSecteursActivite();
});

const gererInscription = async () => {
  messageErreur.value = '';

  if (profilSelectionne.value === 'syndic' && !/^\d{5}$/.test(code_postal_syndic.value.trim())) {
    messageErreur.value = "Le code postal du syndic doit comporter 5 chiffres.";
    return;
  }
  if (profilSelectionne.value === 'entreprise' && !/^\d{5}$/.test(codePostal_entreprise.value.trim())) {
    messageErreur.value = "Le code postal de l'entreprise doit comporter 5 chiffres.";
    return;
  }

  const donnees = {
    user: {
      nom: nom.value.trim(),
      prenom: prenom.value.trim(),
      email: adresse_mail.value.trim(),
      mot_de_passe: mot_de_passe.value,
      telephone: telephone.value,
      date_de_naissance: date_de_naissance.value,
      role : profilSelectionne.value
    }
  };

  if (profilSelectionne.value === 'syndic') {
    donnees.syndic = {
      nom_syndic: nom_syndic.value,
      ville: ville_syndic.value,
      code_postal: code_postal_syndic.value
    };
  } else if (profilSelectionne.value === 'entreprise') {
    donnees.entreprise = {
      nom_entreprise: nom_entreprise.value,
      ville: ville_entreprise.value,
      code_postal: codePostal_entreprise.value,
      secteur_principal: secteur_principal.value,
      secteur_secondaire: secteur_secondaire.value || null
    };
  }

  const succes = await sInscrire(donnees);

  if (succes) {
    if (profilSelectionne.value === 'syndic') {
      router.push({ path: '/connexion', query: { redirect: '/premiere-copro' } });
    } else {
      router.push('/connexion');
    }
  } else {
    num_erreur.value = etat.value.num_erreur;
    messageErreur.value = etat.value.messageErreur;
  }
};
</script>

<template>
  <div class="parent-flex">
    <div class="marronf bloc-gauche centre">
      <h1 class="font-serif">Bienvenue sur</h1>
      <div>
        <img src="../assets/logo/LogoMRM.png" alt="Logo" class="top-logo" />
        <h2 class="font-seasons">Ma Résidence en Main</h2>
      </div>
    </div>

    <div class="bloc-connexion bloc-droite centre font-seasons marronf">
      <form @submit.prevent="gererInscription">
        <h2>Inscription</h2>
        <h3 class="info-bulle">Si vous êtes résident ou propriétaire, veuillez vous référer à votre syndic pour accéder
          à votre compte.</h3>

        <div class="input-row">
          <div class="input-group demi-champ">
            <label>Nom</label>
            <input v-model="nom" type="text" placeholder="Votre nom" required />
          </div>
          <div class="input-group demi-champ">
            <label>Prénom</label>
            <input v-model="prenom" type="text" placeholder="Votre prénom" required />
          </div>
        </div>
        <div class="input-group">
          <label>Adresse mail</label>
          <input v-model="adresse_mail" type="email" placeholder="votre@email.com" required />
        </div>
        <div class="input-row">
          <div class="input-group demi-champ">
            <label>Numéro de téléphone</label>
            <input v-model="telephone" type="tel" placeholder="06 12 34 56 78" />
          </div>
          <div class="input-group demi-champ">
            <label>Date de naissance</label>
            <input v-model="date_de_naissance" type="date" required />
          </div>
        </div>

        <div class="input-group">
          <label>Mot de passe</label>
          <input v-model="mot_de_passe" type="password" placeholder="8 caractères minimum" required />
        </div>

        <div>
          <div class="radio-group">
            <label class="radio-item">
              <input type="radio" v-model="profilSelectionne" value="syndic" name="role">
              <span class="custom-circle"></span>
              Syndic
            </label>
            <label class="radio-item">
              <input type="radio" v-model="profilSelectionne" value="entreprise" name="role">
              <span class="custom-circle"></span>
              Entreprise
            </label>
          </div>
        </div>

        <div v-if="profilSelectionne === 'entreprise'" class="champs-specifiques">
          <div class="input-group">
            <label>Nom de l'entreprise</label>
            <input v-model="nom_entreprise" type="text" placeholder="EURL Plomberie 06" required />
          </div>
          <div class="input-row">
            <div class="input-group demi-champ">
              <label>Secteur Principal</label>
              <select v-model="secteur_principal" required>
                <option value="" disabled>Choisir...</option>
                <option v-for="sec in secteursListe" :key="sec.id_secteur_activite" :value="sec.id_secteur_activite">
                  {{ sec.nom_du_secteur }}
                </option>
              </select>
            </div>
            <div class="input-group demi-champ">
              <label>Secteur Secondaire</label>
              <select v-model="secteur_secondaire">
                <option value="">Aucun</option>
                <option v-for="sec in secteursListe" :key="sec.id_secteur_activite" :value="sec.id_secteur_activite">
                  {{ sec.nom_du_secteur }}
                </option>
              </select>
            </div>
          </div>
          <div class="input-row">
            <div class="input-group demi-champ">
              <label>Code Postal</label>
              <input v-model="codePostal_entreprise" type="text" placeholder="06000" maxlength="5" required />
            </div>
            <div class="input-group demi-champ">
              <label>Ville</label>
              <input v-model="ville_entreprise" type="text" placeholder="Nice" required />
            </div>
          </div>
        </div>

        <div v-if="profilSelectionne === 'syndic'" class="champs-specifiques">
          <div class="input-group">
            <label>Nom du Syndic</label>
            <input v-model="nom_syndic" type="text" placeholder="Syndic du soleil" required />
          </div>
          <div class="input-row">
            <div class="input-group demi-champ">
              <label>Code Postal</label>
              <input v-model="code_postal_syndic" type="text" placeholder="06000" maxlength="5" required />
            </div>
            <div class="input-group demi-champ">
              <label>Ville</label>
              <input v-model="ville_syndic" type="text" placeholder="Nice" required />
            </div>
          </div>
        </div>

        <div v-if="messageErreur" class="alerte-erreur font-serif">
          <p><span v-if="num_erreur"> {{ num_erreur }} :</span> {{ messageErreur }}</p>
        </div>

        <button type="submit" class="font-seasons">S'inscrire</button>

        <p class="font-serif message-connexion">
          Déjà un compte ? <span class="lien" @click="allerVersConnexion">Se connecter</span>
        </p>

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
.champs-specifiques {
  animation: fadeIn 0.2s ease-in;
}

@keyframes fadeIn {
  from {
    opacity: 0;
    transform: translateY(-10px);
  }

  to {
    opacity: 1;
    transform: translateY(0);
  }
}

.info-bulle {
  font-size: 0.8rem;
  margin-bottom: 20px;
  line-height: 1.4;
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

.message-connexion {
  margin-top: 15px;
  font-size: 0.9rem;
}

.lien {
  text-decoration: underline;
  cursor: pointer;
  font-weight: bold;
}

button {
  background-color: #6775d1;
  color: #fffbf3;
  border: none;
  padding: 4% 4%;
  border-radius: 20px;
  cursor: pointer;
  width: 100%;
  margin-top: 6%;
  transition: background-color 0.3s ease-in-out;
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

h3 {
  font-weight: normal;
  font-size: 80%;
  margin-top: 1%;
}

.bloc-droite {
  flex: 1;
  display: flex;
  justify-content: center;
  align-items: center;
}

.parent-flex {
  display: flex;
  justify-content: center;
  align-items: center;
  min-height: 100vh;
  width: 100%;
  position: relative;
  padding: 0 17% 8% 10%;
  box-sizing: border-box;
}

.bloc-gauche {
  flex: 1;
  text-align: center;
  padding-right: 12%;
}

.bloc-connexion {
  width: 100%;
  max-width: 400px;
  margin-left: 0;
}

button:hover {
  background-color: #002698;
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
  fill: #6775d1;
}

input,
select {
  width: 100%;
  padding: 10px;
  border-radius: 10px;
  border: 1px solid #6775d1;
  color: #002698;
  box-sizing: border-box;
  background-color: white;
}

input:focus, select:focus {
  outline: none;
  border-color: #002698;
  transition: all 0.3s ease;
}

form {
  width: 100%;
  max-width: 90%;
}

.radio-group {
  display: flex;
  justify-content: flex-start;
  gap: 20px;
  margin-bottom: 5%;
}

.radio-item {
  display: flex;
  align-items: center;
  cursor: pointer;
}

input::placeholder {
  color: #0026988a;
}

@media (max-width: 768px) {
  .parent-flex {
    flex-direction: column;
    padding: 3.75rem 5% 7.5rem 5%;
    justify-content: flex-start;
  }

  .bloc-gauche {
    padding-right: 0;
    margin-bottom: 2.5rem;
    width: 100%;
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