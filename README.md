# composer-updater
[![Test](https://github.com/violinist-dev/composer-updater/actions/workflows/test.yml/badge.svg)](https://github.com/violinist-dev/composer-updater/actions/workflows/test.yml)
[![Violinist enabled](https://img.shields.io/badge/violinist-enabled-brightgreen.svg)](https://violinist.io)
[![Packagist](https://img.shields.io/packagist/v/violinist-dev/composer-updater.svg?maxAge=3600)](https://packagist.org/packages/violinist-dev/composer-updater)
[![Packagist](https://img.shields.io/packagist/dt/violinist-dev/composer-updater.svg?maxAge=3600)](https://packagist.org/packages/violinist-dev/composer-updater)

Update a dependency in a Composer project from PHP. The updater runs the
`composer` executable, so make sure it is on your `PATH`.

## Installation

Install the library in the project that runs your update script. This example
also uses the PSR-3 `NullLogger` provided by `psr/log`.

```sh
composer require violinist-dev/composer-updater psr/log
```

## Update a package

Save this script next to the `vendor` directory created above. Here,
`my-project/` is a separate directory containing a `composer.json` and a
`composer.lock` that already lists `psr/log`. Replace the directory and package
name with your own. Run it on a working copy you can review, as Composer can
modify the lock file and install dependencies.

```php
<?php

use Psr\Log\NullLogger;
use Violinist\ComposerUpdater\Exception\NotUpdatedException;
use Violinist\ComposerUpdater\Updater;

require __DIR__ . '/vendor/autoload.php';

$updater = new Updater(__DIR__ . '/my-project', 'psr/log');
$updater->setLogger(new NullLogger());
$updater->setRunScripts(false);

try {
    $updater->executeUpdate();
    $package = $updater->getPostUpdateData();
    echo $package->name . ' ' . $package->version . PHP_EOL;
} catch (NotUpdatedException $e) {
    echo 'The locked package did not change.' . PHP_EOL;
}
```

## API

- `executeUpdate()` updates the package within its existing constraints.
  It passes `--with-dependencies` by default. Call `setWithUpdate(false)` to omit it.
- `executeRequire('^3.0')` runs `composer require` to change the constraint
  of an already locked package. Call `setDevPackage(true)` first for a dev dependency.
- `setRunScripts(false)` passes `--no-scripts`. Composer scripts run by default.
- `getPostUpdateData()` returns the package entry from the new lock file after
  a successful update. By default, an unchanged package triggers
  `NotUpdatedException`. Other errors propagate to the caller.
