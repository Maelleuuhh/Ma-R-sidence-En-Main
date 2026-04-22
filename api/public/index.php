<?php
ini_set('display_errors', '1');
ini_set('display_startup_errors', '1');
error_reporting(-1);
require_once  "/opt/lampp/htdocs/ma-residence-en-main/api/public/init.php";
use  api\models\Request;
use  api\core\services\Route;

$request = new Request();
$method = $request->get("method");
$uri = $request->get("uri");

Route::dispatch("POST", "/api/login/bonjour");
Route::dispatch("GET", "/api/login/bonjour");
Route::dispatch("POST", "/api/login/bonjour");
Route::dispatch("POST", "/api/saucisse");
Route::dispatch('GET', '/../../../etc/passwd');
Route::dispatch('GET', 'javascript:alert(1)');
Route::dispatch('GET', 'data:text/html,<script>alert(1)</script>');
Route::dispatch('GET', '/dashboard/..%2F..%2F..%2Fetc%2Fpasswd');
Route::dispatch('GET', '////dashboard//syndic');
Route::dispatch('GET', '/dashboard/<script>alert(1)</script>');
Route::dispatch('GET', '/dashboard/%00');
Route::dispatch('POST', "/dashboard/' OR '1'='1");
Route::dispatch('POST', '/dashboard/; DROP TABLE users;--');
Route::dispatch('POST', '/%252e%252e/%252e%252e/etc/passwd');
Route::dispatch('GET', 'JAVASCRIPT:alert(1)');
Route::dispatch('GET', 'file:///etc/passwd');
Route::dispatch('POST', '/dashboard/' . str_repeat('a', 5000));
// Route::dispatch('DELETE', '/dashboard/syndic');
Route::dispatch('GET', "/dashboard/'\"><img src=x onerror=alert(1)>");
echo"Projet de compilation";
?>

