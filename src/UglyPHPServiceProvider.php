<?php

declare(strict_types=1);

namespace UglyPHP;

use Illuminate\Contracts\Config\Repository;
use Illuminate\Contracts\Container\Container;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\ServiceProvider;
use UglyPHP\Blade\BladeStyleDirective;
use UglyPHP\Compilation\ClassNameGenerator;
use UglyPHP\Compilation\StylesheetCompiler;
use UglyPHP\Console\CompileStylesheetCommand;
use UglyPHP\Contracts\TokenResolver;
use UglyPHP\Registry\StyleRegistry;
use UglyPHP\Tokens\ThemeManager;
use UglyPHP\Tokens\TokenSet;
use UglyPHP\View\Components\StyleComponent;

final class UglyPHPServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__.'/../config/uglyphp.php', 'uglyphp');

        $this->app->singleton(ClassNameGenerator::class, static function (Container $app): ClassNameGenerator {
            /** @var Repository $config */
            $config = $app->make('config');

            return new ClassNameGenerator(
                prefix: (string) $config->get('uglyphp.class_prefix', 'ugly-'),
                hashLength: (int) $config->get('uglyphp.hash_length', 12),
            );
        });

        $this->app->singleton(StyleRegistry::class);

        $this->app->singleton(StyleFactory::class, static fn (Container $app): StyleFactory => new StyleFactory(
            $app->make(ClassNameGenerator::class),
            $app->make(StyleRegistry::class),
        ));

        $this->app->singleton(StylesheetCompiler::class);

        $this->app->singleton(BladeStyleDirective::class, static fn (Container $app): BladeStyleDirective => new BladeStyleDirective(
            $app->make(StyleRegistry::class),
        ));

        $this->app->singleton(TokenResolver::class, static function (Container $app): TokenResolver {
            /** @var Repository $config */
            $config = $app->make('config');

            /** @var array<string, mixed> $tokens */
            $tokens = $config->get('uglyphp.tokens', []);

            return TokenSet::make($tokens);
        });

        $this->app->singleton(ThemeManager::class, static function (Container $app): ThemeManager {
            /** @var Repository $config */
            $config = $app->make('config');

            /** @var array<string, array<string, mixed>> $themes */
            $themes = $config->get('uglyphp.themes', []);

            return ThemeManager::fromConfig($themes, (string) $config->get('uglyphp.default_theme', 'default'));
        });
    }

    public function boot(): void
    {
        $this->publishes([
            __DIR__.'/../config/uglyphp.php' => config_path('uglyphp.php'),
        ], 'uglyphp-config');

        $this->registerBladeIntegration();

        if ($this->app->runningInConsole()) {
            $this->commands([
                CompileStylesheetCommand::class,
            ]);
        }
    }

    private function registerBladeIntegration(): void
    {
        // @ugly($style) registers the style and echoes its scoped class name.
        Blade::directive('ugly', static fn (string $expression): string => sprintf(
            '<?php echo app(%s::class)->handle(%s::assertStyle(%s)); ?>',
            BladeStyleDirective::class,
            BladeStyleDirective::class,
            $expression,
        ));

        $this->loadViewsFrom(__DIR__.'/../resources/views', 'uglyphp');

        // Registers the class component as <x-ugly-style :style="$style">.
        Blade::component(StyleComponent::class, 'ugly-style');

        $this->publishes([
            __DIR__.'/../resources/views' => resource_path('views/vendor/uglyphp'),
        ], 'uglyphp-views');
    }
}
