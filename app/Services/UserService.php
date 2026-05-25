<?php

namespace App\Services;

use App\Models\User;
use App\Interfaces\UserRepositoryInterface;

class UserService
{
    private UserRepositoryInterface $userRepo;

    public function __construct(
        UserRepositoryInterface $userRepo
    ) {
        $this->userRepo = $userRepo;
    }

    public function register(
        string $username,
        string $email,
        string $hashedPassword
    ): bool {

        if ($this->userRepo->findByEmail($email)) {
            return false;
        }

        $user = new User();

        $user->username = $username;
        $user->email = $email;
        $user->password = $hashedPassword;

        return $this->userRepo->create($user);
    }

    public function login(
        string $email,
        string $password
    ): ?User {

        $user = $this->userRepo->findByEmail($email);

        if (!$user) {
            return null;
        }

        if (!password_verify(
            $password,
            $user->password
        )) {
            return null;
        }

        return $user;
    }
}
