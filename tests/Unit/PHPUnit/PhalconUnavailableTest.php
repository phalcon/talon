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

namespace Phalcon\Talon\Tests\Unit\PHPUnit;

use Phalcon\Talon\PHPUnit\AbstractUnitTestCase;
use PHPUnit\Framework\SkippedWithMessageException;

final class PhalconUnavailableTest extends AbstractUnitTestCase
{
    public function testCheckPhalconAvailableSkipsWhenAbsent(): void
    {
        $this->expectException(SkippedWithMessageException::class);
        $this->expectExceptionMessage('Phalcon is not available (ext-phalcon or phalcon/phalcon). Skipping test');

        $this->checkPhalconAvailable();
    }

    protected function phalconAvailable(): bool
    {
        return false;
    }
}
