<?php
namespace Core;

abstract class Controller {
    protected function view($view, $data = []) {
        extract($data);
        ob_start();
        require APP_ROOT . "/src/Views/$view.php";
        $content = ob_get_clean();
        
        if (strpos($view, 'admin/') === 0) {
            require APP_ROOT . "/src/Views/layouts/admin.php";
        } else {
            require APP_ROOT . "/src/Views/layouts/main.php";
        }
    }

    protected function redirect($url) {
        header("Location: " . BASE_URL . $url);
        exit();
    }

    protected function isLoggedIn() {
        return isset($_SESSION['user_id']);
    }

    protected function isAdmin() {
        return isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
    }

    protected function requireLogin() {
        if (!$this->isLoggedIn()) {
            $this->redirect('/login');
        }
    }

    protected function requireAdmin() {
        if (!$this->isAdmin()) {
            $this->redirect('/');
        }
    }
}
