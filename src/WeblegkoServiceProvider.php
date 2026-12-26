<?php

namespace Weblegko\UI;

use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\ServiceProvider;
use Illuminate\View\ComponentAttributeBag;
use Weblegko\UI\Support\ClassNames;
use Weblegko\UI\Components\EmptyState;
use Weblegko\UI\Components\SwitchControl;

class WeblegkoServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__.'/../config/weblegko-ui.php', 'weblegko-ui');
    }

    public function boot(): void
    {
        $this->loadViewsFrom(__DIR__.'/../resources/views', 'ui');

        Blade::componentNamespace('Weblegko\\UI\\Components', 'ui');

        // "switch" and "empty" are reserved words in PHP, so these components use aliases.
        Blade::component('ui::switch', SwitchControl::class);
        Blade::component('ui::empty', EmptyState::class);

        // Единая точка объединения стандартных и пользовательских Tailwind-классов.
        ComponentAttributeBag::macro('twMerge', function (string|array $classList = ''): ComponentAttributeBag {
            $defaults = is_array($classList) ? Arr::toCssClasses($classList) : $classList;
            $merged = ClassNames::merge($defaults, (string) ($this->get('class') ?? ''));

            return $this->except('class')->merge(['class' => $merged]);
        });

        if ($this->app->runningInConsole()) {
            $this->publishes([
                __DIR__.'/../config/weblegko-ui.php' => config_path('weblegko-ui.php'),
            ], 'weblegko-ui-config');
        }
    }
}
