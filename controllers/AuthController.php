<?php
/**
 * CIS324 Web Engineering - AuthController
 * Handles Authentication, Registration, Session Hardening (Fixation/Hijacking defense), and RBAC routing.
 */

require_once __DIR__ . '/../models/User.php';
require_once __DIR__ . '/../helpers/functions.php';

class AuthController {
    private User $userModel;

    public function __construct() {
        $this->userModel = new User();
    }

    /**
     * Renders Login View
     */
    public function showLogin(): void {
        if (is_authenticated()) {
            redirect(is_admin() ? 'index.php?page=admin' : 'index.php?page=home');
        }

        $pageTitle = 'Sign In - Fashion Store';
        require __DIR__ . '/../views/auth/login.php';
    }

    /**
     * Processes customer/admin authentication
     */
    public function login(): void {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect('index.php?page=login');
        }

        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';

        // Validation
        if (empty($email) || empty($password)) {
            set_flash('danger', 'Please provide both email and password.');
            redirect('index.php?page=login');
        }

        $user = $this->userModel->findByEmail($email);

        if (!$user || !User::verifyPassword($password, $user['password_hash'])) {
            set_flash('danger', 'Invalid email or password. Please try again.');
            redirect('index.php?page=login');
        }

        // SESSION HARDENING: Regenerate session ID upon privilege elevation (Fixation defense)
        session_regenerate_id(true);

        $_SESSION['user'] = [
            'id'    => (int)$user['id'],
            'name'  => $user['name'],
            'email' => $user['email'],
            'phone' => $user['phone'],
            'role'  => $user['role']
        ];

        set_flash('success', "Welcome back, <strong>" . e($user['name']) . "</strong>!");

        // RBAC Redirection
        if ($user['role'] === 'admin') {
            redirect('index.php?page=admin');
        } else {
            redirect('index.php?page=home');
        }
    }

    /**
     * Renders Registration View
     */
    public function showRegister(): void {
        if (is_authenticated()) {
            redirect('index.php?page=home');
        }

        $pageTitle = 'Create Account - Fashion Store';
        require __DIR__ . '/../views/auth/register.php';
    }

    /**
     * Handles account creation with strict server-side validation
     */
    public function register(): void {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect('index.php?page=register');
        }

        $name = sanitize_input($_POST['name'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $phone = sanitize_input($_POST['phone'] ?? '');
        $password = $_POST['password'] ?? '';
        $confirmPassword = $_POST['password_confirmation'] ?? '';

        $errors = [];

        // Validation rules
        if (strlen($name) < 3) {
            $errors[] = 'Full name must contain at least 3 characters.';
        }

        if (!validate_field('email', $email)) {
            $errors[] = 'Please provide a valid email address.';
        } elseif ($this->userModel->findByEmail($email)) {
            $errors[] = 'An account with this email address already exists.';
        }

        if (!empty($phone) && !validate_field('phone', $phone)) {
            $errors[] = 'Phone number format is invalid.';
        }

        if (!validate_field('password', $password)) {
            $errors[] = 'Password must be at least 8 characters long and contain at least one uppercase letter, one lowercase letter, and one number.';
        }

        if ($password !== $confirmPassword) {
            $errors[] = 'Password confirmation does not match.';
        }

        if (!empty($errors)) {
            set_flash('danger', implode('<br>', $errors));
            redirect('index.php?page=register');
        }

        try {
            $userId = $this->userModel->create([
                'name'     => $name,
                'email'    => $email,
                'phone'    => $phone,
                'password' => $password,
                'role'     => 'customer'
            ]);

            // Auto-login newly registered customer
            session_regenerate_id(true);
            $_SESSION['user'] = [
                'id'    => $userId,
                'name'  => $name,
                'email' => $email,
                'phone' => $phone,
                'role'  => 'customer'
            ];

            set_flash('success', 'Account registered successfully! Welcome to Fashion Store.');
            redirect('index.php?page=home');
        } catch (Exception $e) {
            set_flash('danger', 'Registration error: ' . $e->getMessage());
            redirect('index.php?page=register');
        }
    }

    /**
     * Secure session termination
     */
    public function logout(): void {
        $_SESSION = [];

        if (ini_get("session.use_cookies")) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000,
                $params["path"], $params["domain"],
                $params["secure"], $params["httponly"]
            );
        }

        session_destroy();
        session_start();
        session_regenerate_id(true);

        set_flash('info', 'You have been logged out securely.');
        redirect('index.php?page=home');
    }
}

