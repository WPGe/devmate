<?php

namespace App\Service\Builder;

use App\DTO\Response\SkillProgressResponse;
use App\DTO\Response\SkillResponse;
use App\Entity\Skill;
use App\Entity\UserProgress;

class SkillResponseBuilder
{
    /**
     * @param Skill[] $skills
     * @param bool $withProgress
     * @return SkillResponse[]
     */
    public static function buildSkillsList(array $skills, bool $withProgress = false): array
    {
        return array_map(
            fn(Skill $skill) => self::buildSkillShort($skill, $withProgress),
            $skills
        );
    }

    public static function buildSkillShort(Skill $skill, bool $withProgress = false): SkillResponse
    {
        $progressDto = NULL;

        if($withProgress)
        {
            $progress = $skill->getUserProgress()->first();

            $progressDto = new SkillProgressResponse(
                status: $progress ? $progress->getStatus() :UserProgress::STATUS_NOT_STARTED,
                completedAt: $progress ? $progress->getCompletedAt() : null,
                xpEarned: $progress ? $progress->getXpEarned() : 0,
            );
        }

        return new SkillResponse(
            id: $skill->getId(),
            name: $skill->getName(),
            description: $skill->getDescription(),
            position: $skill->getPosition(),
            level: $skill->getLevel(),
            isPublished: $skill->isPublished(),
            xpReward: $skill->getXpReward(),
            createdAt: $skill->getCreatedAt(),
            progress: $progressDto,
        );
    }
}
