<?php

namespace core\middleware;

class Error
{
    /**
     * Fonction qui transforme une erreur en un json que le frontend interprète.
     *
     * -> exemple d'utilisation : Error::reject(404, "internal error") --> [404, "internal error"]
     *
     * @return json([$error, $header]) - json composé d'un code d'erreur et du message associé.
     */
    public static function reject(int $error, string $header)
    {
        header("Content-Type: application/json; charset=utf-8");
        // echo json_encode([$error, $header]);
        echo json_encode([
            "succes" => false,
            "num_erreur" => $error,
            "messageErreur" => $header,
        ]);
        exit();
    }

    /**
     * DEV MODE : permet de raporter les incidents php
     * A enlever en prod !
     */
    public static function reporting()
    {
        error_reporting(E_ALL);
        ini_set("display_errors", 1);
    }
}
