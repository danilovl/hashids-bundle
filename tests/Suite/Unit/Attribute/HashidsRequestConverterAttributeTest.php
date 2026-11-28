<?php declare(strict_types=1);

namespace Danilovl\HashidsBundle\Tests\Suite\Unit\Attribute;

use Attribute;
use Danilovl\HashidsBundle\Attribute\HashidsRequestConverterAttribute;
use PHPUnit\Framework\TestCase;
use ReflectionClass;

class HashidsRequestConverterAttributeTest extends TestCase
{
    public function testTargetsClassAndMethod(): void
    {
        $reflection = new ReflectionClass(HashidsRequestConverterAttribute::class);
        $attributes = $reflection->getAttributes(Attribute::class);
        $attribute = $attributes[0]->newInstance();

        $expectedFlags = Attribute::TARGET_CLASS | Attribute::TARGET_METHOD | Attribute::IS_REPEATABLE;

        $this->assertSame($expectedFlags, $attribute->flags);
    }
}
