---
title: "Changelog"
description: "The changes of each release of Phalcon Talon 2.0."
version: "2.0"
---

> Documentation Index
> Fetch the complete documentation index at: https://talon.phalcon.io/llms.txt
> Use this file to discover all available pages before exploring further.

# Changelog

The changes of each release that this documentation covers, newest first. The source is [`CHANGELOG.md`](https://github.com/phalcon/talon/blob/master/CHANGELOG.md) of the repository.

## [2.0.0](https://github.com/phalcon/talon/releases/tag/v2.0.0) (2026-12-15)

### Changed

- The README heading and the nav of the documentation site show the talon mark of phalcon/assets from the site copy `docs/public/talon-mark.svg` (`docs-kit tokens`), and `resources/talon-mark.svg` is removed [#61](https://github.com/phalcon/talon/issues/61)
- Talon requires `phpunit/phpunit` `^10.5 || ^11.5 || ^12.5.1 || ^13.0` (before, PHPUnit was only a development requirement), and CI runs the tests of `AbstractUnitTestCase` on the newest PHPUnit 11, 12 and 13 [#68](https://github.com/phalcon/talon/issues/68)
- `mockResultSet()` builds the mock through the public constructor of `Phalcon\Mvc\Model\Resultset`, with an `ArrayResult` of the data set, also for a subclass in `$className`. It writes no protected property of `Resultset`. `count()`, `seek()`, `getFirst()`, `getLast()`, `toArray()` and `valid()`/`key()`/`next()` give the same results. `current()` on a mock of a subclass where it is final (`Simple`, `Complex`) now hydrates the row and fails (an `Error` with phalcon/phalcon, a fatal error with ext-phalcon), where before it returned `null`, so do not iterate such a mock with `foreach` [#66](https://github.com/phalcon/talon/issues/66)
- One settings source: `driver` is a setting. `Settings::fromEnv()` reads the `driver` variable (default `sqlite`), and `DatabaseTrait` reads `getSettings()->get('driver')`, so `Settings::fromArray()` can set the driver. The CLI `Kernel` gets `Talon::settings()` one time and gives it to `talon run`, `talon suites` and `talon schema`; the suite map takes its root from it, and `SuiteMap::env()` gives the global `env` of `talon.php`. Behavior change: talon reads `driver` when it builds the settings, not on each call, so a test that changes the driver with `putenv()` must give new settings with `Talon::useSettings()` [#69](https://github.com/phalcon/talon/issues/69)
- `talon schema` takes driver names (`talon schema mariadb` writes the `mysql` folder) and reads the global `env` of `talon.php`. A value there wins over the environment, the same as for `talon run` [#64](https://github.com/phalcon/talon/issues/64)
- `mockResultSet()` builds a test stub with `createStub()`, so PHPUnit 12.5 and later show no notice for it (before, a mock object without expectations gave a PHPUnit notice in each test). The return type is now `Resultset&Stub`, not `MockObject&Resultset`: to set expectations with `expects()`, build a mock object with `createMock()` or `getMockBuilder()`. The talon test suite runs on PHPUnit 12.5 and 13, and CI runs the whole unit suite on the newest PHPUnit 11, 12 and 13 [#75](https://github.com/phalcon/talon/issues/75)
- The Memcached helpers of `ServicesTrait` take `host` and `port` only from the `memcached` service of the settings. Behavior change: when the settings have no `host` or `port`, or a value that is not scalar (for example, `Settings::fromArray()` with no `memcached` service), the helpers skip the test with the message `Memcached is not configured: the memcached service has no host or port`; before, they used `127.0.0.1:11211`. `Settings::fromEnv()` gives both, so nothing changes with it [#77](https://github.com/phalcon/talon/issues/77)
- `DatabaseTrait` takes `driver` and `RestTrait` takes `rest_url` only from the settings: they have no default of their own. Behavior change: when the settings have no `driver`, or a value that is not a non-empty string (for example, `Settings::fromArray()` with no `driver` key), `getDriver()` and `getConnection()` throw `Exceptions\InvalidConfiguration`; before, they used `sqlite`. When there is no `useRestBaseUrl()` value and no `rest_url`, a request to a relative URL throws `Exceptions\InvalidConfiguration`; before, it went to `http://127.0.0.1:8080`. `Settings::fromEnv()` gives both, so nothing changes with it [#79](https://github.com/phalcon/talon/issues/79)
- CI runs the `sqlite` suite in each cell of the `test` job, after the `mysql`, `pgsql` and `mariadb` suites: `tests/Database` on SQLite with the schema files of `resources/schema/sqlite` (the `unit` suite runs `tests/Database` on SQLite without them) [#81](https://github.com/phalcon/talon/issues/81)

### Added

- Added the documentation site <https://talon.phalcon.io> in `docs/`, on the docs kit of phalcon/assets: one text for Talon, with the REST test surface and the mock helpers [#57](https://github.com/phalcon/talon/issues/57)
- `Phalcon\Talon\Database\ArrayResult`: a `Phalcon\Db\ResultInterface` over an array of rows, with no database. `getInternalResult()` throws the new `InternalResultNotAvailable`, because no PDO statement exists [#66](https://github.com/phalcon/talon/issues/66)
- The schema root: `dump_file` can name the `schema_output` folder of `talon schema`. A folder with no `manifest.json` loads `<root>/<dialect of the driver>` (`mysql` for the drivers `mysql` and `mariadb`). A dialect folder and a flat `.sql` file load as before. `Dialect::forDriver()` and `SchemaManifest::directoryFor()` hold the layout for the writer and the loader, and the `phpunit.<driver>.xml` files of talon use `dump_file=resources/schema` [#64](https://github.com/phalcon/talon/issues/64)
- `Exceptions\SchemaDialectMismatch`: before any SQL runs, the loader compares the `dialect` that `manifest.json` records with the dialect of the driver, and throws when they are not the same (also when the manifest records no dialect) [#64](https://github.com/phalcon/talon/issues/64)
- The documentation site has the version 2.0, the text of this release, with the page Upgrade (from 1.x to 2.0). `/` and `/latest/` lead to 2.0. The version 1.0 has the text of 1.0.x again, with a banner that links to 2.0 [#85](https://github.com/phalcon/talon/issues/85)

### Fixed

- `talon schema` stops with an error when `schema_source` or `schema_output` is not set, when `schema_source` is not a directory, or when a file in `schema_source` does not declare its class (for example, with a wrong `schema_namespace`). Before, it wrote empty schema files and exited with code 0. A failed run now writes no files: the schema writer renders all the files of a dialect before it writes the first one. Classes that are not schema definitions, interfaces and traits in `schema_source` are still skipped [#59](https://github.com/phalcon/talon/issues/59)
- The Redis helpers of `ServicesTrait` use the configured database index (`DATA_REDIS_NAME`, the `index` option of the `redis` service). Before, predis ignored `index`, so the helpers always used database 0. A `database` option in the settings wins over `index` [#65](https://github.com/phalcon/talon/issues/65)
- `mockWithConstructor()` and `mockWithoutConstructor()` work on PHPUnit 11: with a method in `$overrides`, they threw a `TypeError`. They no longer use internal PHPUnit classes: on PHPUnit 12.5.1 and later they build a test stub with `getStubBuilder()`, on earlier versions a mock object with `getMockBuilder()`. `checkExtensionIsLoaded()` and `checkPhalconAvailable()` skip the test with `markTestSkipped()`, with the same messages [#68](https://github.com/phalcon/talon/issues/68)

### Removed

- `SuiteMap::locate()`: the `Kernel` builds the suite map from its settings [#69](https://github.com/phalcon/talon/issues/69)

[keep_a_changelog]: https://keepachangelog.com/en/1.1.0/
[semantic_versioning]: https://semver.org/spec/v2.0.0.html

Source: https://talon.phalcon.io/2.0/changelog/index.mdx
