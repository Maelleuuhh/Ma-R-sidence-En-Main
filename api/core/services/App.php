<?php

namespace core\services;

// Uses
use core\models\Request;
use core\models\Cookie;
use core\services\Auth;
use core\models\User;
use core\database\DataQuery;
use core\middleware\Json;

/**
 * Application qui centralise la logique Auth -> Router -> action.
 */
class App
{
    private Request $request;
    private Cookie $cookie;
    private User $user;
    private Auth $auth;
    private ?DataQuery $db = null;

    /**
     * Constructeur qui initialise le traitement de la requête.
     */
    public function __construct()
    {
        $this->request = new Request();
        $this->cookie = new Cookie($this->request->get("session"));
        $this->db = new DataQuery("maresidenceenmain");
        $this->auth = new Auth($this->db, $this->cookie);
    }


    /**
     * Point d'entrée de chaque requête HTTP.
     * 
     * Pipeline :
     *  1. connection()  — vérifie le cookie de session et hydrate le User
     *  2. Router        — détermine la route et exécute l'action
     *  3. Json::send()  — sérialise et envoie la réponse JSON au client
     */
    public function run(): void
    {
        $this->user = $this->auth->connection();
        $router     = new Router($this->request, $this->db, $this->user, $this->auth);
        $response   = $router->dispatch();
        Json::send($response);
    }


    /**
     * Méthode de débug pour tester le backend en développement.
     */
    public function debug()
    {
        echo date("Y-d-m h:i:s") . "<br><br>";
        $this->user->showInfo();
        echo "<br>SUGAR BRIOCHE !";
    }
}
