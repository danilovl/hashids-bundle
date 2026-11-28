<?php declare(strict_types=1);

namespace Danilovl\HashidsBundle\Tests\Suite\Unit\DependencyInjection;

use Danilovl\HashidsBundle\DependencyInjection\{
    Configuration,
    HashidsExtension
};
use Danilovl\HashidsBundle\EventListener\KernelListener;
use Danilovl\HashidsBundle\Interfaces\HashidsServiceInterface;
use Danilovl\HashidsBundle\ParamConverter\HashidsParamConverter;
use Danilovl\HashidsBundle\Service\HashidsService;
use Danilovl\HashidsBundle\Twig\HashidsExtension as TwigHashidsExtension;
use PHPUnit\Framework\TestCase;
use Symfony\Component\DependencyInjection\ContainerBuilder;

class HashidsExtensionTest extends TestCase
{
    public function testParametersSet(): void
    {
        $container = $this->load(['salt' => 'secret', 'min_hash_length' => 5, 'enable_param_converter' => true]);

        $salt = $container->getParameter(HashidsExtension::PARAMETER_SALT);
        $minHashLength = $container->getParameter(HashidsExtension::PARAMETER_MIN_HASH_LENGTH);
        $alphabet = $container->getParameter(HashidsExtension::PARAMETER_ALPHABET);
        $enable = $container->getParameter(HashidsExtension::PARAMETER_ENABLE_PARAM_CONVERTER);

        $this->assertSame('secret', $salt);
        $this->assertSame(5, $minHashLength);
        $this->assertSame(Configuration::DEFAULT_ALPHABET, $alphabet);
        $this->assertTrue($enable);
    }

    public function testServicesRegistered(): void
    {
        $container = $this->load([]);

        $hasService = $container->hasDefinition(HashidsService::class);
        $hasInterface = $container->hasAlias(HashidsServiceInterface::class);
        $hasTwigExtension = $container->hasDefinition(TwigHashidsExtension::class);
        $hasListener = $container->hasDefinition(KernelListener::class);
        $converter = $container->getDefinition(HashidsParamConverter::class);
        $converterTags = $converter->getTag('controller.argument_value_resolver');

        $this->assertTrue($hasService);
        $this->assertTrue($hasInterface);
        $this->assertTrue($hasTwigExtension);
        $this->assertTrue($hasListener);
        $this->assertSame([['priority' => 222]], $converterTags);
    }

    public function testAlias(): void
    {
        $extension = new HashidsExtension;
        $alias = $extension->getAlias();

        $this->assertSame('danilovl_hashids', $alias);
    }

    private function load(array $config): ContainerBuilder
    {
        $container = new ContainerBuilder;
        $extension = new HashidsExtension;
        $extension->load([$config], $container);

        return $container;
    }
}
