<?php

namespace App\Entity;

use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
#[ORM\Table(name: 'questions')]
class Question
{
    public const TYPE_TEXT            = 'text';           // Текстовый ответ
    public const TYPE_MULTIPLE_CHOICE = 'multiple_choice';  // Выбор из вариантов
    public const TYPE_CHECKBOX        = 'checkbox';   // Чекбоксы
    public const TYPE_SQL             = 'sql';             // SQL запрос

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = NULL;

    #[ORM\ManyToOne(targetEntity: Skill::class, inversedBy: 'questions')]
    #[ORM\JoinColumn(nullable: false, onDelete: 'CASCADE')]
    private Skill $skill;

    #[ORM\Column(length: 50)]
    private string $type = self::TYPE_TEXT;  // Тип вопроса

    #[ORM\Column(type: 'text')]
    private string $question;  // Текст вопроса

    #[ORM\Column(type: 'json', nullable: true)]
    private ?array $options = NULL;  // Для multiple_choice: варианты ответов

    #[ORM\Column(type: 'text')]
    private string $correctAnswer;  // Правильный ответ

    #[ORM\Column]
    private int $position = 1;  // Порядок вопроса в навыке

    #[ORM\Column]
    private int $xpReward = 0;  // XP за правильный ответ

    #[ORM\Column]
    private \DateTime $createdAt;

    #[ORM\OneToMany(targetEntity: UserAnswer::class, mappedBy: 'question')]
    private Collection $userAnswers;

    public function __construct()
    {
        $this->createdAt = new \DateTime();
    }

    ### RELATIONS ###

    public function getUserAnswers(): Collection
    {
        return $this->userAnswers;
    }

    ### FIELDS ####

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getSkill(): Skill
    {
        return $this->skill;
    }

    public function setSkill(Skill $skill): self
    {
        $this->skill = $skill;
        return $this;
    }

    public function getType(): string
    {
        return $this->type;
    }

    public function setType(string $type): self
    {
        $this->type = $type;
        return $this;
    }

    public function getQuestion(): string
    {
        return $this->question;
    }

    public function setQuestion(string $question): self
    {
        $this->question = $question;
        return $this;
    }

    public function getOptions(): ?array
    {
        return $this->options;
    }

    public function setOptions(?array $options): self
    {
        $this->options = $options;
        return $this;
    }

    public function getCorrectAnswer(): string
    {
        return $this->correctAnswer;
    }

    public function setCorrectAnswer(string $answer): self
    {
        $this->correctAnswer = $answer;
        return $this;
    }

    public function getPosition(): int
    {
        return $this->position;
    }

    public function setPosition(int $position): self
    {
        $this->position = $position;
        return $this;
    }

    public function getXpReward(): int
    {
        return $this->xpReward;
    }

    public function setXpReward(int $xp): self
    {
        $this->xpReward = $xp;
        return $this;
    }

    public function getCreatedAt(): \DateTime
    {
        return $this->createdAt;
    }
}
