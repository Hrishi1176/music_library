<?php
namespace Models;

use Core\Model;

class Song extends Model {
    public function getRecent($limit = 12) {
        $stmt = $this->pdo->prepare("
            SELECT s.*, a.artist_name 
            FROM songs s 
            LEFT JOIN artists a ON s.artist_id = a.artist_id 
            ORDER BY s.created_at DESC LIMIT " . (int)$limit);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function getMostPlayed($limit = 6) {
        $stmt = $this->pdo->prepare("
            SELECT s.*, a.artist_name 
            FROM songs s 
            LEFT JOIN artists a ON s.artist_id = a.artist_id 
            ORDER BY s.play_count DESC LIMIT " . (int)$limit);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function search($term) {
        $stmt = $this->pdo->prepare("
            SELECT s.*, a.artist_name, g.genre_name, al.title as album_title
            FROM songs s 
            LEFT JOIN artists a ON s.artist_id = a.artist_id
            LEFT JOIN genres g ON s.genre_id = g.genre_id
            LEFT JOIN albums al ON s.album_id = al.album_id
            WHERE s.title LIKE ? OR a.artist_name LIKE ? OR al.title LIKE ? OR g.genre_name LIKE ?
            ORDER BY s.created_at DESC
        ");
        $like = '%' . $term . '%';
        $stmt->execute([$like, $like, $like, $like]);
        return $stmt->fetchAll();
    }

    public function findById($id) {
        $stmt = $this->pdo->prepare("SELECT * FROM songs WHERE song_id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function incrementDownload($id) {
        $stmt = $this->pdo->prepare("UPDATE songs SET downloads = downloads + 1 WHERE song_id = ?");
        return $stmt->execute([$id]);
    }
    
    public function incrementPlay($id) {
        $stmt = $this->pdo->prepare("UPDATE songs SET play_count = play_count + 1 WHERE song_id = ?");
        return $stmt->execute([$id]);
    }

    public function getAllWithDetails() {
        $query = "SELECT s.*, a.artist_name, g.genre_name, al.title as album_title
                  FROM songs s 
                  LEFT JOIN artists a ON s.artist_id = a.artist_id
                  LEFT JOIN genres g ON s.genre_id = g.genre_id
                  LEFT JOIN albums al ON s.album_id = al.album_id
                  ORDER BY s.created_at DESC";
        return $this->pdo->query($query)->fetchAll();
    }

    public function create($data) {
        $stmt = $this->pdo->prepare("INSERT INTO songs (title, artist_id, genre_id, album_id, release_year, cover_image, song_file) VALUES (?, ?, ?, ?, ?, ?, ?)");
        return $stmt->execute([
            $data['title'], $data['artist_id'], $data['genre_id'], 
            $data['album_id'], $data['release_year'], $data['cover_image'], $data['song_file']
        ]);
    }

    public function update($id, $data) {
        $stmt = $this->pdo->prepare("UPDATE songs SET title = ?, artist_id = ?, genre_id = ?, album_id = ?, release_year = ? WHERE song_id = ?");
        return $stmt->execute([
            $data['title'], $data['artist_id'], $data['genre_id'], 
            $data['album_id'], $data['release_year'], $id
        ]);
    }

    public function delete($id) {
        $stmt = $this->pdo->prepare("DELETE FROM songs WHERE song_id = ?");
        return $stmt->execute([$id]);
    }
    
    public function count() {
        return $this->pdo->query("SELECT COUNT(*) FROM songs")->fetchColumn();
    }
}
