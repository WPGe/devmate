<?php

namespace App\DTO\Response;

class QuestionResponse
{
    public int                 $id;
    public int                 $skillId;
    public string              $type;
    public string              $question;
    public ?array              $options;
    public int                 $position;
    public int                 $xpReward;
    public string              $createdAt;
    public ?UserAnswerResponse $userAnswer;

    public function __construct(
        int                 $id,
        int                 $skillId,
        string              $type,
        string              $question,
        ?array              $options,
        int                 $position,
        int                 $xpReward,
        \DateTime           $createdAt,
        ?UserAnswerResponse $userAnswer = NULL,
    )
    {
        $this->id = $id;
        $this->skillId = $skillId;
        $this->type = $type;
        $this->question = $question;
        $this->options = $options;
        $this->position = $position;
        $this->xpReward = $xpReward;
        $this->createdAt = $createdAt->format('Y-m-d H:i:s');
        $this->userAnswer = $userAnswer;
    }
}
