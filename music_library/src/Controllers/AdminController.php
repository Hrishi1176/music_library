<?php
namespace Controllers;

use Core\Controller;
use Models\Song;
use Models\Artist;
use Models\Genre;
use Models\Album;
use Models\User;

class AdminController extends Controller {
    public function __construct() {
        $this->requireAdmin();
    }

    public function dashboard() {
        $songModel = new Song();
        $artistModel = new Artist();
        $genreModel = new Genre();
        $albumModel = new Album();

        $this->view('admin/dashboard', [
            'songsCount' => $songModel->count(),
            'artistsCount' => $artistModel->count(),
            'genresCount' => $genreModel->count(),
            'albumsCount' => $albumModel->count()
        ]);
    }

    // --- GENRES ---
    public function genres() {
        $genreModel = new Genre();
        $genres = $genreModel->getAll();
        $this->view('admin/genres', ['genres' => $genres]);
    }

    public function postGenre() {
        $genreModel = new Genre();
        $name = trim($_POST['genre_name'] ?? '');
        if (!empty($name)) {
            $genreModel->create($name);
        }
        $this->redirect('/admin/genres');
    }

    public function deleteGenre($params) {
        $genreModel = new Genre();
        $genreModel->delete((int)$params['id']);
        $this->redirect('/admin/genres');
    }

    // --- ARTISTS ---
    public function artists() {
        $artistModel = new Artist();
        $artists = $artistModel->getAll();
        $this->view('admin/artists', ['artists' => $artists]);
    }

    public function postArtist() {
        $artistModel = new Artist();
        $name = trim($_POST['artist_name'] ?? '');
        if (!empty($name)) {
            $artistModel->create($name);
        }
        $this->redirect('/admin/artists');
    }

    public function deleteArtist($params) {
        $artistModel = new Artist();
        $artistModel->delete((int)$params['id']);
        $this->redirect('/admin/artists');
    }

    // --- ALBUMS ---
    public function albums() {
        $albumModel = new Album();
        $artistModel = new Artist();
        $albums = $albumModel->getAll();
        $artists = $artistModel->getAll();
        $this->view('admin/albums', ['albums' => $albums, 'artists' => $artists]);
    }

    public function postAlbum() {
        $albumModel = new Album();
        $title = trim($_POST['title'] ?? '');
        $artist_id = (int)($_POST['artist_id'] ?? 0);
        $release_year = (int)($_POST['release_year'] ?? date('Y'));
        
        $cover_image = '';
        if (isset($_FILES['cover_image']) && $_FILES['cover_image']['error'] === UPLOAD_ERR_OK) {
            $cover_name = time() . '_album_' . basename($_FILES['cover_image']['name']);
            move_uploaded_file($_FILES['cover_image']['tmp_name'], APP_ROOT . '/public/uploads/covers/' . $cover_name);
            $cover_image = $cover_name;
        }

        if (!empty($title) && $artist_id > 0) {
            $albumModel->create($title, $artist_id, $release_year, $cover_image);
        }
        $this->redirect('/admin/albums');
    }

    public function deleteAlbum($params) {
        $albumModel = new Album();
        $albumModel->delete((int)$params['id']);
        $this->redirect('/admin/albums');
    }

    // --- SONGS ---
    public function songs() {
        $songModel = new Song();
        $songs = $songModel->getAllWithDetails();
        $this->view('admin/manage_songs', ['songs' => $songs]);
    }

    public function addSong() {
        $genreModel = new Genre();
        $artistModel = new Artist();
        $albumModel = new Album();
        
        $error = $_SESSION['add_song_error'] ?? '';
        unset($_SESSION['add_song_error']);
        
        $this->view('admin/add_song', [
            'genres' => $genreModel->getAll(),
            'artists' => $artistModel->getAll(),
            'albums' => $albumModel->getAll(),
            'error' => $error
        ]);
    }

    public function postSong() {
        $title = trim($_POST['title'] ?? '');
        $artist_id = (int)($_POST['artist_id'] ?? 0);
        $genre_id = (int)($_POST['genre_id'] ?? 0);
        $album_id = (int)($_POST['album_id'] ?? 0);
        $release_year = (int)($_POST['release_year'] ?? date('Y'));
        
        if ($album_id === 0) $album_id = null;
        
        $cover_image = '';
        $song_file = '';
        $error = '';

        // Check if POST was truncated due to post_max_size
        if (empty($_POST) && $_SERVER['CONTENT_LENGTH'] > 0) {
            $error = "The uploaded file is too large. It exceeds the post_max_size limit.";
        } else {
            if (isset($_FILES['cover_image']) && $_FILES['cover_image']['error'] === UPLOAD_ERR_OK) {
                $cover_name = time() . '_' . basename($_FILES['cover_image']['name']);
                move_uploaded_file($_FILES['cover_image']['tmp_name'], APP_ROOT . '/public/uploads/covers/' . $cover_name);
                $cover_image = $cover_name;
            }
            
            if (isset($_FILES['song_file'])) {
                if ($_FILES['song_file']['error'] === UPLOAD_ERR_OK) {
                    $song_name = time() . '_' . basename($_FILES['song_file']['name']);
                    if (move_uploaded_file($_FILES['song_file']['tmp_name'], APP_ROOT . '/public/uploads/songs/' . $song_name)) {
                        $song_file = $song_name;
                    } else {
                        $error = "Failed to move the uploaded MP3 file. Check directory permissions.";
                    }
                } elseif ($_FILES['song_file']['error'] === UPLOAD_ERR_INI_SIZE || $_FILES['song_file']['error'] === UPLOAD_ERR_FORM_SIZE) {
                    $error = "The uploaded MP3 file exceeds the upload_max_filesize limit (usually 2MB by default in XAMPP).";
                } elseif ($_FILES['song_file']['error'] !== UPLOAD_ERR_NO_FILE) {
                    $error = "Error uploading MP3 file. Error code: " . $_FILES['song_file']['error'];
                } else {
                    $error = "No MP3 file was uploaded.";
                }
            } else {
                $error = "MP3 file field is missing.";
            }
        }

        if (empty($error) && !empty($title) && $artist_id > 0 && $genre_id > 0 && !empty($song_file)) {
            $songModel = new Song();
            $songModel->create([
                'title' => $title, 'artist_id' => $artist_id, 'genre_id' => $genre_id,
                'album_id' => $album_id, 'release_year' => $release_year, 'cover_image' => $cover_image, 'song_file' => $song_file
            ]);
            $this->redirect('/admin/songs');
        } else {
            if (empty($error)) {
                $error = "Please fill in all required fields.";
            }
            // Use session to flash error since we are redirecting
            $_SESSION['add_song_error'] = $error;
            $this->redirect('/admin/songs/add');
        }
    }

    public function editSong($params) {
        $id = (int)$params['id'];
        $songModel = new Song();
        $song = $songModel->findById($id);
        
        $genreModel = new Genre();
        $artistModel = new Artist();
        $albumModel = new Album();
        $this->view('admin/edit_song', [
            'song' => $song,
            'genres' => $genreModel->getAll(),
            'artists' => $artistModel->getAll(),
            'albums' => $albumModel->getAll()
        ]);
    }

    public function postEditSong($params) {
        $id = (int)$params['id'];
        $title = trim($_POST['title'] ?? '');
        $artist_id = (int)($_POST['artist_id'] ?? 0);
        $genre_id = (int)($_POST['genre_id'] ?? 0);
        $album_id = (int)($_POST['album_id'] ?? 0);
        $release_year = (int)($_POST['release_year'] ?? date('Y'));
        
        if ($album_id === 0) $album_id = null;

        if (!empty($title) && $artist_id > 0 && $genre_id > 0) {
            $songModel = new Song();
            $songModel->update($id, [
                'title' => $title, 'artist_id' => $artist_id, 'genre_id' => $genre_id,
                'album_id' => $album_id, 'release_year' => $release_year
            ]);
        }
        $this->redirect('/admin/songs');
    }

    public function deleteSong($params) {
        $id = (int)$params['id'];
        $songModel = new Song();
        $song = $songModel->findById($id);
        
        if ($song) {
            if (!empty($song['cover_image']) && file_exists(APP_ROOT . '/public/uploads/covers/' . $song['cover_image'])) {
                unlink(APP_ROOT . '/public/uploads/covers/' . $song['cover_image']);
            }
            if (!empty($song['song_file']) && file_exists(APP_ROOT . '/public/uploads/songs/' . $song['song_file'])) {
                unlink(APP_ROOT . '/public/uploads/songs/' . $song['song_file']);
            }
            $songModel->delete($id);
        }
        $this->redirect('/admin/songs');
    }

    // --- USERS ---
    public function users() {
        $userModel = new User();
        $users = $userModel->getAllUsers();
        $this->view('admin/users', ['users' => $users]);
    }

    public function deleteUser($params) {
        $id = (int)$params['id'];
        $userModel = new User();
        $userModel->deleteUser($id);
        $this->redirect('/admin/users');
    }
}
