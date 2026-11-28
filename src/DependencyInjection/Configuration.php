<?php declare(strict_types=1);

namespace Danilovl\HashidsBundle\DependencyInjection;

use Symfony\Component\Config\Definition\Builder\TreeBuilder;
use Symfony\Component\Config\Definition\ConfigurationInterface;

class Configuration implements ConfigurationInterface
{
    public const string ALIAS = 'danilovl_hashids';

    public const string DEFAULT_ALPHABET = 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ1234567890';

    private const int MIN_ALPHABET_LENGTH = 16;

    public function getConfigTreeBuilder(): TreeBuilder
    {
        $treeBuilder = new TreeBuilder(self::ALIAS);
        $rootNode = $treeBuilder->getRootNode();

        $rootNode
            ->children()
                ->stringNode('salt')
                    ->defaultValue('')
                ->end()
                ->integerNode('min_hash_length')
                    ->defaultValue(0)
                    ->min(0)
                ->end()
                ->stringNode('alphabet')
                    ->defaultValue(self::DEFAULT_ALPHABET)
                    ->validate()
                        ->ifTrue(self::isInvalidAlphabet(...))
                        ->thenInvalid('The alphabet must contain at least 16 unique characters and no spaces, %s given.')
                    ->end()
                ->end()
                ->booleanNode('enable_param_converter')
                    ->defaultFalse()
                ->end()
            ->end();

        return $treeBuilder;
    }

    private static function isInvalidAlphabet(string $alphabet): bool
    {
        if (str_contains($alphabet, ' ')) {
            return true;
        }

        $characters = mb_str_split($alphabet);
        $uniqueCharacters = array_unique($characters);

        return count($uniqueCharacters) < self::MIN_ALPHABET_LENGTH;
    }
}
