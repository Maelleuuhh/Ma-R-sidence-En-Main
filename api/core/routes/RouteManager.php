<?php

namespace core\routes;
use core\database\query\DataQueryBuilder;
use \checking\AccessManager;
use \checking\Router;


// appelle Dataquerry=> lis router et accesmanager et comapare+renvoie un result
class RouteManager{
    private string $uri;
    private string $Session=1;
    private object $AccessManager;
    private object $Router;

    public function __construct()
    {
    this->$uri=$uri;
    this->$Router =new $Routeur($uri);
    this->$Session=1//ici appeller une methode pour avoir les datas de la DB avec le token
    this->$AccessManager= new AccessManager($uri);

    }






//     public function loadController($response) {
//         $status = $response['status'];
//         if ($status === 202) {
//             $result = $response['result'];
//             list($controller, $action) = explode('@', $result['handler']);
//             $ctrl = new $controller();
//             $params = $result['params'] ?? [];
//             call_user_func_array([$ctrl, $action], $params);
//         } else {
//             $this->err_ctrl->load(
//                     [
//                         'error' => $status,
//                         'lang' => $this->user->lang,
//                     ]
//             );
//         }
    }
}





}

















?>