import { ref } from "vue";

import * as fausseBDD from "./mock.js";

// etat glabal
export const etat = ref({
  role: "syndic", // après ça sera ''
  autorise: true, // après ça sera false
  user: null,
  token: null,
  estConnecte: true,
  messageErreur: "",
  chargement: false,
});

// connxion
export const seConnecter = async (email, password) => {
  try {
    etat.value.chargement = true;
    const url = "http://localhost/MRM/api/blabla"; // url pour le login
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
      etat.value.id = data.id;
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

// deconnexion
export const seDeconnecter = () => {
  etat.value.role = "";
  etat.value.autorise = false;
  etat.value.id = null;
  etat.value.user = null;
  etat.value.token = null;
  etat.value.estConnecte = false;
  etat.value.messageErreur = "";
};

//inscription
export const sInscrire = async (donneesInscription) => {
  try {
    etat.value.chargement = true;
    const url = "http://localhost/MRM/api/blabla"; // url pour le login
    const reponse = await fetch(url, {
      // methode utilisee
      method: "POST",
      // type de contenu
      headers: { "Content-Type": "application/json" },
      // corps de la requete
      body: JSON.stringify(donneesInscription),
    });

    // verif de la reponse
    const data = await reponse.json();

    if (data.success === true) {
      etat.value.messageErreur = "";
      // à finir
      return true;
    } else {
      etat.value.messageErreur = data.message || "Erreur lors de l'inscription";
      return false;
    }
  } catch (error) {
    console.error("Erreur lors de l'inscription", error);
    etat.value.messageErreur = "Impossible de se connecter au serveur";
    return false;
  } finally {
    etat.value.chargement = false;
  }
};

// profil
export const recupererProfil = async () => {
  try {
    // plus tard: connexion api
    return fausseBDD.mockProfil;
  } catch (error) {
    console.error("Erreur lors de la recuperation du profil", error);
    return { prenom: "Prenom", nom: "Nom" };
  }
};

// liste des devis
export const recupererDevis = async () => {
  try {
    // plus tard: connexion api
    return fausseBDD.mockDevis;
  } catch (error) {
    console.error("Erreur lors de la recuperation des devis", error);
    return [];
  }
};

// liste des annonces
export const recupererAnnonces = async () => {
  try {
    // plus tard: connexion api
    return fausseBDD.mockAnnonces;
  } catch (error) {
    console.error("Erreur lors de la recuperation des annonces", error);
    return [];
  }
};

// voisins
export const recupererVoisins = async () => {
  try {
    // plus tard: connexion api
    return fausseBDD.mockVoisins;
  } catch (error) {
    console.error("Erreur lors de la recuperation des voisins", error);
    return [];
  }
};

// ------------------------------- incidents -------------------------------
// liste des incidents
export const recupererIncidents = async () => {
  try {
    // plus tard: connexion api
    return fausseBDD.mockIncidents;
  } catch (error) {
    console.error("Erreur lors de la recuperation des incidents", error);
    return [];
  }
};

// incident prioritaire pour l'user
export const recupererIncidentPrioritaire = async (idProprio) => {
  try {
    // plus tard: connexion api
    return 2; // c'est l'id de l'incident prioritaire
  } catch (error) {
    console.error("Erreur lors de la recuperation des incidents", error);
    return null;
  }
};

// envoyer vote priorite incident
export const VotePrioriteIncident = async (idProprio, idIncident) => {
  try {
    // plus tard: connexion api
    console.log(`Proprio ${idProprio} a voté pour l'incident ${idIncident}`);
    return true;
  } catch (error) {
    console.error(
      "Erreur lors de l'envoi du vote pour la priorité de l'incident",
      error,
    );
    return false;
  }
};

// recuper Archives
export const recupererArchives = async () => {
  try {
    // plus tard: connexion api
    return fausseBDD.mockArchives;
  } catch (error) {
    console.error("Erreur lors de la recuperation des archives", error);
    return [];
  }
};

// secteurs d'activite
export const recupererSecteursActivite = async () => {
  try {
    // plus tard: connexion api
    return fausseBDD.mockSecteursActivite;
  } catch (error) {
    console.error("Erreur lors de la recuperation des secteurs d'activite", error);
    return [];
  }
};