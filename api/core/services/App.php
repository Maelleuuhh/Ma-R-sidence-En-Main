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
     * Méthode qui traite la demande de l'utilisateur.
     * Sinon un json avec l'erreur est renvoyé (code + message).
     */
    public function run()
        {
            $this->user = $this->auth->connection();
            // $var_dump();
            $router = new Router($this->request, $this->db, $this->user, $this->auth);
            $response = $router->dispatch();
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

?>
