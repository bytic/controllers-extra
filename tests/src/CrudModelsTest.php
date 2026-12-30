<?php

declare(strict_types=1);

namespace ByTIC\Controllers\Extra\Tests;

use ByTIC\Controllers\Extra\Tests\Fixtures\CrudController;
use Nip\View\View;

/**
 * Class CrudModelsTest
 * @package ByTIC\Controllers\Extra\Tests
 */
class CrudModelsTest extends AbstractTest
{
    public function testTextEditorIsOptional()
    {
        $view = new View();
        $controller = new class () extends CrudController {
            public View $view;

            public function getView()
            {
                return $this->view;
            }
        };
        $controller->view = $view;
        $enable = new \ReflectionMethod($controller, 'enableTextEditor');

        // bytic/view and bytic/helpers do not bring this helper
        $enable->invoke($controller);

        $helper = new class () {
            public int $calls = 0;

            public function setEnabled()
            {
                ++$this->calls;
            }
        };
        $view->addMethod('TinyMCE', fn () => $helper);
        $enable->invoke($controller);

        self::assertSame(1, $helper->calls);
    }
}
