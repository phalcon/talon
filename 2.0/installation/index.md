---
title: "Installation"
description: "What Talon needs, how to install it, and how it finds the Phalcon provider at run time."
version: "2.0"
---

> Documentation Index
> Fetch the complete documentation index at: https://talon.phalcon.io/llms.txt
> Use this file to discover all available pages before exploring further.

# Installation

## Requirements

- PHP `^8.1`
- Phalcon - **either** the `ext-phalcon` C extension (`^5`) **or** the `phalcon/phalcon` PHP implementation (`^6`). Talon detects whichever is present; you do not configure this. See the [installation][installation] page.
- PHPUnit `^10.5`, `^11.5`, `^12.5.1` or `^13.0`. Talon requires `phpunit/phpunit`, so Composer installs a supported version. PHPUnit 12.5.0 is not supported: it shows a notice for each mock object without expectations, and it does not have the stub builder that Talon uses from 12.5.1 (see [Unit Tests](https://talon.phalcon.io/2.0/unit-tests#mocks)).
- `symfony/browser-kit` and `symfony/dom-crawler` are pulled in as dependencies and power the [browser tests](https://talon.phalcon.io/2.0/browser-tests).

`composer.json` deliberately does **not** hard-require either provider (Composer cannot express "one of an extension or a package"). The provider is enforced at runtime; see [runtime detection](#runtime-detection).

## Installation

Install Talon as a development dependency:

```bash
composer require --dev phalcon/talon
```

## Runtime detection

```php
use Phalcon\Talon\Environment;

Environment::phalconAvailable();   // true if the extension OR the PHP implementation is present
Environment::viaExtension();       // true if provided by ext-phalcon
Environment::viaImplementation();  // true if provided by phalcon/phalcon
```

Because both providers expose the same fully qualified class names, all Talon code is runtime-agnostic. In a test, `AbstractUnitTestCase::checkPhalconAvailable()` skips the test when neither provider is present (see [Unit Tests](https://talon.phalcon.io/2.0/unit-tests)).

[installation]: https://docs.phalcon.io/latest/installation

Source: https://talon.phalcon.io/2.0/installation/index.mdx
