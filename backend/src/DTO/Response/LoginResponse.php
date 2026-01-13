<?php

namespace App\DTO\Response;

readonly class LoginResponse
{
    public function __construct(
        public readonly string       $token,
        public readonly UserResponse $user,
    )
    {
    }
}
