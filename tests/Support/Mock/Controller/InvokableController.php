<?php declare(strict_types=1);

namespace Danilovl\HashidsBundle\Tests\Support\Mock\Controller;

use Danilovl\HashidsBundle\Attribute\HashidsRequestConverterAttribute;
use Symfony\Component\HttpFoundation\{
    JsonResponse,
    Request
};

#[HashidsRequestConverterAttribute(requestAttributesKeys: ['id'])]
class InvokableController
{
    public function __invoke(Request $request): JsonResponse
    {
        return ResponseFactory::attributes($request, ['id']);
    }
}
