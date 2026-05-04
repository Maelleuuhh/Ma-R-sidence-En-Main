<?php
// ==================================================
ini_set('display_errors', 0);
error_reporting(E_ALL);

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

header("Content-Type: application/json");

// echo "2. Hello OK\n";
require_once __DIR__ . "/../vendor/autoload.php";
// echo "<br>";
// $hash = password_hash("beelouis", PASSWORD_ARGON2ID, [
//     "memory_cost" => 65536,
//     "time_cost" => 4,
//     "threads" => 1,
// ]);
// echo($hash);
// echo "<br>";
// echo "2. AUTOLOAD OK\n";
// var_dump(defined('PASSWORD_ARGON2ID'));


// Dev mode
use core\middleware\Error;

Error::reporting();
// ==================================================

use core\services\App;

$app = new App();
$app->run();
// echo "5. RUN OK\n";

// Route::dispatch("GET", "/api/dashboard/proprietaire/annonces");
// echo("  |-***********-|  ");
// Route::dispatch("GET","/api/dashboard/proprietaire/voisins");
// echo("  |-***********-|  ");
// Route::dispatch("GET","/api/dashboard/usexr_datas");
// echo("  |-***********-|  ");
// Route::dispatch("GET","/api/dashboard/proprietaire/votes_devis");
// echo("  |-***********-|  ");
// Route::dispatch("GET","/api/dashboard/proprietaire/votes_incident");
// echo("  |-***********-|  ");
// Route::dispatch("GET","/api/dashboard/proprietaire/incidents");

// Route::dispatch("GET", "/api/login/bonjour");
// Route::dispatch("POST", "/api/login/bonjour");
// Route::dispatch("POST", "/api/saucisse");
// Route::dispatch('GET', '/../../../etc/passwd');
// Route::dispatch('GET', 'javascript:alert(1)');
// Route::dispatch('GET', 'data:text/html,<script>alert(1)</script>');
// Route::dispatch('GET', '/dashboard/..%2F..%2F..%2Fetc%2Fpasswd');
// Route::dispatch('GET', '////dashboard//syndic');
// Route::dispatch('GET', '/dashboard/<script>alert(1)</script>');
// Route::dispatch('GET', '/dashboard/%00');
// Route::dispatch('POST', "/dashboard/' OR '1'='1");
// Route::dispatch('POST', '/dashboard/; DROP TABLE users;--');
// Route::dispatch('POST', '/%252e%252e/%252e%252e/etc/passwd');
// Route::dispatch('GET', 'JAVASCRIPT:alert(1)');
// Route::dispatch('GET', 'file:///etc/passwd');
// Route::dispatch('POST', '/dashboard/' . str_repeat('a', 5000));
// // Route::dispatch('DELETE', '/dashboard/syndic');
// Route::dispatch('GET', "/dashboard/'\"><img src=x onerror=alert(1)>");
// echo"Fin index.";
