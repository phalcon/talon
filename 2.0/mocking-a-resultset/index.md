---
title: "Mocking a Resultset"
description: "ResultSetTrait: a mocked Phalcon resultset with no database, for code that consumes resultsets."
version: "2.0"
---

> Documentation Index
> Fetch the complete documentation index at: https://talon.phalcon.io/llms.txt
> Use this file to discover all available pages before exploring further.

# Mocking a Resultset

To assert against model logic without a database, mock a resultset with `ResultSetTrait`. `ResultSetTrait::mockResultSet()` builds a test stub of `Phalcon\Mvc\Model\Resultset` with no database - handy for testing code that consumes resultsets.

```php
<?php

use Phalcon\Talon\Traits\ResultSetTrait;
use PHPUnit\Framework\TestCase;

final class ReportTest extends TestCase
{
    use ResultSetTrait;

    public function testReport(): void
    {
        $resultset = $this->mockResultSet([$modelA, $modelB]);

        $this->assertCount(2, $resultset);
        $this->assertSame($modelA, $resultset->getFirst());
        $this->assertSame($modelB, $resultset->getLast());
    }
}
```

The mock supports `count()`, `getFirst()`, `getLast()`, `toArray()`, `seek()`, and iteration (`valid`/`key`/`next`). Pass a `Resultset` subclass as the second argument to mimic it; a non-`Resultset` class throws `Exceptions\InvalidResultsetClass`.

The result is a test stub (`Resultset&Stub`), not a mock object: PHPUnit 12.5 and later show a notice for each mock object without expectations, and a stub does not get it. To set expectations with `expects()`, build a mock object yourself with `createMock()` or `getMockBuilder()`.

## How the mock is built

`mockResultSet()` builds the stub with `createStub()`, then calls the public constructor of `Resultset` with an `ArrayResult` of the data set, also for a subclass. `count()` and `seek()` are final, so they run the Phalcon code over the rows. `getFirst()`, `getLast()`, `toArray()`, `valid()`, `key()` and `next()` are stubs that read the data set. The other methods that are not final are stubs that return the defaults of PHPUnit.

`current()` is not supported. On `Resultset`, it is a stub that returns `null`. On a subclass where `current()` is final (`Simple`, `Complex`), it hydrates the row with the model and the column data that only the constructor of the subclass sets, so it fails: an `Error` with phalcon/phalcon, a fatal error with ext-phalcon. Do not iterate such a mock with `foreach`; use `valid()`, `key()` and `next()`, or `toArray()`.

## ArrayResult

`Phalcon\Talon\Database\ArrayResult` implements `Phalcon\Db\ResultInterface` over an array of rows, with no database. Each row is an array, as a database driver gives it. `fetch()` and `fetchArray()` give the rows in order, then `false`; `fetchAll()` gives the rows after the cursor; `dataSeek()` moves the cursor and `execute()` moves it back to the start; `numRows()` counts all the rows. `setFetchMode()` keeps the rows as they are. `getInternalResult()` throws `Exceptions\InternalResultNotAvailable`, because no PDO statement exists.

```php
<?php

use Phalcon\Talon\Database\ArrayResult;

$result = new ArrayResult([['id' => 1], ['id' => 2]]);

$result->fetch();    // ['id' => 1]
$result->numRows();  // 2
```

Source: https://talon.phalcon.io/2.0/mocking-a-resultset/index.mdx
