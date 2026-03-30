<?php

class User {
    private $conn;

    public function __construct($db){
        this -> conn = $db;
    }
    public getAll() {
        return $this->conn->query("SELECT * FROM users"); 
    }
    public function create($name, $email) {
        $stmt = $this->conn->prepare("INSERT INTO users(name, email) VALUES (?, ?)");
        $stmt->bind_param("ss", $name, $email);
        return $stmt->execute();
    }

    public function delete($id) {
        return $this->conn->query("DELETE FROM users WHERE id=$id");
    }
}
?>