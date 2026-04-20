<?php

namespace api\core\services;
use api\core\middleware\Auth;


class Controller {
    public function __construct( ) {

        }

    // ==========================================
    // Get_datas
    // ==========================================

    public function data_dashboard($body) {
    }

    public function get_annonces($body){
    }

    public function get_devis() {
    } // Récupère les infos de l'utilisateur connecté

    // ==========================================
    // archives
    // ==========================================


    public function get_archives() {
    }

    public function archiver() {
    }



    // ==========================================
    //Connexion/creation
    // ==========================================
    public function login() {
    }

    public function signup($body) {
    }
    // ==========================================
    // Syndic
    // ==========================================
    public function devis_syndic($body) {
    }

    public function change_etat($body) {}

    public function change_prem_user($body) {} // ex: "change_etat"

    public function creation_espace($body) {} // ex: "change_prem_user"

    public function notificaiton($body) {}

    // ==========================================
    // SECTION ENTREPRISE
    // ==========================================

    public function appel_offre($body) {}

    public function devis_entrepise() {}

    // ==========================================
    // SECTION PROPRIÉTAIRE & RÉSIDENT
    // ==========================================

    public function vote($body) {}

    public function signaler_travaux($body) {}

//     public function getChargesProprietaire() {}


//
//     public function uploadDocument($file) {}

}