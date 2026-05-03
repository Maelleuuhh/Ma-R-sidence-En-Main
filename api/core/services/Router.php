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
        $id    = $this->user->getId();
        $role  = $this->user->getRole();
        $copro = $this->user->getCoproPrincipale();

        if ((!$id || !$role) && $context !== ["login", "getSecteurs"]) { // seul requete GET possible sans être identifié
            Error::reject(401, "Utilisateur non identifié");
        }

        /* ================= USER DATAS ================= */
        if (empty($context) || $context === ["dashboard", "user_datas"]) {

            if (!in_array($role, ["resident", "proprio", "syndic", "conseil_syndical", "entreprise"])) {
                Error::reject(403, "Accès refusé");
            }

            return $this->db->getProfilUser($id, $role);
        }

        /* ================= ANNONCES ================= */
        if ($context === ["dashboard", "annonces"]) {

            if (!in_array($role, ["resident", "proprio", "conseil_syndical", "syndic"])) {
                Error::reject(403, "Accès refusé");
            }

            if (!$copro) Error::reject(401, "Copro non identifié");

            return $this->db->GetAnnoncesByID($copro);
        }

        /* ================= VOISINS ================= */
        if ($context === ["dashboard", "voisins"]) {

            if (!in_array($role, ["resident", "proprio", "conseil_syndical", "syndic"])) {
                Error::reject(403, "Accès refusé");
            }

            if (!$copro) Error::reject(401, "Copro non identifié");

            $rows = $this->db->getVoisinsByCopro($copro, $id);
            return [
                "succes" => true,
                "voisins"   => $rows
            ];
        }

        /* ================= VOTES DEVIS ================= */
        if ($context === ["dashboard", "votes_devis"]) {

            if (!in_array($role, ["proprio", "syndic", "resident"])) {
                Error::reject(403, "Accès refusé");
            }

            if (!$copro) Error::reject(401, "Copro non identifié");

            return $this->db->getVotesDevis($copro);
        }

        /* ================= VOTES INCIDENT ================= */
        if ($context === ["dashboard", "votes_incident"]) {

            if (!in_array($role, ["proprio", "syndic", "resident"])) {
                Error::reject(403, "Accès refusé");
            }

            if (!$copro) Error::reject(401, "Copro non identifié");

            return $this->db->getVotesIncident($copro);
        }

        /* ================= INCIDENTS ================= */
        if ($context === ["dashboard", "incidents"]) {

            if (!in_array($role, ["proprio", "syndic", "resident"])) {
                Error::reject(403, "Accès refusé");
            }

            if (!$copro) Error::reject(401, "Copro non identifié");

            return $this->db->GetIncidentByCopro($copro);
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
        Error::reject(404, "Requète non trouvée");
    }

    /* =========================================
     * POST
     * ========================================= */
    public function post(array $context, array $body)
    {
        $id    = $this->user->getId();
        $role  = $this->user->getRole();
        $copro = $this->user->getCoproPrincipale();

        if ((!$id || !$role) && ($context !== ["login"] && $context !== ["signup"])) {
            Error::reject(401, "Utilisateur non identifié");
        }
        if ($context === ["login"]) {
            $user = $this->auth->login($body['email'] ?? "", $body['password'] ?? "");
            if (empty($user)) Error::reject(500, "Impossible de se connecter");
            $result = $this->db->getProfilUser($user->getId(), $user->getRole());
            if (empty($result)) Error::reject(500, "Impossible de récupérer le profil");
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
            $this->user->setCoproPrincipale($reponse);
            $this->user->setCopros(array_merge($this->user->getCopros() ?? [], [$reponse]));
            return ["succes" => true];
        }

        if ($context === ["dashboard", "devis"]) {
            return $this->db->devis_syndic($body);
        }

        if ($context === ["dashboard", "change_etat"]) {
            return $this->db->change_etat($body);
        }

        if ($context === ["dashboard", "change_prem_user"]) {
            return $this->db->change_prem_user($body);
        }

        if ($context === ["dashboard", "creation_espace"]) {
            return $this->db->creation_espace($body);
        }

        if ($context === ["dashboard", "notification"]) {
            return $this->db->notification($body);
        }

        if ($context === ["dashboard", "appel_offre"]) {
            return $this->db->appel_offre($body);
        }

        if ($context === ["dashboard", "devis_entreprise"]) {
            return $this->db->devis_entreprise($body);
        }

        if ($context === ["dashboard", "vote"]) {
            return $this->db->vote($body);
        }

        if ($context === ["dashboard", "archiver"]) {
            return $this->db->archiver($body);
        }

        if ($context === ["dashboard", "signaler_travaux"]) {
            return $this->db->signaler_travaux($body);
        }

        http_response_code(404);
        return ["error" => "Route POST inconnue"];
    }

    /* =========================================
     * DISPATCH
     * ========================================= */
    public function dispatch(): array
    {
        $method  = $this->request->get("method");
        $uri     = $this->request->get("uri");
        // echo $uri;
        $uri = preg_replace('#^(/MRM/api/public|/MRM/api|/public)#', '', $uri);
        // echo $uri;
        $context = array_values(array_filter(explode('/', $uri)));
        // $context  = array_slice($segments, 1);
        // error_log("Method: " . $method);
        // error_log("URI: " . $uri);

        $body = $method === "POST" ? $this->request->getBody() : [];
        // var_dump($method);
        // var_dump($context);
        // var_dump($body);
        return match ($method) {
            "GET"   => $this->get($context),
            "POST"  => $this->post($context, $body),
            default => ["error" => "Méthode HTTP non supportée"]
            // default => ["error" => "Issa Nissa"]
        };
    }
}
