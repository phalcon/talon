# Changelog

All notable changes are documented here. The format is based on [Keep a Changelog][keep_a_changelog] and this project adheres to [Semantic Versioning][semantic_versioning].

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

## [1.0.5](https://github.com/phalcon/talon/releases/tag/v1.0.5) (2026-11-28)

### Changed

- The development requirement for `phalcon/phalcon` is now `^6.0` (the stable v6.0.0 release), and the minimum stability is now `stable`

### Added

### Fixed

### Removed

- The `composer require` step for the v6 variant in the CI, the contributing guide and the Dockerfile. `composer install` installs `phalcon/phalcon` for both variants

## [1.0.4](https://github.com/phalcon/talon/releases/tag/v1.0.4) (2026-09-08)

### Changed

### Added

### Fixed

- `Browser\Client` now releases the application after each request, so the database connections of a long test suite do not accumulate

### Removed

## [1.0.3](https://github.com/phalcon/talon/releases/tag/v1.0.3) (2026-08-28)

### Changed

### Added

### Fixed

- Additional strengthening of the query parameters in `AbstractSchema`
- Removed GitHub secrets where not necessary from the actions (prevent leakage)

### Removed

## [1.0.2](https://github.com/phalcon/talon/releases/tag/v1.0.2) (2026-08-08)

### Changed

### Added

- Added the talon logo in CLI and readme

### Fixed

### Removed

## [1.0.1](https://github.com/phalcon/talon/releases/tag/v1.0.1) (2026-08-07)

### Changed

### Added

- Added more tests to cover infection and bump the coverage to 100%

### Fixed

### Removed

- `SchemaFixture::clear()` documented its return value as the rows removed. Only SQLite reports a count; MySQL and PostgreSQL clear with `TRUNCATE` and return `0`. [#30](https://github.com/phalcon/talon/issues/30)

## [1.0.0](https://github.com/phalcon/talon/releases/tag/v1.0.0) (2026-08-06)

### Changed

- `resources/schema/{mysql,pgsql,sqlite}.sql` are now generated directories, and `dump_file` in the four `resources/phpunit.*.xml` configs points at them. [#30](https://github.com/phalcon/talon/issues/30)

### Added

- Schema fixtures. Extend `Phalcon\Talon\Database\Schema\AbstractSchema` and run `talon schema`. Configured with `schema_source`, `schema_namespace`, `schema_output`, `schema_pre` and `schema_post`. [#30](https://github.com/phalcon/talon/issues/30)
- `talon schema` writes a directory per dialect: `_preSchema.sql`, one `.sql` per table, `manifest.json`, `_postSchema.sql`. [#30](https://github.com/phalcon/talon/issues/30)
- `Connection::loadSchema()` accepts a dialect directory as well as a flat `.sql` file. [#30](https://github.com/phalcon/talon/issues/30)
- `Connection` added `addTable()` and `tableExists()`; `DatabaseTrait` added `addTable()`. [#30](https://github.com/phalcon/talon/issues/30)
- `SchemaWriter` throws `SchemaTableDuplicate` when two definitions declare the same table. [#30](https://github.com/phalcon/talon/issues/30)

### Fixed

- `bin/talon` now honors the Composer autoload path. [#30](https://github.com/phalcon/talon/issues/30)
- `docs/index.md` was missing MariaDB throughout, six exceptions, and the `talon` command line runner. [#30](https://github.com/phalcon/talon/issues/30)

### Removed

## [0.9.0](https://github.com/phalcon/talon/releases/tag/v0.9.0) (2026-07-30)

### Changed

- `composer test-coverage` and `test-coverage-html` now run the `unit`, `mariadb`, `mysql`, and `pgsql` suites and merge the results, so coverage reflects every driver instead of the sqlite path alone. [#26](https://github.com/phalcon/talon/issues/26)
- `composer test-coverage` and `test-coverage-html` now require live MariaDB, MySQL, and PostgreSQL servers. `composer test` is unchanged and still runs without them. [#26](https://github.com/phalcon/talon/issues/26)

### Added

- MariaDB driver. Set `driver=mariadb` and configure `DATA_MARIADB_HOST`, `DATA_MARIADB_PORT`, `DATA_MARIADB_NAME`, `DATA_MARIADB_USER`, `DATA_MARIADB_PASS`, and `DATA_MARIADB_CHARSET`. [#26](https://github.com/phalcon/talon/issues/26)
- MariaDB and MySQL are configured independently and can point at different servers. [#26](https://github.com/phalcon/talon/issues/26)
- `getDatabaseDsn('mariadb')` returns a `mysql:`-prefixed DSN, since MariaDB connects through `pdo_mysql`. No new PHP extension is required. [#26](https://github.com/phalcon/talon/issues/26)
- `mariadb` test suite, run with `vendor/bin/talon run mariadb`. Backed by `resources/phpunit.mariadb.xml` and `resources/schema/mariadb.sql`. [#26](https://github.com/phalcon/talon/issues/26)
- `mariadb:11.4` service in `docker-compose.yml`, and the matching service in both CI jobs. [#26](https://github.com/phalcon/talon/issues/26)
- `phpunit/phpcov` (^9) as a dev dependency, used to merge the per-suite coverage into `tests/_output/coverage.xml`. [#26](https://github.com/phalcon/talon/issues/26)
- `Phalcon\Talon\Database\Dialect`, an enum resolving a PDO connection to `Mysql`, `Pgsql`, or `Sqlite`, with per-dialect identifier quoting. [#27](https://github.com/phalcon/talon/issues/27)
- `DatabaseTrait::getDialect()`, returning the connection's `Dialect`. Use it to choose SQL syntax; use `getDriver()` to tell MariaDB from MySQL. [#27](https://github.com/phalcon/talon/issues/27)

### Fixed

- `Connection::select()` now matches a NULL criterion with `IS NULL` instead of `col = :col`, which matched nothing. `assertNotInDatabase('t', ['x' => null])` previously passed regardless of the data. [#27](https://github.com/phalcon/talon/issues/27)
- `Connection::select()` now quotes table and column identifiers per dialect, so reserved words such as `order` and `key` work. [#27](https://github.com/phalcon/talon/issues/27)
- `DATA_POSTGRES_SCHEMA` is now applied to the connection as `SET search_path`. It was previously read into the options and ignored. [#27](https://github.com/phalcon/talon/issues/27)

### Removed

- `resources/schema/mariadb.sql`, a byte-identical copy of `mysql.sql`. `DatabaseIntegrationTest` now loads the schema named by each suite's `dump_file` rather than deriving the path from the driver name. [#27](https://github.com/phalcon/talon/issues/27)

## [0.8.0](https://github.com/phalcon/talon/releases/tag/v0.8.0) (2026-07-15)

### Changed

### Added

- Added a REST/JSON test surface: `Phalcon\Talon\Traits\RestTrait` (the full verb set, file uploads, request headers that persist across requests, `amBearerAuthenticated()`/`amHttpAuthenticated()`, redirect control, and response grabbers), `Phalcon\Talon\Traits\RestAssertionsTrait` (status, range, body, header, and JSON assertions), and `Phalcon\Talon\PHPUnit\AbstractRestTestCase` which composes both. A raw string body is sent as `application/json` unless a content type is set, and `$files` takes either a plain path or the `$_FILES` shape. [#19](https://github.com/phalcon/talon/issues/19)
- Added `Phalcon\Talon\Http\HttpCode` - HTTP status constants plus `getDescription()`, which returns the `404 (Not Found)` form. It is deliberately an independent implementation of the standard reason phrases rather than a lookup into the application under test, so that asserting an application's emitted status string against it actually asserts something. [#19](https://github.com/phalcon/talon/issues/19)
- Added `Phalcon\Talon\Http\JsonType` - validates a decoded JSON document against a map of type expectations (`string`, `integer`, `float`, `boolean`, `array`, `null`, the `:date` filter, `|` unions, and nested maps). Keys absent from the map are ignored, so a map can describe just the part of an envelope a test cares about. `float` accepts a whole number too - JSON has a single number type, so `{"price": 10}` decodes to an int and a strict `float` would fail on every round value. `integer` stays strict. [#19](https://github.com/phalcon/talon/issues/19)
- Added `Phalcon\Talon\Http\JsonSubset` - recursive subset matching, so a fragment can be asserted against a full document. Keys and list elements present in the response but absent from the expectation are ignored, and list elements match in any order. An empty expected list is the exception: `['data' => []]` asserts that `data` is empty rather than matching any `data` at all. [#19](https://github.com/phalcon/talon/issues/19)
- Added `TALON_REST_URL` to `Settings::fromEnv()`, readable via `Settings::get('rest_url')` and defaulting to `http://127.0.0.1:8080`. It is resolved through Talon's shared `Settings` and so is the same for every test in a run; `RestTrait::useRestBaseUrl()` points an individual test somewhere else. [#19](https://github.com/phalcon/talon/issues/19)

### Fixed

### Removed

## [0.7.0](https://github.com/phalcon/talon/releases/tag/v0.7.0) (2026-07-10)

### Changed

### Added

### Fixed

- `AbstractUnitTestCase::setUp()` now guards its `Di::reset()` call behind `phalconAvailable()`, so packages that use the Talon abstract test cases without Phalcon (or without the DI component) no longer hit a fatal `Class "Phalcon\Di\Di" not found` at setup time - because `AbstractUnitTestCase` is the root of the hierarchy, every abstract (`AbstractServicesTestCase`/`AbstractDatabaseTestCase`/`AbstractBrowserTestCase`/`AbstractFunctionalTestCase`) inherits the fix and can be extended without a DI. When Phalcon is available the reset still runs unchanged. [#14](https://github.com/phalcon/talon/issues/14)
- `AbstractBrowserTestCase` now clears `$_SESSION` in `tearDown()` as well as `setUp()`, so a test that logs a user in no longer leaks that session into a following test that does not reset it itself. The browser fixture session persists across the in-process app rebuilds and `Di::reset()` does not clear it, which surfaced as a random-order failure of `FixtureSmokeTest::testSecuredShowsGuestWithoutSession` (it read a `sarah` session left behind by `BrowserTraitTest`). [#16](https://github.com/phalcon/talon/pull/16)

### Removed

## [0.6.0](https://github.com/phalcon/talon/releases/tag/v0.6.0) (2026-07-02)

### Changed

- The repo dogfoods its own runner: `composer test`/`test-coverage`/`test-coverage-html` and the CI database step now route through `bin/talon` (`php bin/talon run mysql pgsql` replaces the two explicit PHPUnit invocations). Infection still drives PHPUnit directly by design; the raw `vendor/bin/phpunit -c ...` invocations keep working as a fallback. [#5](https://github.com/phalcon/talon/issues/5)

### Added

- `talon` CLI runner: `vendor/bin/talon run [suites...] [-- passthrough]` fronts PHPUnit per mapped suite, `talon suites` lists the map. Suites come from a root `talon.php` (per-suite `config`/`php`/`env`/`args`, global `php`/`env` merged in) or, with zero config, from discovered `phpunit*.xml` files (`phpunit.mysql.xml` -> `mysql`; `phpunit.xml.dist` -> `unit`, the default). Options forward to PHPUnit starting at the first option talon does not recognize (everything after `--` always forwards verbatim); the reserved name `all` runs every suite sequentially with a `max()` exit code; subprocess re-exec keeps per-suite ini flags (e.g. `extension=phalcon.so`) and env vars possible. Adds `phalcon/cli-options-parser` (^2.0) as a runtime dependency. [#5](https://github.com/phalcon/talon/issues/5)
- Infection mutation testing: `infection/infection` (^0.29) as a dev dependency, configured via `resources/infection.json5` (source `src/`, `@default` mutators, logs and temp files under `tests/_output/infection/`), with a `composer test-mutation` script and a report-only step in the CI coverage job. The suite was hardened until the mutation score plateaued at 99% MSI / 99% covered MSI under the ext-phalcon (v5) test image - the five surviving mutants are provider-specific and are killed under the phalcon/phalcon (v6) provider the CI step runs on. Every config-level mutator ignore is individually justified in `resources/infection.json5`. [#7](https://github.com/phalcon/talon/issues/7)

### Fixed

- `AbstractUnitTestCase::mockWithConstructor()`'s `$ctorArgs` docblock type widened from `array<int, mixed>` to `array<array-key, mixed>` - the implementation always normalized string-keyed arguments via `array_values()`; the annotation now matches. No behavior change - static-analysis-only fix. [#7](https://github.com/phalcon/talon/issues/7)
- `ServicesTrait::setMemcachedKey()`, `setRedisKey()`, and `clearMemcached()` now assert the backing operation succeeded (a failed `Memcached::set()`/`flush()` or a non-`OK` Redis `SET` reply reports as a test failure with the key in the message) instead of silently discarding the result - a failed seed write could previously let a test pass without exercising its intent. [#10](https://github.com/phalcon/talon/issues/10)
- `ServicesTrait::hasMemcachedKey()` (and `doesNotHaveMemcachedKey()`) now checks `Memcached::getResultCode()` against `RES_NOTFOUND`, so a stored literal `false` is correctly reported as present - previously indistinguishable from a missing key. [#10](https://github.com/phalcon/talon/issues/10)
- `FileSystemTrait::safeDeleteFile()` and `safeDeleteDirectory()` still tolerate a missing target, but when it exists every `unlink()`/`rmdir()` is now asserted - a failed delete reports as a clean test failure with the path (instead of a PHP warning) rather than silently leaking state into subsequent tests. [#10](https://github.com/phalcon/talon/issues/10)

### Removed

## [0.5.0](https://github.com/phalcon/talon/releases/tag/v0.5.0) (2026-07-01)

### Changed

- `Settings::getMemcachedOptions()`, `getRedisOptions()`, and `getRedisClusterOptions()` are removed. Use `getServiceOptions('memcached')`, `getServiceOptions('redis')`, and `getServiceOptions('redisCluster')` instead - same return shape, same values, no other change needed at call sites.
- `Settings`'s internal storage is unified: `db`'s three drivers (`mysql`/`pgsql`/`sqlite`) and every other service (`redis`/`memcached`/`redisCluster`/`beanstalk`) are now all stored as named `ServiceOptions` instances in one collection. `getDatabaseOptions(string $driver)`/`getDatabaseDsn(string $driver)` keep their exact existing public signatures and behavior (including throwing `UnknownDriver` for unsupported names) - only their internals changed.
- `Settings::fromArray()`'s config shape: the separate top-level `'redis'`/`'memcached'`/`'redisCluster'` keys are replaced by one `'services' => ['redis' => [...], 'memcached' => [...], 'redisCluster' => [...], 'beanstalk' => [...]]` section (matching how `beanstalk` already worked). Each entry may be a raw options array or an already-constructed `ServiceOptions` instance. `'db' => [...]` keeps its existing shape unchanged.

### Added

- `Phalcon\Talon\ServiceOptions` (new) - a small value object (`getName(): string`, `getOptions(): array`) used internally by `Settings` to represent every named service's (including each db driver's) options uniformly.
- `Settings::fromEnv()` now reads `dump_file` and `initial_queries` (no `DATA_*` prefix, matching the existing lowercase `driver` env-var convention `DatabaseTrait` already used) into the settings' extra-config bag, retrievable via `Settings::get()`.
- `Database\Connection` now applies `PRAGMA journal_mode = WAL` for the sqlite driver and runs an optional `initial_queries` SQL string (from `Settings::get('initial_queries')`) immediately after connecting, before any other statement.
- `Traits\DatabaseTrait::getConnection()` now automatically loads the schema from `Settings::get('dump_file')` the first time a connection is built for a given driver, guarded by the same per-driver cache used for connection reuse. No-op when `dump_file` is unset (fully backward compatible).
- `Settings::getDatabaseOptions('pgsql')` now includes a `schema` key, read from `DATA_POSTGRES_SCHEMA`.
- `Traits\DatabaseTrait::getDriver(): string` (new, public) exposes the driver `getConnection()` already resolves internally.
- `Settings::getServiceOptions(string $name): array` (new, also on `Contracts\Settings`) - a generic, key/name-based accessor for simple `host`/`port`-shaped third-party services, reading `redis`, `memcached`, `redisCluster`, `beanstalk`, and each db driver's options. `fromEnv()` populates it from a small internal declarative table; `fromArray()` reads a `services` section shaped the same way `db` is.
- `Bootstrap\Runner::initEnvironment()` now also sets `display_errors`/`display_startup_errors`, a `en_US.utf-8` locale, the `mbstring` internal encoding default, clears the stat cache, and (when the `xdebug` extension is loaded) tunes `xdebug.cli_color`/`xdebug.dump_globals`/`xdebug.show_local_vars`/`xdebug.max_nesting_level`/`xdebug.var_display_max_depth` for readable CLI debugging. `error_reporting(E_ALL)` and the `UTC` timezone it already set are unchanged. (`mb_substitute_character('none')` was deliberately *not* ported despite being part of the source this was consolidated from - it makes `mb_convert_encoding()` silently drop unrepresentable characters instead of substituting `?`, which conflicts with at least one real test's expectations.)
- `Bootstrap\Runner::isExtensionLoaded(string $extension): bool` (new, protected) - wraps the `extension_loaded()` check `initEnvironment()`'s xdebug tuning uses, so a subclass can fake it in tests.
- `Traits\FunctionalTrait::resolveDi(InjectionAwareInterface $application): DiInterface` (new, protected) - factored out of the internal `di()` helper so a subclass can fake DI resolution in tests, without needing a real `InjectionAwareInterface::getDI()` implementation that returns `null` (not expressible on every Phalcon provider - see Fixed).

### Fixed

- `Traits\FunctionalTrait`'s internal `di()` helper now throws `Exceptions\ResponseNotDispatched` (matching its existing precondition-failure behavior elsewhere in the same method) instead of returning a `null` DI silently typed as non-nullable - `InjectionAwareInterface::getDI()` can genuinely return `null`, which was previously unaccounted for.
- `Traits\ResultSetTrait::mockResultSet()`'s return type now fully specifies `Phalcon\Mvc\Model\Resultset`'s and `Phalcon\Mvc\ModelInterface`'s generic type parameters. No behavior change - static-analysis-only fix.

### Removed

## [0.4.0](https://github.com/phalcon/talon/releases/tag/v0.4.0) (2026-06-29)

### Changed

### Added

- `Browser\Client` now emits the application's response cookies as `Set-Cookie` headers, so cookies set through the Phalcon cookies service round-trip through the BrowserKit cookie jar between in-process requests (and cookie deletions evict them). The application under test must run with cookie encryption disabled.

### Fixed

- `Browser\Client` caps redirect-following (`MAX_REDIRECTS`); an in-process redirect cycle now raises a clean `LogicException` instead of recursing until the runtime's stack overflows. The previous default (`-1`, unbounded) could segfault the Phalcon extension on a redirect loop.
- `BrowserTrait::setCookie()` scopes the cookie to the request host, so a cookie set in a test can be expired by an application response - an empty-domain cookie (the previous default) could never be cleared.

### Removed

## [0.3.0](https://github.com/phalcon/talon/releases/tag/v0.3.0) (2026-06-29)

### Changed

- `AbstractUnitTestCase::setUp()` now resets the default Phalcon DI for per-test isolation.
- The functional base is split into `FunctionalTrait` (actions) and `FunctionalAssertionsTrait` (assertions)
- The containerized dev/test environment now covers PHP 8.1-8.5 for both Phalcon variants (`v5` C extension, `v6` the `phalcon/phalcon` package) built via PIE, with database readiness handled by Docker Compose service healthchecks. [#4](https://github.com/phalcon/talon/issues/4)

### Added

- `AbstractBrowserTestCase` / `BrowserTrait` / `BrowserAssertionsTrait`: in-process browser testing (navigation, forms, CSRF, redirect-following, session continuity, cookie jar) built on `symfony/browser-kit` + `symfony/dom-crawler`. [#4](https://github.com/phalcon/talon/issues/4)
- `Browser\Client`: an in-process `symfony/browser-kit` client that dispatches requests directly into the Phalcon application without an HTTP server. [#4](https://github.com/phalcon/talon/issues/4)
- `Exceptions\ElementNotFound`. [#4](https://github.com/phalcon/talon/issues/4)
- `CONTRIBUTING.md` with Docker-based development and testing instructions. [#4](https://github.com/phalcon/talon/issues/4)

### Fixed

- `ServicesTrait` now detects an unreachable Memcached backend via `getStats()` (treating `false` or an all-empty stats array as unavailable) instead of `getVersion()`, so the Memcached helpers skip reliably when the server is down. [#4](https://github.com/phalcon/talon/issues/4)

### Removed

- `bin/docker-entrypoint.sh` and `bin/wait-for-db`, superseded by Docker Compose service healthchecks and a keepalive container `CMD`. [#4](https://github.com/phalcon/talon/issues/4)

## [0.2.0](https://github.com/phalcon/talon/releases/tag/v0.2.0) (2026-06-27)

### Changed

### Added

- `AbstractUnitTestCase::mockWithoutConstructor()` / `mockWithConstructor()` - build a test double with the constructor disabled or invoked (with constructor arguments), keeping the non-overridden methods real. Method overrides become stubs (a Closure body, a return value, or `null` for a type-safe default) and property overrides are set via reflection. Built as a stub on PHPUnit 12+ (so no "mock object without expectations" notice is raised); works across PHPUnit 10.5-13.

### Fixed

- `ServicesTrait` now skips (instead of erroring) when the backing client is unavailable: the memcached helpers skip when `ext-memcached` is not loaded, and the redis helpers skip when the `predis/predis` package is not installed.

### Removed

## [0.1.0](https://github.com/phalcon/talon/releases/tag/v0.1.0) (2026-06-27)

### Changed

### Added

- Initial Talon package: framework-neutral engine (`Settings`, `Environment`, `Database\Connection`, `Database\StatementSplitter`, `Bootstrap\Runner`, `Bootstrap\DiFactory`, `Talon` facade), the six test traits (`Reflection`, `FileSystem`, `Database`, `Services`, `ResultSet`, `Functional`), PHPUnit `Abstract*TestCase` bases, granular `Exceptions\*` with a `Contracts\Throwable` contract, and dockerized test environments (PHP 8.1-8.4 × Phalcon v5 extension / v6 implementation, with mysql/pgsql/redis/memcached backends).

### Fixed

### Removed

[keep_a_changelog]: https://keepachangelog.com/en/1.1.0/
[semantic_versioning]: https://semver.org/spec/v2.0.0.html
