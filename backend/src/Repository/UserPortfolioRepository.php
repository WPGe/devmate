<?php
namespace App\Repository;

use App\Entity\User;
use App\Entity\Project;
use App\Entity\UserPortfolio;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

class UserPortfolioRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, UserPortfolio::class);
    }

    public function findByUserAndProject(User $user, Project $project): ?UserPortfolio
    {
        return $this->createQueryBuilder('up')
            ->where('up.user = :user')
            ->andWhere('up.project = :project')
            ->setParameter('user', $user)
            ->setParameter('project', $project)
            ->getQuery()
            ->getOneOrNullResult();
    }

    public function findCompletedByUser(User $user): array
    {
        return $this->createQueryBuilder('up')
            ->where('up.user = :user')
            ->andWhere('up.status = :completed')
            ->setParameter('user', $user)
            ->setParameter('completed', UserPortfolio::STATUS_COMPLETED)
            ->orderBy('up.completedAt', 'DESC')
            ->getQuery()
            ->getResult();
    }
}
