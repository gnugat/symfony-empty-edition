<?php

namespace App;

use Symfony\Component\HttpKernel\Kernel;

/**
 * Reads `config/bundles.php`, `config/services.yaml` and `config/packages/` (if you create it).
 */
class AppKernel extends Kernel
{
    #[\Override]
    public function getProjectDir(): string
    {
        // `Kernel` can find it, by looking for `composer.json` on each request
        return \dirname(__DIR__);
    }
}
