<?php

namespace Weblegko\UI\Tests\Support;

require_once __DIR__.'/helpers.php';

use BladeUI\Icons\Factory as IconFactory;
use BladeUI\Icons\IconsManifest;
use Illuminate\Container\Container;
use Illuminate\Events\Dispatcher;
use Illuminate\Filesystem\Filesystem;
use Illuminate\Support\Facades\Facade;
use Illuminate\View\Compilers\BladeCompiler;
use Illuminate\View\Engines\CompilerEngine;
use Illuminate\View\Engines\EngineResolver;
use Illuminate\View\Factory;
use Illuminate\View\FileViewFinder;
use Weblegko\UI\WeblegkoServiceProvider;

/**
 * Минимальная Blade-среда для тестов пакета без Playground и WordPress.
 */
final class BladeTestApp
{
    private static ?Factory $factory = null;

    private static string $views = '';

    private static string $cache = '';

    public static function boot(): Factory
    {
        if (self::$factory !== null) {
            return self::$factory;
        }

        $app = new class extends Container
        {
            public function runningInConsole(): bool
            {
                return false;
            }
        };

        Container::setInstance($app);
        $app->instance('app', $app);

        $files = new Filesystem;
        $app->instance('files', $files);

        $cache = sys_get_temp_dir().'/weblegko-ui-package-blade-cache';
        $views = sys_get_temp_dir().'/weblegko-ui-package-blade-views';
        @mkdir($cache, 0777, true);
        @mkdir($views, 0777, true);

        $app->instance('config', new ConfigRepository([
            'app' => ['debug' => false],
            'weblegko-ui' => require dirname(__DIR__, 2).'/config/weblegko-ui.php',
            'view' => ['compiled' => $cache],
        ]));

        Facade::setFacadeApplication($app);

        self::$cache = $cache;
        self::$views = $views;

        $compiler = new BladeCompiler($files, self::$cache);
        $app->instance('blade.compiler', $compiler);

        $lucidePath = dirname(__DIR__, 2).'/vendor/mallardduck/blade-lucide-icons/resources/svg/icons';
        $iconFactory = new IconFactory(
            $files,
            new IconsManifest($files, $cache.'/icons-manifest.php'),
            null,
            ['components' => ['disabled' => true]],
        );
        $iconFactory->add('lucide', [
            'prefix' => 'lucide',
            'path' => [$lucidePath],
        ]);
        $app->instance(IconFactory::class, $iconFactory);

        $resolver = new EngineResolver;
        $resolver->register('blade', fn () => new CompilerEngine($compiler, $files));
        $app->instance('view.engine.resolver', $resolver);

        $factory = new Factory($resolver, new FileViewFinder($files, [self::$views]), new Dispatcher($app));
        $factory->setContainer($app);
        $app->instance('view', $factory);
        $app->instance(\Illuminate\Contracts\View\Factory::class, $factory);

        $provider = new WeblegkoServiceProvider($app);
        $provider->register();
        $provider->boot();

        return self::$factory = $factory;
    }

    public static function render(string $template): string
    {
        $factory = self::boot();
        $name = 'component-'.md5($template);
        $path = self::$views.'/'.$name.'.blade.php';

        if (! is_file($path) || file_get_contents($path) !== $template) {
            file_put_contents($path, $template);
        }

        return $factory->make($name)->render();
    }

    public static function setConfig(string $key, mixed $value): void
    {
        self::boot();
        app('config')->set($key, $value);
    }
}
