<?php

declare(strict_types=1);

namespace ByTIC\Controllers\Extra\Tests;

use ByTIC\Controllers\Extra\Tests\Fixtures\CrudController;
use Symfony\Component\HttpKernel\Exception\AccessDeniedHttpException;

class BlocksCrossSiteRequestsTest extends AbstractTest
{
    /**
     * @dataProvider requests
     */
    public function test_request(bool $allowed, array $headers)
    {
        $backup = $_SERVER;
        unset($_SERVER['HTTP_HOST']);
        $_SERVER = $headers + $_SERVER;

        // The record is asked for only after the check
        $controller = new class () extends CrudController {
            protected function initExistingItem()
            {
                throw new \LogicException('reached');
            }
        };

        try {
            foreach (['delete', 'activate', 'deactivate', 'duplicate', 'inplace', 'uploadFile'] as $action) {
                try {
                    $controller->$action();
                    self::fail($action . ' did not stop');
                } catch (AccessDeniedHttpException $exception) {
                    self::assertFalse($allowed, $action);
                } catch (\LogicException $exception) {
                    self::assertTrue($allowed, $action);
                }
            }
        } finally {
            $_SERVER = $backup;
        }
    }

    public function test_traits_can_be_combined()
    {
        $controller = new class () extends CrudController {
            use \ByTIC\Controllers\Behaviors\HasStatus;
            use \ByTIC\Controllers\Behaviors\Async\Models;

            public function getModelManager()
            {
            }

            public function getView()
            {
            }

            protected function flashRedirect($message, $url, $type = 'success', $name = false)
            {
            }
        };

        self::assertTrue(method_exists($controller, 'changeStatus'));
    }

    public static function requests(): array
    {
        $host = ['HTTP_HOST' => 'app.test:8080'];

        return [
            'own page' => [true, $host + ['HTTP_SEC_FETCH_SITE' => 'same-origin']],
            'other subdomain' => [true, $host + ['HTTP_SEC_FETCH_SITE' => 'same-site']],
            'typed address' => [true, $host + ['HTTP_SEC_FETCH_SITE' => 'none']],
            'other site' => [false, $host + ['HTTP_SEC_FETCH_SITE' => 'cross-site']],
            'no headers' => [true, $host],
            'own referer' => [true, $host + ['HTTP_REFERER' => 'http://app.test:8080/posts']],
            'other referer' => [false, $host + ['HTTP_REFERER' => 'http://evil.test/app.test']],
            'referer on a subdomain' => [true, ['HTTP_HOST' => 'admin.example.com', 'HTTP_REFERER' => 'http://www.example.com/']],
            'referer on the main domain' => [true, ['HTTP_HOST' => 'admin.example.com', 'HTTP_REFERER' => 'http://example.com/']],
            'neighbour under a public suffix' => [false, ['HTTP_HOST' => 'app.co.uk', 'HTTP_REFERER' => 'http://evil.co.uk/']],
            'neighbour address' => [false, ['HTTP_HOST' => '10.0.0.1', 'HTTP_REFERER' => 'http://10.0.0.2/']],
            'other origin' => [false, $host + ['HTTP_ORIGIN' => 'http://evil.test']],
            'null origin' => [false, $host + ['HTTP_ORIGIN' => 'null']],
            'behind a proxy' => [true, [
                'HTTP_HOST' => 'backend',
                'HTTP_X_FORWARDED_HOST' => 'app.test',
                'HTTP_ORIGIN' => 'https://app.test',
            ]],
        ];
    }
}
