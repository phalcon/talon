---
title: "Upgrade"
description: "The steps to upgrade from an earlier version of Talon."
version: "2.0"
---

> Documentation Index
> Fetch the complete documentation index at: https://talon.phalcon.io/llms.txt
> Use this file to discover all available pages before exploring further.

# Upgrade

## Upgrade from 1.x to 2.0

Version 2.0.0 changes some behavior of version 1. To upgrade:

1. Use PHPUnit 10.5, 11.5, 12.5.1 or later, or 13. Talon now requires `phpunit/phpunit` `^10.5 || ^11.5 || ^12.5.1 || ^13.0`, so Composer installs a supported version. PHPUnit 12.5.0 is not supported. See [Installation](https://talon.phalcon.io/2.0/installation) ([#68](https://github.com/phalcon/talon/issues/68)).
2. If you build the settings with `Settings::fromArray()`, give the keys that your tests use: `driver` for the database helpers, `rest_url` for the REST tests, and a `memcached` service with `host` and `port` for the Memcached helpers. Version 1 took the driver only from the `driver` environment variable (default `sqlite`), and when a key was missing, it used `http://127.0.0.1:8080` and `127.0.0.1:11211`. Now the database helpers read only the `driver` setting. Without a key, the database helpers throw `Exceptions\InvalidConfiguration`, a REST request to a relative URL throws `Exceptions\InvalidConfiguration` (see [The base URL](https://talon.phalcon.io/2.0/rest-tests#the-base-url)), and the Memcached helpers skip the test. With `Settings::fromEnv()`, nothing changes: it reads the `driver` environment variable and gives all three. See [Configuration](https://talon.phalcon.io/2.0/configuration) ([#69](https://github.com/phalcon/talon/issues/69), [#77](https://github.com/phalcon/talon/issues/77), [#79](https://github.com/phalcon/talon/issues/79)).
3. If a test changes the driver with `putenv()`, give new settings with `Talon::useSettings()` after it. Talon now reads `driver` one time, when it builds the settings, so a later `putenv()` has no effect. Version 1 read the `driver` environment variable each time. See [The driver](https://talon.phalcon.io/2.0/environment-variables#the-driver) ([#69](https://github.com/phalcon/talon/issues/69)).
4. Change the type declarations for the result of `mockResultSet()` from `MockObject&Resultset` to `Resultset&Stub`. The result is now a test stub, so `expects()` is not available on it. To set expectations, build a mock object with `createMock()` or `getMockBuilder()`. See [Mocking a Resultset](https://talon.phalcon.io/2.0/mocking-a-resultset) ([#75](https://github.com/phalcon/talon/issues/75)).
5. Do not iterate a `mockResultSet()` of `Simple` or `Complex` with `foreach`, and do not call its `current()`. In version 1, `current()` returned `null`. Now it fails: an `Error` with phalcon/phalcon, a fatal error with ext-phalcon. Use `valid()`, `key()` and `next()`, or `toArray()`. See [How the mock is built](https://talon.phalcon.io/2.0/mocking-a-resultset#how-the-mock-is-built) ([#66](https://github.com/phalcon/talon/issues/66)).
6. On PHPUnit 12.5.1 and later, `mockWithConstructor()` and `mockWithoutConstructor()` give a test stub when `$overrides` has a method, so `expects()` is not available on it. To set expectations, build a mock object with `createMock()` or `getMockBuilder()`. On earlier versions of PHPUnit, they give a mock object. See [Mocks](https://talon.phalcon.io/2.0/unit-tests#mocks) ([#68](https://github.com/phalcon/talon/issues/68)).
7. Make sure that the `manifest.json` of each schema folder records the `dialect` of the folder. Before any SQL runs, the loader compares it with the dialect of the driver. When they are not the same, also when the manifest records no dialect, it throws `Exceptions\SchemaDialectMismatch`. To write the files again, run `talon schema`. See [Loading a schema](https://talon.phalcon.io/2.0/schema-fixtures#loading-a-schema) ([#64](https://github.com/phalcon/talon/issues/64)).
8. Replace `SuiteMap::locate()`, which is removed, with `new SuiteMap(Settings::fromEnv()->rootPath())`. That is what `locate()` did ([#69](https://github.com/phalcon/talon/issues/69)).

These changes need no step, but you can see them:

- The Redis helpers use the database `index` of the `redis` service (`DATA_REDIS_NAME`). Version 1 always used database 0. See [Service Tests](https://talon.phalcon.io/2.0/service-tests) ([#65](https://github.com/phalcon/talon/issues/65)).
- `talon schema` stops with an error and writes no files when `schema_source` or `schema_output` is not set, when `schema_source` is not a directory, or when a file in `schema_source` does not declare its class. Version 1 wrote empty schema files and exited with code 0. See [Generating the artifacts](https://talon.phalcon.io/2.0/schema-fixtures#generating-the-artifacts) ([#59](https://github.com/phalcon/talon/issues/59)).
- `talon schema` takes driver names: `talon schema mariadb` writes the `mysql` folder. Version 1 took only the dialects `mysql`, `pgsql` and `sqlite`. The command also reads the global `env` of `talon.php`, and a value there wins over the environment. See [The Command-Line Runner](https://talon.phalcon.io/2.0/command-line-runner) ([#64](https://github.com/phalcon/talon/issues/64)).
- `checkExtensionIsLoaded()` and `checkPhalconAvailable()` skip the test, with the same messages. Version 1 skipped the test suite. See [Unit Tests](https://talon.phalcon.io/2.0/unit-tests) ([#68](https://github.com/phalcon/talon/issues/68)).

For the new features of 2.0.0, for example the schema root of `dump_file` and `ArrayResult`, see the [Changelog](https://talon.phalcon.io/2.0/changelog).

Source: https://talon.phalcon.io/2.0/upgrade/index.mdx
