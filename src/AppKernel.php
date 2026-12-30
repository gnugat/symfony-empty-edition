<?php

namespace App;

use Symfony\Component\Config\Loader\LoaderInterface;
use Symfony\Component\HttpKernel\Kernel;

class AppKernel extends Kernel
{
    public function registerBundles(): iterable
    {
        // Taken from symfony/framework-bundle's MicroKernelTrait
        $contents = require __DIR__.'/../config/bundles.php';
        foreach ($contents as $class => $envs) {
            if ($envs[$this->environment] ?? $envs['all'] ?? false) {
                yield new $class();
            }
        }
    }

    public function registerContainerConfiguration(LoaderInterface $loader): void
    {
        $loader->load(__DIR__.'/../config/services.yaml');
        // For example `services_test.yaml`
        $loader->load(__DIR__."/../config/{services}_{$this->environment}.yaml", 'glob');
    }

    public function getProjectDir(): string
    {
        // `Kernel` can find it, by looking for `composer.json` on each request
        return \dirname(__DIR__);
    }
}
