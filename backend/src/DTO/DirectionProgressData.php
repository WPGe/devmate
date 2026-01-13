<?php

namespace App\DTO;

use App\Entity\Direction;
use App\Entity\UserProgress;

readonly class DirectionProgressData
{
    /**
     * @param UserProgress[] $userProgress
     */
    public function __construct(
        public Direction $direction,
        public array $userProgress,
        public int $completionPercentage,
    ) {}
}
