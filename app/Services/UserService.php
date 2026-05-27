<?php

namespace App\Services;

use App\Interfaces\UserRepositoryInterface;
use App\Validation\Validator;
use App\Http\Requests\RegisterRequest;
use App\Http\Requests\LoginRequest;

class UserService extends BaseService
{
    private UserRepositoryInterface $userRepo;
    private Validator $validator;

    public function __construct(
        UserRepositoryInterface $userRepo,
        Validator $validator
    ) {
        $this->userRepo = $userRepo;
        $this->validator = $validator;
    }

    /*
    |--------------------------------------------------------------------------
    | REGISTER USER
    |--------------------------------------------------------------------------
    */
    public function register(array $data): array
    {
        $validation = $this->validator->validate(
            $data,
            RegisterRequest::rules()
        );

        if (!($validation['success'] ?? false)) {
            return [
                'success' => false,
                'errors'  => $validation['errors'] ?? []
            ];
        }

        if ($this->userRepo->findByEmail($data['email'])) {
            return [
                'success' => false,
                'errors' => [
                    'email' => ['Email already exists']
                ]
            ];
        }

        $created = $this->userRepo->create([
            'username' => $data['username'],
            'email'    => $data['email'],
            'password' => password_hash(
                $data['password'],
                PASSWORD_DEFAULT
            )
        ]);

        if (!$created) {
            return [
                'success' => false,
                'errors' => [
                    'general' => ['Registration failed']
                ]
            ];
        }

        return [
            'success' => true,
            'message' => 'Registration successful'
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | LOGIN USER
    |--------------------------------------------------------------------------
    */
    public function login(array $data): array
    {
        $validation = $this->validator->validate(
            $data,
            LoginRequest::rules()
        );

        if (!($validation['success'] ?? false)) {
            return [
                'success' => false,
                'errors'  => $validation['errors'] ?? []
            ];
        }

        $user = $this->userRepo->findByEmail($data['email']);

        if (!$user) {
            return [
                'success' => false,
                'errors' => [
                    'email' => ['Email not found']
                ]
            ];
        }

        if (!password_verify(
            $data['password'],
            $user->getPassword()
        )) {
            return [
                'success' => false,
                'errors' => [
                    'password' => ['Incorrect password']
                ]
            ];
        }

        return [
            'success' => true,
            'user' => $user
        ];
    }
}
