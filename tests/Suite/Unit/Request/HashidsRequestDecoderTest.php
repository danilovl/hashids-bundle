<?php declare(strict_types=1);

namespace Danilovl\HashidsBundle\Tests\Suite\Unit\Request;

use Danilovl\HashidsBundle\Request\HashidsRequestDecoder;
use Danilovl\HashidsBundle\Tests\Support\Factory\HashidsServiceFactory;
use Generator;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use Symfony\Component\HttpFoundation\Request;

class HashidsRequestDecoderTest extends TestCase
{
    public function testDecodesListedKeys(): void
    {
        $hashidsService = HashidsServiceFactory::getHashidsService();
        $decoder = new HashidsRequestDecoder($hashidsService);
        $request = new Request(attributes: ['id' => 'JjzrKkrqKQ', 'other' => 'gBAd03KoG2']);

        $decoder->decode($request, ['id', 'missing']);

        $id = $request->attributes->get('id');
        $other = $request->attributes->get('other');
        $hasMissing = $request->attributes->has('missing');

        $this->assertSame(1, $id);
        $this->assertSame('gBAd03KoG2', $other);
        $this->assertFalse($hasMissing);
    }

    #[DataProvider('provideNotDecodedCases')]
    public function testNotDecoded(mixed $value): void
    {
        $hashidsService = HashidsServiceFactory::getHashidsService();
        $decoder = new HashidsRequestDecoder($hashidsService);
        $request = new Request(attributes: ['id' => $value]);

        $decoder->decode($request, ['id']);

        $id = $request->attributes->get('id');

        $this->assertSame($value, $id);
    }

    public function testNumericStringNotDecodedTwice(): void
    {
        $hashidsService = HashidsServiceFactory::getUnsaltedHashidsService();
        $decoder = new HashidsRequestDecoder($hashidsService);
        $hash = $hashidsService->encode(41);
        $request = new Request(attributes: ['id' => $hash]);

        $decoder->decode($request, ['id']);
        $decoder->decode($request, ['id']);

        $id = $request->attributes->get('id');

        $this->assertSame(41, $id);
    }

    public function testRepeatedKeyDecodedOnce(): void
    {
        $hashidsService = HashidsServiceFactory::getUnsaltedHashidsService();
        $decoder = new HashidsRequestDecoder($hashidsService);
        $hash = $hashidsService->encode(41);
        $request = new Request(attributes: ['id' => $hash]);

        $decoder->decode($request, ['id', 'id']);

        $id = $request->attributes->get('id');

        $this->assertSame(41, $id);
    }

    public static function provideNotDecodedCases(): Generator
    {
        yield 'foreign hash' => ['notahash'];
        yield 'multi-number hash' => ['4dVP6TQxLN'];
        yield 'empty string' => [''];
        yield 'int' => [41];
        yield 'null' => [null];
        yield 'array' => [['JjzrKkrqKQ']];
    }
}
