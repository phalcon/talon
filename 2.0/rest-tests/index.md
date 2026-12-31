---
title: "REST Tests"
description: "AbstractRestTestCase: send HTTP requests to a REST/JSON API and assert the status, the headers and the JSON body."
version: "2.0"
---

> Documentation Index
> Fetch the complete documentation index at: https://talon.phalcon.io/llms.txt
> Use this file to discover all available pages before exploring further.

# REST Tests

`AbstractRestTestCase` composes `RestTrait` (requests and response grabbers) and `RestAssertionsTrait` (status, range, body, header, and JSON assertions). Unlike [browser tests](https://talon.phalcon.io/2.0/browser-tests), requests cross a real HTTP boundary: Talon sends them through a `symfony/browser-kit` `HttpBrowser` to the base URL, so there is no in-process `$_SESSION` to isolate between tests.

```php
<?php

use Phalcon\Talon\Http\HttpCode;
use Phalcon\Talon\PHPUnit\AbstractRestTestCase;

final class CompaniesTest extends AbstractRestTestCase
{
    public function testList(): void
    {
        $this->amBearerAuthenticated('tok');
        $this->sendGet('/companies');

        $this->assertResponseCodeIs(HttpCode::OK);
        $this->assertResponseIsJson();
        $this->assertResponseContainsJson(['data' => [['name' => 'Acme']]]);
        $this->assertResponseMatchesJsonType(['jsonapi' => ['version' => 'string']]);
        $this->assertHttpHeader('Content-Type', 'application/json');
    }
}
```

## The base URL

A relative URL is sent to the base URL. The base URL comes from the [`TALON_REST_URL` environment variable](https://talon.phalcon.io/2.0/environment-variables#rest), read by `Settings::fromEnv()` into the `rest_url` setting (`Settings::get('rest_url')`). With `Settings::fromArray()`, give the `rest_url` key: Talon has no other default base URL, so a request to a relative URL with no base URL throws `Exceptions\InvalidConfiguration`. A request to an absolute URL does not use the base URL. It is resolved through Talon's shared `Settings`, so it is the same for every test in a run. To point one test somewhere else, call `useRestBaseUrl()`:

```php
protected function setUp(): void
{
    parent::setUp();

    $this->useRestBaseUrl('http://api.test:8080');
}
```

A URL that starts with `http://` or `https://` is sent as it is, without the base URL.

## Requests

`RestTrait` sends the requests and keeps the last response:

| Method | Purpose |
|--------|---------|
| `send(string $method, string $url, array\|string $params = [], array $files = []): void` | send a request with any verb |
| `sendGet(string $url, array $params = []): void` | send a `GET` request |
| `sendHead(string $url, array $params = []): void` | send a `HEAD` request |
| `sendOptions(string $url, array $params = []): void` | send an `OPTIONS` request |
| `sendDelete(string $url, array $params = []): void` | send a `DELETE` request |
| `sendPost(string $url, array\|string $params = [], array $files = []): void` | send a `POST` request |
| `sendPut(string $url, array\|string $params = [], array $files = []): void` | send a `PUT` request |
| `sendPatch(string $url, array\|string $params = [], array $files = []): void` | send a `PATCH` request |
| `haveHttpHeader(string $name, string $value): void` | set a request header for this and every later request, until it is unset |
| `unsetHttpHeader(string $name): void` | remove a request header |
| `amBearerAuthenticated(string $token): void` | set the `Authorization: Bearer <token>` header |
| `amHttpAuthenticated(string $username, string $password): void` | set the `Authorization: Basic …` header |
| `startFollowingRedirects(): void` | follow redirects |
| `stopFollowingRedirects(): void` | do not follow redirects (the default) |
| `useRestBaseUrl(string $url): void` | point this test at a base URL, ahead of the one `Settings` resolves |
| `grabResponse(): string` | the response body |
| `grabResponseCode(): int` | the response status code |
| `grabHttpHeader(string $name): ?string` | the first value of a response header, or `null` |

How the body is sent:

- `GET`, `HEAD`, `OPTIONS` and `DELETE` put an array of `$params` in the query string.
- `POST`, `PUT` and `PATCH` send an array of `$params` as a form. When the `Content-Type` request header contains `json`, they send it as JSON.
- A raw string body is sent as `application/json` unless a content type is set.
- `$files` takes either a plain path or the `$_FILES` shape: `['avatar' => '/path/to/file.png']`, or `['avatar' => ['tmp_name' => …, 'name' => …]]`. Files force a body, so a `GET` or `DELETE` with files is sent as a multipart request.

Header names follow the `HTTP_*` server convention of PHP, so `-` and `_` address the same header: `Content-Type` and `Content_Type` are one header, and the later call wins. A header sent more than once (`Set-Cookie` is the usual case) reports only its first value through `grabHttpHeader()`. A `grab*()` call before any request throws `Exceptions\ResponseNotDispatched`.

Three protected methods are the seams for a subclass:

| Method | Purpose |
|--------|---------|
| `restBaseUrl(): string` | the base URL: the `useRestBaseUrl()` value, else `rest_url`; it throws `Exceptions\InvalidConfiguration` when neither is set |
| `restBrowser(): AbstractBrowser` | the `HttpBrowser` that sends the requests, built once for each test |
| `restHttpClient(): ?HttpClientInterface` | the transport; `null` (the default) lets `HttpBrowser` build a real client |

Override `restHttpClient()` to test without a live server. Talon tests its own REST surface this way:

```php
<?php

use Phalcon\Talon\PHPUnit\AbstractRestTestCase;
use Symfony\Component\HttpClient\MockHttpClient;
use Symfony\Component\HttpClient\Response\MockResponse;
use Symfony\Contracts\HttpClient\HttpClientInterface;

final class CompaniesOfflineTest extends AbstractRestTestCase
{
    private const BODY = '{"jsonapi":{"version":"1.0"},"data":[{"id":1,"name":"Acme"}]}';

    public function testList(): void
    {
        $this->sendGet('/companies');

        $this->assertResponseCodeIsSuccessful();
        $this->assertResponseEquals(self::BODY);
    }

    protected function restHttpClient(): HttpClientInterface
    {
        return new MockHttpClient(fn (): MockResponse => new MockResponse(
            self::BODY,
            [
                'http_code'        => 200,
                'response_headers' => ['Content-Type' => 'application/json'],
            ]
        ));
    }
}
```

## Assertions

`RestAssertionsTrait` asserts against the last response:

| Method | Purpose |
|--------|---------|
| `assertResponseCodeIs(int $code): void` | the status code is `$code` |
| `assertResponseCodeIsNot(int $code): void` | the status code is not `$code` |
| `assertResponseCodeIsSuccessful(): void` | the status code is 200-299 |
| `assertResponseCodeIsRedirection(): void` | the status code is 300-399 |
| `assertResponseCodeIsClientError(): void` | the status code is 400-499 |
| `assertResponseCodeIsServerError(): void` | the status code is 500-599 |
| `assertResponseEquals(string $expected): void` | the body is `$expected` |
| `assertResponseContains(string $text): void` | the body contains `$text` |
| `assertResponseNotContains(string $text): void` | the body does not contain `$text` |
| `assertResponseIsJson(): void` | the body is valid JSON |
| `assertResponseContainsJson(array $json): void` | the JSON body contains the fragment (see `JsonSubset`) |
| `assertResponseNotContainsJson(array $json): void` | the JSON body does not contain the fragment |
| `assertResponseMatchesJsonType(array $types): void` | the JSON body matches the type map (see `JsonType`) |
| `assertResponseNotMatchesJsonType(array $types): void` | the JSON body does not match the type map |
| `assertHttpHeader(string $name, ?string $value = null): void` | the response header is present and, with `$value`, has that value |
| `assertNoHttpHeader(string $name, ?string $value = null): void` | the response header is absent or, with `$value`, does not have that value |

The trait declares `grabHttpHeader()`, `grabResponse()` and `grabResponseCode()` as abstract, so it works with any class that supplies them; `RestTrait` does.

An empty fragment asserts nothing, so `assertResponseContainsJson([])` and `assertResponseNotContainsJson([])` fail. Pass the fragment you mean to assert.

## JSON fragments

`Http\JsonSubset::contains(mixed $actual, mixed $expected): bool` is the recursive subset match behind `assertResponseContainsJson()`. Keys and list elements present in the response but absent from the expectation are ignored, so a fragment can be asserted against a full document, and list elements match in any order. An empty expected list is the exception: `['data' => []]` asserts that `data` is empty rather than matching any `data` at all.

## JSON types

`Http\JsonType::match(mixed $actual, array $types, string $path = ''): ?string` validates a decoded JSON document against a map of type expectations, behind `assertResponseMatchesJsonType()`. It returns `null` when the document matches, otherwise the reason (for example `Key 'data.id' expected 'integer', got 'string'`).

- The types are `string`, `integer`, `float`, `boolean`, `array` and `null`.
- The `:date` filter requires a string that `strtotime()` reads, for example `string:date`.
- `|` joins types into a union, for example `string|null`.
- A nested map checks a nested object.
- Keys absent from the map are ignored, so a map can describe just the part of an envelope a test cares about.
- `float` accepts a whole number too - JSON has a single number type, so `{"price": 10}` decodes to an int and a strict `float` would fail on every round value. `integer` stays strict.

```php
$this->assertResponseMatchesJsonType([
    'data' => [
        'id'      => 'integer',
        'price'   => 'float',
        'created' => 'string:date',
        'deleted' => 'string:date|null',
    ],
]);
```

## Status codes

`Http\HttpCode` has a constant for each common HTTP status code: `OK`, `CREATED`, `ACCEPTED`, `NO_CONTENT`, `MOVED_PERMANENTLY`, `FOUND`, `SEE_OTHER`, `NOT_MODIFIED`, `TEMPORARY_REDIRECT`, `PERMANENT_REDIRECT`, `BAD_REQUEST`, `UNAUTHORIZED`, `FORBIDDEN`, `NOT_FOUND`, `METHOD_NOT_ALLOWED`, `NOT_ACCEPTABLE`, `CONFLICT`, `GONE`, `UNSUPPORTED_MEDIA_TYPE`, `UNPROCESSABLE_ENTITY`, `TOO_MANY_REQUESTS`, `INTERNAL_SERVER_ERROR`, `NOT_IMPLEMENTED`, `BAD_GATEWAY`, `SERVICE_UNAVAILABLE`, `GATEWAY_TIMEOUT`.

`HttpCode::getDescription(int $code): string` returns the `404 (Not Found)` form, and `<code> (Unknown)` for a code that has no constant. It is deliberately an independent implementation of the standard reason phrases rather than a lookup into the application under test, so that asserting an application's emitted status string against it actually asserts something:

```php
$this->assertSame(HttpCode::getDescription(HttpCode::NOT_FOUND), $error['status']);
```

Source: https://talon.phalcon.io/2.0/rest-tests/index.mdx
