<?php

declare(strict_types=1);

namespace App;

use App\Attributes\Route;
use App\Enums\HttpMethod;
use App\Exceptions\RouteNotFoundException;
use ReflectionAttribute;
use ReflectionClass;

class Router
{
    private array $routes = [];

    public function __construct(
      private Container $container
    ) {
    }

    public function registerRoutesFromControllerAttributes(array $controllers)
    {
        foreach ($controllers as $controller) {
            $reflectionController = new ReflectionClass($controller);

            foreach ($reflectionController->getMethods() as $method) {
                $attributes = $method->getAttributes(Route::class, ReflectionAttribute::IS_INSTANCEOF);

                foreach ($attributes as $attribute) {
                    $route = $attribute->newInstance();

                    $this->register($route->method, $route->path, [$controller, $method->getName()]);
                }
            }
        }

    }

    /**
     * Register a route
     *
     * @param HttpMethod $requestMethod
     * @param string $route
     * @param callable|array $action
     * @return $this
     */
    public function register(HttpMethod $requestMethod, string $route, callable|array $action): self
    {
        $this->routes[$requestMethod->value][$route] = $action;

        return $this;
    }

    /**
     * Register a GET route
     *
     * @param $route
     * @param $action
     * @return $this
     */
    public function get($route, $action): self
    {
        return $this->register(HttpMethod::Get, $route, $action);
    }

    /**
     * Register a POST route
     *
     * @param $route
     * @param $action
     * @return $this
     */
    public function post($route, $action): self
    {
        return $this->register(HttpMethod::Post, $route, $action);
    }

    /**
     * Check all routes
     *
     * @return array
     */
    public function routes(): array
    {
        return $this->routes;
    }

    /**
     * Resolve the route and call respective method
     *
     * @param string $requestUri
     * @param string $requestMethod
     * @return mixed
     * @throws RouteNotFoundException|Exceptions\Container\NotFoundException
     */
    public function resolve(string $requestUri, string $requestMethod)
    {
        $route = explode('?', $requestUri)[0];
        $action = $this->routes[$requestMethod][$route] ?? null;

        if (! $action) {
            throw new RouteNotFoundException();
        }

        if (is_callable($action)) {
            return call_user_func($action);
        }

        if (is_array($action)) {
            [$class, $method] = $action;

            if (class_exists($class)) {
                $class = $this->container->get($class);

                if (method_exists($class, $method)) {
                    return call_user_func_array([$class, $method], []);
                }
            }
        }

        return call_user_func($action);
    }
}