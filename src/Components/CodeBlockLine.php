<?php

namespace Weblegko\UI\Components;

class CodeBlockLine extends Component
{
    public function __construct(public string $variant = 'default')
    {
    }

    public function classes(): string
    {
        $base = 'relative -mx-3 block min-h-lh px-3 group-data-[size=sm]/code-block:-mx-2.5 group-data-[size=sm]/code-block:px-2.5 before:min-w-6 before:text-end before:text-muted-foreground after:absolute after:start-1 after:top-0 after:text-muted-foreground after:select-none in-data-numbered:col-span-2 in-data-numbered:grid in-data-numbered:grid-cols-subgrid in-data-numbered:gap-x-3 in-data-numbered:[counter-increment:line] in-data-numbered:before:content-[counter(line)] in-data-numbered:before:select-none';

        $variants = [
            'default' => '',
            'added' => 'bg-muted after:content-[\'+\']',
            'removed' => 'bg-destructive/10 after:text-destructive after:content-[\'−\']',
            'highlighted' => 'bg-muted',
        ];

        return $this->cx($base, $variants[$this->variant] ?? $variants['default']);
    }
}
