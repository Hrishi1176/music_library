<?php
namespace Controllers;

use Core\Controller;
use Models\Song;

class HomeController extends Controller {
    public function index() {
        $songModel = new Song();
        $recentSongs = $songModel->getRecent(12);
        $popularSongs = $songModel->getMostPlayed(6);
        
        $playlists = [];
        if ($this->isLoggedIn()) {
            $playlistModel = new \Models\Playlist();
            $playlists = $playlistModel->getUserPlaylists($_SESSION['user_id']);
        }
        
        $this->view('home/index', [
            'recentSongs' => $recentSongs,
            'popularSongs' => $popularSongs,
            'playlists' => $playlists
        ]);
    }

    public function search() {
        $q = trim($_GET['q'] ?? '');
        $results = [];
        if (!empty($q)) {
            $songModel = new Song();
            $results = $songModel->search($q);
        }
        
        $playlists = [];
        if ($this->isLoggedIn()) {
            $playlistModel = new \Models\Playlist();
            $playlists = $playlistModel->getUserPlaylists($_SESSION['user_id']);
        }
        
        $this->view('home/search', [
            'q' => $q,
            'results' => $results,
            'playlists' => $playlists
        ]);
    }

    public function download($params) {
        $id = (int)$params['id'];
        $songModel = new Song();
        $song = $songModel->findById($id);
        
        if ($song && !empty($song['song_file'])) {
            $filepath = APP_ROOT . '/public/uploads/songs/' . $song['song_file'];
            if (file_exists($filepath)) {
                $songModel->incrementDownload($id);
                
                header('Content-Description: File Transfer');
                header('Content-Type: audio/mpeg');
                header('Content-Disposition: attachment; filename="' . basename($filepath) . '"');
                header('Expires: 0');
                header('Cache-Control: must-revalidate');
                header('Pragma: public');
                header('Content-Length: ' . filesize($filepath));
                readfile($filepath);
                exit;
            }
        }
        
        // Handle 404
        http_response_code(404);
        echo "File not found.";
    }
    
    // AJAX Endpoint for Play Tracking
    public function playTrack($params) {
        $id = (int)$params['id'];
        $songModel = new Song();
        $songModel->incrementPlay($id);
        
        header('Content-Type: application/json');
        echo json_encode(['status' => 'success', 'song_id' => $id]);
    }
}
