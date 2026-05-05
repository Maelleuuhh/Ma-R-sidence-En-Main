<?php

namespace core\services;

use core\middleware\Error;
use core\database\DataQuery;
use core\models\Request;
use core\models\User;
use core\services\Auth;

class Router
{
    private Request   $request;
    private DataQuery $db;
    private User      $user;
    private Auth      $auth;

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
    public function get(array $context): array
    {
        ['id' => $id, 'role' => $role, 'copro' => $copro] = $this->initContext();

        if (!$id || !$role) Error::reject(401, "Not found");

        /* ── Profil ── */
        if (empty($context) || $context === ["dashboard", "profil"]) {
            if (!in_array($role, ["resident", "proprio", "syndic", "conseil_syndical", "entreprise"]))
                Error::reject(404, "Not found");

            return ["succes" => true, "user" => $this->db->getProfilUser($id, $role, $this->user->getCoproPrincipale())];
        }

        /* ── Copros syndic ── */
        if ($context === ["dashboard", "getCopro"]) {
            if (!in_array($role, ["syndic", "conseil_syndical"])) Error::reject(404, "Not found");
            if (!$this->user->getCopros() || !$this->user->getCoproPrincipale()) Error::reject(401, "Not found");

            return ["succes" => true, "copros" => $this->user->getCopros(), "coproActive" => $this->user->getCoproPrincipale()];
        }

        /* ── Annonces ── */
        if ($context === ["dashboard", "annonces"]) {
            if (!in_array($role, ["resident", "proprio", "conseil_syndical", "syndic"])) Error::reject(404, "Not found");
            if (!$copro) Error::reject(401, "Not found");

            return ["succes" => true, "annonces" => $this->db->GetAnnoncesByID($copro)];
        }

        /* ── Voisins ── */
        if ($context === ["dashboard", "voisins"]) {
            if (!in_array($role, ["resident", "proprio", "conseil_syndical", "syndic"])) Error::reject(404, "Not found");
            if (!$copro) Error::reject(401, "Not found");

            return ["succes" => true, "voisins" => $this->db->getVoisinsByCopro($copro, $id)];
        }

        /* ── Devis ── */
        if ($context === ["dashboard", "votes_devis"]) {
            if (!in_array($role, ["proprio", "syndic", "conseil_syndical"])) Error::reject(404, "Not found");
            if (!$copro) Error::reject(401, "Not found");

            return ["succes" => true, "devis" => $this->db->getVotesDevis($copro)];
        }

        if ($context === ["dashboard", "devis"]) {
            if (!in_array($role, ["proprio", "syndic", "conseil_syndical"])) Error::reject(404, "Not found");
            if (!$copro) Error::reject(401, "Not found");

            return ["succes" => true, "devis" => $this->db->GetDevisByCopro($copro, $id)];
        }

        /* ── Incidents ── */
        if ($context === ["dashboard", "incidents"]) {
            if (!in_array($role, ["proprio", "syndic", "conseil_syndical", "resident"])) Error::reject(404, "Not found");
            if (!$copro) Error::reject(401, "Not found");

            return ["succes" => true, "incidents" => $this->db->GetIncidentByCopro($copro)];
        }

        if ($context === ["dashboard", "incidents_prioritaires"]) {
            if (!in_array($role, ["proprio", "syndic", "conseil_syndical", "resident"])) Error::reject(404, "Not found");
            if (!$copro) Error::reject(401, "Not found");

            return ["succes" => true, "incidents" => $this->db->getIncidentsPrioritaires($copro)];
        }

        if ($context === ["dashboard", "votes_incident"]) {
            if (!in_array($role, ["proprio", "syndic", "resident"])) Error::reject(404, "Not found");
            if (!$copro) Error::reject(401, "Not found");

            return $this->db->getVotesIncident($copro);
        }

        if ($context === ["dashboard", "incidentsPrioriser"]) {
            if ($role !== "proprio") Error::reject(404, "Not found");
            if (!$copro) Error::reject(401, "Not found");

            return ["succes" => true, "incidents" => $this->db->getIncidentsPrioritaires($copro, $id)];
        }

        /* ── Archives ── */
        if ($context === ["dashboard", "archive"]) {
            if (!in_array($role, ["proprio", "syndic", "conseil_syndical"])) Error::reject(404, "Not found");
            if (!$copro) Error::reject(401, "Not found");

            return ["succes" => true, "archive" => $this->db->getArchiveByCopro($copro)];
        }

        /* ── Appels d'offres ── */
        if ($context === ["dashboard", "get_appel_offres"]) {
            if (!in_array($role, ["proprio", "resident", "syndic", "conseil_syndical", "entreprise"])) Error::reject(404, "Not found");

            if ($role === "entreprise") {
                $response = $this->db->getAppelOffresByEntreprise($id);
            } else {
                if (!$copro) Error::reject(401, "Not found");
                $response = $this->db->getAppelOffresByCopro($copro);
            }

            return ["succes" => true, "appels_offres" => $response];
        }

        /* ── Secteurs (signup) ── */
        if ($context === ["login", "getSecteurs"])
            return ["succes" => true, "secteurs" => $this->db->GetAllSecteurActivite()];

        /* ── Logout ── */
        if ($context === ["dashboard", "logout"]) {
            $this->db->clearUserSession($id);
            $this->user->getCookie()->destroySession();
            $this->user->reset();

            return ["succes" => true];
        }

        Error::reject(404, "Not found");
    }


    /* =========================================
     * POST
     * ========================================= */
    public function post(array $context, array $body): array
    {
        ['id' => $id, 'role' => $role, 'copro' => $copro] = $this->initContext();

        if ((!$id || !$role) && !in_array($context, [["login"], ["signup"]]))
            Error::reject(401, "Not found");

        /* ── Auth ── */
        if ($context === ["login"]) {
            $user = $this->auth->login($body['email'] ?? "", $body['password'] ?? "");
            if (empty($user)) Error::reject(500, "Not found");

            $result = $this->db->getProfilUser($user->getId(), $user->getRole(), $this->user->getCoproPrincipale());
            if (!$result) Error::reject(500, "Not found");

            return ["succes" => true, "role" => $user->getRole(), "user" => $result];
        }

        if ($context === ["signup"]) {
            $result = $this->auth->signup($body["user"], $body["entreprise"] ?? [], $body["syndic"] ?? []);
            if ($result !== 1) Error::reject(500, "Not found");

            return ["succes" => true];
        }

        /* ── Syndic ── */
        if ($context === ["dashboard", "AjoutCopro"]) {
            if ($role !== "syndic") Error::reject(404, "Not found");

            $body += ["id_syndic" => $this->user->getSyndic()];
            $reponse = $this->db->Create_Copro($body);
            if (!$reponse) Error::reject(500, "Not found");

            $this->user->setCoproPrincipale($reponse, $body['nom_copropriete']);
            $this->user->setCopros(array_merge($this->user->getCopros() ?? [], [[
                "id_copropriete"  => $reponse,
                "nom_copropriete" => $body['nom_copropriete']
            ]]));

            return ["succes" => true];
        }

        if ($context === ["dashboard", "change_syndic_principal"]) {
            if ($role !== "syndic") Error::reject(404, "Not found");

            $ids = array_column($this->user->getCopros(), 'id_copropriete');
            if (!in_array($body['id_copropriete'], $ids)) Error::reject(404, "Not found");

            $this->user->setCoproPrincipale($body['id_copropriete'], $body['nom_copropriete']);

            return ["succes" => true];
        }

        if ($context === ["dashboard", "AjoutHabitant"]) {
            if ($role !== "syndic") Error::reject(404, "Not found");

            $num_logement   = $body['num_logement'];
            $id_copropriete = $body['id_copropriete'];
            $roleHabitant   = $body['role'] ?? '';

            $userData = [
                'email'             => $body['email']             ?? '',
                'mot_de_passe'      => $body['mot_de_passe']      ?? '',
                'role'              => $roleHabitant,
                'nom'               => $body['nom']               ?? '',
                'prenom'            => $body['prenom']            ?? '',
                'telephone'         => $body['telephone']         ?? '',
                'date_de_naissance' => $body['date_de_naissance'] ?? null,
            ];

            $logement = $this->db->getLogementByCoproAndNum($num_logement, $id_copropriete);
            if ($logement) {
                if (!empty($logement['locataire']))   Error::reject(409, "Not found");
                if ($roleHabitant === "resident")     Error::reject(409, "Not found");
            }

            $userId = (int) $this->auth->signup($userData, [], []);
            if (!$userId) Error::reject(500, "Not found");

            if ($roleHabitant === 'resident') $this->db->Create_Resident($userId);
            if ($roleHabitant === 'proprio')  $this->db->Create_Proprio($userId);

            $this->db->Create_Logement([
                'num_logement'   => $num_logement,
                'id_copropriete' => $id_copropriete,
                'proprietaire'   => $roleHabitant === 'proprio'  ? $userId : null,
                'locataire'      => $roleHabitant === 'resident' ? $userId : null,
            ]);

            if (!$this->db->getLogementByCoproAndNum($num_logement, $id_copropriete, $userId))
                Error::reject(500, "Not found");

            return ["succes" => true];
        }

        /* ── Incidents ── */
        if ($context === ["dashboard", "signaler_travaux"]) {
            if (!in_array($role, ["resident", "proprio"])) Error::reject(404, "Not found");

            $url_photo = !empty($body['photo'])
                ? $this->auth->uploadFichier($body['photo'], 'incidents')
                : null;

            $body += ["id_copropriete" => $copro, "celui_qui_signale" => $id, "url_photo" => $url_photo];
            $response = $this->db->signaler_travaux($body);
            if (!$response['succes']) Error::reject(500, "Not found");

            return ["succes" => true];
        }


        if ($context === ["dashboard", "resoudre_incident"]) {
            if ($role !== "syndic") Error::reject(404, "Not found");
            if (empty($body['id_appel_offre']) || empty($body['id_devis'])) Error::reject(422, "Not found");

            $response = $this->db->resoudre_incident($body["id_devis"], $body["id_appel_offre"]);
            if (!$response['succes']) Error::reject(500, "Not found");

            return ["succes" => true];
        }

        /* ── Vote incident (toggle) — proprio uniquement ── */
        if ($context === ["dashboard", "voter_incident"]) {
            if ($role !== "proprio") Error::reject(404, "Not found");
            if (empty($body['num_incident'])) Error::reject(422, "Not found");

            $response = $this->db->voter_incident((int) $body['num_incident'], $id);
            if (!$response['succes']) Error::reject(500, "Not found");

            return ["succes" => true, "action" => $response['action']];
        }

        /* ── Devis ── */
        if ($context === ["dashboard", "entreprise_deposer_devis"]) {
            if ($role !== "entreprise") Error::reject(404, "Not found");
            if (empty($body['devis'])) Error::reject(422, "Not found");

            $url_devis = $this->auth->uploadFichier($body['devis'], 'devis');
            $body += ["id_entreprise" => $id, "url_devis" => $url_devis];

            $response = $this->db->deposer_devis($body);
            if (!$response['succes']) Error::reject(500, "Not found");

            return ["succes" => true];
        }

        if ($context === ["dashboard", "vote"]) {
            if ($role !== "proprio") Error::reject(404, "Not found");
            if (empty($body['id_devis'])) Error::reject(422, "Not found");

            $response = $this->db->vote_devis((int) $body['id_devis'], $id);
            if (!$response['succes']) Error::reject(500, "Not found");

            return ["succes" => true];
        }

        /* ── Archives ── */
        if ($context === ["dashboard", "archiver"]) {
            if ($role !== "conseil_syndical") Error::reject(404, "Not found");
            if (empty($body['titre_archive']) || empty($body['url_fichier'])) Error::reject(422, "Not found");

            $body += ["id_conseil_syndical" => $id];
            $response = $this->db->archiver($body);
            if (!$response['succes']) Error::reject(500, "Not found");

            return ["succes" => true];
        }

        Error::reject(404, "Not found");
    }


    /* =========================================
     * INIT CONTEXT
     * ========================================= */
    private function initContext(): array
    {
        $id    = $this->user->getId();
        $role  = $this->user->getRole();
        $copro = null;

        if ($id) {
            // Syndic — copro active via header
            if ($role === 'syndic') {
                $idCoproHeader = $this->request->get("copro_active");
                foreach ($this->user->getCopros() ?? [] as $c) {
                    if ($c['id_copropriete'] == $idCoproHeader) {
                        $this->user->setCoproPrincipale($c['id_copropriete'], $c['nom_copropriete']);
                        break;
                    }
                }
            }

            $coproPrincipale = $this->user->getCoproPrincipale();
            if (is_array($coproPrincipale) && isset($coproPrincipale[0])) {
                $copro = $coproPrincipale[0];
            }
        }

        return ['id' => $id, 'role' => $role, 'copro' => $copro];
    }


    /* =========================================
     * DISPATCH
     * ========================================= */
    public function dispatch(): array
    {
        $method  = $this->request->get("method");
        $uri     = $this->request->get("uri");
        $uri     = preg_replace('#^(/MRM/api/public|/MRM/api|/public)#', '', $uri);
        $context = array_values(array_filter(explode('/', $uri)));
        $body    = $method === "POST" ? $this->request->getBody() : [];

        return match ($method) {
            "GET"  => $this->get($context),
            "POST" => $this->post($context, $body),
            default => ["error" => "Méthode HTTP non supportée"]
        };
    }
}
