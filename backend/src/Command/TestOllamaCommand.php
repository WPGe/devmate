<?php

namespace App\Command;

use App\Service\OllamaAnswerVerifier;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;

#[AsCommand(name: 'app:test-ollama')]
class TestOllamaCommand extends Command
{
    public function __construct(private OllamaAnswerVerifier $verifier)
    {
        parent::__construct();
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $io = new SymfonyStyle($input, $output);

        $question = "Какие ты знаешь типы данных для колонок таблицы?";
        $expected = "datetime, varchar, int, text";
        $user     = "datetime, varchar, int";

        $io->writeln("Вопрос: $question");
        $io->writeln("Эталон: $expected");
        $io->writeln("Студент: $user");
        $io->newLine();

        $result = $this->verifier->verify($question, $expected, $user);

        $io->success('Ответ модели:');
        $io->writeln('score: ' . ($result['score'] ?? 'null'));
        $io->writeln('feedback: ' . ($result['feedback'] ?? 'null'));

        return Command::SUCCESS;
    }
}
