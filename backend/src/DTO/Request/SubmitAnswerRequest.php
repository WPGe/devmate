<?php

namespace App\DTO\Request;

readonly class SubmitAnswerRequest
{
    public function __construct(
        public string $userAnswer,
    ) {}
}
