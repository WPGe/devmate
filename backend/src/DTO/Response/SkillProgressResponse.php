<?php

namespace App\DTO\Response;

class SkillProgressResponse
{
    public function __construct(
        public string  $status,
        public ?string $completedAt,
        public int     $xpEarned,
    )
    {
    }

    public function toArray(): array
    {
        return [
            'status'      => $this->status,
            'completedAt' => $this->completedAt,
            'xpEarned'    => $this->xpEarned,
        ];
    }
}
