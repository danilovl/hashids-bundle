<?php declare(strict_types=1);

namespace Danilovl\HashidsBundle\Tests\Suite\Unit\Twig;

use Danilovl\HashidsBundle\Tests\Support\Factory\HashidsServiceFactory;
use Danilovl\HashidsBundle\Twig\HashidsExtension;
use Generator;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use Twig\Environment;
use Twig\Loader\ArrayLoader;

class HashidsExtensionTest extends TestCase
{
    private Environment $twig;

    protected function setUp(): void
    {
        $this->twig = new Environment(new ArrayLoader, ['cache' => false]);

        $hashidsService = HashidsServiceFactory::getHashidsService();
        $hashidsExtension = new HashidsExtension($hashidsService);
        $this->twig->addExtension($hashidsExtension);
    }

    #[DataProvider('provideFiltersCases')]
    public function testFilters(string $template, string $expected): void
    {
        $output = $this->twig
            ->createTemplate($template)
            ->render();

        $this->assertSame($expected, $output);
    }

    public static function provideFiltersCases(): Generator
    {
        yield ['{{ 1 | hashids_encode }}', 'JjzrKkrqKQ'];
        yield ['{{ 283 | hashids_encode }}', 'gBAd03KoG2'];
        yield ['{{ [333, 7777] | hashids_encode }}', '4dVP6TQxLN'];
        yield ['{{ [333, 48932, 942380] | hashids_encode }}', '0m1twZ1SvV2M'];
        yield ["{{ 'JjzrKkrqKQ' | hashids_decode | join(', ') }}", '1'];
        yield ["{{ 'gBAd03KoG2' | hashids_decode | join(', ') }}", '283'];
        yield ["{{ '1Gr951Oyrl' | hashids_decode | join(', ') }}", '93835'];
        yield ["{{ '4dVP6TQxLN' | hashids_decode | join(', ') }}", '333, 7777'];
        yield ["{{ '0m1twZ1SvV2M' | hashids_decode | join(', ') }}", '333, 48932, 942380'];
        yield ["{{ 'notahash' | hashids_decode | length }}", '0'];
        yield ['{{ 1 | hashids_encode | hashids_decode | first }}', '1'];
    }
}
