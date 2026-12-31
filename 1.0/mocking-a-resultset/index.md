---
title: "Mocking a Resultset"
description: "ResultSetTrait: a mocked Phalcon resultset with no database, for code that consumes resultsets."
version: "1.0"
---

> Documentation Index
> Fetch the complete documentation index at: https://talon.phalcon.io/llms.txt
> Use this file to discover all available pages before exploring further.

# Mocking a Resultset

To assert against model logic without a database, mock a resultset with `ResultSetTrait`. `ResultSetTrait::mockResultSet()` builds a mocked `Phalcon\Mvc\Model\Resultset` with no database - handy for testing code that consumes resultsets.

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

The mock supports `count()`, `getFirst()`, `getLast()`, `toArray()`, and iteration (`valid`/`key`/`next`). Pass a `Resultset` subclass as the second argument to mimic it; a non-`Resultset` class throws `Exceptions\InvalidResultsetClass`.

Source: https://talon.phalcon.io/1.0/mocking-a-resultset/index.mdx
