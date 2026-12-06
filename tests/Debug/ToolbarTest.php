<?php

declare(strict_types=1);

namespace Tests\Debug;

use CodeIgniter\Config\Factories;
use CodeIgniter\Config\Services;
use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\Utilities\NativeHeadersStack;
use Config\Toolbar as ToolbarConfig;
use Michalsn\CodeIgniterHtmx\CodeIgniter;
use Michalsn\CodeIgniterHtmx\Debug\Toolbar;
use Michalsn\CodeIgniterHtmx\HTTP\IncomingRequest;
use Michalsn\CodeIgniterHtmx\HTTP\Response;

/**
 * @internal
 */
final class ToolbarTest extends CIUnitTestCase
{
    private ToolbarConfig $config;

    protected function setUp(): void
    {
        parent::setUp();

        NativeHeadersStack::reset();
        Services::reset();
        is_cli(false);

        $this->config = new ToolbarConfig();

        $app = $this->createMock(CodeIgniter::class);
        $app->method('getPerformanceStats')->willReturn([
            'startTime' => microtime(true),
            'totalTime' => 0.05,
        ]);
        Services::injectMock('codeigniter', $app);
    }

    protected function tearDown(): void
    {
        is_cli(true);

        parent::tearDown();
    }

    public function testPrepareRespectsDisableOnHeaders(): void
    {
        $this->config->disableOnHeaders = ['HX-Request' => 'true'];
        Factories::injectMock('config', 'Toolbar', $this->config);

        /** @var IncomingRequest */
        $request = service('incomingrequest', null, false)
            ->setHeader('HX-Request', 'true');

        /** @var Response */
        $response = service('response', null, false)
            ->setBody('<html><body>Content</body></html>')
            ->setHeader('Content-Type', 'text/html');

        $toolbar = new Toolbar($this->config);
        $toolbar->prepare($request, $response);

        $this->assertTrue($response->hasHeader('Debugbar-Time'));
        $this->assertStringNotContainsString('id="debugbar_loader"', (string) $response->getBody());
    }

    public function testPrepareInjectsNormallyWithoutIgnoredHeader(): void
    {
        $this->config->disableOnHeaders = ['HX-Request' => 'true'];
        Factories::injectMock('config', 'Toolbar', $this->config);

        /** @var IncomingRequest */
        $request = service('incomingrequest', null, false);

        /** @var Response */
        $response = service('response', null, false)
            ->setBody('<html><body>Content</body></html>')
            ->setHeader('Content-Type', 'text/html');

        $toolbar = new Toolbar($this->config);
        $toolbar->prepare($request, $response);

        $this->assertStringContainsString('id="debugbar_loader"', (string) $response->getBody());
    }
}
