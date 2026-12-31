---
title: "Introduction"
description: "Talon, the Phalcon test harness: what it gives a project, and how its parts fit together."
version: "1.0"
---

> Documentation Index
> Fetch the complete documentation index at: https://talon.phalcon.io/llms.txt
> Use this file to discover all available pages before exploring further.

# Introduction

[Talon][github] is the Phalcon test harness: Phalcon bootstrapping for PHPUnit and beyond. It is the part of Phalcon that catches the bugs. Talon bootstraps a Phalcon test environment and fronts PHPUnit, so any Phalcon project can write unit, database, service, functional, browser and REST tests with minimal boilerplate.

Talon provides four things:

- **[Engine classes](https://talon.phalcon.io/1.0/engine-classes)** - framework-neutral logic (`Settings`, `Environment`, `Database\Connection`, `Bootstrap\Runner`, `Bootstrap\DiFactory`, the `Talon` facade).
- **[Traits](https://talon.phalcon.io/1.0/traits)** - the core public API; usable from PHPUnit, Pest, or anything with a PHPUnit-compatible `$this`. Each trait carries a group of helpers (reflection, file system, database, services, result sets, functional, browser, REST).
- **[PHPUnit base classes](#test-case-base-classes)** - thin, ready-to-extend `Abstract*TestCase` classes that compose the traits for each kind of test.
- **[A command-line runner](https://talon.phalcon.io/1.0/command-line-runner)** - `vendor/bin/talon`, which runs PHPUnit once per mapped suite.

Talon runs on both Phalcon distributions and uses whichever is present:

- **Phalcon v5** - the `ext-phalcon` C extension.
- **Phalcon v6** - the `phalcon/phalcon` PHP package.

The same test suite runs against either one. Talon is used across the Phalcon projects, including [cphalcon][cphalcon], the sample applications, and the PHP framework itself. To see it driving the phalcon/phalcon suites, see the [Testing environment][testing-environment] guide.

## Architecture

Dependencies point downward only:

```
PHPUnit Abstract* bases   →  compose traits          (convenience, optional)
        ↓
Traits                    →  glue engine onto $this   (the core public API)
        ↓
Engine classes            →  framework-neutral logic  (no PHPUnit dependency)
```

The heavy lifting lives in plain engine classes so it can be reused outside a `TestCase` (a Codeception module, a Behat context, a CLI seeder). Traits expose that engine on `$this`; the `Abstract*TestCase` classes simply compose the relevant traits.

## Test case base classes

Each base class composes the relevant traits for one kind of test. They live in the `Phalcon\Talon\PHPUnit` namespace:

| Base class                   | For                 | Highlights                                                        |
|------------------------------|---------------------|-------------------------------------------------------------------|
| `AbstractUnitTestCase`       | [Unit tests](https://talon.phalcon.io/1.0/unit-tests)                 | Reflection and filesystem helpers                                 |
| `AbstractDatabaseTestCase`   | [Database tests](https://talon.phalcon.io/1.0/database-tests)         | `assertInDatabase()`; driver from the `driver` env                |
| `AbstractFunctionalTestCase` | [Functional tests](https://talon.phalcon.io/1.0/functional-tests)     | Dispatch a route through your application and assert the result   |
| `AbstractBrowserTestCase`    | [Multi-request flows](https://talon.phalcon.io/1.0/browser-tests)     | In-process browser; cookies and session preserved across requests |
| `AbstractServicesTestCase`   | [Redis / Memcached](https://talon.phalcon.io/1.0/service-tests)       | Cache helpers; auto-skip when the backend is unreachable          |
| `AbstractRestTestCase`       | [REST / JSON APIs](https://talon.phalcon.io/1.0/rest-tests)           | HTTP requests to a base URL; status, header and JSON assertions   |

To start, see [Installation](https://talon.phalcon.io/1.0/installation) and [Bootstrapping](https://talon.phalcon.io/1.0/bootstrapping).

## Links

- [Talon - GitHub Repository][github]
- [Talon on Packagist][packagist]
- [PHPUnit][phpunit]
- [Pest][pest]
- [Symfony BrowserKit][browser-kit]
- [Testing environment][testing-environment]

[browser-kit]: https://symfony.com/doc/current/components/browser_kit.html
[cphalcon]: https://github.com/phalcon/cphalcon
[github]: https://github.com/phalcon/talon
[packagist]: https://packagist.org/packages/phalcon/talon
[pest]: https://pestphp.com
[phpunit]: https://phpunit.de
[testing-environment]: https://docs.phalcon.io/latest/testing-environment

Source: https://talon.phalcon.io/1.0/introduction/index.mdx
