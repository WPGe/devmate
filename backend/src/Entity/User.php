<?php

namespace App\Entity;

use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Security\Core\User\PasswordAuthenticatedUserInterface;
use Symfony\Component\Security\Core\User\UserInterface;

#[ORM\Entity]
#[ORM\Table(name: 'users')]
class User implements UserInterface, PasswordAuthenticatedUserInterface
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = NULL;

    #[ORM\Column(length: 255, unique: true)]
    private string $name;

    #[ORM\Column(length: 255, unique: true)]
    private string $email;

    #[ORM\Column(type: 'json', options: ['default' => '["ROLE_USER"]'])]
    private array $roles = ['ROLE_USER'];

    #[ORM\Column(type: 'string', length: 255, options: ['default' => ''])]
    private string $password;

    #[ORM\Column(type: 'boolean', options: ['default' => true])]
    private bool $isActive = true;

    #[ORM\Column]
    private int $totalXp = 0;

    #[ORM\Column]
    private int $currentLevel = 1;

    #[ORM\Column]
    private \DateTime $createdAt;

    #[ORM\Column]
    private \DateTime $updatedAt;

    #[ORM\OneToMany(targetEntity: UserProgress::class, mappedBy: 'user', cascade: ['persist', 'remove'])]
    private Collection $userProgress;

    #[ORM\OneToMany(targetEntity: UserPortfolio::class, mappedBy: 'user', cascade: ['persist', 'remove'])]
    private Collection $userPortfolios;

    public function __construct()
    {
        $this->createdAt = new \DateTime();
        $this->updatedAt = new \DateTime();
        $this->userProgress = new ArrayCollection();
        $this->userPortfolios = new ArrayCollection();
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

    public function getEmail(): string
    {
        return $this->email;
    }

    public function setEmail(string $email): self
    {
        $this->email = $email;
        return $this;
    }

    public function getUserIdentifier(): string
    {
        return $this->email;
    }

    public function eraseCredentials(): void
    {
        // Не очищаем пароль! Он нужен для будущих проверок
        // Очищаем только временные данные если они есть
    }

    public function getPassword(): string
    {
        return $this->password;
    }

    public function setPassword(string $hashedPassword): self
    {
        if (strlen($hashedPassword) > 255) {
            throw new \InvalidArgumentException('Password hash is too long');
        }
        $this->password = $hashedPassword;
        return $this;
    }

    public function getTotalXp(): int
    {
        return $this->totalXp;
    }

    public function setTotalXp(int $xp): self
    {
        $this->totalXp = $xp;
        return $this;
    }

    public function addXp(int $xp): self
    {
        $this->totalXp += $xp;
        return $this;
    }

    public function getCurrentLevel(): int
    {
        return $this->currentLevel;
    }

    public function setCurrentLevel(int $level): self
    {
        $this->currentLevel = $level;
        return $this;
    }

    public function calculateLevel(): int
    {
        return (int)floor($this->totalXp / 500) + 1;
    }

    public function getCreatedAt(): \DateTime
    {
        return $this->createdAt;
    }

    public function getUpdatedAt(): \DateTime
    {
        return $this->updatedAt;
    }

    public function setUpdatedAt(\DateTime $updatedAt): self
    {
        $this->updatedAt = $updatedAt;
        return $this;
    }

    public function getUserProgress(): Collection
    {
        return $this->userProgress;
    }

    public function getUserPortfolios(): Collection
    {
        return $this->userPortfolios;
    }

    public function addUserProgress(UserProgress $userProgress): self
    {
        if (!$this->userProgress->contains($userProgress)) {
            $this->userProgress->add($userProgress);
            $userProgress->setUser($this);
        }
        return $this;
    }

    public function removeUserProgress(UserProgress $userProgress): self
    {
        $this->userProgress->removeElement($userProgress);
        return $this;
    }

    public function addUserPortfolio(UserPortfolio $userPortfolio): self
    {
        if (!$this->userPortfolios->contains($userPortfolio)) {
            $this->userPortfolios->add($userPortfolio);
            $userPortfolio->setUser($this);
        }
        return $this;
    }

    public function removeUserPortfolio(UserPortfolio $userPortfolio): self
    {
        $this->userPortfolios->removeElement($userPortfolio);
        return $this;
    }

    public function getRoles(): array
    {
        $roles = $this->roles;
        if (!in_array('ROLE_USER', $roles)) {
            $roles[] = 'ROLE_USER';
        }
        return array_unique($roles);
    }

    public function setRoles(array $roles): self
    {
        $this->roles = $roles;
        return $this;
    }

    public function addRole(string $role): self
    {
        if (!in_array($role, $this->roles)) {
            $this->roles[] = $role;
        }
        return $this;
    }

    public function removeRole(string $role): self
    {
        $this->roles = array_filter($this->roles, fn($r) => $r !== $role);
        return $this;
    }
}
