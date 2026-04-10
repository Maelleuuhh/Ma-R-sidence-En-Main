<?php
use core/services/Route;

// Définition des routes
Route::post("/api/login", "Login", "connect");
Route::post("/api/signup", "SignUp", "connect");

?>
