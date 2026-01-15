<?php

namespace App\Entity;

use App\Repository\SkillDependencyRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: SkillDependencyRepository::class)]
#[ORM\Table(name: 'skill_dependency')]
#[ORM\UniqueConstraint(
    name: 'unique_skill_dependency',
    columns: ['skill_id', 'prerequisite_skill_id']
)]
class SkillDependency
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne(targetEntity: Skill::class)]
    #[ORM\JoinColumn(name: 'skill_id', nullable: false, onDelete: 'CASCADE')]
    private ?Skill $skill = null;

    #[ORM\ManyToOne(targetEntity: Skill::class)]
    #[ORM\JoinColumn(name: 'prerequisite_skill_id', nullable: false, onDelete: 'CASCADE')]
    private ?Skill $prerequisiteSkill = null;

    #[ORM\Column]
    private int $position = 1;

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

    public function getSkill(): ?Skill
    {
        return $this->skill;
    }

    public function setSkill(?Skill $skill): self
    {
        $this->skill = $skill;
        return $this;
    }

    public function getPrerequisiteSkill(): ?Skill
    {
        return $this->prerequisiteSkill;
    }

    public function setPrerequisiteSkill(?Skill $prerequisiteSkill): self
    {
        $this->prerequisiteSkill = $prerequisiteSkill;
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
