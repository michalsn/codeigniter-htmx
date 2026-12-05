<?php

namespace Michalsn\CodeIgniterHtmx\Config;

use Michalsn\CodeIgniterHtmx\View\ErrorModalDecorator;
use Michalsn\CodeIgniterHtmx\View\ToolbarDecorator;

class Registrar
{
    /**
     * @return array<string, mixed>
     */
    public static function View(): array
    {
        return [
            'decorators' => [
                ToolbarDecorator::class,
                ErrorModalDecorator::class,
            ],
        ];
    }
}
