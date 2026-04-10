<?php

// === Required ===
require_once __DIR__ . "init.php";
// ===============

$request = new Request();
$method = $request->get("method");
$uri = $request->get("uri");

Route::dispatch($method, $uri);

?>
