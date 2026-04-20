import { ref } from "vue";

// Pour les tests
//role ici mais plus tard dans le backend
// export const role = ref('proprio');
// export const autorise = ref(true);

// etat glabal
export const etat = ref({
  role: "proprio", // après ça sera ''
  autorise: true, // après ça sera false
  user: null,
  token: null,
  estConnecte: false,
  messageErreur: "",
  chargement: false,
});

// connxion
export const seConnecter = async (email, password) => {
  try {
    etat.value.chargement = true;
    const url = "http://localhost/MRM/api/core/routes/login.php"; // url pour le login
    const reponse = await fetch(url, {
      // methode utilisee
      method: "POST",
      // type de contenu
      headers: { "Content-Type": "application/json" },
      // corps de la requete
      body: JSON.stringify({ email: email, password: password }),
    });

    // verif de la reponse
    const data = await reponse.json();

    if (data.success === true) {
      etat.value.role = data.role;
      etat.value.autorise = true;
      etat.value.user = data.user;
      etat.value.token = data.token;
      etat.value.estConnecte = true;
      etat.value.messageErreur = "";
      return true;
    } else {
      etat.value.messageErreur =
        data.message || "Adresse Mail ou Mot de passe incorrect";
      return false;
    }
  } catch (error) {
    console.error("Erreur lors de la connexion:", error);
    etat.value.messageErreur = "Impossible de se connecter au serveur";
    return false;
  } finally {
    etat.value.chargement = false;
  }
};

export const seDeconnecter = () => {
  etat.value.role = "";
  etat.value.autorise = false;
  etat.value.user = null;
  etat.value.token = null;
  etat.value.estConnecte = false;
  etat.value.messageErreur ="";
};
