<?php

namespace App\DTO\Response;

use JsonSerializable;

class DirectionResponse implements JsonSerializable
{
    public function __construct(
        public int        $id,
        public string     $name,
        public string     $description,
        public int        $skillCount,
        public int        $userProgressPercentage,
        public ?\DateTime $createdAt = NULL,
    )
    {
    }

    /**
     * Трансформировать DTO в массив для JSON
     */
    public function jsonSerialize(): array
    {
        return [
            'id'                     => $this->id,
            'name'                   => $this->name,
            'description'            => $this->description,
            'skillCount'             => $this->skillCount,
            'userProgressPercentage' => $this->userProgressPercentage,
            'createdAt'              => $this->createdAt?->format('Y-m-d H:i:s'),
        ];
    }
}
