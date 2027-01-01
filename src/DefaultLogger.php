<?php

namespace Violinist\ComposerUpdater;

use Psr\Log\NullLogger;

/**
 * Default logger, which discards everything.
 *
 * Extends the logger from psr/log, so the method signatures are always
 * compatible with the installed version of psr/log.
 */
class DefaultLogger extends NullLogger
{
}
