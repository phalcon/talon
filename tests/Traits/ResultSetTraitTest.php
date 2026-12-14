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

use Phalcon\Mvc\Model\Resultset\Simple;
use Phalcon\Mvc\ModelInterface;
use Phalcon\Talon\Exceptions\InvalidResultsetClass;
use Phalcon\Talon\Traits\ResultSetTrait;
use PHPUnit\Framework\TestCase;
use ReflectionMethod;

use function range;

final class ResultSetTraitTest extends TestCase
{
    use ResultSetTrait;

    public function testAcceptsResultsetSubclass(): void
    {
        $this->assertInstanceOf(Simple::class, $this->mockResultSet([], Simple::class));
    }

    public function testEmptyMock(): void
    {
        $mock = $this->mockResultSet([]);

        $this->assertCount(0, $mock);
        $this->assertNull($mock->getFirst());
        $this->assertNull($mock->getLast());
        $this->assertSame([], $mock->toArray());
        $this->assertFalse($mock->valid());
    }

    public function testInvalidClassThrows(): void
    {
        $this->expectException(InvalidResultsetClass::class);
        $this->mockResultSet([], self::class);
    }

    public function testMockReportsCountAndFirstLast(): void
    {
        $first  = $this->createMock(ModelInterface::class);
        $middle = $this->createMock(ModelInterface::class);
        $last   = $this->createMock(ModelInterface::class);

        $mock = $this->mockResultSet([$first, $middle, $last]);

        $this->assertCount(3, $mock);
        $this->assertSame($first, $mock->getFirst());
        $this->assertSame($last, $mock->getLast());
        $this->assertSame([$first, $middle, $last], $mock->toArray());
    }

    public function testMockResultSetIsPublic(): void
    {
        // The call covers the method body so infection pairs this test
        // with the visibility mutant; the reflection check observes it.
        $this->mockResultSet([]);

        $this->assertTrue(
            (new ReflectionMethod(self::class, 'mockResultSet'))->isPublic()
        );
    }

    public function testMockSupportsIteration(): void
    {
        $first  = $this->createMock(ModelInterface::class);
        $second = $this->createMock(ModelInterface::class);
        $mock   = $this->mockResultSet([$first, $second]);

        $this->assertTrue($mock->valid());
        $this->assertSame(0, $mock->key());

        $mock->next();
        $this->assertTrue($mock->valid());

        $mock->next();
        $this->assertFalse($mock->valid());
    }

    public function testMockWithMoreThan32Rows(): void
    {
        $records = $this->records(33);
        $mock    = $this->mockResultSet($records);

        $this->assertCount(33, $mock);
        $this->assertSame($records[0], $mock->getFirst());
        $this->assertSame($records[32], $mock->getLast());
        $this->assertSame($records, $mock->toArray());

        $keys = [];
        while ($mock->valid()) {
            $keys[] = $mock->key();
            $mock->next();
        }
        $this->assertSame(range(0, 32), $keys);
    }

    public function testMockWithOneRow(): void
    {
        $records = $this->records(1);
        $mock    = $this->mockResultSet($records);

        $this->assertCount(1, $mock);
        $this->assertSame($records[0], $mock->getFirst());
        $this->assertSame($records[0], $mock->getLast());
        $this->assertSame($records, $mock->toArray());
        $this->assertTrue($mock->valid());
        $this->assertSame(0, $mock->key());

        $mock->next();
        $this->assertFalse($mock->valid());
    }

    public function testSeekMovesOverTheRows(): void
    {
        $mock = $this->mockResultSet($this->records(3));

        // seek() is final: it runs the Phalcon code over the rows.
        $mock->seek(2);
        $mock->seek(0);
        $mock->seek(1);
        $mock->seek(3);
        $this->mockResultSet([])->seek(0);

        $this->assertCount(3, $mock);
    }

    public function testSubclassMockCountsTheRows(): void
    {
        $records = $this->records(33);
        $mock    = $this->mockResultSet($records, Simple::class);

        $this->assertCount(33, $mock);
        $this->assertSame($records[32], $mock->getLast());
    }

    /**
     * @return list<ModelInterface>
     */
    private function records(int $count): array
    {
        $records = [];
        for ($i = 0; $i < $count; $i++) {
            $records[] = $this->createStub(ModelInterface::class);
        }

        return $records;
    }
}
