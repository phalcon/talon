---
title: "Browser Tests"
description: "AbstractBrowserTestCase: drive your application in-process across several requests, with cookies and the session kept."
version: "1.0"
---

> Documentation Index
> Fetch the complete documentation index at: https://talon.phalcon.io/llms.txt
> Use this file to discover all available pages before exploring further.

# Browser Tests

For multi-request flows - login, forms, redirects - `AbstractBrowserTestCase` composes `BrowserTrait` (actions) and `BrowserAssertionsTrait` (page assertions). It drives your application **in-process**, with no web server, through a [symfony/browser-kit][browser-kit] bridge, so cookies and the session persist across requests within a test. You supply the app through `appFactory()`, exactly as for [functional tests](https://talon.phalcon.io/1.0/functional-tests).

:::warning[WARNING]
The application under test must run with cookie encryption disabled. Talon reads each cookie from the `cookies` service of your application as plain text, and sends it back as plain text on the next request. The Phalcon `cookies` service encrypts cookies by default: with encryption on, the application tries to decrypt the plain value on the next request, and the cookie does not carry over. In the application that `appFactory()` returns, call `$cookies->useEncryption(false)` on the `cookies` service.
:::

```php
<?php

use Phalcon\Talon\PHPUnit\AbstractBrowserTestCase;

final class LoginTest extends AbstractBrowserTestCase
{
    protected function appFactory(): callable
    {
        return fn () => require __DIR__ . '/../app/bootstrap.php';
    }

    public function testLogin(): void
    {
        $this->visitPage('/session/login');
        $this->fillField('email', 'sarah.connor@skynet.dev');
        $this->fillField('password', 'password1');
        $this->pressButton('Log In');            // submits the form; the CSRF token is carried automatically

        $this->assertPageContainsText('Search users');   // redirect followed, session kept
    }
}
```

| Method | Purpose |
|--------|---------|
| `visitPage($url)` | GET a URL |
| `fillField($name, $value)` | set a form input value |
| `selectOption($name, $value)` | select a dropdown/radio option |
| `clickLink($text, $context = null)` | follow an anchor by text, optionally within an XPath context node |
| `pressButton($labelOrSelector)` | submit a form via its button, by label or XPath |
| `getCookie($name)` / `setCookie($name, $value)` | read/write the browser cookie jar |
| `assertPageContainsText($text)` / `assertPageMissingText($text)` | page-text assertions |

Redirects are followed automatically and the session persists across requests, so a login in one request authenticates the next. A missing link, button, or form raises `Exceptions\ElementNotFound`.

[browser-kit]: https://symfony.com/doc/current/components/browser_kit.html

Source: https://talon.phalcon.io/1.0/browser-tests/index.mdx
