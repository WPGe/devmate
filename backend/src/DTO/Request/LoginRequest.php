<?php

namespace App\DTO\Request;

readonly class LoginRequest
{
    public function __construct(
        public readonly string $email,
        public readonly string $password,
    ) {}
}
