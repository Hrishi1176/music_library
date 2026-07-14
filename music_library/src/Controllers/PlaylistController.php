<?php
namespace Controllers;

use Core\Controller;
use Models\Playlist;

class PlaylistController extends Controller {
    public function index() {
        $this->requireLogin();
        $playlistModel = new Playlist();
        $playlists = $playlistModel->getUserPlaylists($_SESSION['user_id']);
        
        $msg = $_SESSION['flash_msg'] ?? '';
        unset($_SESSION['flash_msg']);
        
        $this->view('user/playlists', ['playlists' => $playlists, 'msg' => $msg]);
    }

    public function postCreate() {
        $this->requireLogin();
        $name = trim($_POST['name'] ?? '');
        if (!empty($name)) {
            $playlistModel = new Playlist();
            $playlistModel->create($_SESSION['user_id'], $name);
            $_SESSION['flash_msg'] = "<div class='alert alert-success'>Playlist created!</div>";
        }
        $this->redirect('/playlists');
    }

    public function delete($params) {
        $this->requireLogin();
        $playlistModel = new Playlist();
        $playlistModel->delete((int)$params['id'], $_SESSION['user_id']);
        $this->redirect('/playlists');
    }

    public function viewPlaylist($params) {
        $this->requireLogin();
        $playlistId = (int)$params['id'];
        
        $playlistModel = new Playlist();
        $playlist = $playlistModel->findById($playlistId);
        
        if (!$playlist || $playlist['user_id'] != $_SESSION['user_id']) {
            $this->redirect('/playlists'); // Unauthorized or not found
        }
        
        $songs = $playlistModel->getSongs($playlistId);
        $this->view('user/playlist_view', ['playlist' => $playlist, 'songs' => $songs]);
    }

    public function addSong($params) {
        $this->requireLogin();
        $playlistId = (int)$_POST['playlist_id'];
        $songId = (int)$params['id'];
        
        $playlistModel = new Playlist();
        $playlist = $playlistModel->findById($playlistId);
        
        if ($playlist && $playlist['user_id'] == $_SESSION['user_id']) {
            $playlistModel->addSong($playlistId, $songId);
        }
        $this->redirect('/');
    }

    public function removeSong($params) {
        $this->requireLogin();
        $playlistId = (int)$params['playlist_id'];
        $songId = (int)$params['song_id'];
        
        $playlistModel = new Playlist();
        $playlist = $playlistModel->findById($playlistId);
        
        if ($playlist && $playlist['user_id'] == $_SESSION['user_id']) {
            $playlistModel->removeSong($playlistId, $songId);
        }
        $this->redirect('/playlists/view/' . $playlistId);
    }
}
