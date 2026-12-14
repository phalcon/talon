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

namespace Phalcon\Talon\Tests\Unit\Database;

use Phalcon\Db\Enum;
use Phalcon\Db\ResultInterface;
use Phalcon\Talon\Database\ArrayResult;
use Phalcon\Talon\Exceptions\InternalResultNotAvailable;
use PHPUnit\Framework\TestCase;

final class ArrayResultTest extends TestCase
{
    private const ROWS = [['id' => 1], ['id' => 2], ['id' => 3]];

    public function testDataSeekMovesTheCursor(): void
    {
        $result = new ArrayResult(self::ROWS);

        $result->dataSeek(2);
        $this->assertSame(['id' => 3], $result->fetch());

        $result->dataSeek(0);
        $this->assertSame(['id' => 1], $result->fetch());
    }

    public function testExecuteRewindsTheCursor(): void
    {
        $result = new ArrayResult(self::ROWS);
        $result->fetch();
        $result->fetch();

        $this->assertTrue($result->execute());
        $this->assertSame(['id' => 1], $result->fetch());
    }

    public function testFetchAllGivesTheRowsAfterTheCursor(): void
    {
        $result = new ArrayResult(self::ROWS);
        $result->fetch();

        $this->assertSame([['id' => 2], ['id' => 3]], $result->fetchAll());
        $this->assertFalse($result->fetch());
        $this->assertSame([], $result->fetchAll());
    }

    public function testFetchArrayGivesTheNextRow(): void
    {
        $result = new ArrayResult(self::ROWS);

        $this->assertSame(['id' => 1], $result->fetchArray());
        $this->assertSame(['id' => 2], $result->fetchArray());
    }

    public function testFetchGivesTheRowsInOrderThenFalse(): void
    {
        $result = new ArrayResult(self::ROWS);

        $this->assertSame(['id' => 1], $result->fetch());
        $this->assertSame(['id' => 2], $result->fetch());
        $this->assertSame(['id' => 3], $result->fetch());
        $this->assertFalse($result->fetch());
        $this->assertFalse($result->fetch());
    }

    public function testGetInternalResultThrows(): void
    {
        $this->expectException(InternalResultNotAvailable::class);
        $this->expectExceptionMessage('ArrayResult has no PDOStatement');

        (new ArrayResult(self::ROWS))->getInternalResult();
    }

    public function testImplementsTheDbResultInterface(): void
    {
        $this->assertInstanceOf(ResultInterface::class, new ArrayResult([]));
    }

    public function testNumRowsCountsAllTheRows(): void
    {
        $result = new ArrayResult(self::ROWS);
        $result->fetch();

        $this->assertSame(3, $result->numRows());
        $this->assertSame(0, (new ArrayResult([]))->numRows());
    }

    public function testSetFetchModeKeepsTheRows(): void
    {
        $result = new ArrayResult(self::ROWS);

        $this->assertTrue($result->setFetchMode(Enum::FETCH_NUM));
        $this->assertSame(['id' => 1], $result->fetch());
    }
}
