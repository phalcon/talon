---
title: "Configuration"
description: "The Settings object: build it from an array or the environment, override it for a set of tests, and read the DSN, the service options and the directories."
version: "2.0"
---

> Documentation Index
> Fetch the complete documentation index at: https://talon.phalcon.io/llms.txt
> Use this file to discover all available pages before exploring further.

# Configuration

`Settings` is the single source of configuration. The one-liner bootstrap uses `Settings::fromEnv()`, which reads environment variables. To configure Talon in code, pass `Settings::fromArray()` to `Talon::boot()`, or override `getSettings()` in a project base class (see [The `getSettings()` seam](#the-getsettings-seam)):

```php
<?php

use Phalcon\Talon\Settings;
use Phalcon\Talon\Talon;

// Explicit
Talon::boot(Settings::fromArray([
    'root' => dirname(__DIR__),
    'db'   => [
        'mariadb' => ['host' => '127.0.0.1', 'port' => 3307, 'dbname' => 'app',
                      'username' => 'root', 'password' => '', 'charset' => 'utf8mb4'],
        'mysql'   => ['host' => '127.0.0.1', 'port' => 3306, 'dbname' => 'app',
                      'username' => 'root', 'password' => '', 'charset' => 'utf8mb4'],
        'sqlite'  => ['dbname' => ':memory:'],
    ],
    'driver'   => 'sqlite',                  // the active database driver
    'rest_url' => 'http://127.0.0.1:8080',   // the base URL of REST tests
    'services' => [
        'redis'        => ['host' => '127.0.0.1', 'port' => 6379, 'index' => 0],
        'memcached'    => ['host' => '127.0.0.1', 'port' => 11211, 'weight' => 0],
        'redisCluster' => ['hosts' => ['10.0.0.1:6379', '10.0.0.2:6379'], 'auth' => ''],
        'beanstalk'    => ['host' => '127.0.0.1', 'port' => 11300],
    ],
    'paths' => ['output' => 'build/out'],   // optional directory overrides
]));

// From environment variables (with sane defaults)
$settings = Settings::fromEnv();
```

`fromArray()` requires a non-empty `root`. Any other key, such as `driver`, `dump_file` or `schema_source`, is kept as it is and read with `get()`. `dump_file` names the schema root (the loader uses the folder of the dialect of the driver), one dialect folder, or a flat `.sql` file (see [Loading a schema](https://talon.phalcon.io/2.0/schema-fixtures#loading-a-schema)). `fromEnv()` reads the `DATA_*` variables (see [Environment Variables](https://talon.phalcon.io/2.0/environment-variables)) and auto-discovers `root` (see [directory accessors](#directory-accessors)).

`fromArray()` gives no default for a key that it does not get, and the helpers have no default of their own. Without `driver`, the database helpers throw `Exceptions\InvalidConfiguration`. Without `rest_url`, a REST request to a relative URL throws `Exceptions\InvalidConfiguration` (see [The base URL](https://talon.phalcon.io/2.0/rest-tests#the-base-url)). Without a `memcached` service with `host` and `port`, the Memcached helpers skip the test (see [Service Tests](https://talon.phalcon.io/2.0/service-tests)).

## The `getSettings()` seam

`DatabaseTrait` resolves configuration through `getSettings()`, which by default returns `Talon::settings()`. The driver is `getSettings()->get('driver')`, so the `driver` key of `fromArray()` sets it. To customize it for a subset of tests, override it in a project base class:

```php
abstract class TestCase extends \Phalcon\Talon\PHPUnit\AbstractDatabaseTestCase
{
    public function getSettings(): \Phalcon\Talon\Contracts\Settings
    {
        return \Phalcon\Talon\Settings::fromArray([/* ... */]);
    }
}
```

`ServicesTrait` and `RestTrait` read `Talon::settings()` directly.

`Talon::settings()` builds the settings with `Settings::fromEnv()` the first time a test reads them, and keeps them. To use other settings, the bootstrap must give them with `Talon::boot()` or `Talon::useSettings()` before the first test reads them.

## Database options & DSN

```php
$settings->getDatabaseDsn('mariadb');   // mysql:host=...;port=...;dbname=...;charset=...
$settings->getDatabaseDsn('mysql');     // mysql:host=...;port=...;dbname=...;charset=...
$settings->getDatabaseDsn('pgsql');     // pgsql:host=...;port=...;dbname=...
$settings->getDatabaseDsn('sqlite');    // sqlite:...
$settings->getDatabaseOptions('mysql'); // ['host'=>..., 'username'=>..., ...]
```

Supported drivers: `mariadb`, `mysql`, `pgsql`, `sqlite`. Any other driver throws `Exceptions\UnknownDriver`.

`mariadb` and `mysql` are configured independently - separate `DATA_MARIADB_*` and `DATA_MYSQL_*` variables, so they can point at different servers - but they share the `mysql:` DSN prefix because MariaDB connects through `pdo_mysql`. No additional PHP extension is required. PDO therefore reports `mysql` as the driver name, which is correct: the SQL dialect is the same. Use `getDriver()` when a test needs to tell the two servers apart, and `getDialect()` when it needs the SQL flavor (see [Database Tests](https://talon.phalcon.io/2.0/database-tests)).

## Service options

Every other configured service (`redis`, `memcached`, `redisCluster`, `beanstalk`, and any service you add under the `services` key) is read through one generic accessor:

```php
$settings->getServiceOptions('redis');        // ['host'=>..., 'port'=>..., 'index'=>...]
$settings->getServiceOptions('memcached');    // ['host'=>..., 'port'=>..., 'weight'=>...]
$settings->getServiceOptions('redisCluster'); // ['hosts'=>[...], 'auth'=>...]
$settings->getServiceOptions('beanstalk');    // ['host'=>..., 'port'=>...]
$settings->getServiceOptions('unknown');      // [] - unknown names return empty, never throw
```

Unlike `getDatabaseOptions()`, an unrecognized name doesn't throw - it returns `[]`. This keeps `getServiceOptions()` a plain, permissive lookup, so adding a new service to the `services` config section never requires a new method on `Settings`.

## Directory accessors

`Settings` provides named, root-relative path helpers (the OO equivalent of Codeception's `codecept_*_dir()`):

```php
$settings->rootPath();              // project root
$settings->rootPath('composer.json');
$settings->testsPath();             // {root}/tests
$settings->dataPath();              // {root}/tests/_data
$settings->outputPath();            // {root}/tests/_output
$settings->cachePath();             // {root}/tests/_output/cache
$settings->logsPath();              // {root}/tests/_output/logs
$settings->supportPath();           // {root}/tests/support
```

Each accepts an optional relative suffix and can be overridden through the `paths` config key (e.g. `'paths' => ['output' => 'build/out']`).

**Root discovery.** `Settings::fromEnv()` anchors `root` by walking up from the current working directory to the nearest `composer.json` (falling back to `getcwd()`), so paths are reliable regardless of where PHPUnit is launched. An explicit `root` (the `root` key of `fromArray()`, or `Settings::fromEnv(['root' => $path])`) always wins.

Source: https://talon.phalcon.io/2.0/configuration/index.mdx
