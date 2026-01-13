<?php

namespace App\DTO\Response;

class UserAnswerResponse
{
    public int $id;
    public string $userAnswer;
    public bool $isCorrect;
    public ?int $aiScore;
    public ?string $aiFeedback;
    public ?string $aIExplanation;
    public ?string $answeredAt;

    public function __construct(
        int $id,
        string $userAnswer,
        bool $isCorrect,
        ?int $aiScore,
        ?string $aiFeedback,
        ?string $aIExplanation,
        ?\DateTime $answeredAt,
    ) {
        $this->id = $id;
        $this->userAnswer = $userAnswer;
        $this->isCorrect = $isCorrect;
        $this->aiScore = $aiScore;
        $this->aiFeedback = $aiFeedback;
        $this->aIExplanation = $aIExplanation;
        $this->answeredAt = $answeredAt?->format('Y-m-d H:i:s');
    }
}
