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
use Phalcon\Talon\Traits\ServicesTrait;
use PHPUnit\Framework\SkippedWithMessageException;
use PHPUnit\Framework\TestCase;
use ReflectionMethod;

use function dirname;

/**
 * Exercises createMemcachedClient() and createRedisClient() directly. The
 * Memcached tests assert the exact host and port that reach
 * Memcached::addServer() for configured and castable service options, and
 * the skip for missing and non-scalar ones. The Redis tests assert the parameters that reach the
 * predis client. No connection is made: getServerList() and getParameters()
 * report the configuration without touching the network.
 */
final class ServicesTraitClientTest extends TestCase
{
    use ServicesTrait;

    protected function tearDown(): void
    {
        Talon::reset();

        parent::tearDown();
    }

    public function testCreateMemcachedClientCastsScalarOptions(): void
    {
        $this->useMemcachedOptions(['host' => 19216811, 'port' => '11255']);

        /** @var array<int, array{host: string, port: int}> $servers */
        $servers = $this->createMemcachedClient()->getServerList();

        $this->assertCount(1, $servers);
        $this->assertSame('19216811', $servers[0]['host']);
        $this->assertSame(11255, $servers[0]['port']);
    }

    public function testCreateMemcachedClientSkipsWhenOptionsAreMissing(): void
    {
        $this->useMemcachedOptions([]);

        $this->assertMemcachedNotConfigured();
    }

    public function testCreateMemcachedClientSkipsWhenOptionsAreNotScalar(): void
    {
        $this->useMemcachedOptions(['host' => ['192.0.2.10'], 'port' => [11255]]);

        $this->assertMemcachedNotConfigured();
    }

    public function testCreateMemcachedClientSkipsWhenTheHostIsMissing(): void
    {
        $this->useMemcachedOptions(['port' => 11255]);

        $this->assertMemcachedNotConfigured();
    }

    public function testCreateMemcachedClientSkipsWhenThePortIsNotScalar(): void
    {
        $this->useMemcachedOptions(['host' => '192.0.2.10', 'port' => [11255]]);

        $this->assertMemcachedNotConfigured();
    }

    public function testCreateMemcachedClientUsesConfiguredHostAndPort(): void
    {
        $this->useMemcachedOptions(['host' => '192.0.2.10', 'port' => 11255]);

        /** @var array<int, array{host: string, port: int}> $servers */
        $servers = $this->createMemcachedClient()->getServerList();

        $this->assertCount(1, $servers);
        $this->assertSame('192.0.2.10', $servers[0]['host']);
        $this->assertSame(11255, $servers[0]['port']);
    }

    public function testCreateRedisClientKeepsAConfiguredDatabase(): void
    {
        $this->useRedisOptions(['host' => '192.0.2.10', 'index' => 1, 'database' => 4]);

        $parameters = $this->createRedisClient()->getConnection()->getParameters();

        $this->assertSame(4, $parameters->database);
    }

    public function testCreateRedisClientKeepsTheOtherOptions(): void
    {
        $this->useRedisOptions(['host' => '192.0.2.10', 'port' => 6390, 'password' => 'secret', 'index' => 2]);

        $parameters = $this->createRedisClient()->getConnection()->getParameters();

        $this->assertSame('192.0.2.10', $parameters->host);
        $this->assertSame(6390, $parameters->port);
        $this->assertSame('secret', $parameters->password);
    }

    public function testCreateRedisClientUsesTheIndexAsTheDatabase(): void
    {
        $this->useRedisOptions(['host' => '192.0.2.10', 'port' => 6390, 'index' => 3]);

        $parameters = $this->createRedisClient()->getConnection()->getParameters();

        $this->assertSame(3, $parameters->database);
        $this->assertFalse(isset($parameters->index));
    }

    public function testSeamMethodVisibility(): void
    {
        // Execute the real seam bodies so this test covers the mutated
        // lines (infection pairs tests with mutants via line coverage);
        // the stub-host tests only ever run the overridden seams.
        $this->useMemcachedOptions(['host' => '127.0.0.1', 'port' => 11211]);
        $this->createMemcachedClient();
        $this->createRedisClient();
        $this->assertTrue($this->memcachedAvailable());
        $this->assertTrue($this->redisAvailable());

        $this->assertTrue((new ReflectionMethod(self::class, 'createMemcachedClient'))->isProtected());
        $this->assertTrue((new ReflectionMethod(self::class, 'createRedisClient'))->isProtected());
        $this->assertTrue((new ReflectionMethod(self::class, 'memcachedAvailable'))->isProtected());
        $this->assertTrue((new ReflectionMethod(self::class, 'redisAvailable'))->isProtected());
    }

    private function assertMemcachedNotConfigured(): void
    {
        try {
            $this->createMemcachedClient();
            $this->fail('Expected the test to be skipped');
        } catch (SkippedWithMessageException $exception) {
            $this->assertSame(
                'Memcached is not configured: the memcached service has no host or port',
                $exception->getMessage()
            );
        }
    }

    /**
     * @param array<string, mixed> $options
     */
    private function useMemcachedOptions(array $options): void
    {
        Talon::useSettings(
            Settings::fromArray([
                'root'     => dirname(__DIR__, 2),
                'services' => ['memcached' => $options],
            ])
        );
    }

    /**
     * @param array<string, mixed> $options
     */
    private function useRedisOptions(array $options): void
    {
        Talon::useSettings(
            Settings::fromArray([
                'root'     => dirname(__DIR__, 2),
                'services' => ['redis' => $options],
            ])
        );
    }
}
