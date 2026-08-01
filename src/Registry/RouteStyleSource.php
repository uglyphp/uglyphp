<?php

declare(strict_types=1);

namespace UglyPHP\Registry;

use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Route;
use Illuminate\Routing\Router;
use Throwable;
use UglyPHP\Contracts\StyleSource;
use UglyPHP\StyleFactory;

/**
 * Collects styles by rendering an application's routes.
 *
 * UglyPHP styles live in the code that renders each page (controllers, views,
 * components), so the faithful way to gather them for a build is to run the pages.
 * This source dispatches the given routes, letting every @ugly / component call
 * register its style into the shared registry exactly as a real request would.
 *
 *     // config/uglyphp.php
 *     'sources' => [
 *         RouteStyleSource::routes(['home', 'services', 'work', 'about', 'contact']),
 *     ],
 *
 * Use routes() with an explicit list (recommended), or all() to sweep every
 * parameterless GET route (heavier; see the note on all()).
 */
final class RouteStyleSource implements StyleSource
{
    /**
     * @param  list<string>  $names  named routes to render; empty means "all GET routes"
     */
    private function __construct(private readonly array $names) {}

    /**
     * Render an explicit list of named routes. This is the recommended form —
     * you declare exactly which pages contribute styles.
     *
     * @param  array<int, string>  $names
     */
    public static function routes(array $names): self
    {
        return new self(array_values($names));
    }

    /**
     * Render every registered GET route that takes no parameters. Convenient, but
     * heavier and non-deterministic if routes have side effects — prefer routes().
     */
    public static function all(): self
    {
        return new self([]);
    }

    public function register(StyleFactory $factory): void
    {
        /** @var Router $router */
        $router = app('router');

        foreach ($this->resolveRoutes($router) as $route) {
            $this->renderRoute($route);
        }
    }

    /**
     * @return list<Route>
     */
    private function resolveRoutes(Router $router): array
    {
        if ($this->names !== []) {
            // Build a name => route map by scanning the collection directly. This
            // avoids relying on the router's lazily-built name lookup, which may
            // not be populated yet when the build runs.
            $byName = [];

            /** @var Route $route */
            foreach ($router->getRoutes()->getRoutes() as $route) {
                $name = $route->getName();

                if ($name !== null) {
                    $byName[$name] = $route;
                }
            }

            $routes = [];

            foreach ($this->names as $name) {
                if (! isset($byName[$name])) {
                    // Surface, don't silently drop — a mistyped name is a real bug.
                    if (function_exists('logger')) {
                        logger()->warning(sprintf('[uglyphp] RouteStyleSource: unknown route [%s], skipped.', $name));
                    }

                    continue;
                }

                $routes[] = $byName[$name];
            }

            return $routes;
        }

        // all(): every parameterless GET route.
        $routes = [];

        /** @var Route $route */
        foreach ($router->getRoutes()->getRoutes() as $route) {
            if (in_array('GET', $route->methods(), true) && $route->parameterNames() === []) {
                $routes[] = $route;
            }
        }

        return $routes;
    }

    private function renderRoute(Route $route): void
    {
        try {
            $request = Request::create('/'.ltrim($route->uri(), '/'), 'GET');
            app()->instance('request', $request);

            $response = $route->setContainer(app())->bind($request)->run();

            if ($response instanceof Renderable) {
                $response->render();
            } elseif (is_object($response) && method_exists($response, 'getContent')) {
                $response->getContent();
            }
        } catch (Throwable $e) {
            // Isolate one bad page so the rest of the build still succeeds.
            if (function_exists('logger')) {
                logger()->warning(sprintf(
                    '[uglyphp] RouteStyleSource: route [%s] threw while rendering: %s',
                    $route->getName() ?? $route->uri(),
                    $e->getMessage(),
                ));
            }
        }
    }
}
