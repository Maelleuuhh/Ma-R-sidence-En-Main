<?php

namespace core\middleware\Error;



public static class Error {
    // Renvoie un tableau que le frontend interprète au routage
    // ex :Error::reject(404, "internal error") --> [404, "internal error"]

    public static function reject(string $error, string $header) {
	return [$error, $header];
    }
}


?>