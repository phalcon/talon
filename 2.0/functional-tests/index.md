---
title: "Functional Tests"
description: "AbstractFunctionalTestCase: dispatch a URL through your configured application and assert the dispatcher and the response."
version: "2.0"
---

> Documentation Index
> Fetch the complete documentation index at: https://talon.phalcon.io/llms.txt
> Use this file to discover all available pages before exploring further.

# Functional Tests

`AbstractFunctionalTestCase` adds `FunctionalTrait`. Talon never owns your container: you supply your configured application through `appFactory()`. Works with `Mvc\Application` and `Micro`.

```php
<?php

use Phalcon\Talon\PHPUnit\AbstractFunctionalTestCase;

final class HomeTest extends AbstractFunctionalTestCase
{
    protected function appFactory(): callable
    {
        // returns a configured Application or Micro
        return fn () => require __DIR__ . '/../app/bootstrap.php';
    }

    public function testHome(): void
    {
        $this->dispatch('/');
        $this->assertController('index');
        $this->assertAction('index');
        $this->assertResponseContentContains('Welcome');
    }
}
```

| Method | Purpose |
|--------|---------|
| `dispatch($url)` | build the app via `appFactory()` and handle the URL |
| `getContent()` | the response body |
| `assertController($name)` / `assertAction($name)` | dispatcher assertions |
| `assertResponseCode($code)` | the `Status` header contains the code |
| `assertHeader(['Name' => 'Value'])` | response headers |
| `assertRedirectTo($location)` | the `Location` header |
| `assertDispatchIsForwarded()` | the dispatch was forwarded |
| `assertResponseContentContains($needle)` | the body contains a string |

Source: https://talon.phalcon.io/2.0/functional-tests/index.mdx
