<?php

namespace core\models;

use core\models\Cookie;

/**
 * Classe permettant de stocker temporairement les infos de l'utilisateur,
 * dans l'objectif de limiter les requêtes vers la DB.
 */
class User
{
    private string $email;
    private string $name;
    private string $surname;
    private Cookie $cookie;
    private string  $roles;
    private ?int $id    = null;
    private ?int $copro = null;

    public function __construct(Cookie $userCookie)
    {
        $this->setCookie($userCookie);
        $this->setEmail("");
        $this->setName("");
        $this->setSurname("");
        $this->setRole("");
    }

    // ==========================================
    // GETTERS
    // ==========================================

    public function getId(): int|null       { return $this->id; }
    public function getCopro(): int|null    { return $this->copro; }
    public function getEmail(): string { return $this->email; }
    public function getName(): string  { return $this->name; }
    public function getSurname(): string { return $this->surname; }
    public function getRole(): string  { return $this->roles; }
    public function getCookie(): Cookie { return $this->cookie; }


    // ==========================================
    // SETTERS
    // ==========================================

    public function setId(int $id): void          { $this->id = $id; }
    public function setCopro(int $copro): void     { $this->copro = $copro; }
    public function setEmail(string $email): void  { $this->email = $email; }
    public function setName(string $name): void    { $this->name = $name; }
    public function setSurname(string $surname): void { $this->surname = $surname; }
    public function setCookie(Cookie $cookie): void { $this->cookie = $cookie; }
    public function setRole(string $roles): void   { $this->roles = $roles; }

    // ==========================================
    // DEBUG
    // ==========================================

    public function showInfo(): void
    {
        echo "> User Informations :<br>";
        echo "- Id : "      . ($this->id !== 0  ? $this->id          : "Not Defined") . "<br>";
        echo "- Name : "    . ($this->name !== "" ? $this->name       : "Not Defined") . "<br>";
        echo "- Surname : " . ($this->surname !== "" ? $this->surname : "Not Defined") . "<br>";
        echo "- Email : "   . ($this->email !== "" ? $this->email     : "Not Defined") . "<br>";
        echo "- Role : "    . ($this->getRole() !== "" ? $this->getRole() : "Not Defined") . "<br>";
        echo "- Copro : "   . ($this->copro !== 0 ? $this->copro      : "Not Defined") . "<br>";
        echo "- Cookie : "  . ($this->cookie->getSession() !== "" ? $this->cookie->getSession() : "Not Defined") . "<br>";
    }
}
?>