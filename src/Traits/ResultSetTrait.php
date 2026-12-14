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

namespace Phalcon\Talon\Traits;

use Phalcon\Mvc\Model\Resultset;
use Phalcon\Mvc\ModelInterface;
use Phalcon\Talon\Database\ArrayResult;
use Phalcon\Talon\Exceptions\InvalidResultsetClass;
use PHPUnit\Framework\MockObject\Stub;
use ReflectionMethod;

use function array_key_first;
use function array_key_last;
use function array_keys;
use function array_map;
use function array_values;
use function count;
use function is_a;

/**
 * @mixin \PHPUnit\Framework\TestCase
 */
trait ResultSetTrait
{
    /**
     * @param array<int|string, mixed> $dataSet
     * @param class-string             $className
     *
     * @return Resultset<int, ModelInterface>&Stub
     */
    public function mockResultSet(array $dataSet, string $className = Resultset::class): Stub
    {
        if ($className !== Resultset::class && !is_a($className, Resultset::class, true)) {
            throw new InvalidResultsetClass($className);
        }

        // A test stub, not a mock object: PHPUnit 12.5 and later show a notice
        // for each mock object without expectations.
        $mock = $this->createStub($className);

        // count() and seek() are final: the public constructor of Resultset
        // gives them the rows. A subclass constructor has other parameters,
        // so call the one of Resultset. Resultset reads a row that is not an
        // array as the end of the result, so each record is a row of one column.
        $rows = array_map(static fn (mixed $record): array => [$record], array_values($dataSet));
        (new ReflectionMethod(Resultset::class, '__construct'))->invoke($mock, new ArrayResult($rows));

        $cursor = new class () {
            public int $pos = 0;
        };

        $mock->method('getFirst')->willReturnCallback(
            static fn () => $dataSet === [] ? null : $dataSet[array_key_first($dataSet)]
        );
        $mock->method('getLast')->willReturnCallback(
            static fn () => $dataSet === [] ? null : $dataSet[array_key_last($dataSet)]
        );
        $mock->method('valid')->willReturnCallback(
            static fn (): bool => $cursor->pos < count($dataSet)
        );
        $mock->method('key')->willReturnCallback(
            static fn () => array_keys($dataSet)[$cursor->pos] ?? null
        );
        $mock->method('next')->willReturnCallback(
            static function () use ($cursor): void {
                $cursor->pos++;
            }
        );
        $mock->method('toArray')->willReturn($dataSet);

        return $mock;
    }
}
