<?php

namespace core\middleware;

use core\middleware\Error;

/**
 * header('Content-Type: application/json');
 * $json = file_get_contents('php://input');
 */
class Json
{
    /**
     * Fonction qui décode du Json en dictionnaire.
     * Json -> Array
     * 
     * Format:
     *      Header -> ["key" => value, ...]
     * 
     * @param header $json - entrée utilisateur (via frontend)
     * 
     * @return array - facilite le code.
     */
    public static function decode($json): array
    {
        $data = json_decode($json, true);
        if (!$data) {
            Error::reject(400, "Invalid Json data");
            return [];
        }
        return $data;
    }

    /**
     * Fonction qui encode un dictionnaire en un header Json.
     * Array -> Json
     * 
     * Format:
     *      ["key" => value, ...] -> Header
     * 
     * @param array - ex : [422, "Le format d'email n'est pas valide"]
     * 
     * @return header - renvoie le tableau sous forme json pour le frontend.
     */
    public static function send(array $data)
    {
        echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    }
}
