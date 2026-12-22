<?php

declare(strict_types=1);

namespace Arueckauer\SymmetricalOctoRobot\Mock;

use Dotenv\Dotenv;
use Ramsey\Uuid\Uuid;

final class MockResponse
{
    /** @return array{id: string, name: string|null} */
    public static function create(string $env): array
    {
        return [
            'id'   => Uuid::uuid4()->toString(),
            'name' => Dotenv::parse($env)['APP_NAME'] ?? null,
        ];
    }
}
