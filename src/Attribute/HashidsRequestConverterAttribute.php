<?php declare(strict_types=1);

namespace Danilovl\HashidsBundle\Attribute;

use Attribute;

#[Attribute(Attribute::TARGET_CLASS | Attribute::TARGET_METHOD | Attribute::IS_REPEATABLE)]
class HashidsRequestConverterAttribute
{
    /**
     * @param list<string> $requestAttributesKeys
     */
    public function __construct(public array $requestAttributesKeys) {}
}
