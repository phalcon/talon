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

use Phalcon\Talon\Exceptions\InvalidConfiguration;
use Phalcon\Talon\PHPUnit\AbstractUnitTestCase;
use Phalcon\Talon\Settings;
use Phalcon\Talon\Talon;
use Phalcon\Talon\Traits\RestTrait;

/**
 * Covers the seams RestTraitTest overrides: the default (real) HTTP client and
 * the base URL resolved from Settings.
 */
final class RestTraitDefaultsTest extends AbstractUnitTestCase
{
    use RestTrait;

    protected function tearDown(): void
    {
        Talon::reset();

        parent::tearDown();
    }

    public function testDefaultHttpClientIsNull(): void
    {
        $this->assertNull($this->restHttpClient());
    }

    public function testRestBaseUrlComesFromSettings(): void
    {
        Talon::useSettings(Settings::fromArray([
            'root'     => '/app',
            'rest_url' => 'http://from.settings:9000',
        ]));

        $this->assertSame('http://from.settings:9000', $this->restBaseUrl());
    }

    public function testRestBaseUrlOverrideNeedsNoSetting(): void
    {
        Talon::useSettings(Settings::fromArray(['root' => '/app']));

        $this->useRestBaseUrl('http://override.test:9000');

        $this->assertSame('http://override.test:9000', $this->restBaseUrl());
    }

    public function testRestBaseUrlThrowsWhenEmpty(): void
    {
        $this->assertRestUrlNotSet(['rest_url' => '']);
    }

    public function testRestBaseUrlThrowsWhenMissing(): void
    {
        $this->assertRestUrlNotSet([]);
    }

    public function testRestBaseUrlThrowsWhenNotAString(): void
    {
        $this->assertRestUrlNotSet(['rest_url' => 123]);
    }

    public function testRestUrlOfAnAbsoluteUrlNeedsNoSetting(): void
    {
        Talon::useSettings(Settings::fromArray(['root' => '/app']));

        $this->assertSame('http://absolute.test/users', $this->restUrl('http://absolute.test/users'));
    }

    /**
     * @param array<string, mixed> $config
     */
    private function assertRestUrlNotSet(array $config): void
    {
        Talon::useSettings(Settings::fromArray(['root' => '/app', ...$config]));

        $this->expectException(InvalidConfiguration::class);
        $this->expectExceptionMessage(
            "Invalid configuration: the 'rest_url' setting is required and must be a non-empty string"
        );

        $this->restBaseUrl();
    }
}
