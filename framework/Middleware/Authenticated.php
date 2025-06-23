<?php

namespace Framework\Middleware;

class Authenticated implements MiddlewareInteface
{
    public function handle(): void
    {
        if (!isset($_SESSION['user'])) {
            redirect('/login');
        }
    }
}