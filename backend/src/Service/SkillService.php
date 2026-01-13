<?php
namespace App\Service;

use App\Entity\Skill;
use App\Entity\User;
use App\Entity\UserProgress;
use App\Repository\SkillRepository;
use App\Repository\UserProgressRepository;
use App\Service\Builder\SkillResponseBuilder;
use Doctrine\ORM\EntityManagerInterface;

class SkillService
{
    public function __construct(
        private SkillRepository $skillRepository,
        private UserProgressRepository $userProgressRepository,
        private EntityManagerInterface $entityManager,
        private SkillResponseBuilder $responseBuilder,
    ) {}

    public function getSkillsByProject(int $projectId): array
    {
        return $this->skillRepository->findByProjectOrdered($projectId);
    }

    public function getSkillWithProgress(int $skillId, User $user): array
    {
        $skill = $this->skillRepository->findById($skillId);

        if (!$skill) {
            throw new \Exception('Skill not found');
        }

        $userProgress = $this->userProgressRepository->findByUserAndSkill($user, $skill);

        if (!$userProgress) {
            $userProgress = new UserProgress($user, $skill);
            $this->entityManager->persist($userProgress);
            $this->entityManager->flush();
        }

        return [
            'skill' => $skill,
            'progress' => $userProgress,
        ];
    }

    public function startSkill(User $user, Skill $skill): UserProgress
    {
        $progress = $this->userProgressRepository->findByUserAndSkill($user, $skill);

        if (!$progress) {
            $progress = new UserProgress($user, $skill);
        }

        $progress->start();
        $this->entityManager->persist($progress);
        $this->entityManager->flush();

        return $progress;
    }

    public function completeSkill(User $user, Skill $skill, int $xpEarned): void
    {
        $progress = $this->userProgressRepository->findByUserAndSkill($user, $skill);

        if (!$progress) {
            throw new \Exception('User progress not found');
        }

        $progress->complete();
        $progress->setXpEarned($xpEarned);

        $user->addXp($xpEarned);
        $user->setCurrentLevel($user->calculateLevel());

        $this->entityManager->persist($progress);
        $this->entityManager->persist($user);
        $this->entityManager->flush();
    }

    public function getSkillsByDirection(
        int $directionId,
        ?User $user = null,
        bool $withProgress = false,
    ): array
    {
        $skills = $this->skillRepository->findByDirectionWithOptions(
            $directionId,
            $user?->getId(),
            $withProgress
        );

        return $this->responseBuilder->buildSkillsList($skills, $withProgress);
    }
}
