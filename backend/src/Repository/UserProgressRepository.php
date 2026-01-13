<?php

namespace App\Repository;

use App\Entity\Direction;
use App\Entity\Skill;
use App\Entity\User;
use App\Entity\UserProgress;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<UserProgress>
 */
class UserProgressRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, UserProgress::class);
    }

	public function findByUserAndSkill(User $user, Skill $skill): ?UserProgress
	{
		return $this->createQueryBuilder('up')
			->where('up.user = :user')
			->andWhere('up.skill = :skill')
			->setParameter('user', $user)
			->setParameter('skill', $skill)
			->getQuery()
			->getOneOrNullResult();
    }

	public function findByUserAndProject(User $user, int $projectId): array
	{
		return $this->createQueryBuilder('up')
			->innerJoin('up.skill', 's')
			->innerJoin('up.project', 'p')
			->where('up.user = :user')
			->andWhere('up.project = :projectId')
			->setParameter('user', $user)
			->setParameter('projectId', $projectId)
			->getQuery()
			->getResult();
	}

	public function getProjectProgress(User $user, int $projectId): ?array
	{
		return $this->createQueryBuilder('up')
			->select('COUNT(CASE WHEN up.status = :completed THEN 1 END) as completedSkills')
			->addSelect('COUNT(up.id) as totalSkills')
			->innerJoin('up.skill', 's')
			->innerJoin('up.project', 'p')
			->where('up.user = :user')
			->andWhere('up.project = :projectId')
			->setParameter('user', $user)
			->setParameter('projectId', $projectId)
			->getQuery()
			->getOneOrNullResult();
	}

    /**
     * Получить прогресс пользователя по всем навыкам в направлении
     *
     * @return UserProgress[]  // массив UserProgress для всех skills в Direction
     */
    public function getDirectionProgress(User $user, Direction $direction): array
    {
        return $this->createQueryBuilder('up')
            ->innerJoin('up.skill', 's')
            ->innerJoin('s.direction', 'd')
            ->where('up.user = :user')
            ->andWhere('d.id = :directionId')
            ->setParameter('user', $user)
            ->setParameter('directionId', $direction->getId())
            ->orderBy('s.position', 'ASC')
            ->getQuery()
            ->getResult();
    }
}
