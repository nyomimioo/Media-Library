<?php

namespace App\Controllers;

use App\Services\UserService;
use App\Validation\Validator;
use App\Http\Requests\RegisterRequest;
use App\Http\Requests\LoginRequest;

class AuthController extends BaseController
{
    public function __construct(
        private UserService $userService,
        private Validator $validator
    ) {}

    /*
    |--------------------------------------------------------------------------
    | SHOW REGISTER FORM
    |--------------------------------------------------------------------------
    */
    public function showRegister(): void
    {
        $this->view('auth/register', [
            'pageTitle'  => 'Register',
            'section'    => 'register',
            'hideSearch' => true
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | REGISTER USER
    |--------------------------------------------------------------------------
    */
    public function register(): void
    {
        $data = [
            'username' => trim($_POST['username'] ?? ''),
            'email'    => trim($_POST['email'] ?? ''),
            'password' => trim($_POST['password'] ?? '')
        ];

        $validation = $this->validator->validate($data, RegisterRequest::rules());

        if (!($validation['success'] ?? false)) {
            $_SESSION['errors'] = $validation['errors'] ?? [];
            $_SESSION['old'] = $data;

            $this->redirect('register');
            return;
        }

        $result = $this->userService->register($data);

        if (!$result['success']) {
            $_SESSION['errors'] = $result['errors'] ?? [];
            $_SESSION['old'] = $data;

            $this->redirect('register');
            return;
        }

        unset($_SESSION['errors'], $_SESSION['old']);
        $_SESSION['success'] = $result['message'];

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
            'pageTitle'  => 'Login',
            'section'    => 'login',
            'hideSearch' => true
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | LOGIN USER
    |--------------------------------------------------------------------------
    */
    public function login(): void
    {
        $data = [
            'email'    => trim($_POST['email'] ?? ''),
            'password' => trim($_POST['password'] ?? '')
        ];

        $validation = $this->validator->validate($data, LoginRequest::rules());

        if (!($validation['success'] ?? false)) {
            $_SESSION['errors'] = $validation['errors'] ?? [];
            $_SESSION['old'] = $data;

            $this->redirect('login');
            return;
        }

        $result = $this->userService->login($data);

        if (!$result['success']) {
            $_SESSION['errors'] = $result['errors'] ?? [];
            $_SESSION['old'] = $data;

            $this->redirect('login');
            return;
        }

        $user = $result['user'];

        session_regenerate_id(true);

       $_SESSION['user_id']  = $user->getUserId();
$_SESSION['username'] = $user->getUsername();

        unset($_SESSION['errors'], $_SESSION['old']);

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
