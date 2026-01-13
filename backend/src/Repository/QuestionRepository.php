<?php
namespace App\Repository;

use App\Entity\Question;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

class QuestionRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Question::class);
    }

    public function findBySkillOrdered(int $skillId): array
    {
        return $this->createQueryBuilder('q')
            ->where('q.skill = :skillId')
            ->setParameter('skillId', $skillId)
            ->orderBy('q.position', 'ASC')
            ->getQuery()
            ->getResult();
    }

    /**
     * @param int $skillId
     * @param int|null $userId
     * @param bool $withProgress
     * @return Question[]
     */
    public function findBySkillWithOptions(
        int $skillId,
        ?int $userId = null,
        bool $withProgress = false,
    ): array
    {
        $query = $this->createQueryBuilder('q')
            ->where('q.skill = :skillId')
            ->setParameter('skillId', $skillId)
            ->orderBy('q.position', 'ASC');

        if($withProgress && !is_null($userId)) {
            $query
                ->leftJoin('q.userAnswers', 'ua', 'WITH', 'ua.user = :userId')
                ->addSelect('ua')
                ->setParameter('userId', $userId);
        }

        return $query->getQuery()->getResult();
    }

    public function findById(int $id): ?Question
    {
        return $this->find($id);
    }
}
