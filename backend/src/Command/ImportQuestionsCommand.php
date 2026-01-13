<?php

namespace App\Command;

use App\OldEntityes\Question;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Yaml\Yaml;

#[AsCommand(
    name: 'app:import-questions',
    description: 'Add a short description for your command',
)]
class ImportQuestionsCommand extends Command
{
    private string $questionsPath = __DIR__ . "/../../data/questions";

    public function __construct(private readonly EntityManagerInterface $em)
    {
        parent::__construct();
    }

    protected function configure(): void
    {
        $this
            ->setDescription('Импортирует вопросы из .md файлов в БД');
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $path = rtrim($this->questionsPath, '/');

        if (!is_dir($path)) {
            $output->writeln("<error>Папка не найдена: $path</error>");
            return Command::FAILURE;
        }

        $files = glob("$path/*.md");
        $imported = 0;

        foreach ($files as $file) {
            $content = file_get_contents($file);

            // Парсим YAML-блок
            if (!preg_match('/^---(.*?)---(.*)$/s', $content, $matches)) {
                $output->writeln("<comment>Пропускаем файл (не формат): $file</comment>");
                continue;
            }

            $yaml = Yaml::parse(trim($matches[1]));
            $text = trim($matches[2]);

            $question = new Question();
            $question->setTopic($yaml['topic']);
            $question->setText($text);
            $question->setPoints($yaml['points']);
            $question->setKeywords($yaml['keywords'] ?? []);
            $question->setIdealAnswer(trim($yaml['ideal_answer'] ?? ''));

            $this->em->persist($question);
            $imported++;
        }

        $this->em->flush();
        $output->writeln("<info>Импортировано вопросов: $imported</info>");

        return Command::SUCCESS;
    }
}
