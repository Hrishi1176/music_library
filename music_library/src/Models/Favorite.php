<?php
namespace Models;

use Core\Model;

class Favorite extends Model {
    public function getUserFavorites($userId) {
        $query = "SELECT s.*, a.artist_name 
                  FROM favorites f 
                  JOIN songs s ON f.song_id = s.song_id 
                  LEFT JOIN artists a ON s.artist_id = a.artist_id
                  WHERE f.user_id = ?
                  ORDER BY f.favorite_id DESC";
        $stmt = $this->pdo->prepare($query);
        $stmt->execute([$userId]);
        return $stmt->fetchAll();
    }

    public function isFavorited($userId, $songId) {
        $stmt = $this->pdo->prepare("SELECT favorite_id FROM favorites WHERE user_id = ? AND song_id = ?");
        $stmt->execute([$userId, $songId]);
        return $stmt->fetch() !== false;
    }

    public function add($userId, $songId) {
        if (!$this->isFavorited($userId, $songId)) {
            $stmt = $this->pdo->prepare("INSERT INTO favorites (user_id, song_id) VALUES (?, ?)");
            return $stmt->execute([$userId, $songId]);
        }
        return false;
    }

    public function remove($userId, $songId) {
        $stmt = $this->pdo->prepare("DELETE FROM favorites WHERE user_id = ? AND song_id = ?");
        return $stmt->execute([$userId, $songId]);
    }
}
