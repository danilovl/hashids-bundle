<?php declare(strict_types=1);

namespace Danilovl\HashidsBundle\Request;

use Danilovl\HashidsBundle\Interfaces\HashidsServiceInterface;
use Symfony\Component\HttpFoundation\Request;

readonly class HashidsRequestDecoder
{
    public function __construct(private HashidsServiceInterface $hashidsService) {}

    /**
     * @param iterable<string> $keys
     */
    public function decode(Request $request, iterable $keys): void
    {
        foreach ($keys as $key) {
            $hash = $request->attributes->get($key);
            // a decoded value is an int: a numeric string can be a valid hash, so it is never decoded again
            if (!is_string($hash) || $hash === '') {
                continue;
            }

            $numbers = $this->hashidsService->decode($hash);
            if (count($numbers) !== 1) {
                continue;
            }

            $request->attributes->set($key, $numbers[0]);
        }
    }
}
