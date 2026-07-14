<?php
namespace Models;

use Core\Model;

class Artist extends Model {
    public function getAll() {
        return $this->pdo->query("SELECT * FROM artists ORDER BY artist_name ASC")->fetchAll();
    }

    public function create($name) {
        $stmt = $this->pdo->prepare("INSERT INTO artists (artist_name) VALUES (?)");
        return $stmt->execute([$name]);
    }

    public function delete($id) {
        $stmt = $this->pdo->prepare("DELETE FROM artists WHERE artist_id = ?");
        return $stmt->execute([$id]);
    }
    
    public function count() {
        return $this->pdo->query("SELECT COUNT(*) FROM artists")->fetchColumn();
    }
}
