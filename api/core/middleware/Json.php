<?php

namespace core\middleware;
use core\middleware\Error;

/**
 * header('Content-Type: application/json');
 * $json = file_get_contents('php://input');
 */
class Json
{
    public static function decode($json): array
    {
        $data = json_decode($json, true);
        if (!$data) {
            Error::reject(400, "Invalid Json data");
            return[];
        }
        return $data;
    }

    public static function send(array $data)
    {
        echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    }
}

?>