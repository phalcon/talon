---
title: "The Command-Line Runner"
description: "Run PHPUnit once for each mapped suite with vendor/bin/talon, map the suites, and forward arguments to PHPUnit."
version: "2.0"
---

> Documentation Index
> Fetch the complete documentation index at: https://talon.phalcon.io/llms.txt
> Use this file to discover all available pages before exploring further.

# The Command-Line Runner

`vendor/bin/talon` runs PHPUnit once per mapped suite:

```bash
vendor/bin/talon run            # default suite (unit)
vendor/bin/talon run mysql
vendor/bin/talon run mysql pgsql
vendor/bin/talon run all        # every mapped suite, sequentially
vendor/bin/talon suites         # list mapped suites
vendor/bin/talon schema         # generate the schema artifacts
vendor/bin/talon --help         # the usage
vendor/bin/talon --version      # the version
```

Each suite runs as its own subprocess, so per-suite extensions and environment variables take effect. A single suite forwards its exit code verbatim. Multiple suites print a per-suite summary and exit with the highest code.

For `talon schema [drivers...]`, see [Generating the artifacts](https://talon.phalcon.io/2.0/schema-fixtures#generating-the-artifacts).

The commands share one settings object, `Talon::settings()`. Its root is the project root, where talon looks for `talon.php` and the `phpunit*.xml` files.

## Suite discovery

With zero configuration, suites are discovered from `phpunit*.xml` files in the project root and in `resources/`. `phpunit.xml.dist` becomes the `unit` suite (the default), and `phpunit.mysql.xml` becomes the `mysql` suite. An unmapped name stops the run with exit code 1 and the message of `Exceptions\UnknownSuite`, which lists the mapped suites.

Projects that need PHP ini flags or environment variables declare a `talon.php` at the project root:

```php
<?php

return [
    'php'     => ['extension=ext/modules/phalcon.so'],   // global ini flags, optional
    'suites'  => [
        'unit'    => ['config' => 'resources/phpunit.xml.dist'],
        'mariadb' => ['config' => 'resources/phpunit.mariadb.xml'],
        'mysql'   => ['config' => 'resources/phpunit.mysql.xml'],
        'pgsql'   => ['config' => 'resources/phpunit.pgsql.xml'],
        'sqlite'  => ['config' => 'resources/phpunit.sqlite.xml'],
    ],
    'default' => 'unit',
];
```

Per-suite keys:

| Key      | Required | Description                                           |
|----------|----------|-------------------------------------------------------|
| `config` | Yes      | Path to the PHPUnit configuration for the suite       |
| `php`    | No       | Extra PHP ini flags, merged over the global `php`     |
| `env`    | No       | Extra environment variables, merged over global `env` |
| `args`   | No       | Default PHPUnit arguments for the suite               |

`talon schema` also reads the global `env` of `talon.php`, for the `schema_*` settings. A value there wins over the environment, the same as for `talon run`.

## Forwarding arguments to PHPUnit

Options are forwarded to PHPUnit starting at the first option Talon does not recognize itself. Everything after `--` is always forwarded verbatim:

```bash
vendor/bin/talon run unit -- --filter FooTest --testdox
```

Source: https://talon.phalcon.io/2.0/command-line-runner/index.mdx
