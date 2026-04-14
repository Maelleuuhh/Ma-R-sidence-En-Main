<?php

namespace core\routes\checking;

class Router{
    private string $uri;
    private array $routes;
    private string $method;

    public function __construct($uri)
    {
    $this->uri=$uri;
    $this->routes = require __DIR__ . "/../route_set/route_map.php";
    $this->method=$_SERVER['REQUEST_METHOD'];
    }

    public function match()
    {
        if (isset($this->routes[$this->method][$this->uri])) {
            var_dump($this->routes[$this->method][$this->uri]);
            return;

        }
        else{
            echo"404";

        }
    }



?>

