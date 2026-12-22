<?php

declare(strict_types=1);

namespace Arueckauer\SymmetricalOctoRobot;

use Psr\Log\LoggerInterface;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;

final class GreetCommand extends Command
{
    public function __construct(private readonly LoggerInterface $logger)
    {
        parent::__construct('greet');
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $this->logger->info('Greeting requested');
        $output->writeln('Hello from the main app');

        return Command::SUCCESS;
    }
}
