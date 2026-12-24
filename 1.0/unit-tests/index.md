---
title: "Unit Tests"
description: "AbstractUnitTestCase: reflection and file system helpers, extension checks, and mocks with or without the constructor."
version: "1.0"
---

> Documentation Index
> Fetch the complete documentation index at: https://talon.phalcon.io/llms.txt
> Use this file to discover all available pages before exploring further.

# Unit Tests

`AbstractUnitTestCase` composes `ReflectionTrait` + `FileSystemTrait` and adds extension checks and mock helpers.

```php
<?php

use Phalcon\Talon\PHPUnit\AbstractUnitTestCase;

final class CalculatorTest extends AbstractUnitTestCase
{
    public function testInternal(): void
    {
        $calc = new Calculator();
        $this->assertSame(5, $this->callProtectedMethod($calc, 'add', 2, 3));
    }
}
```

## Helpers

| Method | Purpose |
|--------|---------|
| `callProtectedMethod($obj, $method, ...$args)` | invoke a protected/private method |
| `getProtectedProperty($obj, $name)` / `setProtectedProperty($obj, $name, $value)` | read/write protected/private properties (object or class-string) |
| `invokeMethod($object, $name, array $params = [])` | invoke a method with an argument array |
| `getNewFileName($prefix = '', $suffix = 'log')` | unique file name |
| `getDirSeparator($dir)` | directory with a trailing separator |
| `safeDeleteFile($path)` / `safeDeleteDirectory($path)` | delete a file / recursively delete a directory |
| `assertFileContentsContains($file, $needle)` / `assertFileContentsEqual($file, $contents)` | file-content assertions |
| `checkExtensionIsLoaded($ext)` | skip the suite if a PHP extension is missing |
| `checkPhalconAvailable()` | skip the suite if Phalcon is not available |
| `mockWithConstructor($class, array $ctorArgs = [], array $overrides = [])` | a mock of the class, with its constructor run |
| `mockWithoutConstructor($class, array $overrides = [])` | a mock of the class, without its constructor |

## Mocks

`mockWithConstructor()` and `mockWithoutConstructor()` build a mock of `$class` and apply `$overrides` to it:

- A key that names a method of the class stubs that method. A `Closure` becomes the method body, any other non-null value becomes the return value, and `null` keeps the type-compatible default of PHPUnit. The methods that are not in `$overrides` keep their real code.
- Any other key is a property, set through reflection.

```php
<?php

use Phalcon\Talon\PHPUnit\AbstractUnitTestCase;

final class MockSubjectTest extends AbstractUnitTestCase
{
    public function testOverrides(): void
    {
        $subject = $this->mockWithoutConstructor(MockSubject::class, [
            'greeting' => static fn (): string => 'stubbed',
            'value'    => 7,
            'tag'      => 'overridden',
        ]);

        $this->assertSame('stubbed', $subject->greeting());
        $this->assertSame(7, $subject->value());
        $this->assertSame('overridden', $subject->tag);
    }
}
```

`mockWithConstructor()` runs the constructor with `$ctorArgs`, in their order (the keys of `$ctorArgs` are not used). The method overrides are applied as stubs, so the calls the constructor makes to those methods are neutralized while the constructor body itself still runs:

```php
$subject = $this->mockWithConstructor(MockSubject::class, ['custom'], ['boot' => null]);
```

With no method key in `$overrides`, both helpers return an instance of the class itself, not a test double.

Source: https://talon.phalcon.io/1.0/unit-tests/index.mdx
