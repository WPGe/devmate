<?php

namespace App\DTO\Response;

readonly class UserResponse
{
    public function __construct(
        public readonly int    $id,
        public readonly string $email,
        public readonly string $name,
    )
    {
    }
}
