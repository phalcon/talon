<?php

/**
 * This file is part of the Phalcon Talon.
 *
 * (c) Phalcon Team <team@phalcon.io>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

declare(strict_types=1);

namespace Phalcon\Talon\Tests\Unit\Cli;

use Composer\InstalledVersions;
use Phalcon\Talon\Cli\Kernel;
use Phalcon\Talon\Settings;
use Phalcon\Talon\Talon;
use PHPUnit\Framework\TestCase;

use function dirname;
use function fopen;
use function putenv;
use function rewind;
use function stream_get_contents;

use const PHP_EOL;

final class KernelTest extends TestCase
{
    /** @var resource */
    private $stderr;

    /** @var resource */
    private $stdout;

    protected function setUp(): void
    {
        $out = fopen('php://memory', 'w+');
        $err = fopen('php://memory', 'w+');
        $this->assertNotFalse($out);
        $this->assertNotFalse($err);
        $this->stdout = $out;
        $this->stderr = $err;
    }

    protected function tearDown(): void
    {
        Talon::reset();
    }

    public function testDecorationIsOffWhenNoColorIsSet(): void
    {
        putenv('NO_COLOR=1');

        try {
            $this->kernel()->handle(['talon', '--help']);
        } finally {
            putenv('NO_COLOR');
        }

        $output = $this->stream($this->stdout);

        $this->assertStringContainsString('((( talon ', $output);
        $this->assertStringNotContainsString("\033[", $output);
    }

    public function testHelpAndBareInvocationPrintUsage(): void
    {
        $this->assertSame(0, $this->kernel()->handle(['talon', '--help']));
        $this->assertStringContainsString('Usage:', $this->stream($this->stdout));

        $this->assertSame(0, $this->kernel()->handle(['talon']));
    }

    public function testHelpMarkIsColoredWhenDecorated(): void
    {
        $this->kernel(true)->handle(['talon', '--help']);

        $this->assertStringContainsString(
            "\033[38;5;36m(((\033[0m talon ",
            $this->stream($this->stdout)
        );
    }

    public function testHelpMarkIsPlainWhenNotDecorated(): void
    {
        $this->kernel(false)->handle(['talon', '--help']);

        $output = $this->stream($this->stdout);

        $this->assertStringContainsString('((( talon ', $output);
        $this->assertStringNotContainsString("\033[", $output);
    }

    public function testRunUsesTheRootOfTheSettings(): void
    {
        $this->useRoot($this->configuredProject());

        $code = $this->kernel()->handle(['talon', 'run', 'oracle']);

        $this->assertSame(1, $code);
        $this->assertSame(
            "talon: Unknown suite 'oracle'. Available suites: unit, db" . PHP_EOL,
            $this->stream($this->stderr)
        );
    }

    public function testSchemaReadsTheEnvOfTalonPhp(): void
    {
        $root = dirname(__DIR__, 2) . '/Fakes/Cli/schema-env';
        $this->useRoot($root);

        $code = $this->kernel()->handle(['talon', 'schema', 'sqlite']);

        $this->assertSame(1, $code);
        $this->assertSame(
            'talon: Invalid configuration: schema_source is not a directory: ' . $root . '/missing' . PHP_EOL,
            $this->stream($this->stderr)
        );
    }

    public function testSchemaRendersACleanErrorForAnUnknownDriver(): void
    {
        $code = $this->kernel()->handle(['talon', 'schema', 'oracle']);

        $this->assertSame(1, $code);
        $this->assertSame(
            "talon: Unknown database driver 'oracle'" . PHP_EOL,
            $this->stream($this->stderr)
        );
    }

    public function testSchemaUsesTheSettings(): void
    {
        $this->useRoot($this->configuredProject());

        $code = $this->kernel()->handle(['talon', 'schema', 'sqlite']);

        $this->assertSame(1, $code);
        $this->assertStringStartsWith(
            'talon: Invalid configuration: schema_source is not set',
            $this->stream($this->stderr)
        );
    }

    public function testSuitesListsTheRepoSuites(): void
    {
        $code = $this->kernel()->handle(['talon', 'suites']);

        $this->assertSame(0, $code);
        $this->assertStringContainsString('mysql', $this->stream($this->stdout));
    }

    public function testSuitesUsesTheRootOfTheSettings(): void
    {
        $this->useRoot($this->configuredProject());

        $code = $this->kernel()->handle(['talon', 'suites']);

        $this->assertSame(0, $code);
        $this->assertStringContainsString('custom/db.xml', $this->stream($this->stdout));
    }

    public function testUnknownCommandFails(): void
    {
        $code = $this->kernel()->handle(['talon', 'brew']);

        $this->assertSame(1, $code);
        $this->assertStringStartsWith(
            "talon: unknown command 'brew'" . PHP_EOL,
            $this->stream($this->stderr)
        );
        $this->assertStringContainsString('Usage:', $this->stream($this->stderr));
    }

    public function testUnknownSuiteRendersACleanError(): void
    {
        $code = $this->kernel()->handle(['talon', 'run', 'oracle']);

        $this->assertSame(1, $code);
        $this->assertSame(
            "talon: Unknown suite 'oracle'. Available suites: mariadb, mysql, pgsql, sqlite, unit" . PHP_EOL,
            $this->stream($this->stderr)
        );
    }

    public function testVersion(): void
    {
        $code = $this->kernel()->handle(['talon', '--version']);

        $this->assertSame(0, $code);
        $this->assertSame(
            'Talon ' . (InstalledVersions::getPrettyVersion('phalcon/talon') ?? 'dev') . PHP_EOL,
            $this->stream($this->stdout)
        );
    }

    private function configuredProject(): string
    {
        return dirname(__DIR__, 2) . '/Fakes/Cli/configured';
    }

    private function kernel(?bool $decorated = null): Kernel
    {
        return new Kernel($this->stdout, $this->stderr, $decorated);
    }

    /**
     * @param resource $stream
     */
    private function stream($stream): string
    {
        rewind($stream);

        return (string) stream_get_contents($stream);
    }

    private function useRoot(string $root): void
    {
        Talon::useSettings(Settings::fromArray(['root' => $root]));
    }
}
