<?php

namespace App\Command;

use App\Entity\Direction;
use App\Entity\Skill;
use App\Entity\SkillDependency;
use App\Entity\Question;
use App\Entity\Project;
use App\Entity\ProjectTask;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;

#[AsCommand(
    name: 'app:load-content',
    description: 'Load content from JSON files into database'
)]
class LoadContentCommand extends Command
{
    public function __construct(private EntityManagerInterface $em)
    {
        parent::__construct();
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $io = new SymfonyStyle($input, $output);
        $contentPath = __DIR__ . '/../../data/content';

        try {
            // Load Directions
            $io->section('Loading Directions...');
            $this->loadDirections($contentPath);
            $io->success('Directions loaded');

            // Load Skills
            $io->section('Loading Skills...');
            $this->loadSkills($contentPath);
            $io->success('Skills loaded');

            // Load Skill Dependencies
            $io->section('Loading Skill Dependencies...');
            $this->loadSkillDependencies($contentPath);
            $io->success('Skill Dependencies loaded');

            // Load Questions
            $io->section('Loading Questions...');
            $this->loadQuestions($contentPath);
            $io->success('Questions loaded');

            // Load Projects
            $io->section('Loading Projects...');
            $this->loadProjects($contentPath);
            $io->success('Projects loaded');

            // Load Project Tasks
            $io->section('Loading Project Tasks...');
            $this->loadProjectTasks($contentPath);
            $io->success('Project Tasks loaded');

            $io->success('All content loaded successfully!');
            return Command::SUCCESS;
        } catch (\Exception $e) {
            $io->error('Error: ' . $e->getMessage());
            return Command::FAILURE;
        }
    }

    private function loadDirections(string $path): void
    {
        $data = json_decode(file_get_contents($path . '/directions.json'), true);

        foreach ($data as $item) {
            $direction = new Direction();
            $direction->setName($item['name']);
            $direction->setDescription($item['description']);
            $direction->setCreatedAt(new \DateTime($item['createdAt']));

            $this->em->persist($direction);
        }

        $this->em->flush();
    }

    private function loadSkills(string $path): void
    {
        $data = json_decode(file_get_contents($path . '/skills.json'), true);
        $directions = $this->em->getRepository(Direction::class)->findAll();

        $directionMap = array_reduce(
            $directions,
            fn($acc, $d) => [...$acc, $d->getName() => $d],
            []
        );

        foreach ($data as $item) {
            $directionName = $item['directionName'] ?? null;
            if (!$directionName || !isset($directionMap[$directionName])) {
                throw new \InvalidArgumentException(
                    "Direction '{$directionName}' not found for skill '{$item['name']}'"
                );
            }

            $skill = new Skill();
            $skill->setName($item['name']);
            $skill->setDescription($item['description']);
            $skill->setPosition($item['position']);
            $skill->setLevel($item['level']);
            $skill->setPublished($item['isPublished']);
            $skill->setXpReward($item['xpReward']);
            $skill->setCreatedAt(new \DateTime($item['createdAt']));
            $skill->setDirection($directionMap[$directionName]);

            $this->em->persist($skill);
        }

        $this->em->flush();
    }

    private function loadSkillDependencies(string $path): void
    {
        $filePath = $path . '/skill_dependencies.json';
        if (!file_exists($filePath)) {
            return;
        }

        $data = json_decode(file_get_contents($filePath), true);
        $skills = $this->em->getRepository(Skill::class)->findAll();

        $skillMap = array_reduce(
            $skills,
            fn($acc, $s) => [...$acc, $s->getName() => $s],
            []
        );

        foreach ($data as $item) {
            $skillName = $item['skillName'] ?? null;
            $prerequisiteName = $item['prerequisiteSkillName'] ?? null;

            if (!$skillName || !isset($skillMap[$skillName])) {
                throw new \InvalidArgumentException(
                    "Skill '{$skillName}' not found for dependency"
                );
            }

            if (!$prerequisiteName || !isset($skillMap[$prerequisiteName])) {
                throw new \InvalidArgumentException(
                    "Prerequisite skill '{$prerequisiteName}' not found"
                );
            }

            $dependency = new SkillDependency();
            $dependency->setSkill($skillMap[$skillName]);
            $dependency->setPrerequisiteSkill($skillMap[$prerequisiteName]);
            $dependency->setPosition($item['position']);
            $dependency->setCreatedAt(new \DateTime($item['createdAt']));

            $this->em->persist($dependency);
        }

        $this->em->flush();
    }

    private function loadQuestions(string $path): void
    {
        $data = json_decode(file_get_contents($path . '/questions.json'), true);
        $skills = $this->em->getRepository(Skill::class)->findAll();

        $skillMap = array_reduce(
            $skills,
            fn($acc, $s) => [...$acc, $s->getName() => $s],
            []
        );

        foreach ($data as $item) {
            $skillName = $item['skillName'] ?? null;

            if (!$skillName || !isset($skillMap[$skillName])) {
                throw new \InvalidArgumentException(
                    "Skill '{$skillName}' not found for question '{$item['question']}'"
                );
            }

            $question = new Question();
            $question->setType($item['type']);
            $question->setQuestion($item['question']);
            $question->setOptions($item['options']);
            $question->setCorrectAnswer($item['correctAnswer']);
            $question->setPosition($item['position']);
            $question->setXpReward($item['xpReward']);
            $question->setSkill($skillMap[$skillName]);

            $this->em->persist($question);
        }

        $this->em->flush();
    }

    private function loadProjects(string $path): void
    {
        $data = json_decode(file_get_contents($path . '/projects.json'), true);
        $skills = $this->em->getRepository(Skill::class)->findAll();

        $skillMap = array_reduce(
            $skills,
            fn($acc, $s) => [...$acc, $s->getName() => $s],
            []
        );

        foreach ($data as $item) {
            $project = new Project();
            $project->setName($item['name']);
            $project->setDescription($item['description']);
            $project->setDifficultyLevel($item['difficultyLevel']);
            $project->setPosition($item['position']);
            $project->setTotalXp($item['totalXp']);
            $project->setCreatedAt(new \DateTime($item['createdAt']));

            $skillNames = $item['skillNames'] ?? [];
            foreach ($skillNames as $skillName) {
                if (isset($skillMap[$skillName])) {
                    $project->addSkill($skillMap[$skillName]);
                }
            }

            $this->em->persist($project);
        }

        $this->em->flush();
    }

    private function loadProjectTasks(string $path): void
    {
        $filePath = $path . '/project_tasks.json';
        if (!file_exists($filePath)) {
            return;
        }

        $data = json_decode(file_get_contents($filePath), true);
        $projects = $this->em->getRepository(Project::class)->findAll();
        $skills = $this->em->getRepository(Skill::class)->findAll();

        $projectMap = array_reduce(
            $projects,
            fn($acc, $p) => [...$acc, $p->getName() => $p],
            []
        );

        $skillMap = array_reduce(
            $skills,
            fn($acc, $s) => [...$acc, $s->getName() => $s],
            []
        );

        foreach ($data as $item) {
            $projectName = $item['projectName'] ?? null;

            if (!$projectName || !isset($projectMap[$projectName])) {
                throw new \InvalidArgumentException(
                    "Project '{$projectName}' not found for task '{$item['name']}'"
                );
            }

            $task = new ProjectTask();
            $task->setProject($projectMap[$projectName]);
            $task->setName($item['name']);
            $task->setDescription($item['description']);
            $task->setPosition($item['position']);
            $task->setDifficulty($item['difficulty']);
            $task->setXpReward($item['xpReward']);
            $task->setOptional($item['isOptional']);
            $task->setEstimatedDays($item['estimatedDays']);
            $task->setCreatedAt(new \DateTime($item['createdAt']));

            $skillName = $item['skillName'] ?? null;
            if ($skillName && isset($skillMap[$skillName])) {
                $task->setSkill($skillMap[$skillName]);
            }

            $this->em->persist($task);
        }

        $this->em->flush();
    }
}
