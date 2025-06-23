<?php

namespace Framework\Middleware;

class Middleware
{
    public static function run(MiddlewareInteface $middleware)
    {
        $middleware->handle();
    }
}