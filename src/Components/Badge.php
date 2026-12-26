<?php

namespace Weblegko\UI\Components;

class Badge extends Component
{
    public function __construct(
        public string $variant = 'default',
        public ?string $href = null,
        public ?string $as = null,
    ) {
    }

    public function tag(): string
    {
        return ($this->as === 'a' || $this->href !== null) ? 'a' : 'span';
    }

    public function classes(): string
    {
        $base = 'group/badge inline-flex h-5 w-fit shrink-0 items-center justify-center gap-1 overflow-hidden rounded-4xl border border-transparent px-2 py-0.5 text-xs font-medium whitespace-nowrap transition-all focus-visible:border-ring focus-visible:ring-[0.1875rem] focus-visible:ring-ring/50 has-data-[icon=inline-end]:pr-1.5 has-data-[icon=inline-start]:pl-1.5 aria-invalid:border-destructive aria-invalid:ring-destructive/20 dark:aria-invalid:ring-destructive/40 [&>svg]:pointer-events-none [&>svg]:size-3!';

        $variants = [
            'default' => 'bg-primary text-primary-foreground [a]:hover:bg-primary/80',
            'secondary' => 'bg-secondary text-secondary-foreground [a]:hover:bg-secondary/80',
            'destructive' => 'bg-destructive/10 text-destructive focus-visible:ring-destructive/20 dark:bg-destructive/20 dark:focus-visible:ring-destructive/40 [a]:hover:bg-destructive/20',
            'outline' => 'border-border text-foreground [a]:hover:bg-muted [a]:hover:text-muted-foreground',
            'ghost' => 'hover:bg-muted hover:text-muted-foreground dark:hover:bg-muted/50',
            'link' => 'text-primary underline-offset-4 hover:underline',
        ];

        return $this->cx($base, $this->resolveVariant('badge', 'variants', $variants, $this->variant));
    }
}
