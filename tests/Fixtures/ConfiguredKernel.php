<?php

declare(strict_types=1);

namespace Nowo\WordTemplateBundle\Tests\Fixtures;

use Symfony\Component\DependencyInjection\Loader\Configurator\ContainerConfigurator;

/**
 * {@see AppKernel} with its own container parameters and bundle configuration.
 */
final class ConfiguredKernel extends AppKernel
{
    /**
     * @param array<string, mixed> $config
     * @param array<string, bool|string> $parameters
     */
    public function __construct(private readonly array $config, private readonly array $parameters = [])
    {
        parent::__construct();
    }

    protected function configureContainer(ContainerConfigurator $container): void
    {
        parent::configureContainer($container);
        foreach ($this->parameters as $name => $value) {
            $container->parameters()->set($name, $value);
        }
        $container->extension('nowo_word_template', $this->config);
    }
}
