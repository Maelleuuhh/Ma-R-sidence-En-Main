<?php

namespace core\middleware;

use core\middleware\Error;
use DateTime;

class Security
{
    // Hashing
    private const HASHING = PASSWORD_ARGON2ID;
    private const MEMORY_COST = 65536;
    private const TIME_COST = 4;
    private const THREADS = 1;

    public static function sanitize(string $value, string $type = ""): string
    {
        switch ($type) {

            case "email":
                return filter_var($value, FILTER_SANITIZE_EMAIL);

            case "name":
                return preg_replace("/[^a-zA-ZÀ-ÿ -]/u", "", $value);

            case "password":
                return $value;

            case "telephone":
                return preg_replace("/[^0-9]/", "", $value);

            default:
                return htmlspecialchars(
                    $value,
                    ENT_QUOTES | ENT_SUBSTITUTE | ENT_HTML5,
                    "UTF-8"
                );
        }
    }

    // === PASSWORDS ===
    public static function hashPassword(string $password): string
    {
        $password = self::sanitize($password, "password");
        return password_hash($password, self::HASHING, [
            "memory_cost" => self::MEMORY_COST,
            "time_cost" => self::TIME_COST,
            "threads" => self::THREADS,
        ]);
    }

    public static function checkPassword($password, $hash): bool
    {
        $password = self::sanitize($password, "password");
        return password_verify($password, $hash);
    }

    // === TOKENS ===
    public static function generateToken(int $bytes): string
    {
        return bin2hex(random_bytes($bytes));
    }
    public static function isValidDate(string $date, string $format = 'Y-m-d'): bool
    {
        $d = DateTime::createFromFormat($format, $date);

        return $d && $d->format($format) === $date;
    }
}
