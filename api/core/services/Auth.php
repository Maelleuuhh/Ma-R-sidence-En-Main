<?php

namespace core\services;

use core\database\DataQuery;
use core\models\Cookie;
use core\models\User;
use core\middleware\Security;
use core\middleware\Error;
use DateTime;

/**
 * Classe Auth — Gestion de l'authentification.
 * Responsable de la connexion, déconnexion et inscription des utilisateurs.
 * Hydrate l'objet User avec les données de la BDD après vérification.
 */
class Auth
{
    private const PASSWORD_LENGTH_LIMIT = 8;
    private DataQuery $db;
    private User $user;

    public function __construct(DataQuery $db, Cookie $cookie)
    {
        $this->db   = $db;
        $this->user = new User($cookie);
    }

    /**
     * Hydrate l'objet User avec les données récupérées en BDD.
     * Récupère également le rôle et la copropriété associés.
     *
     * @param array $result  Données utilisateur issues de la BDD.
     */
    private function hydrate(array $result): void
    {
        $this->user->setId((int) $result['id']);
        $this->user->setName($result['nom']);
        $this->user->setSurname($result['prenom']);
        $this->user->setEmail($result['email']);
        $this->user->setRole($result['role']);

        if (isset($result['id_copropriete'])) {
            $this->user->setCoproPrincipale((int) $result['id_copropriete'], $result['nom_copropriete']);
        }

        if ($result['role'] === 'syndic') {
            $id_syndic = $this->db->getIdSyndicByIdUser($result['id']);
            if (!$id_syndic) Error::reject(500, "Syndic introuvable");

            $this->user->setSyndic((int) $id_syndic);

            $copros = $this->db->getCoprosBySyndic($id_syndic);
            if ($copros) {
                $this->user->setCopros($copros);
                $this->user->setCoproPrincipale($copros[0]['id_copropriete'], $copros[0]['nom_copropriete']);
            }
        }
    }

    /**
     * Vérifie le cookie de session et hydrate le User si valide.
     * Appelée à chaque requête HTTP par App::run().
     *
     * @return User  User hydraté si connecté, User vide sinon.
     */
    public function connection(): User
    {
        $session = $this->user->getCookie()->getSession();
        if (empty($session)) return $this->user;

        $session = hash("sha256", $session);
        // var_dump($session);
        $result  = $this->db->getSessionValidity($session);

        if (!$result || !is_array($result)) {
            return $this->user; // user vide
        }
        // var_dump($result);
        // var_dump($this->user);
        $this->hydrate($result);
        return $this->user;
    }

    /**
     * Authentifie un utilisateur avec email et mot de passe.
     * Crée un cookie de session et sauvegarde le token en BDD.
     *
     * @param string $email     Email de l'utilisateur.
     * @param string $password  Mot de passe en clair.
     * @return User  User hydraté si succès.
     */
    public function login(string $email, string $password): User
    {
        $email    = Security::sanitize($email, "email");
        $password = Security::sanitize($password, "password");

        if (empty($email))    Error::reject(422, "Email manquant");
        if (empty($password)) Error::reject(422, "Mot de passe manquant");
        if (mb_strlen($password) < self::PASSWORD_LENGTH_LIMIT) {
            Error::reject(422, "Mot de passe trop court");
        }

        $result = $this->db->getUserByEmail($email);
        if (!$result) Error::reject(401, "Email incorrect");

        if (!Security::checkPassword($password, $result['mot_de_passe'])) {
            Error::reject(401, "Mot de passe incorrect");
        }

        [$token, $expiration] = $this->user->getCookie()->setSession();
        $token = hash("sha256", $token);
        $this->db->setUserSession($result['id'], $token, $expiration);
        $result  = $this->db->getSessionValidity($token); // strong security check to prevent session fixation
        if (!$result) return $this->user;

        $this->hydrate($result);
        return $this->user;
    }

    /**
     * Inscrit un nouvel utilisateur.
     * Hash le mot de passe avant insertion en BDD.
     *
     * @param string $email     Email du nouvel utilisateur.
     * @param string $password  Mot de passe en clair.
     * @return User  User créé.
     */
    public function signup(array $user, array $entreprise, array $syndic): int
    {
        // ── 1. Extraction ──────────────────────────────────────────────
        $email     = $user['email']     ?? '';
        $password  = $user['mot_de_passe']  ?? '';
        $role      = $user['role']      ?? '';
        $nom       = $user['nom']       ?? '';
        $prenom    = $user['prenom']    ?? '';
        $telephone = $user['telephone'] ?? '';
        $ddn       = $user['date_de_naissance'] ?? null;

        // ── 2. Sanitize ────────────────────────────────────────────────
        $email     = Security::sanitize($email, "email");
        $password  = Security::sanitize($password, "password");
        $role      = Security::sanitize($role);
        $telephone = Security::sanitize($telephone, "telephone");
        // ── 3. Validation ──────────────────────────────────────────────
        $rolesValides = ["resident", "proprio", "conseil_syndical", "syndic", "entreprise"];

        if (empty($email))                                  Error::reject(422, "Email manquant");
        if (empty($password))                               Error::reject(422, "Mot de passe manquant");
        if (!in_array($role, $rolesValides))                Error::reject(422, "Rôle invalide");
        if (empty($ddn) || !$this->isValidDate($ddn))    Error::reject(422, "Date invalide");

        if (mb_strlen($password) < self::PASSWORD_LENGTH_LIMIT) {
            Error::reject(422, "Mot de passe trop court");
        }
        if (!empty($this->db->getUserByEmail($email)))             Error::reject(409, "Email déjà utilisé");

        if ($role === 'syndic') {
            if (empty($syndic['nom_syndic']))                      Error::reject(422, "Nom du syndic manquant");
        }
        if ($role === 'entreprise') {
            if (empty($entreprise['nom_entreprise']))              Error::reject(422, "Nom de l'entreprise manquant");
        }


        // ── 4. Hash  ──────────────────────────────────────────
        $password = Security::hashPassword($password);
        // ── 5. Création user de base ──────────────────────────
        $userId = $this->db->Create_User([
            'email'             => $email,
            'mot_de_passe'      => $password,
            'nom'               => $nom,
            'prenom'            => $prenom,
            'telephone'         => $telephone,
            'date_de_naissance' => $ddn,
            'role'              => $role,
        ]);

        // ── 6. Création entité liée (userId dispo ici) ─────────────────
        if ($role === 'syndic') {
            $id_syndic = $this->db->Create_Syndic($userId, $syndic);
            $this->user->setSyndic($id_syndic);
        }
        if ($role === 'entreprise') $this->db->Create_Entreprise($userId, $entreprise);

        // ── 7. Vérification post-insertion ────────────────────────────
        $result = $this->db->getUserByEmail($email);
        if (!$result) Error::reject(500, "Erreur lors de la création");

        return (int) $userId;
    }

    /**
     * Valide le format d'une date selon le format donné (défaut Y-m-d).
     * Vérifie que la date est réelle (ex: 30 février sera rejeté).
     */
    public static function isValidDate(string $date, string $format = 'Y-m-d'): bool
    {
        $d = DateTime::createFromFormat($format, $date);
        return $d && $d->format($format) === $date;
    }

    /**
     * Déplace un fichier uploadé vers le dossier public approprié.
     * Vérifie l'extension selon le dossier cible.
     * Retourne l'URL publique à stocker en BDD.
     *
     * @param array  $fichier  Entrée $_FILES du fichier
     * @param string $dossier  "incidents" (images) ou "devis" (pdf)
     */
    public function uploadFichier(array $fichier, string $dossier): string
    {
        $extensionsAutorisees = [
            'incidents' => ['jpg', 'jpeg', 'png', 'webp'],
            'devis'     => ['pdf'],
        ];

        // Vérifie que le dossier cible est valide
        if (!isset($extensionsAutorisees[$dossier])) Error::reject(400, "Dossier invalide");

        // Vérifie que l'extension du fichier est autorisée pour ce dossier
        $ext = strtolower(pathinfo($fichier['name'], PATHINFO_EXTENSION));
        if (!in_array($ext, $extensionsAutorisees[$dossier])) Error::reject(422, "Format non autorisé");

        // Génère un nom unique pour éviter les collisions
        $nomFichier = uniqid() . '.' . $ext;

        // Chemin physique vers /public/{dossier}/
        $chemin = __DIR__ . "/../../public/{$dossier}/" . $nomFichier;

        if (!move_uploaded_file($fichier['tmp_name'], $chemin)) Error::reject(500, "Erreur upload fichier");

        // Retourne l'URL publique à stocker en BDD
        return "/{$dossier}/{$nomFichier}";
    }
}
