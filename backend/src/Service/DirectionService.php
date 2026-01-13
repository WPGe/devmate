<?php

namespace App\Service;

use App\DTO\DirectionProgressData;
use App\Entity\User;
use App\Entity\UserProgress;
use App\Repository\DirectionRepository;
use App\Repository\UserProgressRepository;
use App\Service\Builder\DirectionResponseBuilder;

readonly class DirectionService
{
    public function __construct(
        private DirectionRepository      $directionRepository,
        private UserProgressRepository   $progressRepository,
        private DirectionResponseBuilder $responseBuilder,
    ) {}

    public function getAllDirectionsWithUserProgress(User $user): array
    {
        $directions = $this->directionRepository->findAll();

        $directionsWithProgress = [];
        foreach ($directions as $direction) {
            $userProgressList = $this->progressRepository->getDirectionProgress($user, $direction);

            $directionsWithProgress[] = new DirectionProgressData(
                direction: $direction,
                userProgress: $userProgressList,
                completionPercentage: $this->calculateProgress($userProgressList),
            );
        }

        return $this->responseBuilder->buildDirectionsList($directionsWithProgress);
    }

    private function calculateProgress(array $userProgress): int
    {
        if(empty($userProgress)) return 0;

        $completed = count(array_filter(
            $userProgress,
            fn($p) => $p->getStatus() === UserProgress::STATUS_COMPLETED
        ));

        return round(($completed/count($userProgress))*100);
    }
}
