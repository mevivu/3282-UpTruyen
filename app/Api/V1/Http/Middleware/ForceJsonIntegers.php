<?php

namespace App\Api\V1\Http\Middleware;

use Closure;
use Illuminate\Http\JsonResponse;

class ForceJsonIntegers
{
    public function handle($request, Closure $next)
    {
        $response = $next($request);

        if ($response instanceof JsonResponse) {
            $response->setEncodingOptions(
                $response->getEncodingOptions() | JSON_NUMERIC_CHECK
            );
        }

        return $response;
    }
}
