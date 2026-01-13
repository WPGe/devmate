<?php

namespace App\Command;

use App\Queue\QueueTraining;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputArgument;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;

#[AsCommand(
    name: 'app:queue:train',
    description: 'Training command for RabbitMQ'
)]
class QueueTrainingCommand extends Command
{
    public function __construct(
        private readonly QueueTraining $training
    ) {
        parent::__construct();
    }

    protected function configure(): void
    {
        $this
            ->addArgument('action', InputArgument::REQUIRED, 'publish or consume')
            ->addArgument('mode', InputArgument::OPTIONAL, 'ack/reject/requeue/error/nack');
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $action = $input->getArgument('action');
        $mode = $input->getArgument('mode');

        if ($action === 'publish') {
            $this->training->publish($mode ?? 'ack');
            return Command::SUCCESS;
        }

        if ($action === 'consume') {
            $this->training->consume();
            return Command::SUCCESS;
        }

        $output->writeln("<error>Unknown action: $action</error>");

        return Command::FAILURE;
    }
}
