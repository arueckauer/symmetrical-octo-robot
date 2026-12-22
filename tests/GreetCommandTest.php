<?php

declare(strict_types=1);

namespace Arueckauer\SymmetricalOctoRobot\Test;

use Arueckauer\SymmetricalOctoRobot\GreetCommand;
use Monolog\Handler\TestHandler;
use Monolog\Logger;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Console\Tester\CommandTester;

final class GreetCommandTest extends TestCase
{
    public function testGreetsAndLogs(): void
    {
        $handler = new TestHandler();
        $tester  = new CommandTester(new GreetCommand(new Logger('test', [$handler])));

        self::assertSame(0, $tester->execute([]));
        self::assertStringContainsString('Hello from the main app', $tester->getDisplay());
        self::assertTrue($handler->hasInfo('Greeting requested'));
    }
}
