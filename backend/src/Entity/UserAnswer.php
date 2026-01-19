<?php

namespace App\Entity;

use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
#[ORM\Table(name: 'user_answers')]
#[ORM\UniqueConstraint(name: 'unique_user_question', columns: ['user_id', 'question_id'])]
class UserAnswer
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne(targetEntity: User::class)]
    #[ORM\JoinColumn(nullable: false, onDelete: 'CASCADE')]
    private User $user;

    #[ORM\ManyToOne(targetEntity: Question::class)]
    #[ORM\JoinColumn(nullable: false, onDelete: 'CASCADE')]
    private Question $question;

    #[ORM\Column(type: 'text')]
    private string $userAnswer;

    #[ORM\Column(options: ['default' => 0])]
    private int $xpEarned = 0;

    #[ORM\Column(nullable: true)]
    private ?int $aiScore = null;

    #[ORM\Column(type: 'text', nullable: true)]
    private ?string $aiFeedback = null;

    #[ORM\Column(type: 'text', nullable: true)]
    private ?string $aiExplanation = null;

    #[ORM\Column]
    private bool $isCorrect = false;

    #[ORM\Column(nullable: true)]
    private ?\DateTime $answeredAt = null;

    #[ORM\Column]
    private \DateTime $createdAt;

    public function __construct()
    {
        $this->answeredAt = new \DateTime();
        $this->createdAt = new \DateTime();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getUser(): User
    {
        return $this->user;
    }

    public function setUser(User $user): self
    {
        $this->user = $user;
        return $this;
    }

    public function getQuestion(): Question
    {
        return $this->question;
    }

    public function setQuestion(Question $question): self
    {
        $this->question = $question;
        return $this;
    }

    public function getUserAnswer(): string
    {
        return $this->userAnswer;
    }

    public function setUserAnswer(string $userAnswer): self
    {
        $this->userAnswer = $userAnswer;
        return $this;
    }

    public function getXpEarned(): int
    {
        return $this->xpEarned;
    }

    public function setXpEarned(int $xpEarned): self
    {
        $this->xpEarned = $xpEarned;
        return $this;
    }

    public function getAiScore(): ?int
    {
        return $this->aiScore;
    }

    public function setAiScore(?int $aiScore): self
    {
        $this->aiScore = $aiScore;
        return $this;
    }

    public function getAiFeedback(): ?string
    {
        return $this->aiFeedback;
    }

    public function setAiFeedback(?string $aiFeedback): self
    {
        $this->aiFeedback = $aiFeedback;
        return $this;
    }

    public function getAiExplanation(): ?string
    {
        return $this->aiExplanation;
    }

    public function setAiExplanation(?string $aiExplanation): self
    {
        $this->aiExplanation = $aiExplanation;
        return $this;
    }

    public function isCorrect(): bool
    {
        return $this->isCorrect;
    }

    public function setCorrect(bool $isCorrect): self
    {
        $this->isCorrect = $isCorrect;
        return $this;
    }

    public function getAnsweredAt(): ?\DateTime
    {
        return $this->answeredAt;
    }

    public function setAnsweredAt(?\DateTime $answeredAt): self
    {
        $this->answeredAt = $answeredAt;
        return $this;
    }

    public function getCreatedAt(): \DateTime
    {
        return $this->createdAt;
    }

    public function setCreatedAt(\DateTime $createdAt): self
    {
        $this->createdAt = $createdAt;
        return $this;
    }
}
