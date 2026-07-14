<?php
namespace Models;

use Core\Model;

class Playlist extends Model {
    public function getUserPlaylists($userId) {
        $stmt = $this->pdo->prepare("SELECT * FROM playlists WHERE user_id = ? ORDER BY created_at DESC");
        $stmt->execute([$userId]);
        return $stmt->fetchAll();
    }

    public function create($userId, $name) {
        $stmt = $this->pdo->prepare("INSERT INTO playlists (user_id, name) VALUES (?, ?)");
        $stmt->execute([$userId, $name]);
        return $this->pdo->lastInsertId();
    }

    public function findById($playlistId) {
        $stmt = $this->pdo->prepare("SELECT * FROM playlists WHERE playlist_id = ?");
        $stmt->execute([$playlistId]);
        return $stmt->fetch();
    }

    public function delete($playlistId, $userId) {
        // Ensure the user owns the playlist
        $stmt = $this->pdo->prepare("DELETE FROM playlists WHERE playlist_id = ? AND user_id = ?");
        return $stmt->execute([$playlistId, $userId]);
    }

    public function getSongs($playlistId) {
        $stmt = $this->pdo->prepare("
            SELECT s.*, a.artist_name 
            FROM playlist_songs ps
            JOIN songs s ON ps.song_id = s.song_id
            LEFT JOIN artists a ON s.artist_id = a.artist_id
            WHERE ps.playlist_id = ?
            ORDER BY ps.added_at ASC
        ");
        $stmt->execute([$playlistId]);
        return $stmt->fetchAll();
    }

    public function addSong($playlistId, $songId) {
        // Check if already exists
        $stmt = $this->pdo->prepare("SELECT * FROM playlist_songs WHERE playlist_id = ? AND song_id = ?");
        $stmt->execute([$playlistId, $songId]);
        if ($stmt->fetch()) {
            return false; // Already in playlist
        }
        
        $stmt = $this->pdo->prepare("INSERT INTO playlist_songs (playlist_id, song_id) VALUES (?, ?)");
        return $stmt->execute([$playlistId, $songId]);
    }

    public function removeSong($playlistId, $songId) {
        $stmt = $this->pdo->prepare("DELETE FROM playlist_songs WHERE playlist_id = ? AND song_id = ?");
        return $stmt->execute([$playlistId, $songId]);
    }
}
