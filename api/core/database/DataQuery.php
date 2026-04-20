<?php

namespace api\core\database\DataQuery;

// Uses
use api\core\database\Database;
use api\core\database\QueryBuilder;


class DataQuery {

    Database $db;

    public function __construct(string $dbName) {
        $this->db = new Database($dbName);
        $this->db->setDb();
    }

    // Classiques


    // Cookies
    public function setSession(string $userId, string $token, string $validity) {
        return $this->db->send(
                "UPDATE Sessions
                SET session = :token, validity = :validity
                WHERE user_id = :user_id",
                [
                    ':token' => $token,
                    ':user_id' => $userId,
                    ':validity' => $validity,
                ]
            );
    }

    public function getTokenValidity(string $token) {
        $query = QueryBuilder::select("validity")
        ->from("Sessions")
        ->where("session = :token", [":token" => $token])
        ->limit(1);

        return $this->db->fetch(
            $query->getSql(),
            $query->getParams(),
        )
    }
}

?>