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

namespace Phalcon\Talon\Exceptions;

class SchemaDialectMismatch extends Exception
{
    public function __construct(string $path, string $recorded, string $expected)
    {
        parent::__construct(
            "Schema manifest '" . $path . "' is for the '" . $recorded
            . "' dialect, but the connection uses the '" . $expected . "' dialect"
        );
    }
}
