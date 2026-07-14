<?php
namespace Models;

use Core\Model;

class Album extends Model {
    public function getAll() {
        return $this->pdo->query("SELECT a.*, ar.artist_name FROM albums a LEFT JOIN artists ar ON a.artist_id = ar.artist_id ORDER BY a.title ASC")->fetchAll();
    }

    public function create($title, $artist_id, $release_year, $cover_image) {
        $stmt = $this->pdo->prepare("INSERT INTO albums (title, artist_id, release_year, cover_image) VALUES (?, ?, ?, ?)");
        return $stmt->execute([$title, $artist_id, $release_year, $cover_image]);
    }

    public function findById($id) {
        $stmt = $this->pdo->prepare("SELECT * FROM albums WHERE album_id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function delete($id) {
        $stmt = $this->pdo->prepare("DELETE FROM albums WHERE album_id = ?");
        return $stmt->execute([$id]);
    }
    
    public function count() {
        return $this->pdo->query("SELECT COUNT(*) FROM albums")->fetchColumn();
    }
}
