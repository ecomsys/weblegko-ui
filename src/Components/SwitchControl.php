<?php

namespace Weblegko\UI\Components;

class SwitchControl extends Component
{
    public function render()
    {
        return view('ui::components.switch');
    }

    public function __construct(
        public ?string $id = null,
        public ?string $name = null,
        public string $value = 'on',
        public bool $checked = false,
        public bool $disabled = false,
        public string $size = 'default',
    ) {
    }

    public function trackClasses(): string
    {
        $sizes = [
            'default' => 'h-[1.15rem] w-8 peer-checked:[&>span]:translate-x-[calc(100%-0.125rem)]',
            'sm' => 'h-3.5 w-6 peer-checked:[&>span]:translate-x-[calc(100%-0.125rem)]',
        ];

        return $this->cx(
            'peer relative inline-flex shrink-0 cursor-pointer items-center rounded-full border border-transparent transition-all outline-none bg-input data-checked:bg-primary dark:bg-input/80 data-checked:dark:bg-primary peer-focus-visible:border-ring peer-focus-visible:ring-3 peer-focus-visible:ring-ring/50 peer-disabled:cursor-not-allowed peer-disabled:opacity-50 after:absolute after:-inset-x-3 after:-inset-y-2',
            $sizes[$this->size] ?? $sizes['default'],
        );
    }

    public function thumbClasses(): string
    {
        return $this->size === 'sm'
            ? 'pointer-events-none block size-3 rounded-full bg-background ring-0 transition-transform'
            : 'pointer-events-none block size-4 rounded-full bg-background ring-0 transition-transform';
    }
}
