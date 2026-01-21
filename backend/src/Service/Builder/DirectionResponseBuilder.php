<?php

namespace App\Service\Builder;

use App\DTO\DirectionProgressData;
use App\DTO\Response\DirectionResponse;

class DirectionResponseBuilder
{
    /**
     * @param DirectionProgressData[] $directionsWithProgress
     * @return DirectionResponse[]
     */
    public static function buildDirectionsList(array $directionsWithProgress): array
    {
        return array_map(
            [self::class, 'buildDirectionShort'],
            $directionsWithProgress
        );
    }

    public static function buildDirectionShort(DirectionProgressData $directionData): DirectionResponse
    {
        return new DirectionResponse(
            id: $directionData->direction->getId(),
            name: $directionData->direction->getName(),
            description: $directionData->direction->getDescription(),
            skillCount: $directionData->direction->getSkills()->count(),
            userProgressPercentage: $directionData->completionPercentage,
            createdAt: $directionData->direction->getCreatedAt(),
        );
    }
}
