<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CountryType
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // echo "This is CountryType Middleware";
        // echo "<br/>";
        if ($request->country != "India") {
            die("You are not allowed to access this page because you are not from India");
        }
        return $next($request);
    }
}