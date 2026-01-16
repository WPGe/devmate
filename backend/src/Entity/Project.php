<?php

namespace App\Entity;

use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
#[ORM\Table(name: 'projects')]
class Project
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private string $name;

    #[ORM\Column(type: 'text', nullable: true)]
    private ?string $description = null;

    #[ORM\Column(length: 50)]
    private string $difficultyLevel = 'beginner';

    #[ORM\Column]
    private int $position = 1;

    #[ORM\Column]
    private int $totalXp = 0;

    #[ORM\Column]
    private \DateTime $createdAt;

    #[ORM\ManyToMany(targetEntity: Skill::class, inversedBy: 'projects')]
    #[ORM\JoinTable(name: 'project_skills')]
    private Collection $skills;

    #[ORM\OneToMany(targetEntity: UserPortfolio::class, mappedBy: 'project', cascade: ['persist', 'remove'])]
    private Collection $userPortfolios;

    #[ORM\OneToMany(targetEntity: ProjectTask::class, mappedBy: 'project')]
    private Collection $tasks;

    public function __construct()
    {
        $this->skills = new ArrayCollection();
        $this->userPortfolios = new ArrayCollection();
        $this->tasks = new ArrayCollection();
        $this->createdAt = new \DateTime();
    }

    public function getId(): ?int
    {
        return $this->id;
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

    public function getDifficultyLevel(): string
    {
        return $this->difficultyLevel;
    }

    public function setDifficultyLevel(string $difficultyLevel): self
    {
        $this->difficultyLevel = $difficultyLevel;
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

    public function getTotalXp(): int
    {
        return $this->totalXp;
    }

    public function setTotalXp(int $totalXp): self
    {
        $this->totalXp = $totalXp;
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

    public function getSkills(): Collection
    {
        return $this->skills;
    }

    public function addSkill(Skill $skill): self
    {
        if (!$this->skills->contains($skill)) {
            $this->skills->add($skill);
            $skill->addProject($this);
        }
        return $this;
    }

    public function removeSkill(Skill $skill): self
    {
        if ($this->skills->removeElement($skill)) {
            $skill->removeProject($this);
        }
        return $this;
    }

    public function getUserPortfolios(): Collection
    {
        return $this->userPortfolios;
    }

    public function addUserPortfolio(UserPortfolio $userPortfolio): self
    {
        if (!$this->userPortfolios->contains($userPortfolio)) {
            $this->userPortfolios->add($userPortfolio);
            $userPortfolio->setProject($this);
        }
        return $this;
    }

    public function removeUserPortfolio(UserPortfolio $userPortfolio): self
    {
        $this->userPortfolios->removeElement($userPortfolio);
        return $this;
    }

    public function getTasks(): Collection
    {
        return $this->tasks;
    }

    public function addTask(ProjectTask $task): self
    {
        if (!$this->tasks->contains($task)) {
            $this->tasks->add($task);
            $task->setProject($this);
        }
        return $this;
    }

    public function removeTask(ProjectTask $task): self
    {
        if ($this->tasks->removeElement($task)) {
            $task->setProject(null);
        }
        return $this;
    }
}
