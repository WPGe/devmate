<?php

namespace App\DTO\Response;

class SkillResponse
{
    public function __construct(
        public int                    $id,
        public string                 $name,
        public string                 $description,
        public int                    $position,
        public int                    $level,
        public bool                   $isPublished,
        public int                    $xpReward,
        public \DateTime              $createdAt,
        public ?SkillProgressResponse $progress = NULL,
    )
    {
    }

    /**
     * Трансформировать DTO в массив для JSON
     */
    public function toArray(): array
    {
        return [
            'id'          => $this->id,
            'name'        => $this->name,
            'description' => $this->description,
            'position'    => $this->position,
            'level'       => $this->level,
            'isPublished' => $this->isPublished,
            'xpReward'    => $this->xpReward,
            'createdAt'   => $this->createdAt,
            'progress'    => $this->progress,
        ];
    }
}
