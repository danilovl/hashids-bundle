<?php declare(strict_types=1);

namespace Danilovl\HashidsBundle\Tests\Support\Mock\Controller;

use Danilovl\HashidsBundle\Attribute\HashidsRequestConverterAttribute;
use Symfony\Component\HttpFoundation\{
    JsonResponse,
    Request
};

class ScalarController
{
    public function argument(int $id): JsonResponse
    {
        return new JsonResponse(['id' => $id]);
    }

    #[HashidsRequestConverterAttribute(requestAttributesKeys: ['id'])]
    public function attributeAndArgument(int $id): JsonResponse
    {
        return new JsonResponse(['id' => $id]);
    }

    #[HashidsRequestConverterAttribute(requestAttributesKeys: ['id_work', 'id_task'])]
    public function attribute(Request $request): JsonResponse
    {
        return ResponseFactory::attributes($request, ['id_work', 'id_task']);
    }

    public function raw(Request $request): JsonResponse
    {
        return ResponseFactory::attributes($request, ['hash']);
    }
}
