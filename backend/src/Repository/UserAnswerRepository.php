<?php
namespace App\Repository;

use App\Entity\User;
use App\Entity\Question;
use App\Entity\UserAnswer;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

class UserAnswerRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, UserAnswer::class);
    }

    public function findByUserAndQuestion(User $user, Question $question): ?UserAnswer
    {
        return $this->createQueryBuilder('ua')
            ->where('ua.user = :user')
            ->andWhere('ua.question = :question')
            ->setParameter('user', $user)
            ->setParameter('question', $question)
            ->getQuery()
            ->getOneOrNullResult();
    }

    public function findByUserAndSkill(User $user, int $skillId): array
    {
        return $this->createQueryBuilder('ua')
            ->innerJoin('ua.question', 'q')
            ->innerJoin('q.skill', 's')
            ->where('ua.user = :user')
            ->andWhere('s.id = :skillId')
            ->setParameter('user', $user)
            ->setParameter('skillId', $skillId)
            ->orderBy('q.position', 'ASC')
            ->getQuery()
            ->getResult();
    }

    public function countCorrectAnswersBySkill(User $user, int $skillId): int
    {
        return (int)$this->createQueryBuilder('ua')
            ->select('COUNT(ua.id)')
            ->innerJoin('ua.question', 'q')
            ->innerJoin('q.skill', 's')
            ->where('ua.user = :user')
            ->andWhere('s.id = :skillId')
            ->andWhere('ua.isCorrect = true')
            ->setParameter('user', $user)
            ->setParameter('skillId', $skillId)
            ->getQuery()
            ->getSingleScalarResult();
    }
}
