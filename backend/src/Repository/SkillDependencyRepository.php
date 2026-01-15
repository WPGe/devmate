<?php
namespace App\Repository;

use App\Entity\SkillDependency;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

class SkillDependencyRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, SkillDependency::class);
    }

    public function findById(int $id): ?SkillDependency
    {
        return $this->find($id);
    }
}
