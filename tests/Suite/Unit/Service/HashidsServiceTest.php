<?php declare(strict_types=1);

namespace Danilovl\HashidsBundle\Tests\Suite\Unit\Service;

use Danilovl\HashidsBundle\Interfaces\HashidsServiceInterface;
use Danilovl\HashidsBundle\Service\HashidsService;
use Danilovl\HashidsBundle\Tests\Support\Factory\HashidsServiceFactory;
use Generator;
use InvalidArgumentException;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

class HashidsServiceTest extends TestCase
{
    private HashidsServiceInterface $hashidsService;

    protected function setUp(): void
    {
        $this->hashidsService = HashidsServiceFactory::getHashidsService();
    }

    #[DataProvider('provideEncodeCases')]
    public function testEncode(mixed $number, string $expectedValue): void
    {
        $value = $this->hashidsService->encode($number);

        $this->assertSame($expectedValue, $value);
    }

    #[DataProvider('provideDecodeCases')]
    public function testDecode(string $hash, array $expectedValue): void
    {
        $value = $this->hashidsService->decode($hash);

        $this->assertSame($expectedValue, $value);
    }

    #[DataProvider('provideDecodeInvalidReturnsEmptyCases')]
    public function testDecodeInvalidReturnsEmpty(string $hash): void
    {
        $value = $this->hashidsService->decode($hash);

        $this->assertSame([], $value);
    }

    #[DataProvider('provideEncodeHexCases')]
    public function testEncodeHex(string $str, string $expectedValue): void
    {
        $value = $this->hashidsService->encodeHex($str);

        $this->assertSame($expectedValue, $value);
    }

    #[DataProvider('provideDecodeHexCases')]
    public function testDecodeHex(string $hash, string $expectedValue): void
    {
        $value = $this->hashidsService->decodeHex($hash);

        $this->assertSame($expectedValue, $value);
    }

    public function testMinHashLengthApplied(): void
    {
        $hash = $this->hashidsService->encode(1);
        $length = mb_strlen($hash);

        $this->assertGreaterThanOrEqual(HashidsServiceFactory::MIN_HASH_LENGTH, $length);
    }

    public function testOtherSaltGivesOtherHash(): void
    {
        $otherService = new HashidsService(salt: 'other', minHashLength: HashidsServiceFactory::MIN_HASH_LENGTH);
        $hash = $this->hashidsService->encode(1);
        $otherHash = $otherService->encode(1);
        $decoded = $otherService->decode($hash);

        $this->assertNotSame($hash, $otherHash);
        $this->assertSame([], $decoded);
    }

    public function testNumericStringCanBeValidHash(): void
    {
        $hashidsService = HashidsServiceFactory::getUnsaltedHashidsService();
        $decoded = $hashidsService->decode('41');

        $this->assertSame([37], $decoded);
    }

    public function testShortAlphabetThrows(): void
    {
        $this->expectException(InvalidArgumentException::class);

        new HashidsService(alphabet: 'abc');
    }

    public static function provideEncodeCases(): Generator
    {
        yield [1, 'JjzrKkrqKQ'];
        yield [283, 'gBAd03KoG2'];
        yield [93_835, '1Gr951Oyrl'];
        yield [[333, 7_777], '4dVP6TQxLN'];
        yield [[333, 48_932, 942_380], '0m1twZ1SvV2M'];
        yield [-1, ''];
        yield ['abc', ''];
    }

    public static function provideDecodeCases(): Generator
    {
        yield ['JjzrKkrqKQ', [1]];
        yield ['gBAd03KoG2', [283]];
        yield ['1Gr951Oyrl', [93_835]];
        yield ['4dVP6TQxLN', [333, 7_777]];
        yield ['0m1twZ1SvV2M', [333, 48_932, 942_380]];
    }

    public static function provideDecodeInvalidReturnsEmptyCases(): Generator
    {
        yield [''];
        yield ['notahash'];
        yield ['JjzrKkrqKq'];
        yield ['1'];
        yield ['41'];
    }

    public static function provideEncodeHexCases(): Generator
    {
        yield ['8118f5c6a', 'r69OalwAgd'];
        yield ['4c7b6657981d57a', 'KXaAbPxxR6hLej'];
        yield ['64', 'AzBd3gqdl2'];
        yield ['xyz', ''];
    }

    public static function provideDecodeHexCases(): Generator
    {
        yield ['r69OalwAgd', '8118f5c6a'];
        yield ['KXaAbPxxR6hLej', '4c7b6657981d57a'];
        yield ['AzBd3gqdl2', '64'];
    }
}
