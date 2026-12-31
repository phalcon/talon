---
title: "Bootstrapping"
description: "Boot Talon from the PHPUnit bootstrap file, attach setup hooks to its stages, and use the Talon facade."
version: "2.0"
---

> Documentation Index
> Fetch the complete documentation index at: https://talon.phalcon.io/llms.txt
> Use this file to discover all available pages before exploring further.

# Bootstrapping

Point PHPUnit at a bootstrap file that boots Talon. Call `Talon::boot()` once from that file. The one-liner form reads configuration from the environment:

```php
<?php

// tests/bootstrap.php

require __DIR__ . '/../vendor/autoload.php';

use Phalcon\Talon\Settings;
use Phalcon\Talon\Talon;

Talon::boot(Settings::fromEnv());
```

`Talon::boot()` runs three ordered stages and stores the resolved `Settings` in a single static slot that the traits read by default:

| Stage         | Default behavior                                          |
|---------------|-----------------------------------------------------------|
| `Environment` | `error_reporting(E_ALL)`, UTC timezone                    |
| `Directories` | creates the output directory if missing                   |
| `Settings`    | registers the `Settings` instance on the `Talon` facade   |

For the settings, see [Configuration](https://talon.phalcon.io/2.0/configuration) and [Environment Variables](https://talon.phalcon.io/2.0/environment-variables).

## Lifecycle hooks

When you need setup hooks (for example, raising the memory limit or creating output directories - the old `loadIni` / `loadFolders` style of setup), use the bootstrap `Runner` directly. It runs your callbacks `before` or `after` each bootstrap `Stage` - `Stage::Environment`, `Stage::Directories`, and `Stage::Settings` - with no subclassing required:

```php
<?php

use Phalcon\Talon\Bootstrap\Runner;
use Phalcon\Talon\Bootstrap\Stage;
use Phalcon\Talon\Settings;

Runner::for(Settings::fromArray(['root' => __DIR__ . '/..']))
    ->before(Stage::Environment, fn () => ini_set('memory_limit', '512M'))
    ->after(Stage::Directories, fn ($settings) => mkdir($settings->outputPath('screens'), 0777, true))
    ->boot();
```

For deeper control, subclass `Runner` and override `initEnvironment()`, `initDirectories()`, or `initSettings()`. Create the subclass with `new MyRunner($settings)`: `Runner::for()` always returns the base `Runner`.

## The `Talon` facade

```php
Talon::boot(?Contracts\Settings $settings = null): Contracts\Settings  // bootstrap; defaults to Settings::fromEnv()
Talon::useSettings(Contracts\Settings $settings): void                 // register the active settings
Talon::settings(): Contracts\Settings                                  // the active settings (lazy fromEnv())
Talon::reset(): void                                                   // clear the slot (test isolation)
```

`Talon::settings()` keeps the settings that it builds with `Settings::fromEnv()` the first time a test reads them. Give other settings before the first test reads them.

Source: https://talon.phalcon.io/2.0/bootstrapping/index.mdx
