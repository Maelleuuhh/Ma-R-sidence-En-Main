<?php

namespace core\services;

use core\database\DataQuery;
use core\models\Cookie;
use core\models\User;
use core\middleware\Security;
use core\middleware\Error;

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

        // rôle
        $this->user->setRole($result['role']);

        // copropriété (attention à la clé)
        if (isset($result['id_copropriete'])) {
            $this->user->setCopro((int) $result['id_copropriete']);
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
            $this->user; // user vide
        }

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
    public function signup(string $email, string $password, string $role): User
    {
        //  Clean
        $email    = Security::sanitize($email, "email");
        $password = Security::sanitize($password, "password");
        $role     = Security::sanitize($role);

        //  Validation
        $rolesValides = ["resident", "proprietaire", "conseil_syndical", "syndic", "entreprise"];
        if (empty($email))    Error::reject(422, "Email manquant");
        if (empty($password)) Error::reject(422, "Mot de passe manquant");
        if (!in_array($role, $rolesValides)) Error::reject(422, "Rôle invalide");
        if (mb_strlen($password) < self::PASSWORD_LENGTH_LIMIT) {
            Error::reject(422, "Mot de passe trop court");
        }


        if ($this->db->getUserByEmail($email)) Error::reject(409, "Email déjà utilisé");


        $password = Security::hashPassword($password);

        [$token, $expiration] = $this->user->getCookie()->setSession();

        $this->db->createUser($email, $password);


        $result = $this->db->getUserByEmail($email);
        if (!$result) Error::reject(500, "Erreur lors de la création");


        $this->db->createUserRole($result['id'], $role);


        $this->db->setUserSession($result['id'], $token, $expiration);


        $this->hydrate($result);

        return $this->user;
    }
}
