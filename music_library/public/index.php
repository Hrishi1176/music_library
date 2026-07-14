<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();
// Basic Autoloader for namespace mapping to directories
spl_autoload_register(function ($class) {
    $prefix = '';
    $base_dir = __DIR__ . '/../src/';
    $len = strlen($prefix);
    if (strncmp($prefix, $class, $len) !== 0) {
        return;
    }
    $relative_class = substr($class, $len);
    $file = $base_dir . str_replace('\\', '/', $relative_class) . '.php';
    if (file_exists($file)) {
        require $file;
    }
});

require_once __DIR__ . '/../config/config.php';

use Core\Router;

$router = new Router();

// Define routes
// Home
$router->add('GET', '/', 'HomeController', 'index');
$router->add('GET', '/search', 'HomeController', 'search');
$router->add('GET', '/download/{id}', 'HomeController', 'download');
$router->add('POST', '/play/{id}', 'HomeController', 'playTrack'); // AJAX

// Auth (User)
$router->add('GET', '/login', 'AuthController', 'login');
$router->add('POST', '/login', 'AuthController', 'postLogin');
$router->add('GET', '/register', 'AuthController', 'register');
$router->add('POST', '/register', 'AuthController', 'postRegister');
$router->add('GET', '/logout', 'AuthController', 'logout');

// Auth (Admin)
$router->add('GET', '/admin/login', 'AuthController', 'adminLogin');
$router->add('POST', '/admin/login', 'AuthController', 'postAdminLogin');

// User profile & favorites
$router->add('GET', '/profile', 'UserController', 'profile');
$router->add('POST', '/profile', 'UserController', 'updateProfile');
$router->add('GET', '/favorites', 'UserController', 'favorites');
$router->add('GET', '/favorites/add/{id}', 'UserController', 'addFavorite');
$router->add('GET', '/favorites/remove/{id}', 'UserController', 'removeFavorite');

// Playlists
$router->add('GET', '/playlists', 'PlaylistController', 'index');
$router->add('POST', '/playlists/create', 'PlaylistController', 'postCreate');
$router->add('GET', '/playlists/delete/{id}', 'PlaylistController', 'delete');
$router->add('GET', '/playlists/view/{id}', 'PlaylistController', 'viewPlaylist');
$router->add('POST', '/playlists/add/{id}', 'PlaylistController', 'addSong');
$router->add('GET', '/playlists/{playlist_id}/remove/{song_id}', 'PlaylistController', 'removeSong');

// Admin Dashboard
$router->add('GET', '/admin', 'AdminController', 'dashboard');

// Admin Genres
$router->add('GET', '/admin/genres', 'AdminController', 'genres');
$router->add('POST', '/admin/genres', 'AdminController', 'postGenre');
$router->add('GET', '/admin/genres/delete/{id}', 'AdminController', 'deleteGenre');

// Admin Artists
$router->add('GET', '/admin/artists', 'AdminController', 'artists');
$router->add('POST', '/admin/artists', 'AdminController', 'postArtist');
$router->add('GET', '/admin/artists/delete/{id}', 'AdminController', 'deleteArtist');

// Admin Albums
$router->add('GET', '/admin/albums', 'AdminController', 'albums');
$router->add('POST', '/admin/albums', 'AdminController', 'postAlbum');
$router->add('GET', '/admin/albums/delete/{id}', 'AdminController', 'deleteAlbum');

// Admin Songs
$router->add('GET', '/admin/songs', 'AdminController', 'songs');
$router->add('GET', '/admin/songs/add', 'AdminController', 'addSong');
$router->add('POST', '/admin/songs/add', 'AdminController', 'postSong');
$router->add('GET', '/admin/songs/edit/{id}', 'AdminController', 'editSong');
$router->add('POST', '/admin/songs/edit/{id}', 'AdminController', 'postEditSong');
$router->add('GET', '/admin/songs/delete/{id}', 'AdminController', 'deleteSong');

// Admin Users
$router->add('GET', '/admin/users', 'AdminController', 'users');
$router->add('GET', '/admin/users/delete/{id}', 'AdminController', 'deleteUser');

// Dispatch
$router->dispatch($_SERVER['REQUEST_URI'], $_SERVER['REQUEST_METHOD']);
