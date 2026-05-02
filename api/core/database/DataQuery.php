<?php

namespace core\database;

// Uses
use core\database\Database;
use core\database\QueryBuilder;
use core\models\User;
use core\middleware\Error;

/**
 * Class DataQuery, premet la comunication avec la BD par le biais de requète SQL.
 * Utilise la classe Database qui initalise la DB et se connecte avec Mysql.
 * S'aide de la class QueryBuilder afin de créer la requète SQL.
 */

// DataQuery reçoit $user à la construction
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

    // Classiques
    // public static function raw(string $sql): \PDOStatement
    // {
    //     $pdo = DB::connect();
    //     return $pdo->query($sql);
    // }

    /** ================================
     *   ===========G E T================
     *   ================================ */
    public function getLogement(int $id): array|false
    {
        $query = QueryBuilder::select("ID_copropriete", "num_logement")
            ->from("logements")
            ->where("locataire = :id OR proprietaire = :id", [":id" => $id])
            ->limit(1);

        return $this->db->fetch($query->getSQL(), $query->getParams());
    }

    /**
     * Récupère le profil complet d'un utilisateur.
     * @return array|false
     */
    public function getProfilUser(int $id, string $role): array|false
    {


        $q = QueryBuilder::select("id", "prenom", "nom", "email", "telephone")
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
                $sql = QueryBuilder::select("nom_societe AS nom_syndic", "ville", "code_postal")
                    ->from("syndic")
                    ->where("user_id = :id", [":id" => $id])
                    ->limit(1);
                break;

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
     * Récupère les voisins d'une copropriété.
     * Exclut l'utilisateur lui-même des résultats.
     */
    public function getVoisinsByCopro(int $id_copropriete, int $id_user): array
    {
        $query = QueryBuilder::select(
            "u.id",
            "u.prenom",
            "u.nom",
            "l.num_logement",
            "u.telephone",
            "u.email",
            "l.ID_copropriete"
        )
            ->from("utilisateurs u, logements l")
            ->where("l.ID_copropriete = :id_copro", [":id_copro" => $id_copropriete])
            ->where("(u.id = l.locataire OR u.id = l.proprietaire)")
            ->where("u.id != :id_user", [":id_user" => $id_user])
            ->orderBy("u.id");

        return $this->db->fetchAll($query->getSQL(), $query->getParams());
    }
    /**
     * Récupère tous les incidents d'une copropriété, triés par date de signalement.
     */
    public function GetIncidentByCopro(int $id_copropriete): array
    {
        $query = QueryBuilder::select(
            "i.num_incident",
            "i.titre",
            "i.description",
            "i.date_signalement",
            "i.celui_qui_signale",
            "i.statut",
            "i.url_photo"
        )
            ->from("incidents i")
            ->where("i.id_copropriete = :id", [":id" => $id_copropriete])
            ->orderBy("i.date_signalement", "ASC");

        return $this->db->fetchAll($query->getSQL(), $query->getParams());
    }
    /**
     * Récupère tous les votes d'un devis filtrés par copropriété.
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
     * Récupère tous les votes d'un incident filtrés par copropriété.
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

    public function getUserByEmail(string $email): array|false
    {
        $query = QueryBuilder::select(
            "id",
            "email",
            "mot_de_passe",
        )
            ->from("utilisateurs")
            ->where("email = :email", [
                ":email" => $email
            ])
            ->limit(1);

        return $this->db->fetch(
            $query->getSQL(),
            $query->getParams()
        );
    }





    /** ==================================
     *  ===========P O S T================
     *  ================================== */

    public function devis_syndic(array $body): array
    {
        if ($this->user->getRole() !== "syndic") Error::reject(403, "Accès refusé");
        // TODO
        return [];
    }

    public function change_etat(array $body): array
    {
        if ($this->user->getRole() !== "syndic") Error::reject(403, "Accès refusé");
        // TODO
        return [];
    }

    public function change_prem_user(array $body): array
    {
        if ($this->user->getRole() !== "syndic") Error::reject(403, "Accès refusé");
        // TODO
        return [];
    }

    public function creation_espace(array $body): array
    {
        if ($this->user->getRole() !== "syndic") Error::reject(403, "Accès refusé");
        // TODO
        return [];
    }

    public function notification(array $body): array
    {
        if ($this->user->getRole() !== "syndic") Error::reject(403, "Accès refusé");
        // TODO
        return [];
    }

    public function appel_offre(array $body): array
    {
        if ($this->user->getRole() !== "syndic") Error::reject(403, "Accès refusé");
        // TODO
        return [];
    }

    public function devis_entreprise(array $body): array
    {
        if ($this->user->getRole() !== "entreprise") Error::reject(403, "Accès refusé");
        // TODO
        return [];
    }

    public function vote(array $body): array
    {
        if ($this->user->getRole() !== "proprietaire") Error::reject(403, "Accès refusé");
        // TODO
        return [];
    }

    public function archiver(array $body): array
    {
        if ($this->user->getRole() !== "conseil_syndical") Error::reject(403, "Accès refusé");
        // TODO
        return [];
    }

    public function signaler_travaux(array $body): array
    {
        if ($this->user->getRole() !== "resident" && $this->user->getRole() !== "proprietaire") {
            Error::reject(403, "Accès refusé");
        }
        // TODO
        return [];
    }

    /**  =======================================
     *   ===========C O O K I E ================
     *   ======================================= */


    public function setUserSession(string $userId, string $token, string $validity): bool
    {
        // $token = hash("sha256", $token);
        return $this->db->send(
            "UPDATE utilisateurs SET session = :token, date_session = :validity WHERE id = :user_id",
            [":token" => $token, ":user_id" => $userId, ":validity" => $validity]
        );
    }


    public function getSessionValidity(string $token): array|false
    {
        if (empty($token)) return false;

        $date = date("Y-m-d H:i:s");

        $query = QueryBuilder::select("id", "nom", "prenom", "email", "date_session", "id_copropriete", "role")
            ->from("utilisateurs u ,logements l")
            ->where("u.id  =  l.proprietaire")
            ->where("session = :token", [":token" => $token])
            ->where("date_session > :date", [":date" => $date])
            ->limit(1);
        // var_dump($query->getSQL());
        // var_dump($query->getParams());
        return $this->db->fetch($query->getSQL(), $query->getParams());
    }
}
