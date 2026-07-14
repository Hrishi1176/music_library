<?php
namespace Models;

use Core\Model;

class Genre extends Model {
    public function getAll() {
        return $this->pdo->query("SELECT * FROM genres ORDER BY genre_name ASC")->fetchAll();
    }

    public function create($name) {
        $stmt = $this->pdo->prepare("INSERT INTO genres (genre_name) VALUES (?)");
        return $stmt->execute([$name]);
    }

    public function delete($id) {
        $stmt = $this->pdo->prepare("DELETE FROM genres WHERE genre_id = ?");
        return $stmt->execute([$id]);
    }
    
    public function count() {
        return $this->pdo->query("SELECT COUNT(*) FROM genres")->fetchColumn();
    }
}
