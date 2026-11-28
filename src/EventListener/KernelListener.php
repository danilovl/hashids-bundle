<?php declare(strict_types=1);

namespace Danilovl\HashidsBundle\EventListener;

use Danilovl\HashidsBundle\Attribute\HashidsRequestConverterAttribute;
use Danilovl\HashidsBundle\Request\HashidsRequestDecoder;
use Symfony\Component\EventDispatcher\EventSubscriberInterface;
use Symfony\Component\HttpKernel\Event\ControllerEvent;
use Symfony\Component\HttpKernel\KernelEvents;

readonly class KernelListener implements EventSubscriberInterface
{
    public function __construct(
        private bool $enable,
        private HashidsRequestDecoder $hashidsRequestDecoder
    ) {}

    public function onKernelController(ControllerEvent $event): void
    {
        if (!$this->enable) {
            return;
        }

        $request = $event->getRequest();
        /** @var list<HashidsRequestConverterAttribute> $attributes */
        $attributes = $event->getAttributes(HashidsRequestConverterAttribute::class);

        foreach ($attributes as $attribute) {
            $this->hashidsRequestDecoder->decode($request, $attribute->requestAttributesKeys);
        }
    }

    public static function getSubscribedEvents(): array
    {
        return [
            KernelEvents::CONTROLLER => 'onKernelController'
        ];
    }
}
