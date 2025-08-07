<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

// to create middleware
// php artisan make:middleware TestMiddleware
class TestMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // THIS IF FOE DEBUG
        // dd($request["name"]); //  OR dd($request->route("name"));
        $name = $request["name"];

        if ($name != "Sameh") {
            return response()->json(
                [
                    "error" => "Not Authintcated"
                ],
                401
            );
        }

        return $next($request);
    }
}
