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

namespace Phalcon\Talon\Tests\Traits;

use Phalcon\Talon\Settings;
use Phalcon\Talon\Talon;
use Phalcon\Talon\Traits\DatabaseTrait;
use PHPUnit\Framework\AssertionFailedError;
use PHPUnit\Framework\TestCase;
use ReflectionMethod;

use function dirname;
use function getenv;
use function putenv;

final class DatabaseTraitTest extends TestCase
{
    use DatabaseTrait;

    protected function setUp(): void
    {
        Talon::useSettings(Settings::fromArray([
            'root' => '/app',
            'db'   => ['sqlite' => ['dbname' => ':memory:']],
        ]));
        self::resetConnections();

        $this->getConnection()->execute('CREATE TABLE users (id INTEGER, email TEXT)');
        $this->getConnection()->execute("INSERT INTO users VALUES (1, 'a@b.c')");
    }

    protected function tearDown(): void
    {
        self::resetConnections();
        Talon::reset();
        parent::tearDown();
    }

    public function testAssertInDatabaseFailsWhenMissing(): void
    {
        $this->expectException(AssertionFailedError::class);
        $this->assertInDatabase('users', ['id' => 999]);
    }

    public function testAssertInDatabasePasses(): void
    {
        $this->assertInDatabase('users', ['id' => 1]);
    }

    public function testAssertNotInDatabasePasses(): void
    {
        $this->assertNotInDatabase('users', ['id' => 999]);
    }

    public function testGetConnectionLoadsSchemaOnceWhenDumpFileConfigured(): void
    {
        Talon::useSettings(Settings::fromArray([
            'root'      => '/app',
            'db'        => ['sqlite' => ['dbname' => ':memory:']],
            'dump_file' => dirname(__DIR__) . '/Fakes/seeded-users.sql',
        ]));
        self::resetConnections();

        $this->assertInDatabase('seeded_users', ['id' => 1]);
    }

    public function testGetDriverDefaultsToSqlite(): void
    {
        $this->assertSame('sqlite', $this->getDriver());
    }

    public function testGetDriverIgnoresTheEnvironmentAfterTheSettingsAreBuilt(): void
    {
        $original = getenv('driver');
        putenv('driver=pgsql');

        try {
            $this->assertSame('sqlite', $this->getDriver());
        } finally {
            putenv($original === false ? 'driver' : 'driver=' . $original);
        }
    }

    public function testGetDriverReadsTheDriverSetting(): void
    {
        Talon::useSettings(Settings::fromArray(['root' => '/app', 'driver' => 'mysql']));

        $this->assertSame('mysql', $this->getDriver());
    }

    public function testPublicApiVisibility(): void
    {
        // Execute each helper so this test covers the mutated method bodies
        // (infection pairs tests with mutants via line coverage).
        self::resetConnections();
        $this->getSettings();
        $this->getDriver();
        $this->getConnection()->execute('CREATE TABLE vis (id INTEGER)');
        $this->getConnection()->execute('INSERT INTO vis VALUES (1)');
        $this->assertInDatabase('vis', ['id' => 1]);
        $this->assertNotInDatabase('vis', ['id' => 2]);
        $this->assertNotEmpty($this->getFromDatabase('vis', ['id' => 1]));

        foreach (
            [
                'assertInDatabase',
                'assertNotInDatabase',
                'getConnection',
                'getDriver',
                'getFromDatabase',
                'getSettings',
                'resetConnections',
            ] as $method
        ) {
            $this->assertTrue(
                (new ReflectionMethod(self::class, $method))->isPublic(),
                $method
            );
        }
    }
}
