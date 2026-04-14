<?php

require_once "init.php";
use core\models\Request;
use core\database\config\Database;
use core\routes\checking\Router;

class Index
{
    private Request $request;
    private Database $db;

    // Construct
    public function __construct()
    {
        $this->request = new Request();
        $this->db = new Database("");
    }


    // Methods
    public function start()
    {
        if ($this->db->setDB() !== 0) {
            die("Error : Database Access failed.");
        }
    }
}

// === Launching ===
echo"1";
$Requete= new Request();
$Route=new Router("/");
echo"soucis après";
$Route->match();


// var_dump($Requete);

echo"2";


$index = new Index();



//$index->start();

?>
