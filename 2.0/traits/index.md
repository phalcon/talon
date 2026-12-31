---
title: "Traits"
description: "The eleven traits of Talon, the core public API: what each one provides, and how to use them without the base classes."
version: "2.0"
---

> Documentation Index
> Fetch the complete documentation index at: https://talon.phalcon.io/llms.txt
> Use this file to discover all available pages before exploring further.

# Traits

The traits are the core public API. Compose them directly when you do not want the [base classes](https://talon.phalcon.io/2.0/introduction#test-case-base-classes). They live in the `Phalcon\Talon\Traits` namespace:

| Trait                       | Provides |
|-----------------------------|----------|
| `ReflectionTrait`           | `callProtectedMethod`, `getProtectedProperty`, `setProtectedProperty`, `invokeMethod` |
| `FileSystemTrait`           | `getNewFileName`, `getDirSeparator`, `safeDeleteFile`, `safeDeleteDirectory`, `assertFileContentsContains`, `assertFileContentsEqual` |
| `DatabaseTrait`             | `assertInDatabase`, `assertNotInDatabase`, `getConnection`, `getDialect`, `getDriver`, `getFromDatabase`, `getSettings`, `addTable`, `resetConnections` |
| `FunctionalTrait`           | `dispatch`, `getContent` |
| `FunctionalAssertionsTrait` | `assertController`, `assertAction`, `assertResponseCode`, `assertRedirectTo`, `assertResponseContentContains`, `assertHeader`, `assertDispatchIsForwarded` |
| `BrowserTrait`              | `visitPage`, `fillField`, `selectOption`, `clickLink`, `pressButton`, `getCookie`, `setCookie` |
| `BrowserAssertionsTrait`    | `assertPageContainsText`, `assertPageMissingText` |
| `ServicesTrait`             | `setRedisKey`, `getRedisKey`, `hasRedisKey`, `doesNotHaveRedisKey`, `sendRedisCommand`, `setMemcachedKey`, `getMemcachedKey`, `hasMemcachedKey`, `doesNotHaveMemcachedKey`, `clearMemcached` |
| `ResultSetTrait`            | `mockResultSet` |
| `RestTrait`                 | `send`, `sendGet`, `sendHead`, `sendOptions`, `sendDelete`, `sendPost`, `sendPut`, `sendPatch`, `haveHttpHeader`, `unsetHttpHeader`, `amBearerAuthenticated`, `amHttpAuthenticated`, `startFollowingRedirects`, `stopFollowingRedirects`, `useRestBaseUrl`, `grabResponse`, `grabResponseCode`, `grabHttpHeader` |
| `RestAssertionsTrait`       | `assertResponseCodeIs`, `assertResponseCodeIsNot`, `assertResponseCodeIsSuccessful`, `assertResponseCodeIsRedirection`, `assertResponseCodeIsClientError`, `assertResponseCodeIsServerError`, `assertResponseEquals`, `assertResponseContains`, `assertResponseNotContains`, `assertResponseIsJson`, `assertResponseContainsJson`, `assertResponseNotContainsJson`, `assertResponseMatchesJsonType`, `assertResponseNotMatchesJsonType`, `assertHttpHeader`, `assertNoHttpHeader` |

Each kind of test has its own page, with the use of each method: [Unit Tests](https://talon.phalcon.io/2.0/unit-tests), [Database Tests](https://talon.phalcon.io/2.0/database-tests), [Service Tests](https://talon.phalcon.io/2.0/service-tests), [Functional Tests](https://talon.phalcon.io/2.0/functional-tests), [Browser Tests](https://talon.phalcon.io/2.0/browser-tests), [REST Tests](https://talon.phalcon.io/2.0/rest-tests), [Mocking a Resultset](https://talon.phalcon.io/2.0/mocking-a-resultset).

## Pure and host-needed traits

Traits split into two kinds:

- **Pure** - `ReflectionTrait`, `getNewFileName()` and `getDirSeparator()` of `FileSystemTrait`, `FunctionalTrait`, `BrowserTrait` and `RestTrait`. No PHPUnit dependency.
- **Host-needed** - `DatabaseTrait`, `ServicesTrait`, `ResultSetTrait`, the three `*AssertionsTrait` traits, and the `safeDelete*` and `assertFileContents*` helpers of `FileSystemTrait`. They call `$this->assert*()` / `$this->createStub()` / `$this->markTestSkipped()`, so they require a PHPUnit-compatible host.

## Beyond PHPUnit

The traits carry no PHPUnit base-class requirement for their non-assertion helpers, so [Pest][pest] (through `uses(...)`) and other runners can consume them too:

```php
uses(Phalcon\Talon\Traits\DatabaseTrait::class);

it('finds the seeded user', function () {
    $this->assertInDatabase('users', ['id' => 1]);
});
```

Pest and Codeception adapters are planned for a future release; the traits already work with both today.

[pest]: https://pestphp.com

Source: https://talon.phalcon.io/2.0/traits/index.mdx
