---
title: "Service Tests"
description: "AbstractServicesTestCase: Redis and Memcached helpers that skip the test when the backend is unreachable."
version: "2.0"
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

The Redis helpers use the `redis` service of the [settings](https://talon.phalcon.io/2.0/configuration): `host`, `port` and the database `index` (`DATA_REDIS_HOST`, `DATA_REDIS_PORT` and `DATA_REDIS_NAME`, see [Environment Variables](https://talon.phalcon.io/2.0/environment-variables)). The settings use the option names of the Phalcon Redis adapter, so Talon gives `index` to predis as its `database` parameter. A `database` option in the settings wins over `index`. Talon gives all the other options to predis as they are.

The Memcached helpers use the `host` and `port` of the `memcached` service of the settings (`DATA_MEMCACHED_HOST` and `DATA_MEMCACHED_PORT`). Talon has no other default address for Memcached: with `Settings::fromArray()`, give the `memcached` service a `host` and a `port`.

Service tests are **skipped automatically** when the backend (Redis or Memcached) is unreachable, so the suite stays green on a host without those services. They are also skipped when the client is not installed: Talon suggests, and does not require, the `predis/predis` package (Redis) and the `memcached` extension (Memcached). The Memcached helpers also skip the test when the `memcached` service of the settings has no `host` or `port`.

`ServicesTrait` provides helpers for Redis and Memcached only. The `redisCluster` and `beanstalk` options are read and exposed through `Settings::getServiceOptions()` for a project to consume, but Talon ships no assertions for them.

Source: https://talon.phalcon.io/2.0/service-tests/index.mdx
