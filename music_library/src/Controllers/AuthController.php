<?php
namespace Controllers;

use Core\Controller;
use Models\User;
use Models\Admin;

class AuthController extends Controller {
    // ---- USER AUTH ----
    public function login() {
        if ($this->isLoggedIn()) {
            $this->redirect('/');
        }
        $this->view('auth/login');
    }

    public function postLogin() {
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        $error = '';
        
        if (empty($email) || empty($password)) {
            $error = 'Both fields are required.';
        } else {
            $userModel = new User();
            $user = $userModel->findByEmail($email);
            
            if ($user && password_verify($password, $user['password'])) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['name'] = $user['name'];
                $this->redirect('/');
            } else {
                $error = 'Invalid email or password.';
            }
        }
        
        $this->view('auth/login', ['error' => $error, 'email' => $email]);
    }

    public function register() {
        if ($this->isLoggedIn()) {
            $this->redirect('/');
        }
        $this->view('auth/register');
    }

    public function postRegister() {
        $name = trim($_POST['name'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        
        $error = '';
        $success = '';
        
        if (empty($name) || empty($email) || empty($password)) {
            $error = 'All fields are required.';
        } else {
            $userModel = new User();
            if ($userModel->findByEmail($email)) {
                $error = 'Email is already registered.';
            } else {
                if ($userModel->create($name, $email, $password)) {
                    $success = 'Registration successful. You can now login.';
                } else {
                    $error = 'Something went wrong.';
                }
            }
        }
        
        $this->view('auth/register', [
            'error' => $error, 
            'success' => $success,
            'name' => $name,
            'email' => $email
        ]);
    }

    // ---- ADMIN AUTH ----
    public function adminLogin() {
        if ($this->isAdmin()) {
            $this->redirect('/admin');
        }
        $this->view('auth/admin_login');
    }

    public function postAdminLogin() {
        $username = trim($_POST['username'] ?? '');
        $password = $_POST['password'] ?? '';
        $error = '';
        
        if (empty($username) || empty($password)) {
            $error = 'Both fields are required.';
        } else {
            $adminModel = new Admin();
            $admin = $adminModel->findByUsername($username);
            
            if ($admin && password_verify($password, $admin['password'])) {
                $_SESSION['admin_id'] = $admin['admin_id'];
                $_SESSION['role'] = 'admin';
                $this->redirect('/admin');
            } else {
                $error = 'Invalid admin credentials.';
            }
        }
        
        $this->view('auth/admin_login', ['error' => $error, 'username' => $username]);
    }

    public function logout() {
        $isAdmin = $this->isAdmin();
        session_destroy();
        if ($isAdmin) {
            $this->redirect('/admin/login');
        } else {
            $this->redirect('/login');
        }
    }
}
