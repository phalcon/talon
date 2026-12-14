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

use Phalcon\Talon\Cli\Command\SchemaCommand;
use Phalcon\Talon\Exceptions\InvalidConfiguration;
use Phalcon\Talon\Exceptions\UnknownDriver;
use Phalcon\Talon\Settings;
use Phalcon\Talon\Traits\FileSystemTrait;
use PHPUnit\Framework\TestCase;

use function dirname;
use function file_get_contents;
use function fopen;
use function glob;
use function mkdir;
use function rewind;
use function rmdir;
use function stream_get_contents;

use const PHP_EOL;

final class SchemaCommandTest extends TestCase
{
    use FileSystemTrait;

    private string $output = '';

    protected function setUp(): void
    {
        parent::setUp();

        $this->output = __DIR__ . '/../../_output/schema-command';
    }

    protected function tearDown(): void
    {
        // Mutation runs leave debris under misspelled paths, including
        // dotfiles that glob() will not match. safeDeleteDirectory() walks
        // the tree itself, so nothing survives to make rmdir() warn.
        $this->safeDeleteDirectory($this->output);
        parent::tearDown();
    }

    public function testDriverNameWritesTheFolderOfItsDialect(): void
    {
        $this->assertSame(0, $this->command()->execute(['mariadb']));

        $this->assertFileExists($this->output . '/mysql/manifest.json');
        $this->assertDirectoryDoesNotExist($this->output . '/mariadb');
    }

    public function testMissingOutputSettingThrows(): void
    {
        $this->assertRejected(
            ['schema_source' => 'schemas', 'schema_output' => ''],
            'schema_output',
            $this->output . '/mysql'
        );
    }

    public function testMissingSourceSettingThrows(): void
    {
        $this->assertRejected(
            ['schema_source' => '', 'schema_output' => 'out'],
            'schema_source',
            $this->output . '/out'
        );
    }

    public function testSourceThatIsNotADirectoryThrows(): void
    {
        $this->assertRejected(
            ['schema_source' => 'missing', 'schema_output' => 'out'],
            $this->output . '/missing',
            $this->output . '/out'
        );
    }

    public function testTheEnvOfTalonPhpWinsOverTheSettings(): void
    {
        $namespace = 'Phalcon\\Talon\\Tests\\Fixtures\\Schema';
        $stdout    = fopen('php://memory', 'rb+');
        $this->assertIsResource($stdout);

        $command = new SchemaCommand(
            Settings::fromArray(['root' => $this->root(), 'schema_output' => 'tests/_output/schema-command/shell']),
            $stdout,
            [
                'schema_source'    => 'tests/Fixtures/Schema',
                'schema_namespace' => $namespace,
                'schema_output'    => 'tests/_output/schema-command/talon',
                'schema_pre'       => $namespace . '\\PreSchema',
                'schema_post'      => $namespace . '\\PostSchema',
            ]
        );

        $this->assertSame(0, $command->execute(['sqlite']));

        $this->assertFileExists($this->output . '/talon/sqlite/manifest.json');
        $this->assertDirectoryDoesNotExist($this->output . '/shell');
    }

    public function testUnknownDriverArgumentThrows(): void
    {
        $this->expectException(UnknownDriver::class);

        $this->command()->execute(['oracle']);
    }

    public function testWritesEveryDialectByDefault(): void
    {
        $this->assertSame(0, $this->command()->execute());

        $this->assertFileExists($this->output . '/mysql/manifest.json');
        $this->assertFileExists($this->output . '/pgsql/manifest.json');
        $this->assertFileExists($this->output . '/sqlite/manifest.json');

        $this->assertStringContainsString(
            'DROP TABLE IF EXISTS `widgets`;',
            (string) file_get_contents($this->output . '/mysql/widgets.sql')
        );
    }

    public function testWritesEveryRequestedDialectAndReportsEachPath(): void
    {
        $stdout = fopen('php://memory', 'rb+');
        $this->assertIsResource($stdout);

        $this->assertSame(0, $this->command($stdout)->execute(['mysql', 'sqlite']));

        rewind($stdout);
        $reported = (string) stream_get_contents($stdout);

        $this->assertSame(
            'Wrote ' . $this->root() . '/tests/_output/schema-command/mysql' . PHP_EOL
            . 'Wrote ' . $this->root() . '/tests/_output/schema-command/sqlite' . PHP_EOL,
            $reported
        );

        $this->assertFileExists($this->output . '/mysql/manifest.json');
        $this->assertFileExists($this->output . '/sqlite/manifest.json');
        $this->assertDirectoryDoesNotExist($this->output . '/pgsql');
    }

    public function testWritesOnlyTheRequestedDialect(): void
    {
        $this->assertSame(0, $this->command()->execute(['sqlite']));

        $this->assertFileExists($this->output . '/sqlite/manifest.json');
        $this->assertDirectoryDoesNotExist($this->output . '/mysql');
    }

    /**
     * The project root is the output folder, with an empty "schemas" folder,
     * so only the setting under test is wrong.
     *
     * @param array<string, string> $settings
     */
    private function assertRejected(array $settings, string $reported, string $notWritten): void
    {
        mkdir($this->output . '/schemas', 0777, true);

        $stdout = fopen('php://memory', 'rb+');
        $this->assertIsResource($stdout);

        $command = new SchemaCommand(Settings::fromArray(['root' => $this->output] + $settings), $stdout);

        try {
            $command->execute();
        } catch (InvalidConfiguration $exception) {
            $this->assertStringContainsString($reported, $exception->getMessage());
            $this->assertDirectoryDoesNotExist($notWritten);

            return;
        }

        $this->fail('The command accepted an invalid schema setting');
    }

    /**
     * @param resource|null $stdout
     */
    private function command($stdout = null): SchemaCommand
    {
        $namespace = 'Phalcon\\Talon\\Tests\\Fixtures\\Schema';

        // fromArray() folds every key except root/db/paths/services into
        // `extra`, so the schema_* keys sit at the top level here.
        $settings = Settings::fromArray([
            'root'             => $this->root(),
            'schema_source'    => 'tests/Fixtures/Schema',
            'schema_namespace' => $namespace,
            'schema_output'    => 'tests/_output/schema-command',
            'schema_pre'       => $namespace . '\\PreSchema',
            'schema_post'      => $namespace . '\\PostSchema',
        ]);

        if ($stdout === null) {
            $stdout = fopen('php://memory', 'rb+');
            $this->assertIsResource($stdout);
        }

        return new SchemaCommand($settings, $stdout);
    }

    private function root(): string
    {
        return dirname(__DIR__, 3);
    }
}
