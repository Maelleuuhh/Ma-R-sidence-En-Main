<?php

namespace core\middleware;

class Error
{
    /**
     * Fonction qui transforme une erreur en un json que le frontend interprète.
     *
     * -> exemple d'utilisation : Error::reject(404, "internal error") --> [404, "internal error"]
     *
     * @param int $error - code d'erreur http.
     * @param string $header - message d'erreur lié au problème.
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

        set_error_handler(function ($errno, $errstr, $errfile, $errline) {
            http_response_code(500);
            echo json_encode(['error' => $errstr, 'file' => $errfile, 'line' => $errline]);
            exit;
        });

        // Preflight OPTIONS uniquement — plus de CORS
        if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
            http_response_code(204);
            exit;
        }
    }
}
