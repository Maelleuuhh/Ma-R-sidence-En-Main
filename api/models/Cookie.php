<?php

namespace api\core\models\Cookie;

// Uses
use api\core\database\Query;

class Cookie
{
    // API de gestion de Cookie :
    // - mise en place de session
    // - vérification de la validité d'un token

    private static int $rand_bytes = 32;
    private string $token;

    public static function sessionToken()
    {
        $newToken = bin2hex(random_bytes($this->rand_bytes));
        $expiration = time() + 86400 * 30;
        setcookie("sesssion", $newToken, [
            "expires" => $expiration, // 30 Jours
            "path" => "/",
        ]);
        $this->token = $newToken;
        return [$newToken, $expiration];
    }

    public static function isValid()
    {
        // Rehash pour la correspondance avec la db
        $this->token = hash("sha256", $this->token);
        // FAIRE REQUETE
        // if date actuelle < date de validité
        //      return True
        // else
        //      return False
    }
}

?>
