<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class Check
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        echo "This is Check Middleware";
        echo "<br/>";
        print_r($request->age);
        if ($request->age < 18) {
            die("You are not allowed to access this page");
        }

        return $next($request);
    }
}