<?php declare(strict_types=1);

namespace App\GraphQL\Queries;

class Ping
{
    public function __invoke(): string
    {
        return 'pong';
    }
}
