<?php

namespace middleware\Auth;
use ..\models\Request;
use ..\models\Cookie;


class Auth {
    public function __construct() { #La création de auth ->ouverture du site avec Index/init? on pourrait passer l'info de Session dans le constructeur?
        this->Session=Cookie::get("Session"); #si null -> get cookie ?
    }

}


?>


