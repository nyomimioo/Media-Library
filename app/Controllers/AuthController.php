<?php

namespace App\Controllers;

use App\Services\UserService;

class AuthController extends BaseController
{
    public function __construct(
        private UserService $userService
    ) {}

    /*
    |--------------------------------------------------------------------------
    | SHOW REGISTER FORM
    |--------------------------------------------------------------------------
    */
    public function showRegister(): void
    {
        $this->view('auth/register', [
            'pageTitle' => 'Register',
            'section'   => 'register',
            'hideSearch' => true
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | HANDLE REGISTER
    |--------------------------------------------------------------------------
    */
    public function register(): void
    {
        $data = [
            'username' => trim($_POST['username'] ?? ''),
            'email'    => trim($_POST['email'] ?? ''),
            'password' => trim($_POST['password'] ?? '')
        ];

        if (in_array('', $data, true)) {
            $this->setError('All fields are required.');
            $this->redirect('register');
        }

        $success = $this->userService->register(
            $data['username'],
            $data['email'],
            $data['password']
        );

        if (!$success) {
            $this->setError('Email already exists.');
            $this->redirect('register');
        }

        $this->setSuccess('Registration successful. Please login.');
        $this->redirect('login');
    }

    /*
    |--------------------------------------------------------------------------
    | SHOW LOGIN FORM
    |--------------------------------------------------------------------------
    */
    public function showLogin(): void
    {
        $this->view('auth/login', [
            'pageTitle' => 'Login',
            'section'   => 'login',
            'hideSearch' => true
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | HANDLE LOGIN
    |--------------------------------------------------------------------------
    */
    public function login(): void
    {
        $email    = trim($_POST['email'] ?? '');
        $password = trim($_POST['password'] ?? '');

        if (!$email || !$password) {
            $this->setError('Email and password are required.');
            $this->redirect('login');
        }

        $user = $this->userService->login($email, $password);

        if (!$user) {
            $this->setError('Invalid email or password.');
            $this->redirect('login');
        }

        session_regenerate_id(true);

        $_SESSION['user_id']  = $user->user_id;
        $_SESSION['username'] = $user->username;

        $this->redirect('home');
    }

    /*
    |--------------------------------------------------------------------------
    | LOGOUT USER
    |--------------------------------------------------------------------------
    */
    public function logout(): void
    {
        $_SESSION = [];

        if (ini_get('session.use_cookies')) {

            $params = session_get_cookie_params();

            setcookie(
                session_name(),
                '',
                time() - 42000,
                $params['path'],
                $params['domain'],
                $params['secure'],
                $params['httponly']
            );
        }

        session_destroy();

        $this->redirect('login');
    }
}
