<?php

declare(strict_types=1);

namespace App\Controllers\Api;

use App\Controllers\BaseController;
use App\Services\UserService;
use App\Repositories\UserRepository;

class UserApiController extends BaseController
{
    private UserService $userService;
    private UserRepository $userRepo;

    public function __construct(
        UserService $userService,
        UserRepository $userRepo
    ) {
        $this->userService = $userService;
        $this->userRepo = $userRepo;
    }

    /**
     * GET ALL USERS
     */
    public function index(): void
    {
        $users = $this->userRepo->getAll(100, 0);

        $this->json([
            'success' => true,
            'data' => $users
        ]);
    }

    /**
     * GET SINGLE USER
     */
    public function show(int $id): void
    {
        $user = $this->userRepo->getById($id);

        if (!$user) {
            $this->json([
                'success' => false,
                'message' => 'User not found'
            ], 404);
        }

        $this->json([
            'success' => true,
            'data' => $user
        ]);
    }

    /**
     * REGISTER USER
     */
    public function store(): void
    {
        $username = trim($_POST['username'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $password = trim($_POST['password'] ?? '');

        if (!$username || !$email || !$password) {

            $this->json([
                'success' => false,
                'message' => 'All fields are required'
            ], 422);
        }

        $hashedPassword = password_hash(
            $password,
            PASSWORD_DEFAULT
        );

        $created = $this->userService->register(
            $username,
            $email,
            $hashedPassword
        );

        if (!$created) {

            $this->json([
                'success' => false,
                'message' => 'Email already exists'
            ], 409);
        }

        $this->json([
            'success' => true,
            'message' => 'User created successfully'
        ], 201);
    }

    /**
     * LOGIN
     */
    public function login(): void
    {
        $email = trim($_POST['email'] ?? '');
        $password = trim($_POST['password'] ?? '');

        $user = $this->userService->login(
            $email,
            $password
        );

        if (!$user) {

            $this->json([
                'success' => false,
                'message' => 'Invalid credentials'
            ], 401);
        }

        $this->json([
            'success' => true,
            'message' => 'Login successful',
            'data' => [
                'user_id' => $user->user_id,
                'username' => $user->username,
                'email' => $user->email
            ]
        ]);
    }
    /**
 * LOGOUT USER
 */
public function logout(): void
{
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    // Clear session data
    $_SESSION = [];

    // Destroy session cookie
    if (ini_get("session.use_cookies")) {
        $params = session_get_cookie_params();

        setcookie(
            session_name(),
            '',
            time() - 42000,
            $params["path"],
            $params["domain"],
            $params["secure"],
            $params["httponly"]
        );
    }

    session_destroy();

    $this->json([
        'success' => true,
        'message' => 'Logged out successfully'
    ]);
}
}
