---
title: "Exceptions"
description: "The exceptions of Talon, one base type to catch them all, and when each one is thrown."
version: "2.0"
---

> Documentation Index
> Fetch the complete documentation index at: https://talon.phalcon.io/llms.txt
> Use this file to discover all available pages before exploring further.

# Exceptions

All exceptions implement the `Phalcon\Talon\Contracts\Throwable` marker and extend a single base `Phalcon\Talon\Exceptions\Exception`, so you can catch any Talon error with one type:

```php
try {
    // ...
} catch (\Phalcon\Talon\Contracts\Throwable $e) {
    // any Talon failure
}
```

| Exception | Thrown when |
|-----------|-------------|
| `InvalidConfiguration` | a required `Settings` key is missing/invalid, or `talon.php` is invalid |
| `UnknownDriver` | a DB driver other than mariadb/mysql/pgsql/sqlite is requested, also as an argument of `talon schema` |
| `UnknownSuite` | `talon run` is given a suite name that is not mapped |
| `SchemaFileNotFound` | a configured schema dump file or artifact does not exist |
| `SchemaClassNotFound` | `schema_pre`/`schema_post` names a class that cannot be loaded |
| `SchemaConnectionMissing` | a fixture's `create()`/`drop()` runs with no PDO attached |
| `SchemaManifestNotFound` | a schema directory has no `manifest.json` |
| `SchemaDialectMismatch` | the `manifest.json` of a schema directory records a dialect that is not the dialect of the driver |
| `SchemaManifestNotLoaded` | `addTable()` is called before any manifest was loaded |
| `SchemaTableNotFound` | `addTable()` names a table absent from the loaded manifest |
| `SchemaTableDuplicate` | two schema fixtures declare the same table for one dialect |
| `SchemaDependencyMissing` | `addTable()` runs before one of the table's dependencies exists |
| `InvalidApplication` | `appFactory()` returns something without `handle()` |
| `ResponseNotDispatched` | a response/dispatch assertion runs before `dispatch()`, a page assertion before `visitPage()`, or a REST `grab*()` or assertion before a request |
| `MissingService` | the app's DI lacks the `dispatcher` an assertion needs |
| `ElementNotFound` | a browser `clickLink()`/`pressButton()`/form helper can't find the element |
| `InvalidResultsetClass` | `mockResultSet()` is given a non-`Resultset` class |
| `InternalResultNotAvailable` | `ArrayResult::getInternalResult()` is called: an array result has no PDO statement |
| `PhalconNotAvailable` | for the engine layer: neither Phalcon provider is present. Talon itself does not throw it; `checkPhalconAvailable()` skips the test instead |

Source: https://talon.phalcon.io/2.0/exceptions/index.mdx
