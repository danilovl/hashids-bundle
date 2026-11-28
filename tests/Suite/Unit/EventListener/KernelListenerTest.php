<?php declare(strict_types=1);

namespace Danilovl\HashidsBundle\Tests\Suite\Unit\EventListener;

use Danilovl\HashidsBundle\EventListener\KernelListener;
use Danilovl\HashidsBundle\Request\HashidsRequestDecoder;
use Danilovl\HashidsBundle\Tests\Support\Factory\HashidsServiceFactory;
use Danilovl\HashidsBundle\Tests\Support\Mock\Controller\{
    InvokableController,
    ScalarController
};
use PHPUnit\Framework\TestCase;
use Symfony\Component\HttpFoundation\{
    JsonResponse,
    Request
};
use Symfony\Component\HttpKernel\Event\ControllerEvent;
use Symfony\Component\HttpKernel\{
    HttpKernelInterface,
    KernelEvents
};

class KernelListenerTest extends TestCase
{
    public function testMethodAttributeDecoded(): void
    {
        $listener = $this->createListener(true);
        $request = new Request(attributes: ['id_work' => 'JjzrKkrqKQ', 'id_task' => 'gBAd03KoG2']);
        $controller = [new ScalarController, 'attribute'];
        $event = $this->createEvent($controller, $request);

        $listener->onKernelController($event);
        $idWork = $request->attributes->get('id_work');
        $idTask = $request->attributes->get('id_task');

        $this->assertSame(1, $idWork);
        $this->assertSame(283, $idTask);
    }

    public function testInvokableClassAttributeDecoded(): void
    {
        $listener = $this->createListener(true);
        $request = new Request(attributes: ['id' => 'JjzrKkrqKQ']);
        $event = $this->createEvent(new InvokableController, $request);

        $listener->onKernelController($event);
        $id = $request->attributes->get('id');

        $this->assertSame(1, $id);
    }

    public function testMethodWithoutAttributeSkipped(): void
    {
        $listener = $this->createListener(true);
        $request = new Request(attributes: ['id' => 'JjzrKkrqKQ']);
        $controller = [new ScalarController, 'argument'];
        $event = $this->createEvent($controller, $request);

        $listener->onKernelController($event);
        $id = $request->attributes->get('id');

        $this->assertSame('JjzrKkrqKQ', $id);
    }

    public function testClosureControllerSkipped(): void
    {
        $listener = $this->createListener(true);
        $request = new Request(attributes: ['id' => 'JjzrKkrqKQ']);
        $controller = static fn (): JsonResponse => new JsonResponse;
        $event = $this->createEvent($controller, $request);

        $listener->onKernelController($event);
        $id = $request->attributes->get('id');

        $this->assertSame('JjzrKkrqKQ', $id);
    }

    public function testDisabledDoesNothing(): void
    {
        $listener = $this->createListener(false);
        $request = new Request(attributes: ['id' => 'JjzrKkrqKQ']);
        $event = $this->createEvent(new InvokableController, $request);

        $listener->onKernelController($event);
        $id = $request->attributes->get('id');

        $this->assertSame('JjzrKkrqKQ', $id);
    }

    public function testSubscribesToKernelController(): void
    {
        $events = KernelListener::getSubscribedEvents();

        $this->assertSame([KernelEvents::CONTROLLER => 'onKernelController'], $events);
    }

    private function createListener(bool $enable): KernelListener
    {
        $hashidsService = HashidsServiceFactory::getHashidsService();
        $decoder = new HashidsRequestDecoder($hashidsService);

        return new KernelListener($enable, $decoder);
    }

    private function createEvent(callable $controller, Request $request): ControllerEvent
    {
        $kernel = $this->createStub(HttpKernelInterface::class);

        return new ControllerEvent($kernel, $controller, $request, HttpKernelInterface::MAIN_REQUEST);
    }
}
