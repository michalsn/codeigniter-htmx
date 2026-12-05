<?php

use CodeIgniter\Config\View as ViewConfig;
use Michalsn\CodeIgniterHtmx\View\View;

if (! function_exists('view_fragment')) {
    /**
     * Grabs the current RendererInterface-compatible class
     * and tells it to render the specified view fragments.
     * Simply provides a convenience method that can be used
     * in Controllers, libraries, and routed closures.
     *
     * NOTE: Does not provide any escaping of the data, so that must
     * all be handled manually by the developer.
     *
     * @param list<string>|string  $fragments One or more fragment names.
     * @param array<string, mixed> $data
     * @param array<string, mixed> $options   Options for saveData or third-party extensions.
     */
    function view_fragment(string $name, array|string $fragments, array $data = [], array $options = []): string
    {
        /** @var View */
        $renderer = service('renderer');
        $config   = config(ViewConfig::class);
        $saveData = $config->saveData;

        if (array_key_exists('saveData', $options)) {
            $saveData = (bool) $options['saveData'];
            unset($options['saveData']);
        }

        $options['fragments'] = is_string($fragments)
            ? array_map(trim(...), explode(',', $fragments))
            : $fragments;

        return $renderer->setData($data, 'raw')->renderFragments($name, $options, $saveData);
    }
}
