---
title: "Environment Variables"
description: "Each environment variable that Talon reads, with its default and its use."
version: "2.0"
---

> Documentation Index
> Fetch the complete documentation index at: https://talon.phalcon.io/llms.txt
> Use this file to discover all available pages before exploring further.

# Environment Variables

`Settings::fromEnv()` reads these variables (and the per-driver PHPUnit configs set them). An empty default is an empty string.

## The driver

| Variable | Default  | Used for |
|----------|----------|----------|
| `driver` | `sqlite` | the active DB driver (`sqlite`, `mysql`, `mariadb`, `pgsql`): the `driver` setting, which `DatabaseTrait` reads |

`Settings::fromEnv()` reads `driver` one time, when it builds the settings. A test that changes the driver with `putenv()` must give new settings with `Talon::useSettings()`.

## MariaDB

| Variable               | Default     | Used for                                |
|------------------------|-------------|-----------------------------------------|
| `DATA_MARIADB_HOST`    | `127.0.0.1` | MariaDB host                            |
| `DATA_MARIADB_PORT`    | `3306`      | MariaDB port                            |
| `DATA_MARIADB_NAME`    | `talon`     | database name                           |
| `DATA_MARIADB_USER`    | `root`      | user                                    |
| `DATA_MARIADB_PASS`    | empty       | password                                |
| `DATA_MARIADB_CHARSET` | `utf8mb4`   | connection charset                      |

## MySQL

| Variable             | Default     | Used for            |
|----------------------|-------------|---------------------|
| `DATA_MYSQL_HOST`    | `127.0.0.1` | MySQL host          |
| `DATA_MYSQL_PORT`    | `3306`      | MySQL port          |
| `DATA_MYSQL_NAME`    | `talon`     | database name       |
| `DATA_MYSQL_USER`    | `root`      | user                |
| `DATA_MYSQL_PASS`    | empty       | password            |
| `DATA_MYSQL_CHARSET` | `utf8mb4`   | connection charset  |

## PostgreSQL

| Variable               | Default     | Used for                                                                                       |
|------------------------|-------------|------------------------------------------------------------------------------------------------|
| `DATA_POSTGRES_HOST`   | `127.0.0.1` | PostgreSQL host                                                                                |
| `DATA_POSTGRES_PORT`   | `5432`      | PostgreSQL port                                                                                |
| `DATA_POSTGRES_NAME`   | `talon`     | database name                                                                                  |
| `DATA_POSTGRES_USER`   | `postgres`  | user                                                                                           |
| `DATA_POSTGRES_PASS`   | empty       | password                                                                                       |
| `DATA_POSTGRES_SCHEMA` | empty       | the connection search path: applied as `SET search_path` immediately after connecting, before any `initial_queries` run |

## SQLite

| Variable           | Default    | Used for                                   |
|--------------------|------------|--------------------------------------------|
| `DATA_SQLITE_NAME` | `:memory:` | the SQLite database: a file path, or `:memory:` |

## Redis

| Variable          | Default     | Used for                       |
|-------------------|-------------|--------------------------------|
| `DATA_REDIS_HOST` | `127.0.0.1` | Redis host                     |
| `DATA_REDIS_PORT` | `6379`      | Redis port                     |
| `DATA_REDIS_NAME` | `0`         | the database index, not a name |

## Redis Cluster

| Variable                   | Default | Used for                          |
|----------------------------|---------|-----------------------------------|
| `DATA_REDIS_CLUSTER_HOSTS` | empty   | comma-separated `host:port` list  |
| `DATA_REDIS_CLUSTER_AUTH`  | empty   | the cluster authentication        |

## Memcached

| Variable                | Default     | Used for                                                                                   |
|-------------------------|-------------|--------------------------------------------------------------------------------------------|
| `DATA_MEMCACHED_HOST`   | `127.0.0.1` | Memcached host                                                                             |
| `DATA_MEMCACHED_PORT`   | `11211`     | Memcached port                                                                             |
| `DATA_MEMCACHED_WEIGHT` | `0`         | server weight, in the `memcached` service options; `ServicesTrait` does not pass it to `addServer()` |

## Beanstalkd

| Variable               | Default | Used for         |
|------------------------|---------|------------------|
| `DATA_BEANSTALKD_HOST` | empty   | Beanstalkd host  |
| `DATA_BEANSTALKD_PORT` | empty   | Beanstalkd port  |

For the `redisCluster` and `beanstalk` options, see [Service Tests](https://talon.phalcon.io/2.0/service-tests).

## Schema and connection

These apply to every driver:

| Variable           | Default | Used for |
|--------------------|---------|----------|
| `dump_file`        | empty   | schema artifact, auto-loaded the first time a connection is built for a driver - the schema root (`resources/schema`: the loader uses `<root>/<dialect of the driver>`), a dialect directory (`resources/schema/mysql`) or a flat `.sql` file |
| `initial_queries`  | empty   | SQL run immediately after connecting (after the driver defaults: the PostgreSQL search path, the SQLite WAL mode), before the schema loads |
| `schema_source`    | empty   | directory holding the schema fixture classes, relative to the project root |
| `schema_namespace` | empty   | namespace prefix for those classes |
| `schema_output`    | empty   | directory `talon schema` writes the artifacts to, relative to the project root |
| `schema_pre`       | empty   | fully qualified class name of the class emitted once, before the tables, for session setup or schema creation |
| `schema_post`      | empty   | fully qualified class name of the class emitted once, after the tables, closing whatever `schema_pre` opened |

For where `talon schema` reads these variables, see [Generating the artifacts](https://talon.phalcon.io/2.0/schema-fixtures#generating-the-artifacts).

## REST

| Variable         | Default                 | Used for |
|------------------|-------------------------|----------|
| `TALON_REST_URL` | `http://127.0.0.1:8080` | the base URL of [REST tests](https://talon.phalcon.io/2.0/rest-tests), read as the `rest_url` setting |

Source: https://talon.phalcon.io/2.0/environment-variables/index.mdx
