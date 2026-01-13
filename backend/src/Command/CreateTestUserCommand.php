<?php

namespace App\Command;

use App\OldEntityes\User;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;

#[AsCommand(
    name: 'app:create-test-user',
    description: 'Add a short description for your command',
)]
class CreateTestUserCommand extends Command
{
    public function __construct(
        private readonly EntityManagerInterface $em,
    )
    {
        parent::__construct();
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $user = new User();
        $user->setEmail('test@example.com');

        $this->em->persist($user);
        $this->em->flush();

        $output->writeln("<info>Создан пользователь test@example.com / test123</info>");

        return Command::SUCCESS;
    }
}
