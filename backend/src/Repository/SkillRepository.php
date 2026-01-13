<?php
namespace App\Repository;

use App\Entity\Skill;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

class SkillRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Skill::class);
    }

    public function findByProjectOrdered(int $projectId): array
    {
        return $this->createQueryBuilder('s')
            ->where('s.project = :projectId')
            ->setParameter('projectId', $projectId)
            ->orderBy('s.position', 'ASC')
            ->getQuery()
            ->getResult();
    }

    public function findByQuestionId(int $questionId): ?Skill
    {
        return $this->createQueryBuilder('s')
            ->innerJoin('s.questions', 'q')
            ->where('q.id = :questionId')
            ->setParameter('questionId', $questionId)
            ->getQuery()
            ->getOneOrNullResult();
    }

    public function findByDirectionWithOptions(
        int $directionId,
        ?int $userId = null,
        bool $withProgress = false,
    ): array
    {
        $query = $this->createQueryBuilder('s')
            ->where('s.direction = :directionId')
            ->setParameter('directionId', $directionId)
            ->orderBy('s.position', 'ASC');

        if($withProgress && !is_null($userId)) {
            $query
                ->leftJoin('s.userProgress', 'up', 'WITH', 'up.user = :userId')
                ->addSelect('up')
                ->setParameter('userId', $userId);
        }

        return $query->getQuery()->getResult();
    }

    public function findById(int $id): ?Skill
    {
        return $this->find($id);
    }
}
