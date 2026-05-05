import { ref } from "vue";
import * as fausseBDD from "./mock.js";

export const API_BASE_URL = "/api";
// export const API_BASE_URL = "http://localhost:8000";
//ou env si environement / Nom de domaine

const requeteAPI = async (endpoint, options) => {
  const url = `${API_BASE_URL}/${endpoint}`;

  const headers = {
    // "Content-Type": "application/json",
    // à decommenter plus tard
    // Authorization: `Bearer ${etat.value.token}`,
    ...options.headers,
  };

  if (!(options.body instanceof FormData)) {
    headers["Content-Type"] = "application/json";
  }

  const memoireLocale = JSON.parse(localStorage.getItem("Moi"));
  if (memoireLocale && memoireLocale.coproActive) {
    headers["X-Copro-Active"] = memoireLocale.coproActive[0].toString();
  }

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
  estConnecte: !!userSauvegarde,
  // estConnecte: true,
  messageErreur: "",
  chargement: false,

  // multi-copro test
  // mesCopros: fausseBDD.mockMesCopros,
  // coproActive: userSauvegarde?.coproActive || null,
  // mesCopros: userSauvegarde?.mesCopros || [],
  // coproActive: fausseBDD.mockMesCopros[0],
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
      // etat.value.coproActive = data.user.coproActive || null;
      // etat.value.mesCopros = data.user.mesCopros || [];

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
    // etat.value.coproActive = null;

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
    const data = await requeteAPI("dashboard/profil", {
      method: "GET",
    });
    if (data.succes) {
      // on recup notre mémoire locale AVANT d'écraser quoi que ce soit
      const memoireLocale = JSON.parse(localStorage.getItem("Moi"));

      // si on avait une copro active en mémoire on la mets dans la réponse du back
      if (memoireLocale && memoireLocale.coproActive) {
        data.user.coproActive = memoireLocale.coproActive;
      }

      // On met à jour l'état et on sauvegarde
      etat.value.user = data.user;
      localStorage.setItem("Moi", JSON.stringify(data.user));
      return data.user;
    }
    return null;
  } catch (error) {
    console.error("Erreur lors de la recuperation du profil", error);
    return { prenom: "Prenom", nom: "Nom" };
  }
};

// liste des devis
export const recupererDevis = async () => {
  try {
    const data = await requeteAPI("dashboard/devis", {
      method: "GET",
    });

    if (data.succes === true) {
      return data.devis;
    }
    return [];
  } catch (error) {
    console.error("Erreur lors de la recuperation des devis", error);
    return [];
  }
};

// liste des annonces
export const recupererAnnonces = async () => {
  try {
    const data = await requeteAPI("dashboard/annonces", {
      method: "GET",
    });

    // verif succes
    if (data.succes === true) {
      return data.annonces;
    }

    return [];
  } catch (error) {
    console.error("Erreur lors de la recuperation des annonces", error);
    return [];
  }
};

// voisins
export const recupererVoisins = async () => {
  try {
    const data = await requeteAPI(`dashboard/voisins`, {
      method: "GET",
    });
    if (data.succes === true) {
      return data.voisins;
    } else {
      return [];
    }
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
    const data = await requeteAPI(`dashboard/archive`, {
      method: "GET",
    });
    if (data.succes === true) {
      return data.archive;
    } else {
      return [];
    }
  } catch (error) {
    console.error("Erreur lors de la recuperation des archives", error);
    return [];
  }
};

// secteurs d'activite
export const recupererSecteursActivite = async () => {
  try {
    const data = await requeteAPI("login/getSecteurs", {
      method: "GET",
    });
    if (data.succes === true) {
      return data.secteurs;
    } else {
      return [];
    }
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
    const data = await requeteAPI("dashboard/AjoutCopro", {
      method: "POST",
      body: JSON.stringify(donneesCopro),
    });

    if (data.succes) {
      console.log("Copropriété créée avec succès !");
      await recupererProfil();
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

export const recupererVotesDevis = async () => {
  try {
    const data = await requeteAPI("dashboard/votes_devis", {
      method: "GET",
    });
    // On extrait le tableau 'devis' renvoyé par le Router de Louis
    return data.succes && data.devis ? data.devis : [];
  } catch (error) {
    console.error("Erreur récupération votes réels :", error);
    return [];
  }
};

export const recupererNombreDevisNonVotes = async () => {
  const tousLesAppels = await recupererDevis();
  try {
    const tousLesVotes = await recupererVotesDevis();

    const userId = etat.value.user?.id;
    if (!userId) return 0;

    const appelsAQuoiVoter = tousLesAppels.filter((appel) => {
      if (!appel.devis || appel.devis.length === 0) return false;

      const aDejaVote = appel.devis.some((devis) =>
        tousLesVotes.some(
          (vote) =>
            vote.id_devis === devis.id_devis && vote.id_proprietaire === userId,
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
    const data = await requeteAPI("dashboard/incidents_prioritaires", {
      method: "GET",
    });

    if (data.succes === true) {
      return data.incidents;
    }
    return [];
  } catch (error) {
    console.error("Erreur incidents prioritaires :", error);
    return [];
  }
};

export const recupererAnnoncesRecentes = async (limite = null) => {
  try {
    const annonces = await recupererAnnonces();
    if (!annonces || annonces.length === 0) return [];
    return limite ? annonces.slice(0, limite) : annonces;
  } catch (error) {
    console.error("Erreur lors du tri des annonces :", error);
    return [];
  }
};

export const recupererAppelsOffres = async () => {
  try {
    const data = await requeteAPI("dashboard/get_appel_offres", {
      method: "GET",
    });
    if (data.succes === true && data.appels_offres) {
      return data.appels_offres;
    }
    return [];
  } catch (error) {
    console.error("Erreur récupération appels d'offres", error);
    return [];
  }
};

export const recupererAppelsOffresParSecteurEtDepartement = async () => {
  return await recupererAppelsOffres();
};

// on a jsute à compter la taille du tableau renvoyé
export const recupererNombreAppelsOffresParSecteurEtDepartement = async () => {
  const appels = await recupererAppelsOffres();
  return appels.length;
};

export const changerCoproActive = async (nouvelleCopro) => {
  try {
    // màj le frontend direct (en forçant la réactivité de Vue)
    if (etat.value.user) {
      etat.value.user = {
        ...etat.value.user,
        coproActive: nouvelleCopro, // On utilise bien nouvelleCopro ici
      };
      localStorage.setItem("Moi", JSON.stringify(etat.value.user));
    }

    const data = await requeteAPI("dashboard/change_syndic_principal", {
      method: "POST",
      body: JSON.stringify({
        id_copropriete: nouvelleCopro[0],
        nom_copropriete: nouvelleCopro[1],
      }),
    });

    if (data.succes === true) {
      console.log("Copropriété active changée coté serveur :", nouvelleCopro);
      window.location.reload();
      return true;
    } else {
      etat.value.messageErreur =
        data.messageErreur || "Erreur lors du changement";
      return false;
    }
  } catch (error) {
    console.error("Erreur lors du changement de la copropriété:", error);
    etat.value.messageErreur = "Impossible de se connecter au serveur";
    return false;
  } finally {
    etat.value.chargement = false;
  }
};

export const ajouterUtilisateur = async (donneesNouveauUser) => {
  try {
    const data = await requeteAPI("dashboard/AjoutHabitant", {
      method: "POST",
      body: JSON.stringify({
        nom: donneesNouveauUser.nom,
        prenom: donneesNouveauUser.prenom,
        email: donneesNouveauUser.email,
        telephone: donneesNouveauUser.telephone,
        date_de_naissance: donneesNouveauUser.date_de_naissance,
        num_logement: donneesNouveauUser.num_logement,
        id_copropriete: donneesNouveauUser.id_copropriete,
        mot_de_passe: donneesNouveauUser.mot_de_passe,
        role: donneesNouveauUser.role,
      }),
    });

    if (data.succes === true) {
      return true;
    } else {
      etat.value.messageErreur =
        data.messageErreur || "Erreur lors de la création d'un habitant";
      return false;
    }
  } catch (error) {
    console.error("Erreur lors de la création d'un habitant:", error);
    etat.value.messageErreur = "Impossible de se connecter au serveur";
    return false;
  } finally {
    etat.value.chargement = false;
  }
};

// Créer une Archive avec formData
export const creerArchive = async (donneesFormData) => {
  try {
    etat.value.chargement = true;

    const data = await requeteAPI("dashboard/AjoutArchive", {
      method: "POST",
      body: donneesFormData,
    });

    if (data.succes) return { succes: true };
    return {
      succes: false,
      num_erreur: data.num_erreur || "",
      message: data.messageErreur || "Erreur lors de l'ajout de l'archive.",
    };
  } catch (error) {
    console.error("Erreur API creerArchive :", error);
    return {
      succes: false,
      num_erreur: "500",
      message: "Impossible de joindre le serveur.",
    };
  } finally {
    etat.value.chargement = false;
  }
};

// Créer un Incident avec formData
export const creerIncident = async (formData) => {
  try {
    // On ajoute le context dans le FormData

    const response = await requeteAPI("dashboard/signaler_travaux", {
      method: "POST",
      body: formData, // pas de JSON.stringify !
    });

    return { succes: true };
  } catch (err) {
    return { succes: false, message: "Erreur lors du signalement." };
  }
};

// Envoyer un vote pour un devis
export const envoyerVoteDevis = async (idDevis) => {
  try {
    etat.value.chargement = true;

    const data = await requeteAPI("dashboard/vote", {
      method: "POST",
      body: JSON.stringify({ id_devis: idDevis }),
    });

    if (data.succes === true) {
      return true;
    } else {
      etat.value.messageErreur =
        data.messageErreur || "Erreur lors de l'enregistrement du vote.";
      return false;
    }
  } catch (error) {
    console.error("Erreur API lors du vote :", error);
    etat.value.messageErreur = "Impossible de joindre le serveur.";
    return false;
  } finally {
    etat.value.chargement = false;
  }
};

export const resoudreIncident = async (idIncident,idDevis) => {
  try {
    const data = await requeteAPI("dashboard/resoudre_incident", {
      method: "POST",
      body: JSON.stringify({ id_appel_offre: idIncident,
        id_devis: idDevis
       }),
    });
    return data.succes === true;
  } catch (error) {
    console.error("Erreur API :", error);
    return false;
  }
};

export const ajouterDevis = async (formData) => {
  try {
    etat.value.chargement = true;

    const data = await requeteAPI("dashboard/entreprise_deposer_devis", {
      method: "POST",
      body: formData,
    });

    if (data.succes === true) {
      return { succes: true };
    } else {
      return {
        succes: false,
        message: data.message || "Erreur lors de l'envoi du devis",
      };
    }
  } catch (error) {
    console.error("Erreur lors de l'envoi du devis:", error);
    return { succes: false, message: "Impossible de se connecter au serveur" };
  } finally {
    etat.value.chargement = false;
  }
};
