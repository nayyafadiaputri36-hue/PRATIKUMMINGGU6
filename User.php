<?php
class User {
    private $conn;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function login($username, $password) {
        if($username == "admin" && $password == "123") {
            return true;
        }
        return false;
    }
}
?>