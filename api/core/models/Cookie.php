<?php

namespace core\models;

// Uses
use core\middleware\Security;

/**
 * Objet Cookie permettant la gestion des tokens.
 */
class Cookie
{
    private const RAND_BYTES = 32;
    private const DELTA = 86400 * 30;

    private string $session;

    /**
     * Constructeur.
     */
    public function __construct(string $token)
    {
        $this->session = $token;
    }

    /**
     * GETTER - récupération du token utilisateur.
     */
    public function getSession(): string
    {
        return $this->session;
    }

    /**
     * SETTER - crée un nouveau token.
     *
     * @return array [token, expiration]
     */
    public function setSession(): array
    {
        $newToken  = Security::generateToken(self::RAND_BYTES);
        $expiration = time() + self::DELTA; // entier pour le cookie

        setcookie("session", $newToken, [
            "expires"  => $expiration,       // entier
            "path"     => "/",
            "httponly" => true,
            "samesite" => "Lax",
            "secure"   => false,
        ]);

        $this->session = $newToken;

        return [$newToken, date("Y-m-d H:i:s", $expiration)];
    }

    public function destroySession(): void
    {
        // Supprime le cookie côté navigateur
        setcookie("session", "", [
            "expires"  => time() - 3600,
            "path"     => "/",
            "httponly" => true,
            "samesite" => "Lax",
            "secure"   => false,
        ]);

        $this->session = "";
    }
}
