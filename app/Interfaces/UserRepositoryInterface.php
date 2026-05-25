<?php

namespace App\Interfaces;

use App\Models\User;

interface UserRepositoryInterface
extends BaseInterface
{
    public function findByEmail(
        string $email
    ): ?User;

    
       public function create(
        User $user
    ): bool;

}