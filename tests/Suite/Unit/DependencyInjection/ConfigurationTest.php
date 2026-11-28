<?php declare(strict_types=1);

namespace Danilovl\HashidsBundle\Tests\Suite\Unit\DependencyInjection;

use Danilovl\HashidsBundle\DependencyInjection\Configuration;
use Generator;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Config\Definition\Exception\InvalidConfigurationException;
use Symfony\Component\Config\Definition\Processor;

class ConfigurationTest extends TestCase
{
    public function testDefaults(): void
    {
        $config = $this->process([]);

        $expected = [
            'salt' => '',
            'min_hash_length' => 0,
            'alphabet' => Configuration::DEFAULT_ALPHABET,
            'enable_param_converter' => false
        ];

        $this->assertSame($expected, $config);
    }

    public function testCustomValues(): void
    {
        $input = [
            'salt' => 'secret',
            'min_hash_length' => 20,
            'alphabet' => 'abcdefghijklmnop',
            'enable_param_converter' => true
        ];

        $config = $this->process($input);

        $this->assertSame($input, $config);
    }

    #[DataProvider('provideInvalidConfigCases')]
    public function testInvalidConfig(array $input): void
    {
        $this->expectException(InvalidConfigurationException::class);

        $this->process($input);
    }

    public static function provideInvalidConfigCases(): Generator
    {
        yield 'short alphabet' => [['alphabet' => 'abcdef']];
        yield 'repeated characters' => [['alphabet' => 'aaaaaaaaaaaaaaaaaaaaaaaa']];
        yield 'alphabet with space' => [['alphabet' => 'abcdefghijklmnop qrst']];
        yield 'negative length' => [['min_hash_length' => -1]];
        yield 'salt array' => [['salt' => ['a']]];
        yield 'unknown option' => [['unknown' => true]];
    }

    private function process(array $input): array
    {
        $processor = new Processor;
        $configuration = new Configuration;

        return $processor->processConfiguration($configuration, [$input]);
    }
}
