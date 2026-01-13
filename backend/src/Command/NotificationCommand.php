<?php

namespace App\Command;

use App\Queue\Notification\NotificationConsumer;
use App\Queue\Notification\NotificationProducer;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputArgument;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;

#[AsCommand(name: 'app:notifications')]
class NotificationCommand extends Command
{
    public function __construct(
        private readonly NotificationProducer $producer,
        private readonly NotificationConsumer $consumer
    ) {
        parent::__construct();
    }

    protected function configure(): void
    {
        $this
            ->addArgument('action', InputArgument::REQUIRED, 'publish|consume');
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $action = $input->getArgument('action');

        echo 'test';

        if ($action === 'publish') {
            $this->producer->publish([
                'user_id' => 1,
                'email' => 'test@mail.ru',
                'template' => 'some_theme',
            ]);
            return Command::SUCCESS;
        }

        if ($action === 'consume') {
            $this->consumer->consume();
            return Command::SUCCESS;
        }

        $output->writeln("Unknown action: $action");
        return Command::FAILURE;
    }
}
