<?php

namespace App\DataFixtures;

use App\Entity\Project;
use App\Entity\ProjectTask;
use App\Entity\Skill;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Common\DataFixtures\DependentFixtureInterface;
use Doctrine\Persistence\ObjectManager;

class ProjectTaskFixture extends Fixture implements DependentFixtureInterface
{
    public const REFERENCE_PROJECT_TASK = 'project_task';

    public function getDependencies(): array
    {
        return [
            QuestionFixture::class,
            ProjectFixture::class,
        ];
    }

    public function load(ObjectManager $manager): void
    {
        $task = new ProjectTask();
        $task->setProject($this->getReference(ProjectFixture::REFERENCE_PROJECT_PHP_BASICS, Project::class));
        $task->setName('Настройка проекта Symfony');
        $task->setDescription( "Инициализировать новый Symfony проект, настроить окружение и зависимости");
        $task->setPosition(1);
        $task->setDifficulty("easy");
        $task->setXpReward(50);
        $task->setOptional(false);
        $task->setEstimatedDays(0.5);
        $task->setCreatedAt(new \DateTime("2026-01-15T09:00:00Z"));
        $task->setSkill($this->getReference(QuestionFixture::SKILL_REFERENCE, Skill::class));

        $manager->persist($task);
        $this->addReference(self::REFERENCE_PROJECT_TASK, $task);

        $manager->flush();
    }
}
