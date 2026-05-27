<?php

namespace App\Models;

class User
{
    private ?int $user_id;
    private string $username;
    private string $email;
    private string $password;

    public function __construct(
        ?int $user_id,
        string $username,
        string $email,
        string $password
    ) {
        $this->user_id = $user_id;
        $this->username = $username;
        $this->email = $email;
        $this->password = $password;
    }

    public function getUserId(): ?int
    {
        return $this->user_id;
    }

    public function getUsername(): string
    {
        return $this->username;
    }

    public function getEmail(): string
    {
        return $this->email;
    }

    public function getPassword(): string
    {
        return $this->password;
    }
    
    public function toArray(): array
    {
        return [
            'user_id' => $this->getUserId(),
            'username' => $this->getUsername(),
            'email' => $this->getEmail()
        ];
    }
}
