<?php
namespace App\Service;

use App\Entity\User;
use App\Entity\Project;
use App\Repository\UserProgressRepository;

class ProjectProgressService
{
    public function __construct(
        private UserProgressRepository $userProgressRepository,
    ) {}

    public function getProjectProgress(User $user, Project $project): array
    {
        $stats = $this->userProgressRepository->getProjectProgress($user, $project->getId());

        return [
            'completed_skills' => $stats['completedSkills'] ?? 0,
            'total_skills' => $stats['totalSkills'] ?? 0,
            'total_xp' => $stats['totalXp'] ?? 0,
            'project_total_xp' => $project->getTotalXp(),
            'percentage' => $stats['totalSkills'] > 0
                ? (int)(($stats['completedSkills'] / $stats['totalSkills']) * 100)
                : 0,
        ];
    }
}
