<?php

namespace core\database;

// Uses
use core\database\Database;
use core\database\QueryBuilder;
use core\models\User;
use core\middleware\Error;

/**
 * Class DataQuery
 *
 * Couche d'accès aux données — toute communication avec la BDD passe ici.
 * S'appuie sur Database (connexion PDO) et QueryBuilder (construction des requêtes).
 *
 * Sections :
 *  - UTILISATEURS
 *  - LOGEMENTS
 *  - COPROPRIÉTÉS
 *  - INCIDENTS & VOTES
 *  - DEVIS & APPELS D'OFFRES
 *  - ARCHIVES
 *  - SYNDIC
 *  - ENTREPRISES
 *  - ANNONCES
 *  - SESSION / COOKIE
 */
class DataQuery
{
    public Database $db;

    public function __construct(string $dbName)
    {
        $this->db = new Database($dbName);
        $state = $this->db->setDb();
        if ($state === 1) {
            die(json_encode(['success' => false, 'error' => 'Connexion BDD échouée']));
        }
    }


    /* ┌─────────────────────────────────────────────────────┐
     * │              U T I L I S A T E U R S                │
     * └─────────────────────────────────────────────────────┘ */

    /**
     * Récupère le profil complet d'un utilisateur.
     * Retourne les infos de base + données spécifiques au rôle.
     * Pour le syndic, hydrate aussi les copropriétés gérées.
     */
    public function getProfilUser(int $id, string $role, ?array $coproPrincipale): array|false
    {
        $q = QueryBuilder::select("prenom", "nom", "email", "telephone", "date_de_naissance")
            ->from("utilisateurs")
            ->where("id = :id", [":id" => $id])
            ->limit(1);

        $profil = $this->db->fetch($q->getSQL(), $q->getParams());
        if (!$profil) Error::reject(404, "Utilisateur introuvable");

        switch ($role) {
            case "resident":
                $sql = QueryBuilder::select("r.partager_contact", "l.num_logement", "l.ID_copropriete")
                    ->from("residents r, logements l")
                    ->where("r.id_resident = :id", [":id" => $id])
                    ->where("(l.locataire = r.id_resident OR l.proprietaire = r.id_resident)")
                    ->limit(1);
                break;

            case "proprietaire":
                $sql = QueryBuilder::select("l.num_logement", "l.ID_copropriete")
                    ->from("proprietaires p, logements l")
                    ->where("p.user_id = :id", [":id" => $id])
                    ->where("l.proprietaire = p.user_id")
                    ->limit(1);
                break;

            case "conseil_syndical":
                $sql = QueryBuilder::select("fonction", "ID_copropriete")
                    ->from("conseil_syndical")
                    ->where("user_id = :id", [":id" => $id])
                    ->limit(1);
                break;

            case "syndic":
                $sql = QueryBuilder::select("s.nom_syndic", "s.ville", "s.code_postal", "s.id_syndic")
                    ->from("syndic s")
                    ->where("s.id_responsable = :id", [":id" => $id])
                    ->limit(1);

                $details = $this->db->fetch($sql->getSQL(), $sql->getParams());
                if ($details) {
                    $copros = $this->getCoprosBySyndic($details['id_syndic']);
                    $details['mesCopros']   = $copros;
                    $details['coproActive'] = $coproPrincipale ?? ($copros[0] ?? null);
                    unset($details['id_syndic']); // ne pas exposer l'id_syndic au front
                    $profil = array_merge($profil, $details);
                }
                return $profil;

            case "entreprise":
                $sql = QueryBuilder::select(
                    "e.nom_entreprise AS entreprise",
                    "e.ville",
                    "e.code_postal",
                    "sa1.nom_du_secteur AS activite1",
                    "sa2.nom_du_secteur AS activite2"
                )
                    ->from("entreprises e, secteurs_activite sa1, secteurs_activite sa2")
                    ->where("e.responsable = :id", [":id" => $id])
                    ->where("sa1.id_secteur_activite = e.secteur_activité_principal")
                    ->where("sa2.id_secteur_activite = e.secteur_activité_second")
                    ->limit(1);
                break;

            default:
                return $profil;
        }

        $details = $this->db->fetch($sql->getSQL(), $sql->getParams());
        if ($details) $profil = array_merge($profil, $details);

        return $profil;
    }

    /**
     * Insère un nouvel utilisateur.
     * @return int L'ID auto-généré du nouvel utilisateur
     */
    public function Create_User(array $body): int
    {
        $sql = "INSERT INTO utilisateurs
                    (nom, prenom, email, mot_de_passe, telephone, date_de_naissance, role)
                VALUES
                    (:nom, :prenom, :email, :mot_de_passe, :telephone, :date_de_naissance, :role)";

        $this->db->send($sql, [
            ':nom'               => $body['nom'],
            ':prenom'            => $body['prenom'],
            ':email'             => $body['email'],
            ':mot_de_passe'      => $body['mot_de_passe'],
            ':telephone'         => $body['telephone'],
            ':date_de_naissance' => $body['date_de_naissance'],
            ':role'              => $body['role'],
        ]);

        return (int) $this->db->lastInsertId();
    }

    /**
     * Récupère un utilisateur par son email.
     * Utilisé pour le login et la vérification de doublon.
     */
    public function getUserByEmail(string $email): array|false
    {
        $query = QueryBuilder::select("id", "email", "mot_de_passe")
            ->from("utilisateurs")
            ->where("email = :email", [":email" => $email])
            ->limit(1);

        return $this->db->fetch($query->getSQL(), $query->getParams());
    }


    /* ┌─────────────────────────────────────────────────────┐
     * │                  L O G E M E N T S                  │
     * └─────────────────────────────────────────────────────┘ */

    /**
     * Récupère le logement d'un user (locataire ou propriétaire).
     */
    public function getLogement(int $id): array|false
    {
        $query = QueryBuilder::select("ID_copropriete", "num_logement")
            ->from("logements")
            ->where("locataire = :id OR proprietaire = :id", [":id" => $id])
            ->limit(1);

        return $this->db->fetch($query->getSQL(), $query->getParams());
    }

    /**
     * Insère un nouveau logement.
     * proprietaire et locataire peuvent être null selon le rôle.
     */
    public function Create_Logement(array $body): void
    {
        $sql = "INSERT INTO logements
                    (num_logement, id_copropriete, proprietaire, locataire)
                VALUES
                    (:num_logement, :id_copropriete, :proprietaire, :locataire)";

        $this->db->send($sql, [
            ':num_logement'   => $body['num_logement'],
            ':id_copropriete' => $body['id_copropriete'],
            ':proprietaire'   => $body['proprietaire'],
            ':locataire'      => $body['locataire'],
        ]);
    }

    /**
     * Récupère un logement par copro et numéro.
     * Si user_id est fourni, filtre aussi par occupant (locataire ou propriétaire).
     */
    public function getLogementByCoproAndNum(int $copro, int $num_logement, ?int $user_id = null): array|false
    {
        $sql = QueryBuilder::select("l.num_logement", "l.locataire", "l.proprietaire")
            ->from("logements l")
            ->where("l.id_copropriete = :id_copro", [":id_copro" => $copro])
            ->where("l.num_logement = :num_logement", [":num_logement" => $num_logement]);

        if ($user_id !== null) {
            $sql->where("l.locataire = :id OR l.proprietaire = :id", [":id" => $user_id]);
        }

        return $this->db->fetch($sql->getSQL(), $sql->getParams());
    }

    /** Crée une entrée dans la table residents avec partage de contact désactivé par défaut. */
    public function Create_Resident(int $userId): void
    {
        $sql = "INSERT INTO residents (id_resident, partager_contact) VALUES (:id, 0)";
        $this->db->send($sql, [':id' => $userId]);
    }

    /** Crée une entrée dans la table proprietaires avec partage de contact désactivé par défaut. */
    public function Create_Proprio(int $userId): void
    {
        $sql = "INSERT INTO proprietaires (id_proprietaire, partager_contact) VALUES (:id, 0)";
        $this->db->send($sql, [':id' => $userId]);
    }


    /* ┌─────────────────────────────────────────────────────┐
     * │              C O P R O P R I É T É S                │
     * └─────────────────────────────────────────────────────┘ */

    /**
     * Insère une copropriété et retourne son id auto-généré.
     */
    public function Create_Copro(array $body): int
    {
        $sql = "INSERT INTO coproprietes
                   (nom_copropriete, num_rue, nom_rue, suffixe, code_postal, ville, id_syndic)
               VALUES
                   (:nom_copropriete, :num_rue, :nom_rue, :suffixe, :code_postal, :ville, :id_syndic)";

        $this->db->send($sql, [
            ':nom_copropriete' => $body['nom_copropriete'],
            ':num_rue'         => $body['num_rue'],
            ':nom_rue'         => $body['nom_rue'],
            ':suffixe'         => $body['suffixe'] ?? null,
            ':code_postal'     => $body['code_postal'],
            ':ville'           => $body['ville'],
            ':id_syndic'       => $body['id_syndic'],
        ]);

        return (int) $this->db->lastInsertId();
    }

    /**
     * Récupère toutes les copropriétés gérées par un syndic, triées par nom.
     */
    public function getCoprosBySyndic(int $idSyndic): array|false
    {
        $sql = QueryBuilder::select("id_copropriete", "nom_copropriete")
            ->from("coproprietes")
            ->where("id_syndic = :id_syndic", [":id_syndic" => $idSyndic])
            ->orderBy("nom_copropriete", "ASC");

        return $this->db->fetchAll($sql->getSQL(), $sql->getParams());
    }

    /**
     * Récupère les voisins d'une copropriété.
     *
     * Deux requêtes séparées (proprios + résidents) pour éviter les doublons
     * liés au produit cartésien des jointures implicites.
     * Les coordonnées sont masquées si partager_contact = 0.
     */
    public function getVoisinsByCopro(int $id_copropriete, int $id_user): array
    {
        $queryProprio = QueryBuilder::select(
            "u.id",
            "u.prenom",
            "u.nom",
            "l.num_logement",
            "l.ID_copropriete",
            "'Propriétaire' AS statut",
            "u.telephone",
            "u.email",
            "p.partager_contact AS partager_contact"
        )
            ->from("utilisateurs u, logements l, proprietaires p")
            ->where("l.ID_copropriete = :id_copro", [":id_copro" => $id_copropriete])
            ->where("u.id = l.proprietaire")
            ->where("p.id_proprietaire = u.id")
            ->where("u.id != :id_user", [":id_user" => $id_user]);

        $queryResident = QueryBuilder::select(
            "u.id",
            "u.prenom",
            "u.nom",
            "l.num_logement",
            "l.ID_copropriete",
            "'Résident' AS statut",
            "u.telephone",
            "u.email",
            "r.partager_contact AS partager_contact"
        )
            ->from("utilisateurs u, logements l, residents r")
            ->where("l.ID_copropriete = :id_copro", [":id_copro" => $id_copropriete])
            ->where("u.id = l.locataire")
            ->where("r.id_resident = u.id")
            ->where("u.id != :id_user", [":id_user" => $id_user]);

        $voisins = array_merge(
            $this->db->fetchAll($queryProprio->getSQL(), $queryProprio->getParams()),
            $this->db->fetchAll($queryResident->getSQL(), $queryResident->getParams())
        );

        foreach ($voisins as &$v) {
            if (!$v['partager_contact']) {
                $v['telephone'] = '';
                $v['email']     = '';
            }
            unset($v['partager_contact']);
        }

        return $voisins;
    }


    /* ┌─────────────────────────────────────────────────────┐
     * │           I N C I D E N T S  &  V O T E S           │
     * └─────────────────────────────────────────────────────┘ */

    /**
     * Récupère tous les incidents d'une copropriété avec le nom du signalant,
     * triés du plus récent au plus ancien.
     */
    public function GetIncidentByCopro(int $id_copropriete): array
    {
        $query = QueryBuilder::select(
            "i.num_incident",
            "i.titre",
            "i.description",
            "i.celui_qui_signale",
            "i.statut",
            "i.date_signalement",
            "i.url_photo",
            "u.prenom",
            "u.nom"
        )
            ->from("incidents i, utilisateurs u")
            ->where("i.id_copropriete = :id AND i.celui_qui_signale = u.id", [":id" => $id_copropriete])
            ->orderBy("i.date_signalement", "DESC");

        return $this->db->fetchAll($query->getSQL(), $query->getParams());
    }

    /**
     * Récupère le Top 3 des incidents les plus votés d'une copropriété.
     */
    public function getIncidentsPrioritaires(int $id_copropriete): array
    {
        $query = QueryBuilder::select(
            "i.num_incident AS id",
            "i.titre",
            "i.description",
            "i.statut",
            "i.url_photo",
            "COUNT(v.id_proprietaire) AS totalVotes"
        )
            ->from("incidents i, votes_incident v")
            ->where("i.num_incident = v.num_incident")
            ->where("i.id_copropriete = :id GROUP BY i.num_incident", [":id" => $id_copropriete])
            ->orderBy("totalVotes", "DESC")
            ->limit(3);

        return $this->db->fetchAll($query->getSQL(), $query->getParams());
    }

    /**
     * Récupère le num_incident sur lequel l'utilisateur a voté dans cette copropriété.
     * Retourne null si l'utilisateur n'a pas encore voté.
     */
    public function getIncidentsPrioriser(int $id_copropriete, int $user_id): int|null
    {
        $query = QueryBuilder::select("v.num_incident")
            ->from("incidents i, votes_incident v")
            ->where("i.num_incident = v.num_incident")
            ->where("i.id_copropriete = :id_copro", [":id_copro" => $id_copropriete])
            ->where("v.id_proprietaire = :id_user", [":id_user" => $user_id])
            ->limit(1);

        $result = $this->db->fetch($query->getSQL(), $query->getParams());

        return $result ? (int) $result['num_incident'] : null;
    }

    /**
     * Toggle le vote d'un propriétaire sur un incident.
     * Si le vote existe déjà → on le supprime.
     * Si le vote n'existe pas → on l'insère.
     * Retourne l'action effectuée : "ajouté" ou "retiré".
     */
    public function voter_incident(int $num_incident, int $user_id): array
    {
        $check = QueryBuilder::select("id_proprietaire")
            ->from("votes_incident")
            ->where("id_proprietaire = :user_id", [":user_id" => $user_id])
            ->limit(1);

        $existe = $this->db->fetch($check->getSQL(), $check->getParams());

        if ($existe) {
            $this->db->send(
                "DELETE FROM votes_incident WHERE num_incident = :num AND id_proprietaire = :user_id",
                [":num" => $num_incident, ":user_id" => $user_id]
            );
            return ["succes" => true, "action" => "retiré"];
        }

        $this->db->send(
            "INSERT INTO votes_incident (num_incident, id_proprietaire) VALUES (:num, :user_id)",
            [":num" => $num_incident, ":user_id" => $user_id]
        );

        return ["succes" => true, "action" => "ajouté"];
    }

    /**
     * Récupère tous les votes d'incidents d'une copropriété.
     */
    public function getVotesIncident(int $id_copropriete): array
    {
        $query = QueryBuilder::select("v.num_incident", "v.id_proprietaire")
            ->from("votes_incident v, incidents i")
            ->where("v.num_incident = i.num_incident")
            ->where("i.id_copropriete = :id", [":id" => $id_copropriete])
            ->orderBy("v.id_proprietaire");

        return $this->db->fetchAll($query->getSQL(), $query->getParams());
    }

    /**
     * Enregistre un signalement d'incident.
     * url_photo est optionnelle.
     */
    public function signaler_travaux(array $body): array
    {
        $sql = "INSERT INTO incidents
                    (titre, description, url_photo, id_copropriete, celui_qui_signale)
                VALUES
                    (:titre, :description, :url_photo, :id_copropriete, :celui_qui_signale)";

        $this->db->send($sql, [
            ':titre'             => $body['titre'],
            ':description'       => $body['description'],
            ':url_photo'         => $body['url_photo'] ?? null,
            ':id_copropriete'    => $body['id_copropriete'],
            ':celui_qui_signale' => $body['celui_qui_signale'],
        ]);

        return ["succes" => true];
    }


    /* ┌─────────────────────────────────────────────────────┐
     * │       D E V I S  &  A P P E L S  D ' O F F R E S    │
     * └─────────────────────────────────────────────────────┘ */

    /**
     * Récupère les appels d'offres visibles par une entreprise.
     * Filtre par : département, secteur d'activité, pas de devis déjà déposé,
     * pas de devis choisi, et pas expiré.
     */
    public function getAppelOffresByEntreprise(int $id_user): array
    {
        $query = QueryBuilder::select(
            "ao.id_appel_offre",
            "ao.titre_appel_offre",
            "ao.description",
            "ao.date_mise_en_ligne",
            "ao.date_expiration",
            "ao.secteur_activité_recherche",
            "c.code_postal",
            "i.url_photo",
            "sa.nom_du_secteur"
        )
            ->from("appels_offres ao, entreprises e, coproprietes c, incidents i, secteurs_activite sa")
            ->where("ao.id_copropriete = c.id_copropriete")
            ->where("e.responsable = :id", [":id" => $id_user])
            ->where("LEFT(LPAD(c.code_postal, 5, '0'), 2) = LEFT(LPAD(e.code_postal, 5, '0'), 2)")
            ->where("(
                ao.secteur_activité_recherche = e.secteur_activité_principal
                OR (e.secteur_activité_second IS NOT NULL
                    AND ao.secteur_activité_recherche = e.secteur_activité_second)
            )")
            ->where("i.num_incident = ao.num_incident")
            ->where("ao.secteur_activité_recherche = sa.id_secteur_activite")
            ->where("ao.id_devis_choisi IS NULL")
            ->where("ao.date_expiration > NOW()")
            ->where("ao.id_appel_offre NOT IN (
                SELECT d.id_appel_offre FROM devis d
                WHERE d.id_entreprise = e.id_entreprise
            )")
            ->orderBy("ao.date_mise_en_ligne", "DESC");

        return $this->db->fetchAll($query->getSQL(), $query->getParams());
    }

    /**
     * Récupère les appels d'offres actifs d'une copropriété
     * (non expirés, sans devis choisi).
     */
    public function getAppelOffresByCopro(int $id_copro): array
    {
        $query = QueryBuilder::select(
            "ao.id_appel_offre",
            "ao.titre_appel_offre",
            "ao.description",
            "ao.date_mise_en_ligne",
            "ao.date_expiration",
            "i.url_photo",
            "sa.nom_du_secteur"
        )
            ->from("appels_offres ao, incidents i, secteurs_activite sa")
            ->where("ao.id_copropriete = :id_copro", [":id_copro" => $id_copro])
            ->where("i.num_incident = ao.num_incident")
            ->where("ao.secteur_activité_recherche = sa.id_secteur_activite")
            ->where("ao.id_devis_choisi IS NULL")
            ->where("ao.date_expiration > NOW()")
            ->orderBy("ao.date_mise_en_ligne", "DESC");

        return $this->db->fetchAll($query->getSQL(), $query->getParams());
    }

    /**
     * Récupère tous les appels d'offres d'une copropriété avec leurs devis associés,
     * le nombre de votes par devis, et si l'utilisateur a déjà voté.
     * Exclut les incidents déjà résolus.
     */
    public function GetDevisByCopro(int $id_copropriete, int $id_user): array
    {
        $queryAO = QueryBuilder::select(
            "ao.id_appel_offre",
            "ao.titre_appel_offre",
            "ao.description",
            "ao.date_mise_en_ligne",
            "ao.date_expiration"
        )
            ->from("appels_offres ao, incidents i")
            ->where("ao.id_copropriete = :id", [":id" => $id_copropriete])
            ->where("i.num_incident = ao.num_incident")
            ->where("i.statut != 'résolu'");

        $appels = $this->db->fetchAll($queryAO->getSQL(), $queryAO->getParams());

        foreach ($appels as &$appel) {
            // Devis liés à cet appel d'offre
            $queryDevis = QueryBuilder::select(
                "d.id_devis",
                "d.titre_devis",
                "e.nom_entreprise",
                "d.url_devis AS fichier"
            )
                ->from("devis d, entreprises e")
                ->where("d.id_appel_offre = :id_ao AND d.id_entreprise = e.id_entreprise", [":id_ao" => $appel['id_appel_offre']]);

            $listeDevis = $this->db->fetchAll($queryDevis->getSQL(), $queryDevis->getParams());

            // Nombre de votes par devis
            foreach ($listeDevis as &$devis) {
                $res = $this->db->fetch(
                    "SELECT COUNT(*) as total FROM votes WHERE id_devis = :id_devis",
                    [":id_devis" => $devis['id_devis']]
                );
                $devis['votes'] = (int) $res['total'];
            }

            $appel['devis'] = $listeDevis;

            // L'utilisateur a-t-il déjà voté sur cet appel d'offre ?
            $monVote = $this->db->fetch(
                "SELECT COUNT(*) as total FROM votes v
                 JOIN devis d ON d.id_devis = v.id_devis
                 WHERE d.id_appel_offre = :id_ao AND v.id_proprietaire = :id_user",
                [":id_ao" => $appel['id_appel_offre'], ":id_user" => $id_user]
            );

            $appel['a_vote'] = (bool) $monVote['total'];
        }

        return $appels;
    }

    /**
     * Récupère tous les votes de devis d'une copropriété.
     */
    public function getVotesDevis(int $id_copropriete): array
    {
        $query = QueryBuilder::select("v.id_devis", "v.id_proprietaire")
            ->from("votes v, devis d, appels_offres ao")
            ->where("v.id_devis = d.id_devis")
            ->where("d.ID_appel_offre = ao.ID_appel_offre")
            ->where("ao.ID_copropriete = :id", [":id" => $id_copropriete])
            ->orderBy("v.id_proprietaire");

        return $this->db->fetchAll($query->getSQL(), $query->getParams());
    }

    /**
     * Soumet un devis pour un appel d'offre.
     * url_devis peut être null si pas encore de fichier joint.
     */
    public function deposer_devis(array $body): array
    {
        $sql = "INSERT INTO devis
                    (titre_devis, message, url_devis, id_entreprise, id_appel_offre)
                VALUES
                    (:titre_devis, :message, :url_devis, :id_entreprise, :id_appel_offre)";

        $this->db->send($sql, [
            ':titre_devis'    => $body['titre_devis'],
            ':message'        => $body['message'],
            ':url_devis'      => $body['url_devis'] ?? null,
            ':id_entreprise'  => $body['id_entreprise'],
            ':id_appel_offre' => $body['id_appel_offre'],
        ]);

        return ["succes" => true];
    }

    /**
     * Enregistre le vote d'un propriétaire pour un devis.
     * Rejette si le propriétaire a déjà voté pour ce devis.
     */
    public function vote_devis(int $id_devis, int $user_id): array
    {
        $check = QueryBuilder::select("id_proprietaire")
            ->from("votes")
            ->where("id_devis = :id_devis AND id_proprietaire = :user_id", [
                ":id_devis" => $id_devis,
                ":user_id"  => $user_id
            ])
            ->limit(1);

        if ($this->db->fetch($check->getSQL(), $check->getParams())) {
            Error::reject(409, "Vous avez déjà voté pour ce devis");
        }

        $this->db->send(
            "INSERT INTO votes (id_proprietaire, id_devis) VALUES (:user_id, :id_devis)",
            [':user_id' => $user_id, ':id_devis' => $id_devis]
        );

        return ["succes" => true];
    }

    /**
     * Valide un devis pour un appel d'offre et marque l'incident comme résolu.
     * Rejette si un devis a déjà été choisi pour cet appel d'offre.
     */
    public function resoudre_incident(int $id_devis, int $id_appel_offre): array
    {
        $check = QueryBuilder::select("id_devis_choisi")
            ->from("appels_offres")
            ->where("id_appel_offre = :id_ao", [":id_ao" => $id_appel_offre])
            ->limit(1);

        $result = $this->db->fetch($check->getSQL(), $check->getParams());

        if (!$result) Error::reject(404, "Appel d'offre introuvable");
        if ($result['id_devis_choisi'] !== null) Error::reject(409, "Un devis a déjà été choisi");

        $this->db->send(
            "UPDATE appels_offres SET id_devis_choisi = :id_devis WHERE id_appel_offre = :id_ao",
            [':id_devis' => $id_devis, ':id_ao' => $id_appel_offre]
        );

        $this->db->send(
            "UPDATE incidents i
             JOIN appels_offres ao ON ao.num_incident = i.num_incident
             SET i.statut = 'résolu'
             WHERE ao.id_appel_offre = :id_ao",
            [':id_ao' => $id_appel_offre]
        );

        return ["succes" => true];
    }


    /* ┌─────────────────────────────────────────────────────┐
     * │                  A R C H I V E S                    │
     * └─────────────────────────────────────────────────────┘ */

    /**
     * Récupère toutes les archives d'une copropriété, triées de la plus récente.
     */
    public function getArchiveByCopro(int $id_copro): array
    {
        $query = QueryBuilder::select("a.id_archive", "a.titre_archive", "a.url_fichier", "a.date")
            ->from("archives a, conseil_syndical c")
            ->where("a.id_conseil_syndical = c.id_conseil_syndical")
            ->where("c.id_copropriete = :id_copro", [":id_copro" => $id_copro])
            ->orderBy("a.date", "DESC");

        return $this->db->fetchAll($query->getSQL(), $query->getParams());
    }

    /**
     * Enregistre un document en archive.
     */
    public function archiver(array $body): array
    {
        $sql = "INSERT INTO archives
                    (titre_archive, date, url_fichier, id_conseil_syndical)
                VALUES
                    (:titre_archive, :date, :url_fichier, :id_conseil_syndical)";

        $this->db->send($sql, [
            ':titre_archive'       => $body['titre_archive'],
            ':date'                => date("Y-m-d"),
            ':url_fichier'         => $body['url_fichier'],
            ':id_conseil_syndical' => $body['id_conseil_syndical'],
        ]);

        return ["succes" => true];
    }


    /* ┌─────────────────────────────────────────────────────┐
     * │                   S Y N D I C                       │
     * └─────────────────────────────────────────────────────┘ */

    /**
     * Récupère l'id_syndic à partir de l'id_user responsable.
     */
    public function getIdSyndicByIdUser(int $id_user): int
    {
        $sql = QueryBuilder::select("id_syndic")
            ->from("syndic")
            ->where("id_responsable = :id_user", [":id_user" => $id_user]);

        $result = $this->db->fetch($sql->getSQL(), $sql->getParams());
        return $result ? (int) $result['id_syndic'] : false;
    }

    /**
     * Crée un syndic et retourne son id auto-généré.
     */
    public function Create_Syndic(int $userId, array $syndic): int
    {
        $sql = "INSERT INTO syndic
                 (id_responsable, nom_syndic, ville, code_postal)
             VALUES
                 (:responsable, :nom_syndic, :ville, :code_postal)";

        $this->db->send($sql, [
            ':responsable' => $userId,
            ':nom_syndic'  => $syndic['nom_syndic'],
            ':ville'       => $syndic['ville']       ?? null,
            ':code_postal' => $syndic['code_postal'] ?? null,
        ]);

        return $this->db->lastInsertId();
    }

    /**
     * Récupère tous les secteurs d'activité disponibles.
     */
    public function GetAllSecteurActivite(): array
    {
        $query = QueryBuilder::select("id_secteur_activite", "nom_du_secteur")
            ->from("secteurs_activite")
            ->orderBy("id_secteur_activite");

        return $this->db->fetchAll($query->getSQL(), $query->getParams());
    }


    /* ┌─────────────────────────────────────────────────────┐
     * │               E N T R E P R I S E S                 │
     * └─────────────────────────────────────────────────────┘ */

    /**
     * Crée une entreprise liée à un utilisateur.
     */
    public function Create_Entreprise(int $userId, array $entreprise): void
    {
        $sql = "INSERT INTO entreprises
                (responsable, nom_entreprise, ville, code_postal, secteur_activité_principal, secteur_activité_second)
            VALUES
                (:responsable, :nom_entreprise, :ville, :code_postal, :secteur_principal, :secteur_second)";

        $this->db->send($sql, [
            ':responsable'       => $userId,
            ':nom_entreprise'    => $entreprise['nom_entreprise'],
            ':ville'             => $entreprise['ville']              ?? null,
            ':code_postal'       => $entreprise['code_postal']        ?? null,
            ':secteur_principal' => $entreprise['secteur_principal'],
            ':secteur_second'    => $entreprise['secteur_secondaire'] ?? null,
        ]);
    }


    /* ┌─────────────────────────────────────────────────────┐
     * │                  A N N O N C E S                    │
     * └─────────────────────────────────────────────────────┘ */

    /**
     * Récupère toutes les annonces d'une copropriété, de la plus récente à la plus ancienne.
     */
    public function GetAnnoncesByID(int $id_copropriete): array
    {
        $query = QueryBuilder::select(
            "titre_annonce",
            "message_annonce",
            "date_mise_en_ligne_annonce",
            "date_expiration_annonce"
        )
            ->from("annonces")
            ->where("id_copropriete = :id", [":id" => $id_copropriete])
            ->orderBy("date_mise_en_ligne_annonce", "DESC");

        return $this->db->fetchAll($query->getSQL(), $query->getParams());
    }

    /* ┌─────────────────────────────────────────────────────┐
     * │           S E S S I O N  /  C O O K I E             │
     * └─────────────────────────────────────────────────────┘ */

    /**
     * Enregistre le token de session d'un utilisateur avec sa date d'expiration.
     */
    public function setUserSession(string $userId, string $token, string $validity): bool
    {
        return $this->db->send(
            "UPDATE utilisateurs SET session = :token, date_session = :validity WHERE id = :user_id",
            [":token" => $token, ":user_id" => $userId, ":validity" => $validity]
        );
    }

    /**
     * Vérifie la validité d'un token de session.
     * Hydrate l'utilisateur avec sa copropriété si elle existe.
     * Retourne false si le token est invalide ou expiré.
     */
    public function getSessionValidity(string $token): array|false
    {
        if (empty($token)) return false;

        $date = date("Y-m-d H:i:s");

        $query = QueryBuilder::select("id", "nom", "prenom", "email", "date_session", "role")
            ->from("utilisateurs u")
            ->where("session = :token", [":token" => $token])
            ->where("date_session > :date", [":date" => $date])
            ->limit(1);

        $user = $this->db->fetch($query->getSQL(), $query->getParams());
        if (!$user) return false;

        // Hydratation copro pour résidents/proprios
        $copro = QueryBuilder::select("l.id_copropriete", "c.nom_copropriete")
            ->from("logements l, coproprietes c")
            ->where("(l.proprietaire = :id OR l.locataire = :id)", [":id" => $user['id']])
            ->where("l.id_copropriete = c.id_copropriete")
            ->limit(1);

        $details = $this->db->fetch($copro->getSQL(), $copro->getParams());
        if ($details) $user = array_merge($user, $details);

        return $user;
    }

    /**
     * Supprime la session d'un utilisateur (déconnexion).
     */
    public function clearUserSession(int $userId): void
    {
        $this->db->send(
            "UPDATE utilisateurs SET session = NULL, date_session = NULL WHERE id = :id",
            [':id' => $userId]
        );
    }
}
