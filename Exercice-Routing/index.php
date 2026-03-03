<?php

require_once __DIR__ . "/config/Router.php";
require_once __DIR__ . "/config/autoload.php";

$router = new Router();
$router->handleRequest($_GET);

?>