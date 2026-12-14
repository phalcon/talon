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

namespace Phalcon\Talon\Database;

use PDOStatement;
use Phalcon\Db\ResultInterface;
use Phalcon\Talon\Exceptions\InternalResultNotAvailable;

use function array_slice;
use function count;

/**
 * A database result over an array of rows, with no database. The rows come
 * back in order through a cursor, as from a PDO statement.
 */
final class ArrayResult implements ResultInterface
{
    private int $position = 0;

    /**
     * @param list<array<array-key, mixed>> $rows
     */
    public function __construct(private readonly array $rows)
    {
    }

    public function dataSeek(int $number): void
    {
        $this->position = $number;
    }

    public function execute(): bool
    {
        $this->position = 0;

        return true;
    }

    /**
     * @return array<array-key, mixed>|false
     */
    public function fetch(): mixed
    {
        if ($this->position >= count($this->rows)) {
            return false;
        }

        return $this->rows[$this->position++];
    }

    /**
     * @return list<array<array-key, mixed>>
     */
    public function fetchAll(): array
    {
        $rows           = array_slice($this->rows, $this->position);
        $this->position = count($this->rows);

        return $rows;
    }

    /**
     * @return array<array-key, mixed>|false
     */
    public function fetchArray(): mixed
    {
        return $this->fetch();
    }

    public function getInternalResult(): PDOStatement
    {
        throw new InternalResultNotAvailable();
    }

    public function numRows(): int
    {
        return count($this->rows);
    }

    /**
     * The rows stay as they are: there is no driver to apply a fetch mode.
     */
    public function setFetchMode(int $fetchMode): bool
    {
        return true;
    }
}
