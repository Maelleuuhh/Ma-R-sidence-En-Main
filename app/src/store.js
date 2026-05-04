import { ref } from "vue";
import * as fausseBDD from "./mock.js";

const API_BASE_URL = "/api";

const requeteAPI = async (endpoint, options) => {
  const url = `${API_BASE_URL}/${endpoint}`;

  const headers = {
    "Content-Type": "application/json",
    // à decommenter plus tard
    // Authorization: `Bearer ${etat.value.token}`,
    ...options.headers,
  };

  if (!(options.body instanceof FormData)) {
    headers["Content-Type"] = "application/json";
  }

  // Si on a un token, on l'ajoute aux headers
  // if (etat.value.token) {
  //   headers["Authorization"] = `Bearer ${etat.value.token}`;
  // }

  const reponse = await fetch(url, {
    ...options,
    headers,
    credentials: "include",
  });
  if (!reponse.ok) {
    throw new Error(`Erreur API: ${reponse.status}`);
  }

  return await reponse.json();
};

// etat glabal
// const tokenSauvegarde = localStorage.getItem("badgeEntree");
const userSauvegarde = localStorage.getItem("Moi")
  ? JSON.parse(localStorage.getItem("Moi"))
  : null;
export const etat = ref({
  role: localStorage.getItem("monRole") || "",
  //role: "syndic", // après ça sera ''
  autorise: false, // après ça sera false
  // user: {
  //   ...fausseBDD.mockProfil,
  //   session: null,
  //   date_session: null,
  // },
  user: userSauvegarde ? userSauvegarde : null,
  // token: tokenSauvegarde || null,
  token: null,
  estConnecte: localStorage.getItem("Moi") ? true : false,
  // estConnecte: true,
  messageErreur: "",
  chargement: false,

  // multi-copro test
  mesCopros: fausseBDD.mockMesCopros,
  coproActive: fausseBDD.mockMesCopros[0],
});

// connexion
export const seConnecter = async (email, password) => {
  try {
    // localStorage.removeItem("badgeEntree");
    localStorage.removeItem("monRole");
    localStorage.removeItem("Moi");
    etat.value.chargement = true;
    // modifier le /login par la route de l'api finale
    const data = await requeteAPI("login", {
      method: "POST",
      body: JSON.stringify({ email: email, password: password }),
    });

    if (data.succes === true) {
      etat.value.role = data.role;
      etat.value.autorise = true;
      etat.value.user = data.user;
      // etat.value.token = data.token;
      etat.value.estConnecte = true;
      etat.value.messageErreur = "";

      localStorage.setItem("monRole", data.role);
      localStorage.setItem("Moi", JSON.stringify(data.user));
      // localStorage.setItem("badgeEntree", data.token);

      return true;
    } else {
      etat.value.messageErreur =
        data.messageErreur || "Adresse Mail ou Mot de passe incorrect";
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
export const seDeconnecter = async () => {
  try {
    await requeteAPI("dashboard/logout", {
      method: "GET",
    });
  } catch (error) {
    console.error("Erreur API lors de la déconnexion :", error);
  } finally {
    etat.value.role = "";
    etat.value.autorise = false;
    etat.value.user = null;
    etat.value.token = null;
    etat.value.estConnecte = false;
    etat.value.messageErreur = "";
    etat.value.coproActive = null;

    localStorage.removeItem("monRole");
    localStorage.removeItem("badgeEntree");
    localStorage.removeItem("Moi");
  }
};

//inscription
export const sInscrire = async (donneesInscription) => {
  try {
    etat.value.chargement = true;
    const data = await requeteAPI("signup", {
      method: "POST",
      body: JSON.stringify(donneesInscription),
    });

    if (data.succes === true) {
      etat.value.messageErreur = "";
      return true;
    } else {
      etat.value.messageErreur = data.message;
      etat.value.num_erreur = data.num_erreur || "";
      return false;
    }
  } catch (error) {
    console.error("Erreur lors de l'inscription", error);
    etat.value.messageErreur = "Impossible de se connecter au serveur";
    etat.value.num_erreur = "500";
    return false;
  } finally {
    etat.value.chargement = false;
  }
};

// profil
export const recupererProfil = async () => {
  try {
    // plus tard: connexion api
    const data = await requeteAPI("dashboard/profil", {
      method: "GET",
    });
    if (data.succes) {
      return data.user;
    }
    return null;
    // return fausseBDD.mockProfil;
  } catch (error) {
    console.error("Erreur lors de la recuperation du profil", error);
    return { prenom: "Prenom", nom: "Nom" };
  }
};

// liste des devis
export const recupererDevis = async () => {
  try {
    // plus tard: connexion api
    /* à decommenter quand on a api :
    const idCopro = etat.value.coproActive?.id;
    const data = await requeteAPI(`/devis.php?id_copropriete=${idCopro}`);

    if (data.succes) {
      return data.devis;
    }
    return [];
    */
    return fausseBDD.mockDevis;
  } catch (error) {
    console.error("Erreur lors de la recuperation des devis", error);
    return [];
  }
};

// liste des annonces
export const recupererAnnonces = async () => {
  try {
    return fausseBDD.mockAnnonces;
    // plus tard: connexion api
    /* à decommenter quand on a api
    const idCopro = etat.value.coproActive?.id;
    const data = await requeteAPI(`/annonces.php?id_copropriete=${idCopro}`); // route à changer
    
    if (data.succes) {
      return data.annonces;
    }
    return [];
    */
  } catch (error) {
    console.error("Erreur lors de la recuperation des annonces", error);
    return [];
  }
};

// voisins
export const recupererVoisins = async () => {
  try {
    // plus tard: connexion api
    // à decommenter quand on a api :
    // const idCopro = etat.value.coproActive?.id;
    const data = await requeteAPI(`dashboard/voisins`, {
      method: "GET",
      // WithCredentials: true,
    });
    if (data.succes === true) {
      return data.voisins;
    } else {
      return [];
    }

    // return fausseBDD.mockVoisins;
  } catch (error) {
    console.error("Erreur lors de la recuperation des voisins", error);
    return [];
  }
};

// ------------------------------- incidents -------------------------------
// liste des incidents
export const recupererIncidents = async () => {
  try {
    const data = await requeteAPI("dashboard/incidents", {
      method: "GET",
    });
    if (data.succes === true) {
      return data.incidents;
    }
    return [];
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
    // à decommenter quand on a api :
    // const idCopro = etat.value.coproActive?.id;
    const data = await requeteAPI(`dashboard/archive`, {
      method: "GET",
      // WithCredentials: true,
    });
    if (data.succes === true) {
      return data.archive;
    } else {
      return [];
    }

    // return fausseBDD.mockVoisins;
  } catch (error) {
    console.error("Erreur lors de la recuperation des archives", error);
    return [];
  }
};

// secteurs d'activite
export const recupererSecteursActivite = async () => {
  try {
    // plus tard: connexion api
    const data = await requeteAPI("login/getSecteurs", {
      method: "GET",
    });
    if (data.succes === true) {
      return data.secteurs;
    } else {
      return [];
    }
    // return fausseBDD.mockSecteursActivite;
  } catch (error) {
    console.error(
      "Erreur lors de la recuperation des secteurs d'activite",
      error,
    );
    return [];
  }
};

// creer copro
export const creerCopro = async (donneesCopro) => {
  try {
    etat.value.chargement = true;
    // plus tard: avec l'api
    const data = await requeteAPI("dashboard/AjoutCopro", {
      method: "POST",
      body: JSON.stringify(donneesCopro),
    });

    if (data.succes) {
      console.log("Copropriété créée avec succès !");
      return { succes: true };
    } else {
      return {
        succes: false,
        message: data.message || "Erreur lors de la création",
      };
    }
  } catch (error) {
    console.error("Erreur API :", error);
    return { succes: false, message: "Impossible de joindre le serveur" };
  } finally {
    etat.value.chargement = false;
  }
};

// liste des votes
export const recupererVote = async () => {
  try {
    // plus tard: connexion api
    return fausseBDD.mockVote;
  } catch (error) {
    console.error("Erreur lors de la recuperation des votes", error);
    return [];
  }
};

// recup le nombre d'incidents avec un statut
export const recupererNombreIncidentsParStatut = async (statut) => {
  try {
    const incidents = await recupererIncidents();
    // filtre les incidents selon le statut
    const incidentsFiltres = incidents.filter((i) => i.statut === statut);
    return incidentsFiltres.length;
  } catch (error) {
    console.error("Erreur lors du comptage des incidents", error);
    return -1;
  }
};

export const compterDevisNonVotes = async () => {
  try {
    // recup tous les devis
    const tousLesDevis = await recupererDevis();
    if (!tousLesDevis) return 0;
    //filtre ou le choix de l'utilisateur est nul (null) donc pas vote en gros
    const devisSansVote = tousLesDevis.filter(
      (devis) => devis.choixProprio === null,
    );
    //longueur du tableau filtré
    return devisSansVote.length;
  } catch (error) {
    console.error("Erreur lors du comptage des devis non votés", error);
    return 0;
  }
};

export const recupererNombreDevisNonVotes = async () => {
  try {
    const tousLesAppels = await recupererDevis();
    const tousLesVotes = fausseBDD.mockVotesDevis;
    const userId = etat.value.user?.id;
    if (!userId) return 0;
    const appelsAQuoiVoter = tousLesAppels.filter((appel) => {
      if (!appel.devis || appel.devis.length === 0) return false;
      const aDejaVote = appel.devis.some((devis) =>
        tousLesVotes.some(
          (vote) => vote.id_devis === devis.id && vote.id_proprio === userId,
        ),
      );
      return !aDejaVote;
    });
    return appelsAQuoiVoter.length;
  } catch (error) {
    console.error("Erreur calcul devis non votés", error);
    return 0;
  }
};

export const recupererIncidentsPrioritaires = async () => {
  try {
    const tousLesIncidents = await recupererIncidents();
    const tousLesVotes = fausseBDD.mockVotesIncidents;
    const incidentsAvecVotes = tousLesIncidents.map((incident) => {
      const nbVotes = tousLesVotes.filter(
        (v) => v.id_incident === incident.id,
      ).length;
      return { ...incident, totalVotes: nbVotes };
    });
    return incidentsAvecVotes
      .sort((a, b) => b.totalVotes - a.totalVotes)
      .slice(0, 3);
  } catch (error) {
    console.error("Erreur incidents prioritaires", error);
    return [];
  }
};

export const recupererAnnoncesRecentes = async (limite = null) => {
  try {
    const annonces = await recupererAnnonces();
    if (!annonces) return [];
    const triees = [...annonces].sort((a, b) => {
      return new Date(b.date_mise_en_ligne) - new Date(a.date_mise_en_ligne);
    });
    return limite ? triees.slice(0, limite) : triees;
  } catch (error) {
    console.error("Erreur lors du tri des annonces :", error);
    return [];
  }
};

export const recupererAppelsOffres = async () => {
  try {
    return fausseBDD.mockAppelsOffres;
  } catch (error) {
    console.error("Erreur récupération appels d'offres", error);
    return [];
  }
};

export const recupererNombreAppelsOffresParSecteurEtDepartement = async () => {
  try {
    const appelsOffres = await recupererAppelsOffres();
    const profil = fausseBDD.mockProfil;
    if (!appelsOffres || !profil || !profil.code_postal) return 0;
    // extraire le département de l'utilisateur
    const departementUser = profil.code_postal.substring(0, 2);
    // preparer les secteurs de l'utilisateur
    const secteursUser = [
      profil.activite1?.toLowerCase(),
      profil.activite2?.toLowerCase(),
    ].filter(Boolean);
    // filtrer par Statut + Secteur + Département
    const correspondances = appelsOffres.filter((appel) => {
      const secteurAppel = appel.secteur_activité_recherche?.toLowerCase();
      // On extrait aussi le département de l'appel d'offre
      const departementAppel = appel.code_postal?.substring(0, 2);
      return (
        appel.statut === "en cours" &&
        secteursUser.includes(secteurAppel) &&
        departementAppel === departementUser
      );
    });
    return correspondances.length;
  } catch (error) {
    console.error("Erreur filtrage par département", error);
    return 0;
  }
};

export const recupererAppelsOffresParSecteurEtDepartement = async () => {
  const tousLesAppels = fausseBDD.mockAppelsOffres;
  const profil = fausseBDD.mockProfil;

  const cpArtisan = String(profil.code_postal || "");
  const departementArtisan = cpArtisan.substring(0, 2);

  const secteursUser = [
    profil.activite1?.toLowerCase().trim(),
    profil.activite2?.toLowerCase().trim(),
  ].filter(Boolean);

  return tousLesAppels
    .filter((appel) => {
      const secteurAppel = appel.secteur_activité_recherche
        ?.toLowerCase()
        .trim();
      const cpAppel = String(appel.code_postal || "");
      const departementAppel = cpAppel.substring(0, 2);

      return (
        appel.statut === "en cours" &&
        departementAppel === departementArtisan &&
        secteursUser.includes(secteurAppel)
      );
    })
    .sort(
      (a, b) => new Date(b.Date_mise_en_ligne) - new Date(a.Date_mise_en_ligne),
    );
};

// test pour voir si ca fonctionnais a en parler demain
//export const recupererAppelsOffres = async () => {
//  try {
//    const data = await requeteAPI("dashboard/get_appel_offres", {
//      method: "GET",
//    });
//    if (data.succes === true) return data.appels_offres;
//    return [];
//  } catch (error) {
//    console.error("Erreur récupération appels d'offres", error);
//    return [];
//  }
//};
//
//export const recupererAppelsOffresParSecteurEtDepartement = async () => {
//  return await recupererAppelsOffres(); // filtrage déjà fait côté PHP
//};
//
//export const recupererNombreAppelsOffresParSecteurEtDepartement = async () => {
//  const appels = await recupererAppelsOffres();
//  return appels.length;
//};

export const changerCoproActive = (nouvelleCopro) => {
  etat.value.coproActive = nouvelleCopro;
  console.log("Copropriété active changée :", nouvelleCopro.nom);
  // plus tard : avec l'api
};
// Créer une Archive avec formData (pour le fichier)
export const creerArchive = async (donneesFormData) => {
  try {
    etat.value.chargement = true;

    const data = await requeteAPI("dashboard/AjoutArchive", {
      method: "POST",
      body: donneesFormData,
    });

    if (data.succes) return { succes: true };
    return { succes: false, message: data.messageErreur || "Erreur lors de l'ajout de l'archive." };
  } catch (error) {
    console.error("Erreur API creerArchive :", error);
    return { succes: false, message: "Impossible de joindre le serveur." };
  } finally {
    etat.value.chargement = false;
  }
};
