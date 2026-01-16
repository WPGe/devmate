<?php

namespace App\Repository;

use App\Entity\Project;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Project>
 */
final class ProjectRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Project::class);
    }

    /**
     * @param int|null $directionId
     * @param int|null $userId
     * @param bool $withProgress
     *
     * @return Project[]
     */
    public function findWithFilters(
        ?int    $directionId = NULL,
        ?int    $userId = NULL,
        bool    $withProgress = false,
    ): array
    {
        $qb = $this->createQueryBuilder('p')
            ->orderBy('p.position', 'ASC');

        if($directionId !== NULL)
        {
            $qb->join('p.skills', 's')
                ->join('s.direction', 'd')
                ->andWhere('d.id = :directionId')
                ->setParameter('directionId', $directionId)
                ->distinct();
        }

        if($withProgress && $userId !== NULL)
        {
            $qb->leftJoin('p.userPortfolios', 'up', 'WITH', 'up.user = :userId')
                ->addSelect('up')
                ->setParameter('userId', $userId);
        }

        return $qb
            ->getQuery()
            ->getResult();
    }

    public function findWithOptions(
        int  $projectId,
        ?int $userId = null,
        bool $withTasks = false,
        bool $withProgress = false,
        bool $withSkills = false,
    ): ?Project
    {
        $qb = $this->createQueryBuilder('p')
            ->where('p.id = :projectId')
            ->setParameter('projectId', $projectId);

        if($withTasks)
        {
            $qb->leftJoin('p.tasks', 'pt')
                ->addSelect('pt')
                ->orderBy('pt.position', 'ASC');
        }

        if($withProgress && $userId !== NULL)
        {
            $qb->leftJoin('p.userPortfolios', 'up', 'WITH', 'up.user = :userId')
                ->addSelect('up')
                ->setParameter('userId', $userId);
        }

        if($withSkills)
        {
            $qb->leftJoin('p.skills', 'ps')
                ->addSelect('ps');
        }

        return $qb->getQuery()->getOneOrNullResult();
    }
}
