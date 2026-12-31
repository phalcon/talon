---
title: "Schema Fixtures"
description: "Declare the DDL of each table once for each dialect, generate the SQL artifacts, load them, and rebuild one table."
version: "2.0"
---

> Documentation Index
> Fetch the complete documentation index at: https://talon.phalcon.io/llms.txt
> Use this file to discover all available pages before exploring further.

# Schema Fixtures

A schema fixture is a class that declares the DDL for one table, per dialect. Talon generates the SQL artifacts from those classes, and your tests use the same classes to create, truncate, and populate the table.

- **MySQL and MariaDB** share one set of statements. MariaDB uses the MySQL dialect, so there is no separate method for it.
- **PostgreSQL** has its own set.
- **SQLite** has its own set.

Extend `Phalcon\Talon\Database\Schema\AbstractSchema` and declare the table name and the statements for each dialect. The three per-dialect methods are abstract on purpose - a new dialect cannot be silently forgotten:

```php
<?php

use Phalcon\Talon\Database\Schema\AbstractSchema;

final class InvoicesSchema extends AbstractSchema
{
    protected string $table = 'co_invoices';

    public function insert(int $id, string $title, float $total): int
    {
        return $this->execute(
            'INSERT INTO co_invoices (inv_id, inv_title, inv_total) '
            . 'VALUES (:id, :title, :total)',
            [':id' => $id, ':title' => $title, ':total' => $total]
        );
    }

    protected function getStatementsMysql(): array
    {
        return [
            'CREATE TABLE `co_invoices` ('
            . '`inv_id` INT(10) UNSIGNED NOT NULL AUTO_INCREMENT, '
            . '`inv_title` VARCHAR(100) NULL, '
            . '`inv_total` DECIMAL(10,2) NOT NULL, '
            . 'PRIMARY KEY (`inv_id`)'
            . ') ENGINE=InnoDB;',
        ];
    }

    protected function getStatementsPgsql(): array
    {
        return [
            'CREATE TABLE co_invoices ('
            . 'inv_id SERIAL PRIMARY KEY, '
            . 'inv_title VARCHAR(100) NULL, '
            . 'inv_total NUMERIC(10,2) NOT NULL'
            . ');',
        ];
    }

    protected function getStatementsSqlite(): array
    {
        return [
            'CREATE TABLE co_invoices ('
            . 'inv_id INTEGER PRIMARY KEY AUTOINCREMENT, '
            . 'inv_title TEXT NULL, '
            . 'inv_total REAL NOT NULL'
            . ');',
        ];
    }
}
```

Four rules govern the statement lists:

| Rule | Detail |
|------|--------|
| Creation statements only | Do not write a `DROP TABLE` for the declared table. The generator prepends one from the table name |
| An empty list means absent | The table does not exist in that dialect. It is skipped entirely, drop included, and gets no manifest entry |
| One fixture, one table | The table name is the artifact file name and the manifest key. Two fixtures declaring the same table throw `SchemaTableDuplicate` |
| `insert()` is yours | The contract covers the lifecycle - `create()`, `drop()`, and `clear()` - never the data shape, so each fixture types its own insert signature |

A fixture whose statements create a second table receives no generated `DROP` for that table. Write the drop yourself, or split the fixture in two.

`clear()` empties the table, but do not assert on its return value. MySQL and PostgreSQL clear with `TRUNCATE`, which reports no affected rows, so both return `0`. Only SQLite's `DELETE` returns a count.

`getDependencies()` returns the table names that must exist first. Override it when the table carries a foreign key:

```php
<?php

use Phalcon\Talon\Database\Schema\AbstractSchema;

final class InvoiceLinesSchema extends AbstractSchema
{
    protected string $table = 'co_invoice_lines';

    /**
     * @return list<string>
     */
    public function getDependencies(): array
    {
        return ['co_invoices'];
    }

    // getStatementsMysql(), getStatementsPgsql(), getStatementsSqlite() omitted
}
```

Two interfaces split the two lifetimes a fixture has. `AbstractSchema` implements both:

| Interface | When | Methods |
|-----------|------|---------|
| `Schema\SchemaDefinition` | build time, no connection | `getTable()`, `getStatements(Dialect)`, `getDependencies()` |
| `Schema\SchemaFixture` | run time, needs PDO | `create()`, `drop()`, `clear()` |

## Generating the artifacts

```bash
vendor/bin/talon schema           # every dialect
vendor/bin/talon schema mysql     # one dialect
vendor/bin/talon schema mariadb   # a driver name writes the folder of its dialect: mysql
```

The arguments are driver names. `mariadb` uses the MySQL dialect, so `talon schema mariadb` writes the `mysql` folder.

The command is driven by the five `schema_*` settings (see [Schema and connection](https://talon.phalcon.io/2.0/environment-variables#schema-and-connection)). `vendor/bin/talon schema` reads them from the environment variables of its own process and from the global `env` of `talon.php` (see [Suite discovery](https://talon.phalcon.io/2.0/command-line-runner#suite-discovery)). A value in `talon.php` wins over the environment, the same as for `talon run`. The command does not read a PHPUnit configuration file or the PHPUnit bootstrap file.

`schema_pre` and `schema_post` are ordinary `AbstractSchema` subclasses with an empty `$table`. Use them for statements that belong to the load as a whole, such as `SET FOREIGN_KEY_CHECKS=0` on MySQL or `CREATE SCHEMA IF NOT EXISTS` on PostgreSQL.

Each dialect is written to its own directory, `<schema_output>/<dialect>`. In the example below, `schema_output` is `schema`:

```text
schema/mysql/_preSchema.sql     always written, even when empty: session setup
schema/mysql/co_invoices.sql    one file per table: its DROP, then its creation statements
schema/mysql/manifest.json      load order, dependencies, per-dialect presence
schema/mysql/_postSchema.sql    always written, even when empty: closes what _preSchema opened
```

File names follow your table names verbatim, so casing is mixed and a schema-qualified name keeps its dot: `private.co_orders.sql`. The manifest is **generated, never hand-edited**. When it is wrong, correct a fixture class and regenerate.

`_preSchema.sql` and `_postSchema.sql` are written even when they have no statements: the loader must be able to tell "deliberately nothing" from "the generator never ran". A silently skipped MySQL pre-schema would leave `FOREIGN_KEY_CHECKS` on and fail the bulk load in ways that point nowhere near the cause.

## Loading a schema

Point `dump_file` at the schema root, the `schema_output` folder of `talon schema`. All the `phpunit.<driver>.xml` files can use the same value:

```xml
<env name="dump_file" value="resources/schema"/>
```

A folder with no `manifest.json` is a schema root. The loader loads the folder of the dialect of the driver: `<root>/mysql` for the drivers `mysql` and `mariadb`, `<root>/pgsql` for `pgsql`, and `<root>/sqlite` for `sqlite`. `AbstractDatabaseTestCase` loads it on the first connection, in this order: `_preSchema.sql`, the manifest's tables, `_postSchema.sql`.

`dump_file` can also name one dialect folder (a folder with `manifest.json`, such as `resources/schema/mysql`). `Connection::loadSchema()` also accepts a single flat `.sql` file, so a project can move to the directory format on its own schedule. `SchemaGenerator::generate()` renders that flat form if you need it.

Before any SQL runs, the loader compares the `dialect` that `manifest.json` records with the dialect of the driver. When they are not the same, for example a `mysql` folder for a `pgsql` connection, it throws `Exceptions\SchemaDialectMismatch`.

## Rebuilding one table

Loading the whole schema on the first connection of each test remains the default - fast, ordered and dependency-safe. `addTable()` is the escape hatch for a test that needs one table rebuilt, typically a structural test about DDL itself:

```php
<?php

use Phalcon\Talon\PHPUnit\AbstractDatabaseTestCase;

final class InvoiceRebuildTest extends AbstractDatabaseTestCase
{
    public function testRebuild(): void
    {
        $this->addTable('co_invoices');

        $this->assertTrue($this->getConnection()->tableExists('co_invoices'));
    }
}
```

`addTable()` is standalone only, and that is enforced. A declared dependency that does not yet exist throws `Exceptions\SchemaDependencyMissing`, naming the missing one. Dependencies are never resolved for you, so call the method once per table, dependency first:

```php
$this->addTable('co_invoices');       // the dependency
$this->addTable('co_invoice_lines');  // the dependent
```

The strictness is deliberate. `_preSchema` is live only during the bulk load. By the time a test runs, `_postSchema` has restored `FOREIGN_KEY_CHECKS=1`, so a table with foreign keys that loads fine in bulk can fail standalone on MySQL for reasons nothing at the call site suggests. Refusing up front beats a dialect-specific driver error.

Source: https://talon.phalcon.io/2.0/schema-fixtures/index.mdx
