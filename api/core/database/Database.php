<?php

namespace core\database;

use PDO;
use PDOException;

/**
 * Classe Database — Gestion de la connexion et des requêtes PDO.
 *
 * Initialise la connexion à la base de données MySQL.
 * Fournit les méthodes de lecture (fetch, fetchAll) et d'écriture (send).
 */

class Database
{
    private PDO $db;
    private string $dbName;
    private string $dbms;
    private string $serverName;
    private string $username;
    private string $password;

    // Construct
    public function __construct(string $newDbName)
    {
        $this->dbName = $newDbName;
        $this->dbms = "mysql";
        $this->serverName = "localhost";
        $this->username = "root";
        $this->password = "";
    }

    // GETTERS
    public function getDb(): PDO
    {
        return $this->db;
    }

    // SETTERS
    public function setDB(): int
    {
        $state = 0;
        try {
            $dsn =
                $this->dbms .
                ":host=" .
                $this->serverName .
                ";dbname=" .
                $this->dbName .
                ";charset=utf8mb4";

            $this->db = new PDO($dsn, $this->username, $this->password);
            $this->db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

            $state = 0;
        } catch (PDOException $dbError) {
            $state = 1;
            // debug
            die(json_encode([
                'success' => false,
                'error'   => 'Connexion BDD échouée : ' . $dbError->getMessage()
            ]));
            //

        }
        return $state;
    }

    // Methods
    public function fetch($requete, array $params = [])
    {
        try {
            if (empty($params)) {
                $stmt = $this->db->query($requete);
            } else {
                $stmt = $this->db->prepare($requete);
                $stmt->execute($params);
            }
            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            die("Error: SQL request failed : " . $e->getMessage());
        }
    }

    public function fetchAll($requete, array $params = [])
    {
        try {
            if (empty($params)) {
                $stmt = $this->db->query($requete);
            } else {
                $stmt = $this->db->prepare($requete);
                $stmt->execute($params);
            }
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            die("Error: SQL request failed (All): " . $e->getMessage());
        }
    }
    // public static function exec(string $sql, array $params = []): bool {
    //     return self::prepare($sql, $params)->rowCount() > 0;
    // }
    public function send(string $requete, array $params = []): bool
    {
        try {
            $stmt = $this->db->prepare($requete);
            $stmt->execute($params);

            return $stmt->rowCount() > 0;
        } catch (PDOException $e) {
            die("Error: SQL request failed (send): " . $e->getMessage());
        }
    }

    public function lastInsertId(): int
    {
        return (int) $this->db->lastInsertId();
    }
}
