<?php

namespace App\Service\Builder;

use App\DTO\Response\SkillProgressResponse;
use App\DTO\Response\SkillResponse;
use App\DTO\Response\UserAnswerResponse;
use App\Entity\Skill;
use App\Entity\UserAnswer;
use App\Entity\UserProgress;

class UserAnswerResponseBuilder
{
    public function build(UserAnswer $userAnswer): UserAnswerResponse
    {
        return new UserAnswerResponse(
            $userAnswer->getId(),
            $userAnswer->getUserAnswer(),
            $userAnswer->isCorrect(),
            $userAnswer->getAiScore(),
            $userAnswer->getAiFeedback(),
            $userAnswer->getAiExplanation(),
            $userAnswer->getAnsweredAt(),
        );
    }

    public function buildAnswer(UserAnswer $userAnswer): UserAnswerResponse
    {
        return $this->build($userAnswer);
    }
}
