---
title: "Engine Classes"
description: "The plain classes under the traits: usable anywhere, not just inside a TestCase."
version: "2.0"
---

> Documentation Index
> Fetch the complete documentation index at: https://talon.phalcon.io/llms.txt
> Use this file to discover all available pages before exploring further.

# Engine Classes

These plain classes are usable anywhere, not just inside a `TestCase` (see [Architecture](https://talon.phalcon.io/2.0/introduction#architecture)).

| Class | Key API |
|-------|---------|
| `Settings` | `fromArray()`, `fromEnv()`, `rootPath()`/`outputPath()`/…, `getDatabaseDsn()`, `getDatabaseOptions()`, `getServiceOptions()`, `get()` |
| `Environment` | `phalconAvailable()`, `viaExtension()`, `viaImplementation()` |
| `Database\Connection` | `getPdo()`, `loadSchema($fileOrDirectory)`, `addTable($table)`, `tableExists($table)`, `select($table, $criteria)`, `execute($sql)` |
| `Database\Dialect` | enum `Mysql`/`Pgsql`/`Sqlite`; `fromPdo(PDO)`, `quoteIdentifier($name)` |
| `Database\StatementSplitter` | `split($sql): array` - splits a dump into statements (handles `DELIMITER` and pgsql `$$` blocks) |
| `Database\Schema\AbstractSchema` | base fixture: `create()`, `drop()`, `clear()`, `getStatements(Dialect)`, `setConnection(PDO)` |
| `Database\Schema\SchemaCollector` | `definitions()`, `preSchema()`, `postSchema()` - discovers fixtures in a directory |
| `Database\Schema\SchemaGenerator` | `generate(Dialect)` (flat), `preSchema()`, `table()`, `postSchema()` |
| `Database\Schema\SchemaWriter` | `write(Dialect, $directory)` - per-table files plus the manifest |
| `Database\Schema\SchemaManifest` | `encode()`, `fromDirectory()`, `getTables()`, `getDependencies()`, `getFile()` |
| `Bootstrap\Runner` | `for()`, `before()`, `after()`, `boot()` |
| `Bootstrap\DiFactory` | `create(?callable $register = null): DiInterface` - a `FactoryDefault` seeded with `config` |
| `Http\HttpCode` | HTTP status constants; `getDescription($code)` - the `404 (Not Found)` form |
| `Http\JsonType` | `match($actual, array $types, $path = '')` - `null` when a decoded JSON document matches the type map, otherwise the reason |
| `Http\JsonSubset` | `contains($actual, $expected)` - recursive subset matching for JSON documents |
| `Talon` | `boot()`, `useSettings()`, `settings()`, `reset()` |

For the `Http\*` classes, see [REST Tests](https://talon.phalcon.io/2.0/rest-tests).

Swappable contracts live under `Phalcon\Talon\Contracts\`: `Settings`, `Connection`, `Bootstrap`, `Throwable`.

Source: https://talon.phalcon.io/2.0/engine-classes/index.mdx
