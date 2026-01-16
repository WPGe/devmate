<?php

namespace App\DTO\Response;

use JsonSerializable;

final readonly class ProjectProgressResponse
{
    public function __construct(
        public int     $id,
        public int     $projectId,
        public int     $userId,
        public int     $completedTasksCount,
        public int     $totalTasksCount,
        public int     $completionPercentage,
        public int     $xpEarned,
        public ?string $startedAt = NULL,
        public ?string $completedAt = NULL,
        public string  $status = 'in_progress',
    )
    {
    }

    public function toArray(): array
    {
        return [
            'id'                   => $this->id,
            'projectId'            => $this->projectId,
            'userId'               => $this->userId,
            'completedTasksCount'  => $this->completedTasksCount,
            'totalTasksCount'      => $this->totalTasksCount,
            'completionPercentage' => $this->completionPercentage,
            'xpEarned'             => $this->xpEarned,
            'startedAt'            => $this->startedAt,
            'completedAt'          => $this->completedAt,
            'status'               => $this->status,
        ];
    }
}
