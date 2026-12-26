<?php

namespace Weblegko\UI\Components;

class InputGroupAddon extends Component
{
    public function __construct(public string $align = 'inline-start')
    {
    }

    public function classes(): string
    {
        $base = 'flex h-auto cursor-text items-center justify-center gap-2 py-1.5 text-sm font-medium text-muted-foreground select-none group-data-[disabled=true]/input-group:opacity-50 [&>kbd]:rounded-[calc(var(--radius)-0.3125rem)] [&>svg:not([class*=\'size-\'])]:size-4';

        $aligns = [
            'inline-start' => 'order-first pl-2 has-[>button]:ml-[-0.3rem] has-[>kbd]:ml-[-0.15rem]',
            'inline-end' => 'order-last pr-2 has-[>button]:mr-[-0.3rem] has-[>kbd]:mr-[-0.15rem]',
            'block-start' => 'order-first w-full justify-start px-2.5 pt-2 group-has-[>input]/input-group:pt-2 [.border-b]:pb-2',
            'block-end' => 'order-last w-full justify-start px-2.5 pb-2 group-has-[>input]/input-group:pb-2 [.border-t]:pt-2',
        ];

        return $this->cx($base, $aligns[$this->align] ?? $aligns['inline-start']);
    }
}
