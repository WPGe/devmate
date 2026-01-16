<?php

namespace App\Service\Builder;

use App\Entity\Project;
use App\DTO\Response\ProjectItemResponse;
use App\DTO\Response\ProjectProgressResponse;
use App\Entity\ProjectTask;
use Doctrine\Common\Collections\Collection;

final class ProjectResponseBuilder
{
    /**
     * @param Project[] $projects
     * @param bool $withProgress
     * @return ProjectItemResponse[]
     */
    public static function buildProjectList(array $projects, bool $withProgress = false): array
    {
        return array_map(
            fn(Project $project) => self::buildProject($project, $withProgress),
            $projects
        );
    }

    /**
     * @param Project $project
     * @param bool $withProgress
     * @param bool $withTasks
     * @return ProjectItemResponse
     */
    public static function buildProject(
        Project $project,
        bool    $withProgress = false,
        bool    $withTasks = false,
        bool    $withSkills = false,
    ): ProjectItemResponse
    {
        if($withProgress && !$project->getUserPortfolios()->isEmpty())
        {
            $userPortfolio = $project->getUserPortfolios()->first();
            if($userPortfolio)
            {
                $completedTasks = count(
                    array_filter(
                        $project->getTasks()->toArray(),
                        fn($task) => $userPortfolio->isTaskCompleted($task->getId())
                    )
                );

                $totalTasks = count($project->getTasks()->toArray());

                $progress = new ProjectProgressResponse(
                    id: $userPortfolio->getId(),
                    projectId: $project->getId(),
                    userId: $userPortfolio->getUser()->getId(),
                    completedTasksCount: $completedTasks,
                    totalTasksCount: $totalTasks,
                    completionPercentage: self::calculateCompletionPercentage($project, $completedTasks),
                    xpEarned: $userPortfolio->getXpEarned(),
                    startedAt: $userPortfolio->getStartedAt()?->format('Y-m-d H:i:s'),
                    completedAt: $userPortfolio->getCompletedAt()?->format('Y-m-d H:i:s'),
                    status: $userPortfolio->getStatus(),
                );
            }
        }

        $taskCount = count($project->getTasks()->toArray());

        $skills = null;
        if($withSkills) {
            $skills = SkillResponseBuilder::buildSkillsList($project->getSkills()->toArray());
        }

        $tasks = null;
        if($withTasks) {
            $tasks = self::buildTasksList($project->getTasks());
        }

        return new ProjectItemResponse(
            id: $project->getId(),
            name: $project->getName(),
            description: $project->getDescription(),
            difficultyLevel: $project->getDifficultyLevel(),
            position: $project->getPosition(),
            totalXp: $project->getTotalXp(),
            taskCount: $taskCount,
            skills: $skills,
            tasks: $tasks,
            progress: $progress ?? null,
            createdAt: $project->getCreatedAt()?->format('Y-m-d H:i:s'),
        );
    }

    public static function calculateCompletionPercentage(Project $project, int $completedTasks): int
    {
        $totalTasks = count($project->getTasks()->toArray());

        if($totalTasks === 0)
        {
            return 0;
        }

        return (int)round(($completedTasks / $totalTasks) * 100);
    }

    public static function buildTasksList(Collection $tasks): array
    {
        return $tasks->map(fn(ProjectTask $task) => [
            'id' => $task->getId(),
            'name' => $task->getName(),
            'description' => $task->getDescription(),
            'position' => $task->getPosition(),
        ])->toArray();
    }
}
