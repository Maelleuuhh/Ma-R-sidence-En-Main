<?php
// ==================================================
header("Content-Type: application/json");

require_once __DIR__ . "/../vendor/autoload.php";

// Dev mode
use core\middleware\Error;

Error::reporting();
// ==================================================

use core\services\App;

$app = new App();
$app->run();
