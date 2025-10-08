<?php
// File: smart-hospital/models/User.php

class User {
    private $db;

    public function __construct() {
        $this->db = getDB();
    }

    public function create($data) {
        $sql = "INSERT INTO users (name, email, phone, password_hash, role) VALUES (?, ?, ?, ?, 'patient')";
        
        $this->db->query($sql, [
            $data['name'],
            $data['email'],
            $data['phone'],
            password_hash($data['password'], PASSWORD_DEFAULT)
        ]);
        
        return $this->db->lastInsertId();
    }

    public function getByEmail($email) {
        return $this->db->fetch("SELECT * FROM users WHERE email = ?", [$email]);
    }

    public function getByEmailOrPhone($identifier) {
        return $this->db->fetch("SELECT * FROM users WHERE email = ? OR phone = ?", [$identifier, $identifier]);
    }

    public function verifyPassword($password, $hash) {
        return password_verify($password, $hash);
    }
}

