<?php

declare(strict_types=1);

namespace Nowo\WordTemplateBundle\Tests\Integration;

use Nowo\WordTemplateBundle\Processor\WordTemplateProcessorInterface;
use Nowo\WordTemplateBundle\Tests\Fixtures\ConfiguredKernel;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Config\Definition\Exception\InvalidConfigurationException;
use Symfony\Component\DependencyInjection\ContainerInterface;
use Symfony\Component\Filesystem\Filesystem;

/**
 * `path_allowlist_required` written as `%env(...)%` on a real kernel (debug off): the build says that it takes a literal.
 */
final class EnvSwitchesTest extends TestCase
{
    private const SWITCH = '%env(bool:NOWO_TEST_SWITCH)%';

    protected function setUp(): void
    {
        self::setVariable('1');
    }

    protected function tearDown(): void
    {
        self::setVariable(null);
        (new Filesystem())->remove(sys_get_temp_dir() . '/word_template_bundle_tests');
    }

    /**
     * @return iterable<string, array{array<string, mixed>}>
     */
    public static function variables(): iterable
    {
        yield 'variable' => [['path_allowlist_required' => self::SWITCH]];
        yield 'variable and allowed_roots' => [['path_allowlist_required' => self::SWITCH, 'allowed_roots' => ['/tmp']]];
        yield 'parameter that holds a variable' => [['path_allowlist_required' => '%app.switch%']];
    }

    /**
     * @param array<string, mixed> $config
     */
    #[DataProvider('variables')]
    public function testARequiredAllowlistRefusesAVariable(array $config): void
    {
        $this->expectException(InvalidConfigurationException::class);
        $this->expectExceptionMessage('"nowo_word_template.path_allowlist_required" must be a literal true or false');
        $this->container($config, self::SWITCH);
    }

    public function testAParameterThatHoldsALiteralWorks(): void
    {
        self::assertTrue($this->container(['path_allowlist_required' => '%app.switch%'], false)->has(WordTemplateProcessorInterface::class));
        self::assertTrue($this->container(['path_allowlist_required' => '%app.switch%', 'allowed_roots' => ['/tmp']], true)->has(WordTemplateProcessorInterface::class));

        $this->expectException(InvalidConfigurationException::class);
        $this->expectExceptionMessage('allowed_roots is empty');
        $this->container(['path_allowlist_required' => '%app.switch%'], true);
    }

    /**
     * @param array<string, mixed> $config
     */
    private function container(array $config, bool|string $switch): ContainerInterface
    {
        // The application reads the same value in another place.
        $kernel = new ConfiguredKernel($config, ['app.switch' => $switch]);
        $kernel->boot();

        return $kernel->getContainer();
    }

    private static function setVariable(?string $value): void
    {
        $_ENV['NOWO_TEST_SWITCH'] = $value; // @phpstan-ignore frankenphp.worker.noEnvMutation
    }
}
