<?php

declare(strict_types=1);

namespace Tests\Unit;

use App\Router;
use PHPUnit\Framework\TestCase;

class RouterTest extends TestCase
{
    /** @test */
    public function itRegistersARoute(): void
    {
        $router = new Router();

        // when we call a register method
        $router->register("get", "/users", ['Users', 'index']);

        $expected = [
            'get' => [
                '/users' => ['Users', 'index']
            ]
        ];

         // Then we assert route was registered
        $this->assertEquals($expected, $router->routes());
    }

    /** @test  */
    public function itRegistersAGetRoute(): void
    {
        $router = new Router();

        // when we call the get method
        $router->get( "/users", ['Users', 'index']);

        $expected = [
            'get' => [
                '/users' => ['Users', 'index']
            ]
        ];

        // Then we assert route was registered
        $this->assertEquals($expected, $router->routes());
    }

    /** @test  */
    public function itRegistersAPostRoute(): void
    {
        $router = new Router();

        // when we call the post method
        $router->post( "/users", ['Users', 'store']);

        $expected = [
            'post' => [
                '/users' => ['Users', 'store']
            ]
        ];

        // Then we assert route was registered
        $this->assertEquals($expected, $router->routes());
    }

    /** @test */
    public function thereAreNotRoutesWhenRouterIsCreated(): void
    {
        $router = new Router();

        $this->assertEmpty($router->routes());
    }
}