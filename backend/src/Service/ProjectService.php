<?php
namespace App\Service;

use App\Entity\Project;
use App\Entity\User;
use App\Entity\UserPortfolio;
use App\Repository\ProjectRepository;
use App\Repository\UserPortfolioRepository;
use Doctrine\ORM\EntityManagerInterface;

class ProjectService
{
    public function __construct(
        private ProjectRepository $projectRepository,
        private UserPortfolioRepository $userPortfolioRepository,
        private EntityManagerInterface $entityManager,
    ) {}

    public function getAllProjects(): array
    {
        return $this->projectRepository->findAllOrdered();
    }

    public function getProjectWithSkills(int $projectId): ?Project
    {
        return $this->projectRepository->findById($projectId);
    }

    public function initializeProjectForUser(User $user, Project $project): void
    {
        $existing = $this->userPortfolioRepository->findByUserAndProject($user, $project);

        if (!$existing) {
            $portfolio = new UserPortfolio($user, $project);
            $this->entityManager->persist($portfolio);
            $this->entityManager->flush();
        }
    }
}
