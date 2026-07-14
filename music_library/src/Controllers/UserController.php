<?php
namespace Controllers;

use Core\Controller;
use Models\User;
use Models\Favorite;

class UserController extends Controller {
    public function profile() {
        $this->requireLogin();
        $userModel = new User();
        $user = $userModel->findById($_SESSION['user_id']);
        $this->view('user/profile', ['user' => $user]);
    }

    public function updateProfile() {
        $this->requireLogin();
        $name = trim($_POST['name'] ?? '');
        $error = '';
        $success = '';
        
        $userModel = new User();
        $user = $userModel->findById($_SESSION['user_id']);
        
        if (!empty($name)) {
            if ($userModel->updateProfile($_SESSION['user_id'], $name)) {
                $success = "Profile updated successfully.";
                $_SESSION['name'] = $name;
                $user['name'] = $name; // Update local for view
            } else {
                $error = "Failed to update profile.";
            }
        } else {
            $error = "Name cannot be empty.";
        }
        
        $this->view('user/profile', [
            'user' => $user,
            'error' => $error,
            'success' => $success
        ]);
    }

    public function favorites() {
        $this->requireLogin();
        $favModel = new Favorite();
        $favorites = $favModel->getUserFavorites($_SESSION['user_id']);
        
        $msg = $_SESSION['flash_msg'] ?? '';
        unset($_SESSION['flash_msg']);
        
        $this->view('user/favorites', ['favorites' => $favorites, 'msg' => $msg]);
    }

    public function addFavorite($params) {
        $this->requireLogin();
        $favModel = new Favorite();
        if ($favModel->add($_SESSION['user_id'], (int)$params['id'])) {
            $_SESSION['flash_msg'] = "<div class='alert alert-success'>Song added to favorites.</div>";
        } else {
            $_SESSION['flash_msg'] = "<div class='alert alert-info'>Song is already in your favorites.</div>";
        }
        $this->redirect('/favorites');
    }

    public function removeFavorite($params) {
        $this->requireLogin();
        $favModel = new Favorite();
        if ($favModel->remove($_SESSION['user_id'], (int)$params['id'])) {
            $_SESSION['flash_msg'] = "<div class='alert alert-success'>Song removed from favorites.</div>";
        }
        $this->redirect('/favorites');
    }
}
