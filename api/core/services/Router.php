<?php

namespace core\services;

use core\middleware\Secure;
use core\middleware\Error;
use core\database\DataQuery;
use core\models\Request;
use core\models\User;
use core\services\Auth;

class Router
{
    private Request $request;
    private DataQuery $db;
    private User $user;
    private Auth $auth;

    public function __construct(Request $request, DataQuery $db, User $user, Auth $auth)
    {
        $this->request = $request;
        $this->db      = $db;
        $this->user    = $user;
        $this->auth    = $auth;
    }
    /* =========================================
     * GET
     * ========================================= */
    public function get(array $context)
    {
        $ctx = $this->initContext();

        $id   = $ctx['id'];
        $role = $ctx['role'];
        $copro = $ctx['copro'];

        if ((!$id || !$role) && ($context !== ["login"] && $context !== ["signup"])) {
            Error::reject(401, "Utilisateur non identifié");
        }

        /* ================= USER DATAS ================= */
        if (empty($context) || $context === ["dashboard", "profil"]) {

            if (!in_array($role, ["resident", "proprio", "syndic", "conseil_syndical", "entreprise"])) {
                Error::reject(404, "Accès refusé");
            }

            return ["succes" => true, "user" => $this->db->getProfilUser($id, $role, $this->user->getCoproPrincipale())];
        }

        if ($context === ["dashboard", "getCopro"]) {
            if (!in_array($role, ["syndic", "conseil_syndical"])) {
                Error::reject(404, "Accès refusé");
            }

            if ($this->user->getCopros() == null || $this->user->getCoproPrincipale() == null) Error::reject(401, "Copro non identifié");
            return ["succes" => true, "copros" => $this->user->getCopros(), "coproActive" => $this->user->getCoproPrincipale()];
        }


        /* ================= ANNONCES ================= */
        if ($context === ["dashboard", "annonces"]) {
            //faire demain
            if (!in_array($role, ["resident", "proprio", "conseil_syndical", "syndic"])) {
                Error::reject(404, "Accès refusé");
            }

            if (!$copro) Error::reject(401, "Copro non identifié");

            return ["succes" => true, "annonces" => $this->db->GetAnnoncesByID($copro)];
        }

        /* ================= VOISINS ================= */
        if ($context === ["dashboard", "voisins"]) {

            if (!in_array($role, ["resident", "proprio", "conseil_syndical", "syndic"])) {
                Error::reject(404, "Accès refusé");
            }

            if (!$copro) Error::reject(401, "Copro non identifié");

            $rows = $this->db->getVoisinsByCopro($copro, $id);
            return [
                "succes" => true,
                "voisins"   => $rows
            ];
        }

        /* =================  DEVIS ================= */

        if ($context === ["dashboard", "votes_devis"]) {
            //modif demain
            if (!in_array($role, ["proprio", "syndic", "conseil_syndical"])) {
                Error::reject(404, "Accès refusé");
            }

            if (!$copro) Error::reject(401, "Copro non identifié");

            return ["succes" => true, "devis" => $this->db->getVotesDevis($copro)];
        }
        if ($context === ["dashboard", "devis"]) {
            //modif/test
            if (!in_array($role, ["proprio", "syndic", "conseil_syndical"])) {
                Error::reject(404, "Accès refusé");
            }

            if (!$copro) Error::reject(401, "Copro non identifié");

            return ["succes" => true, "devis" => $this->db->GetDevisByCopro($copro, $id)];
        }

        /* ================= INCIDENTS ================= */
        if ($context === ["dashboard", "incidents"]) {
            //fonctionel normalement
            if (!in_array($role, ["proprio", "syndic", "conseil_syndical", "resident"])) {
                Error::reject(404, "Accès refusé");
            }

            if (!$copro) Error::reject(401, "Copro non identifié");

            return ["succes" => true, "incidents" => $this->db->GetIncidentByCopro($copro)];
        }
        if ($context === ["dashboard", "incidents_prioritaires"]) {
            if (!in_array($role, ["proprio", "syndic", "conseil_syndical", "resident"])) {
                Error::reject(404, "Accès refusé");
            }

            if (!$copro) Error::reject(401, "Copro non identifié");

            return ["succes" => true, "incidents" => $this->db->getIncidentsPrioritaires($copro)];
        }
        if ($context === ["dashboard", "votes_incident"]) {
            //faire demain/modif
            if (!in_array($role, ["proprio", "syndic", "resident"])) {
                Error::reject(404, "Accès refusé");
            }

            if (!$copro) Error::reject(401, "Copro non identifié");

            return $this->db->getVotesIncident($copro);
        }

        if ($context === ["login", "getSecteurs"]) {

            return  ["succes" => true, "secteurs" => $this->db->GetAllSecteurActivite()];
        }
        if ($context === ["dashboard", "logout"]) {
            $this->db->clearUserSession($id);
            $this->user->getCookie()->destroySession();
            $this->user->reset();
            return ["succes" => true];
        }

        if ($context === ["dashboard", "archive"]) {
            if (!in_array($role, ["proprio", "syndic", "conseil_syndical"])) {
                Error::reject(404, "Accès refusé");
            }
            return ["succes" => true, "archive" => $this->db->getArchiveByCopro($copro)];
        }
        //recherche des demande pertiente(entreprise)
        if ($context === ["dashboard", "get_appel_offres"]) {
            $rolesValides = ["proprio", "resident", "syndic", "conseil_syndical", "entreprise"];
            if (!in_array($role, $rolesValides)) Error::reject(403, "Accès refusé");

            if ($role === "entreprise") {
                $response = $this->db->getAppelOffresByEntreprise($id);
            } else {
                if (!$copro) Error::reject(401, "Copro non identifiée");
                $response = $this->db->getAppelOffresByCopro($copro);
            }

            if ($response === false) Error::reject(500, "Erreur lors de la récupération des appels d'offres");
            return ["succes" => true, "appels_offres" => $response];
        }

        if ($context === ["dashboard", "get_appel_offres_copro"]) {
            if (!in_array($role, ["proprio", "resident", "syndic", "conseil_syndical"])) {
                Error::reject(403, "Accès refusé");
            }

            if (!$copro) Error::reject(401, "Copro non identifiée");

            $response = $this->db->getAppelOffresByCopro($copro);
            if ($response === false) Error::reject(500, "Erreur lors de la récupération des appels d'offres");

            return ["succes" => true, "appels_offres" => $response];
        }

        Error::reject(404, "Requète non trouvée");
    }



    /* =========================================
     * POST
     * ========================================= */
    public function post(array $context, array $body)
    {
        $ctx = $this->initContext();

        $id   = $ctx['id'];
        $role = $ctx['role'];
        $copro = $ctx['copro'];

        if ((!$id || !$role) && ($context !== ["login"] && $context !== ["signup"])) {
            Error::reject(401, "Utilisateur non identifié");
        }

        if ((!$id || !$role) && ($context !== ["login"] && $context !== ["signup"])) {
            Error::reject(401, "Utilisateur non identifié");
        }
        if ($context === ["login"]) {
            $user = $this->auth->login($body['email'] ?? "", $body['password'] ?? "");
            if (empty($user)) Error::reject(500, "Impossible de se connecter");
            $result = $this->db->getProfilUser($user->getId(), $user->getRole(), $this->user->getCoproPrincipale());
            if (!$result) Error::reject(500, "Impossible de récupérer le profil");
            return ["succes" => true, "role" => $user->getRole(), "user" => $result];
        }

        if ($context === ["signup"]) {
            $user = $body["user"];
            $entreprise = $body["entreprise"] ?? [];
            $syndic = $body["syndic"] ?? [];
            $result = $this->auth->signup($user, $entreprise, $syndic);
            if ($result !== 1) Error::reject(500, "Impossible de récupérer le profil");
            return ["succes" => true];
        }

        if ($context === ["dashboard", "AjoutCopro"]) {
            if ($role != "syndic")  Error::reject(404, "Not_Found");
            $body += ["id_syndic" => $this->user->getSyndic()];
            $reponse = $this->db->Create_Copro($body);
            if (!$reponse) Error::reject(500, "Erreur lors de la création de la copropriété");
            $this->user->setCoproPrincipale($reponse, $body['nom_copropriete']);
            $nouvelleCopro = [
                "id_copropriete" => $reponse,
                "nom_copropriete" => $body['nom_copropriete']
            ];
            $this->user->setCopros(array_merge($this->user->getCopros() ?? [], [$reponse]));
            return ["succes" => true];
        }

        if ($context === ["dashboard", "AjoutHabitant"]) {

            $num_logement   = $body['num_logement'];
            $id_copropriete = $body['id_copropriete'];
            $userData = [
                'email' => $body['email'] ?? '',
                'mot_de_passe' => $body['mot_de_passe'] ?? '',
                'role' => $body['role'] ?? '',
                'nom' => $body['nom'] ?? '',
                'prenom' => $body['prenom'] ?? '',
                'telephone' => $body['telephone'] ?? '',
                'date_de_naissance' => $body['date_de_naissance'] ?? null,
            ];

            $role = $userData['role'];

            // 1. Vérifie logement
            $logement = $this->db->getLogementByCoproAndNum($num_logement, $id_copropriete);

            if ($logement) {
                if (!empty($logement['locataire'])) {
                    Error::reject(409, "Logement déjà occupé");
                }

                if ($role === "resident") {
                    Error::reject(409, "Logement déjà utilisé");
                }
            }

            // 2. Création user
            $userId = (int) $this->auth->signup($userData, [], []);
            if (!$userId) Error::reject(500, "Erreur création user");

            // 5. Entité liée
            if ($role === 'resident') $this->db->Create_Resident($userId);
            if ($role === 'proprio')  $this->db->Create_Proprio($userId);

            // 3. Création logement
            $this->db->Create_Logement([
                'num_logement'   => $num_logement,
                'id_copropriete' => $id_copropriete,
                'proprietaire'   => $role === 'proprio'  ? $userId : null,
                'locataire'      => $role === 'resident' ? $userId : null,
            ]);

            // 4. Vérification
            $check = $this->db->getLogementByCoproAndNum($num_logement, $id_copropriete, $userId);
            if (!$check) Error::reject(500, "Erreur création logement");
            return ["succes" => true];
        }

        if ($context === ["dashboard", "change_syndic_principal"]) {
            if ($role !== "syndic") Error::reject(404, "Not found");

            $id_copro =  $body['id_copropriete'];
            $nom_copro =  $body['nom_copropriete'];

            $ids = array_column($this->user->getCopros(), 'id_copropriete');
            if (!in_array($id_copro, $ids)) Error::reject(404, "Not found");

            $this->user->setCoproPrincipale($id_copro, $nom_copro);
            return ["succes" => true];
        }

        if ($context === ["dashboard", "resoudre_incident"]) {
            if ($role !== "syndic") {
                Error::reject(403, "Accès refusé");
            }
            if (empty($body['id_appel_offre'])) {
                Error::reject(422, "Données manquantes");
            }

            if (empty($body['id_devis'])) {
                Error::reject(422, "Données manquantes");
            }

            $response = $this->db->resoudre_incident($body["id_devis"], $body["id_appel_offre"]);

            if (!$response['succes']) {
                Error::reject(500, "Erreur lors de la résolution de l'incident");
            }
            return ["succes" => true];
        }

        if ($context === ["dashboard", "signaler_travaux"]) {

            $rolesAutorises = ["resident", "proprio"];

            if (!in_array($role, $rolesAutorises)) {
                Error::reject(404, "Not found");
            }

            $url_photo = !empty($body['photo'])
                ? $this->auth->uploadFichier($body['photo'], 'incidents')
                : null;

            $body += [
                "id_copropriete"    => $copro,
                "celui_qui_signale" => $id,
                "url_photo"         => $url_photo
            ];

            $response = $this->db->signaler_travaux($body);
            if (!$response['succes']) Error::reject(500, "Erreur lors du signalement");
            return ["succes" => true];
        }

        if ($context === ["dashboard", "entreprise_deposer_devis"]) {

            $url_devis = isset($body['devis'])
                ? $this->auth->uploadFichier($body['devis'], 'devis')
                : Error::reject(500, "Devis manquante");

            $body += [
                "id_entreprise"  => $id,
                "url_devis"      => $url_devis
            ];

            $response = $this->db->deposer_devis($body);

            if (!$response['succes']) {
                Error::reject(500, "Erreur lors du dépôt du devis");
            }

            return ["succes" => true];
        }

        if ($context === ["dashboard", "change_etat"]) {
            return $this->db->change_etat($body);
        }

        if ($context === ["dashboard", "change_prem_user"]) {
            return $this->db->change_prem_user($body);
        }

        if ($context === ["dashboard", "creation_espace"]) {
            return $this->db->creation_espace($body);
            //??? utilitée ?
        }

        if ($context === ["dashboard", "notification"]) {
            return $this->db->notification($body);
        }

        //coté syndic
        if ($context === ["dashboard", "appel_offre"]) {
            return $this->db->appel_offre($body);
        }

        if ($context === ["dashboard", "vote"]) {
            if (!in_array($role, ["proprio"])) Error::reject(404, "Not found");

            if (empty($body['id_devis'])) Error::reject(422, "ID devis manquant");

            $response = $this->db->vote_devis((int) $body['id_devis'], $id);
            if (!$response['succes']) Error::reject(500, "Erreur lors du vote");
            return ["succes" => true];
        }

        if ($context === ["dashboard", "archiver"]) {
            if ($role !== "conseil_syndical") Error::reject(403, "Accès refusé");

            if (empty($body['titre_archive']) || empty($body['url_fichier'])) {
                Error::reject(422, "Données manquantes");
            }
            $body += ["id_conseil_syndical" => $id];
            $response = $this->db->archiver($body);
            if (!$response['succes']) Error::reject(500, "Erreur lors du signalement");
            return ["succes" => true];
        }

        if ($context === ["dashboard", "signaler_travaux"]) {
            $body += ["id_copropriete" => $copro, "celui_qui_signale" => $id];
            $response = $this->db->signaler_travaux($body);
            if (!$response['succes']) Error::reject(500, "Erreur lors du signalement");
            return ["succes" => true];
        }

        http_response_code(404);
        return ["error" => "Route POST inconnue"];
    }

    private function initContext(): array
    {
        $id   = $this->user->getId();
        $role = $this->user->getRole();
        $copro = null;

        if ($id) {

            // gestion syndic (copro active)
            if ($role === 'syndic') {
                $idCoproHeader = $_SERVER['HTTP_X_COPRO_ACTIVE'] ?? "";
                if ($idCoproHeader && $this->user->getCopros()) {
                    foreach ($this->user->getCopros() as $c) {
                        if ($c['id_copropriete'] == $idCoproHeader) {
                            $this->user->setCoproPrincipale(
                                $c['id_copropriete'],
                                $c['nom_copropriete']
                            );
                            break;
                        }
                    }
                }
            }

            $coproPrincipale = $this->user->getCoproPrincipale();

            if (is_array($coproPrincipale) && isset($coproPrincipale[0])) {
                $copro = $coproPrincipale[0];
            }
        }

        return [
            'id' => $id,
            'role' => $role,
            'copro' => $copro
        ];
    }

    /* =========================================
     * DISPATCH
     * ========================================= */
    public function dispatch(): array
    {
        $method  = $this->request->get("method");
        $uri     = $this->request->get("uri");
        $uri = preg_replace('#^(/MRM/api/public|/MRM/api|/public)#', '', $uri);
        $context = array_values(array_filter(explode('/', $uri)));

        $body = $method === "POST" ? $this->request->getBody() : [];

        return match ($method) {
            "GET"   => $this->get($context),
            "POST"  => $this->post($context, $body),
            default => ["error" => "Méthode HTTP non supportée"]
            // default => ["error" => "Issa Nissa"]
        };
    }
}
