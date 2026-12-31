---
title: "Database Tests"
description: "AbstractDatabaseTestCase: one cached connection for the active driver, row assertions, and the schema loaded on the first connection."
version: "2.0"
---

> Documentation Index
> Fetch the complete documentation index at: https://talon.phalcon.io/llms.txt
> Use this file to discover all available pages before exploring further.

# Database Tests

`AbstractDatabaseTestCase` adds `DatabaseTrait`. The driver comes from the `driver` setting: the `driver` key of `Settings::fromArray()`, or the [`driver` environment variable](https://talon.phalcon.io/2.0/environment-variables#the-driver) for `Settings::fromEnv()`, which has the default `sqlite`. `Settings::fromArray()` has no default: without a `driver` key, `getDriver()` and `getConnection()` throw `Exceptions\InvalidConfiguration`. Credentials come from `Settings`, read from environment variables by default (see [Environment Variables](https://talon.phalcon.io/2.0/environment-variables) and [`resources/.env.example`](https://github.com/phalcon/talon/blob/master/resources/.env.example)). For the DSN of each driver, see [Database options & DSN](https://talon.phalcon.io/2.0/configuration#database-options--dsn).

Normally you set `dump_file` and the schema loads itself the first time a connection is built, so `setUp()` only seeds data:

```php
<?php

use Phalcon\Talon\PHPUnit\AbstractDatabaseTestCase;

final class UserTest extends AbstractDatabaseTestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        $this->getConnection()->execute("INSERT INTO users (id, email) VALUES (1, 'john.connor@skynet.dev')");
    }

    public function testSeeded(): void
    {
        $this->assertInDatabase('users', ['email' => 'john.connor@skynet.dev']);
        $this->assertNotInDatabase('users', ['id' => 999]);
    }
}
```

| Method | Purpose |
|--------|---------|
| `getConnection()` | the cached `Connection` for the active driver |
| `getDialect()` | the SQL dialect enum - `mariadb` reports `Dialect::Mysql` |
| `getDriver()` | the configured driver name - tells `mariadb` and `mysql` apart |
| `getFromDatabase($table, $criteria)` | rows matching the criteria |
| `assertInDatabase($table, $criteria)` / `assertNotInDatabase(...)` | row-presence assertions |
| `addTable($table)` | create one table from the loaded schema manifest (see [Rebuilding one table](https://talon.phalcon.io/2.0/schema-fixtures#rebuilding-one-table)) |
| `resetConnections()` *(static)* | drop the cached connection (called automatically on `tearDown`) |

To write the schema, see [Schema Fixtures](https://talon.phalcon.io/2.0/schema-fixtures).

Source: https://talon.phalcon.io/2.0/database-tests/index.mdx
