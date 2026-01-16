<?php

namespace App\Service;

use App\Entity\User;
use App\Repository\ProjectRepository;
use App\DTO\Response\ProjectItemResponse;
use App\Service\Builder\ProjectResponseBuilder;

final readonly class ProjectService
{
    public function __construct(
        private ProjectRepository      $projectRepository,
        private ProjectResponseBuilder $responseBuilder,
    )
    {
    }

    /**
     * @param int|null $directionId - фильтр по направлению обучения
     * @param User|null $user - текущий пользователь
     * @param bool $withProgress - включить прогресс пользователя
     *
     * @return ProjectItemResponse[]
     */
    public function getProjects(
        ?int    $directionId = NULL,
        ?User   $user = NULL,
        bool    $withProgress = false,
    ): array
    {
        $projects = $this->projectRepository->findWithFilters(
            directionId: $directionId,
            userId: $user?->getId(),
            withProgress: $withProgress,
        );

        return $this->responseBuilder->buildProjectList($projects, $withProgress);
    }

    /**
     * Получить проект по ID
     *
     * @param int $projectId
     * @param User|null $user
     * @param bool $withTasks - включить задачи проекта
     * @param bool $withProgress - включить прогресс пользователя
     *
     * @return ProjectItemResponse
     */
    public function getProjectById(
        int   $projectId,
        ?User $user = NULL,
        bool  $withTasks = false,
        bool  $withProgress = false,
        bool  $withSkills = false,
    ): ProjectItemResponse
    {
        $project = $this->projectRepository->findWithOptions(
            projectId: $projectId,
            userId: $user?->getId(),
            withTasks: $withTasks,
            withProgress: $withProgress,
            withSkills: $withSkills
        );

        if(!$project)
        {
            throw new \InvalidArgumentException("Project #{$projectId} not found");
        }

        return $this->responseBuilder->buildProject($project, $withProgress, $withTasks, $withSkills);
    }
}
