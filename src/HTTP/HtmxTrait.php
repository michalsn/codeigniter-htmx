<?php

namespace Michalsn\CodeIgniterHtmx\HTTP;

use CodeIgniter\Exceptions\InvalidArgumentException;

trait HtmxTrait
{
    /**
     * @var list<non-empty-string>
     */
    private array $swapOptions = [
        'innerHTML',
        'outerHTML',
        'outerSync',
        'innerMorph',
        'outerMorph',
        'textContent',
        'before',
        'beforebegin',
        'prepend',
        'afterbegin',
        'append',
        'beforeend',
        'after',
        'afterend',
        'delete',
        'none',
    ];

    /**
     * Validate swap option.
     */
    private function validateSwap(string $option, string $field = 'swap'): bool
    {
        [$option] = explode(' ', $option, 2);

        if (! in_array($option, $this->swapOptions, true)) {
            throw new InvalidArgumentException(sprintf(
                'Option "%s" is not a valid variable for %s. A valid option has to be one of: %s',
                $option,
                $field,
                implode(', ', $this->swapOptions),
            ));
        }

        return true;
    }
}
