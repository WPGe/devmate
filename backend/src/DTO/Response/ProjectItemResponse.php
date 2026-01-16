<?php

namespace App\DTO\Response;

final readonly class ProjectItemResponse
{
    public function __construct(
        public int                      $id,
        public string                   $name,
        public string                   $description,
        public string                   $difficultyLevel,
        public int                      $position,
        public int                      $totalXp,
        public int                      $taskCount,
        public ?array                   $skills = NULL,
        public ?array                   $tasks = NULL,
        public ?ProjectProgressResponse $progress = NULL,
        public ?string                  $createdAt = NULL,
    )
    {
    }

    public function toArray(): array
    {
        return [
            'id'              => $this->id,
            'name'            => $this->name,
            'description'     => $this->description,
            'difficultyLevel' => $this->difficultyLevel,
            'position'        => $this->position,
            'totalXp'         => $this->totalXp,
            'skills'          => $this->skills,
            'tasks'           => $this->tasks,
            'taskCount'       => $this->taskCount,
            'progress'        => $this->progress,
            'createdAt'       => $this->createdAt,
        ];
    }
}
