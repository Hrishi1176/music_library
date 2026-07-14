<?php
namespace Models;

use Core\Model;

class Admin extends Model {
    public function findByUsername($username) {
        $stmt = $this->pdo->prepare("SELECT * FROM admin WHERE username = ?");
        $stmt->execute([$username]);
        return $stmt->fetch();
    }
    
    // Only one admin realistically, but just in case
    public function updatePassword($id, $newPassword) {
        $hash = password_hash($newPassword, PASSWORD_DEFAULT);
        $stmt = $this->pdo->prepare("UPDATE admin SET password = ? WHERE admin_id = ?");
        return $stmt->execute([$hash, $id]);
    }
}
