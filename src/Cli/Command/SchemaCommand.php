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

namespace Phalcon\Talon\Cli\Command;

use Phalcon\Talon\Contracts\Settings;
use Phalcon\Talon\Database\Dialect;
use Phalcon\Talon\Database\Schema\SchemaCollector;
use Phalcon\Talon\Database\Schema\SchemaGenerator;
use Phalcon\Talon\Database\Schema\SchemaWriter;
use Phalcon\Talon\Exceptions\InvalidConfiguration;

use function fwrite;
use function is_dir;
use function is_string;

use const PHP_EOL;
use const STDOUT;

/**
 * Writes the project's schema definitions as one folder for each dialect under
 * schema_output: a SQL file for each table, the pre- and post-schema files, and
 * manifest.json.
 */
final class SchemaCommand
{
    /**
     * @param resource              $stdout
     * @param array<string, string> $env    the global env of talon.php: it wins over the settings, as for talon run
     */
    public function __construct(
        private readonly Settings $settings,
        private $stdout = STDOUT,
        private readonly array $env = [],
    ) {
    }

    /**
     * @param list<string> $arguments driver names; empty means every dialect
     */
    public function execute(array $arguments = []): int
    {
        $dialects = $this->dialects($arguments);
        $source   = $this->settings->rootPath($this->required('schema_source'));
        $output   = $this->settings->rootPath($this->required('schema_output'));

        if (!is_dir($source)) {
            throw new InvalidConfiguration('schema_source is not a directory: ' . $source);
        }

        $collector = new SchemaCollector(
            $source,
            $this->setting('schema_namespace'),
            $this->setting('schema_pre'),
            $this->setting('schema_post'),
        );

        $writer = new SchemaWriter($collector, new SchemaGenerator($collector));

        foreach ($dialects as $dialect) {
            fwrite($this->stdout, 'Wrote ' . $writer->write($dialect, $output) . PHP_EOL);
        }

        return 0;
    }

    /**
     * @param list<string> $arguments
     *
     * @return list<Dialect>
     */
    private function dialects(array $arguments): array
    {
        if ($arguments === []) {
            return Dialect::cases();
        }

        $dialects = [];
        foreach ($arguments as $name) {
            $dialects[] = Dialect::forDriver($name);
        }

        return $dialects;
    }

    private function required(string $key): string
    {
        $value = $this->setting($key);
        if ($value === '') {
            throw new InvalidConfiguration(
                $key . ' is not set (talon schema reads the schema_* settings from the environment'
                . ' and the env of talon.php)'
            );
        }

        return $value;
    }

    private function setting(string $key): string
    {
        $value = $this->env[$key] ?? $this->settings->get($key, '');

        return is_string($value) ? $value : '';
    }
}
