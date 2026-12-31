---
title: "Service Tests"
description: "AbstractServicesTestCase: Redis and Memcached helpers that skip the test when the backend is unreachable."
version: "1.0"
---

> Documentation Index
> Fetch the complete documentation index at: https://talon.phalcon.io/llms.txt
> Use this file to discover all available pages before exploring further.

# Service Tests

`AbstractServicesTestCase` adds `ServicesTrait` for Redis (predis) and Memcached:

```php
<?php

use Phalcon\Talon\PHPUnit\AbstractServicesTestCase;

final class CacheTest extends AbstractServicesTestCase
{
    public function testRedis(): void
    {
        $this->setRedisKey('key', 'value');
        $this->assertTrue($this->hasRedisKey('key'));
        $this->assertSame('value', $this->getRedisKey('key'));
    }
}
```

Redis: `getRedisKey`, `setRedisKey`, `hasRedisKey`, `doesNotHaveRedisKey`, `sendRedisCommand`. Memcached: `getMemcachedKey`, `setMemcachedKey`, `hasMemcachedKey`, `doesNotHaveMemcachedKey`, `clearMemcached`.

Service tests are **skipped automatically** when the backend (Redis or Memcached) is unreachable, so the suite stays green on a host without those services. They are also skipped when the client is not installed: Talon suggests, and does not require, the `predis/predis` package (Redis) and the `memcached` extension (Memcached).

`ServicesTrait` provides helpers for Redis and Memcached only. The `redisCluster` and `beanstalk` options are read and exposed through `Settings::getServiceOptions()` for a project to consume, but Talon ships no assertions for them.

Source: https://talon.phalcon.io/1.0/service-tests/index.mdx
