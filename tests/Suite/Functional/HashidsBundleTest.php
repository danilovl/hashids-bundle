<?php declare(strict_types=1);

namespace Danilovl\HashidsBundle\Tests\Suite\Functional;

use Danilovl\HashidsBundle\Interfaces\HashidsServiceInterface;
use Danilovl\HashidsBundle\Service\HashidsService;
use Danilovl\HashidsBundle\Tests\Support\Kernel\TestKernel;
use Generator;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use Psr\Container\ContainerInterface;
use Symfony\Component\HttpFoundation\{
    Request,
    Response
};
use Twig\Environment;

class HashidsBundleTest extends TestCase
{
    /**
     * Without salt '41' is itself a valid hash, so decoding a route attribute twice gives a wrong id.
     */
    private const array CONFIG = [
        'enable_param_converter' => true
    ];

    private ?TestKernel $kernel = null;

    protected function tearDown(): void
    {
        $this->kernel?->shutdown();
        $this->kernel = null;
    }

    public function testServiceUsesConfig(): void
    {
        $container = $this->getContainer(['salt' => 'ahi3fk7', 'min_hash_length' => 10]);
        /** @var HashidsServiceInterface $hashidsService */
        $hashidsService = $container->get(HashidsServiceInterface::class);
        $hash = $hashidsService->encode(1);

        $this->assertInstanceOf(HashidsService::class, $hashidsService);
        $this->assertSame('JjzrKkrqKQ', $hash);
    }

    public function testTwigFilterRegistered(): void
    {
        $container = $this->getContainer(['salt' => 'ahi3fk7', 'min_hash_length' => 10]);
        /** @var Environment $twig */
        $twig = $container->get('twig');
        $output = $twig
            ->createTemplate('{{ 1 | hashids_encode }}')
            ->render();

        $this->assertSame('JjzrKkrqKQ', $output);
    }

    /**
     * @param list<int> $numbers
     */
    #[DataProvider('provideDecodedRouteCases')]
    public function testDecodedRoute(string $route, array $numbers, array $expected): void
    {
        $hashes = $this->encodeEach($numbers);
        $path = vsprintf($route, $hashes);
        $data = $this->request($path);

        $this->assertSame($expected, $data);
    }

    public function testUnknownHashLeftAsIs(): void
    {
        $data = $this->request('/raw/notahash');

        $this->assertSame(['hash' => 'notahash'], $data);
    }

    public function testDisabledLeavesHash(): void
    {
        $hash = $this->encodeOne(41, []);
        $path = '/invokable/' . $hash;
        $data = $this->request($path, []);

        $this->assertSame(['id' => $hash], $data);
    }

    public static function provideDecodedRouteCases(): Generator
    {
        yield 'scalar argument' => ['/scalar/%s', [41], ['id' => 41]];
        yield 'attribute and argument' => ['/scalar-attribute/%s', [41], ['id' => 41]];
        yield 'attribute keys' => ['/attribute/%s/%s', [41, 7], ['id_work' => 41, 'id_task' => 7]];
        yield 'invokable controller' => ['/invokable/%s', [41], ['id' => 41]];
    }

    /**
     * @param array<string, mixed> $config
     */
    private function getContainer(array $config = self::CONFIG): ContainerInterface
    {
        $this->kernel?->shutdown();
        $this->kernel = new TestKernel('test', true, $config);
        $this->kernel->boot();

        /** @var ContainerInterface $testContainer */
        $testContainer = $this->kernel
            ->getContainer()
            ->get('test.service_container');

        return $testContainer;
    }

    /**
     * @param array<string, mixed> $config
     */
    private function encodeOne(int $number, array $config = self::CONFIG): string
    {
        $container = $this->getContainer($config);
        /** @var HashidsServiceInterface $hashidsService */
        $hashidsService = $container->get(HashidsServiceInterface::class);

        return $hashidsService->encode($number);
    }

    /**
     * @param list<int> $numbers
     * @return list<string>
     */
    private function encodeEach(array $numbers): array
    {
        $hashes = [];

        foreach ($numbers as $number) {
            $hashes[] = $this->encodeOne($number);
        }

        return $hashes;
    }

    /**
     * @param array<string, mixed> $config
     */
    private function request(string $path, array $config = self::CONFIG): mixed
    {
        $this->getContainer($config);
        $request = Request::create($path);
        /** @var TestKernel $kernel */
        $kernel = $this->kernel;
        $response = $kernel->handle($request);
        $statusCode = $response->getStatusCode();
        $content = (string) $response->getContent();

        $this->assertSame(Response::HTTP_OK, $statusCode, $content);

        return json_decode($content, true);
    }
}
