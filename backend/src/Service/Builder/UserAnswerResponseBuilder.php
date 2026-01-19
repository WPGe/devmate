<?php

namespace App\Service\Builder;

use App\DTO\Response\UserAnswerResponse;
use App\Entity\UserAnswer;

class UserAnswerResponseBuilder
{
    public static function build(UserAnswer $userAnswer): UserAnswerResponse
    {
        return new UserAnswerResponse(
            $userAnswer->getId(),
            $userAnswer->getUserAnswer(),
            $userAnswer->isCorrect(),
            $userAnswer->getXpEarned(),
            $userAnswer->getAiScore(),
            $userAnswer->getAiFeedback(),
            $userAnswer->getAiExplanation(),
            $userAnswer->getAnsweredAt(),
        );
    }
}
