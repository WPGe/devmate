<?php

namespace App\Entity;

use App\Repository\ProjectTaskRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: ProjectTaskRepository::class)]
#[ORM\Table(name: 'project_task')]
#[ORM\Index(name: 'idx_project_position', columns: ['project_id', 'position'])]
class ProjectTask
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne(targetEntity: Project::class, inversedBy: 'tasks')]
    #[ORM\JoinColumn(name: 'project_id', nullable: false, onDelete: 'CASCADE')]
    private ?Project $project = null;

    #[ORM\Column(length: 255)]
    private string $name = '';

    #[ORM\Column(type: 'text', nullable: true)]
    private ?string $description = null;

    /**
     * Требуемый навык для выполнения задачи
     */
    #[ORM\ManyToOne(targetEntity: Skill::class)]
    #[ORM\JoinColumn(name: 'skill_id', nullable: true)]
    private ?Skill $skill = null;

    /**
     * Порядок выполнения задачи в проекте
     */
    #[ORM\Column]
    private int $position = 1;

    /**
     * Сложность: 'easy', 'medium', 'hard'
     */
    #[ORM\Column(length: 50)]
    private string $difficulty = 'medium';

    #[ORM\Column]
    private int $xpReward = 0;

    #[ORM\Column]
    private bool $isOptional = false;

    #[ORM\Column(nullable: true)]
    private ?int $estimatedDays = null;

    #[ORM\Column]
    private \DateTime $createdAt;

    public function __construct()
    {
        $this->createdAt = new \DateTime();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getProject(): ?Project
    {
        return $this->project;
    }

    public function setProject(?Project $project): self
    {
        $this->project = $project;
        return $this;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function setName(string $name): self
    {
        $this->name = $name;
        return $this;
    }

    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function setDescription(?string $description): self
    {
        $this->description = $description;
        return $this;
    }

    public function getSkill(): ?Skill
    {
        return $this->skill;
    }

    public function setSkill(?Skill $skill): self
    {
        $this->skill = $skill;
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

    public function getDifficulty(): string
    {
        return $this->difficulty;
    }

    public function setDifficulty(string $difficulty): self
    {
        if (!in_array($difficulty, ['easy', 'medium', 'hard'])) {
            throw new \InvalidArgumentException('Invalid difficulty level');
        }
        $this->difficulty = $difficulty;
        return $this;
    }

    public function getXpReward(): int
    {
        return $this->xpReward;
    }

    public function setXpReward(int $xpReward): self
    {
        $this->xpReward = $xpReward;
        return $this;
    }

    public function isOptional(): bool
    {
        return $this->isOptional;
    }

    public function setOptional(bool $isOptional): self
    {
        $this->isOptional = $isOptional;
        return $this;
    }

    public function getEstimatedDays(): ?int
    {
        return $this->estimatedDays;
    }

    public function setEstimatedDays(?int $estimatedDays): self
    {
        $this->estimatedDays = $estimatedDays;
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
