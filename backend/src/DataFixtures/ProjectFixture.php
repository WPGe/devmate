<?php

namespace App\DataFixtures;

use App\Entity\Project;
use App\Entity\Skill;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Common\DataFixtures\DependentFixtureInterface;
use Doctrine\Persistence\ObjectManager;

class ProjectFixture extends Fixture implements DependentFixtureInterface
{
    public const REFERENCE_PROJECT_PHP_BASICS = 'project_php_basics';

    public function getDependencies(): array
    {
        return [QuestionFixture::class];
    }

    public function load(ObjectManager $manager): void
    {
        $project1 = new Project();
        $project1->setName('Основы PHP');
        $project1->setDescription('Изучите основные концепции PHP...');
        $project1->setPosition(1);
        $project1->setTotalXp(1000);
        $project1->setDifficultyLevel('beginner');
        $project1->setCreatedAt(new \DateTime());
        $project1->addSkill($this->getReference(QuestionFixture::SKILL_REFERENCE, Skill::class));

        $manager->persist($project1);
        $this->addReference(self::REFERENCE_PROJECT_PHP_BASICS, $project1);

        $manager->flush();
    }
}
