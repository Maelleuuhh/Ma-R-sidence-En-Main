<?php

namespace api\core\middleware;

/**
 * Fournit des méthodes statiques pour nettoyer, valider et échapper les données reçues par l'API avant tout traitement ou affichage.
 *
 * Convention d'usage :
 *   - string() / int() / array() / body() : normalisation des données brutes (stockage, logique)
 *   - escape()                            : échappement HTML uniquement à l'affichage
 *
 *-Au niveau injection Normalement SQL pas possible car on exec jamais du sql comme ca on recrée les requtes, php pas un soucis car routeur statique+on considere l'url comme du txt on l'exec jamais.
 */
class Secure {

    /**
     * Nettoie et valide une URL ou un chemin d'accès.
     * - Supprime les caractères illégaux via FILTER_SANITIZE_URL
     * - Applique une liste blanche sur le protocole (http, https, chemin relatif /)
     * - Bloque toute tentative de path traversal (../)
     * - Normalise les slashes consécutifs
     * @see https://www.w3schools.com/php/filter_sanitize_url.asp
     * @param string $uri L'URL ou le chemin à nettoyer.
     * @return string L'URI nettoyée, ou une chaîne vide si invalide.
     */
    public static function url(string $uri): string
    {
        $uri = filter_var($uri, FILTER_SANITIZE_URL);
        $uri = trim($uri);

        if (empty($uri)) {
            return '';
        }
        if (strlen($uri) > 2048) {
            return '';
        }

        // Liste blanche : seuls http://, https:// et les chemins relatifs (/) sont acceptés.
        // Tout autre protocole (javascript:, data:, etc.) est rejeté.
        if (!preg_match('#^(https?://|/)#i', $uri)) {
            return '';
        }

        // Suppression des séquences de path traversal (Windows et linux)
        $uri = str_replace(['../', '..\\'], '', $uri);

        // Normalisation des slashes multiples consécutifs
        $uri = preg_replace('#/+#', '/', $uri);
        echo "tests: " . Secure::escape($uri)."  |  ";
        return rtrim($uri, '/');

    }

    /**
     * Normalise une chaîne de caractères brute.
     *
     * Effectue uniquement un trim. N'applique pas d'échappement HTML.
     * À utiliser pour la validation et le stockage, jamais pour l'affichage direct.
     *
     * @param string|null $value La valeur à normaliser.
     * @return string|null La valeur trimée, ou null si vide ou nulle.
     */
    public static function string(?string $value): ?string
    {
        if ($value === null) {
            return null;
        }

        $trimmed = trim($value);
        return $trimmed === '' ? null : $trimmed;
    }

    /**
     * Échappe une chaîne pour un affichage sécurisé dans du HTML.
     *
     * Convertit les caractères spéciaux (<, >, ", ', &) en entités HTML.
     * Doit être appelée uniquement au moment du rendu, jamais avant le stockage.
     * @see https://www.php.net/manual/en/function.htmlspecialchars.php
     * @param string|null $value La valeur à échapper.
     * @return string|null La valeur échappée, ou null si nulle.escape
     */
    public static function escape(?string $value): ?string
    {
        if ($value === null) {
            return null;
        }

        return htmlspecialchars(trim($value), ENT_QUOTES | ENT_HTML5, 'UTF-8');
    }

    /**
     * Valide et convertit une valeur en entier.
     *
     * Rejette les valeurs nulles, vides, les tableaux et les objets.
     * Accepte les entiers sous forme de chaîne ("42", "-5").
     *
     * @param mixed $value La valeur à valider.
     * @return int|null L'entier validé, ou null si la valeur est invalide.
     */
    public static function int($value): ?int
    {
        if ($value === null || $value === '' || is_array($value) || is_object($value)) {
            return null;
        }

        $filtered = filter_var($value, FILTER_VALIDATE_INT);
        return $filtered === false ? null : $filtered;
    }

    /**
     * Nettoie récursivement un tableau de données brutes.
     *
     * Applique un trim sur toutes les chaînes, parcourt les sous-tableaux
     * de façon récursive, et laisse passer les autres types sans modification.
     * La profondeur est limitée pour éviter toute récursion infinie.
     *
     * @param array $data  Le tableau à nettoyer.
     * @param int   $depth Profondeur de récursion courante (usage interne).
     * @return array Le tableau nettoyé.
     */
    public static function array(array $data, int $depth = 0): array
    {
        if ($depth > 10) {
            return [];
        }

        $clean = [];

        foreach ($data as $key => $value) {
            if (is_array($value)) {
                $clean[$key] = self::array($value, $depth + 1);
            } elseif (is_string($value)) {
                $clean[$key] = trim($value);
            } else {
                $clean[$key] = $value;
            }
        }

        return $clean;
    }

    /**
     * Lit et décode le corps JSON de la requête HTTP entrante.
     * A retravailler possible grosse faille dedans.
     * Limite la lecture à 1 Mo pour prévenir les attaques par saturation mémoire.
     * Retourne un tableau vide si le JSON est malformé ou si le corps n'est pas un objet.
     * Applique un nettoyage récursif sur toutes les valeurs du tableau résultant.
     *
     * @return array Le tableau associatif issu du body JSON, ou un tableau vide si invalide.
     *
     */
    public static function body(): array
    {
        $maxSize = 1024 * 1024; // 1 Mo
        $raw = file_get_contents("php://input", false, null, 0, $maxSize);
        $input = json_decode($raw, true);

        if (json_last_error() !== JSON_ERROR_NONE || !is_array($input)) {
            return [];
        }

        return self::array($input);
    }
}