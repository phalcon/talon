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

namespace Phalcon\Talon\Database\Schema;

use Phalcon\Talon\Database\Dialect;
use Phalcon\Talon\Exceptions\SchemaTableDuplicate;

use function file_put_contents;
use function is_dir;
use function mkdir;
use function rtrim;

use const DIRECTORY_SEPARATOR;

/**
 * Renders one dialect into its own directory: pre-schema, a file per table,
 * the manifest, then post-schema. Pre and post are always written even when
 * empty - the loader must be able to tell "deliberately nothing" apart from
 * "the generator never ran". Every file is rendered before the first write,
 * so a failed run leaves no partial output.
 */
final class SchemaWriter
{
    public function __construct(
        private readonly SchemaCollector $collector,
        private readonly SchemaGenerator $generator,
    ) {
    }

    /**
     * @return string the dialect directory that was written
     */
    public function write(Dialect $dialect, string $directory): string
    {
        $files = [SchemaManifest::PRE_SCHEMA => $this->generator->preSchema($dialect)];

        $present = [];
        $seen    = [];
        foreach ($this->collector->definitions() as $definition) {
            $sql = $this->generator->table($definition, $dialect);
            if ($sql === '') {
                continue;
            }

            // The table name is the file name and the manifest key, so a
            // duplicate would silently overwrite - the one failure mode a
            // generated artifact must never have.
            $table = $definition->getTable();
            if (isset($seen[$table])) {
                throw new SchemaTableDuplicate($table, $dialect->value);
            }
            $seen[$table] = true;

            $present[]              = $definition;
            $files[$table . '.sql'] = $sql;
        }

        $files[SchemaManifest::FILE]        = SchemaManifest::encode($dialect, $present);
        $files[SchemaManifest::POST_SCHEMA] = $this->generator->postSchema($dialect);

        $directory = rtrim($directory, '/') . DIRECTORY_SEPARATOR . $dialect->value;
        if (!is_dir($directory)) {
            mkdir($directory, 0777, true);
        }

        foreach ($files as $name => $contents) {
            file_put_contents($directory . DIRECTORY_SEPARATOR . $name, $contents);
        }

        return $directory;
    }
}
