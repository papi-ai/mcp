<?php

/*
 * This file is part of PapiAI,
 * A simple but powerful PHP library for building AI agents.
 *
 * (c) Marcello Duarte <marcello.duarte@gmail.com>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

declare(strict_types=1);

use Mcp\Client\Transport\StdioTransport;

/**
 * The fixture MCP server over stdio, started with the given flags ("handshake-only", "collide", "crash").
 *
 * @param list<string> $flags
 */
function fixtureServer(array $flags = []): StdioTransport
{
    return stdioServer([__DIR__ . '/Fixtures/server.php', ...$flags]);
}

/**
 * PHP run with the given arguments as a stdio server.
 *
 * Skips the test where that cannot work: before PHP 8.5, Windows reports an idle pipe as
 * readable, and the SDK's transport then blocks reading it.
 *
 * @param list<string> $arguments
 */
function stdioServer(array $arguments): StdioTransport
{
    if (PHP_OS_FAMILY === 'Windows' && PHP_VERSION_ID < 80500) {
        test()->markTestSkipped('A stdio server needs PHP 8.5 or newer on Windows.');
    }

    return new StdioTransport(PHP_BINARY, $arguments);
}
