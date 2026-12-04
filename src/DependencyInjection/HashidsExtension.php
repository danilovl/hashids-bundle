<?php declare(strict_types=1);

namespace Danilovl\HashidsBundle\DependencyInjection;

use Symfony\Component\Config\FileLocator;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\DependencyInjection\Extension\Extension;
use Symfony\Component\DependencyInjection\Loader\YamlFileLoader;

class HashidsExtension extends Extension
{
    public const string PARAMETER_SALT = 'danilovl.hashids.salt';

    public const string PARAMETER_MIN_HASH_LENGTH = 'danilovl.hashids.min_hash_length';

    public const string PARAMETER_ALPHABET = 'danilovl.hashids.alphabet';

    public const string PARAMETER_ENABLE_PARAM_CONVERTER = 'danilovl.hashids.enable_param_converter';

    private const string DIR_CONFIG = '/../Resources/config';

    public function load(array $configs, ContainerBuilder $container): void
    {
        $config = $this->processConfiguration(new Configuration, $configs);

        $container->setParameter(self::PARAMETER_SALT, $config['salt']);
        $container->setParameter(self::PARAMETER_MIN_HASH_LENGTH, $config['min_hash_length']);
        $container->setParameter(self::PARAMETER_ALPHABET, $config['alphabet']);
        $container->setParameter(self::PARAMETER_ENABLE_PARAM_CONVERTER, $config['enable_param_converter']);

        $configDir = __DIR__ . self::DIR_CONFIG;
        $loader = new YamlFileLoader($container, new FileLocator($configDir));
        $loader->load('services.yaml');
        $loader->load('twig.yaml');
    }

    public function getAlias(): string
    {
        return Configuration::ALIAS;
    }
}
