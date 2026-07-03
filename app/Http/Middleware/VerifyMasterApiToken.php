<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class VerifyMasterApiToken {
  public function handle(Request $request, Closure $next): Response {
    $expected = (string) config('services.master_api_token');
    $actual = (string) $request->bearerToken();

    abort_if($expected === '' || !hash_equals($expected, $actual), 401, 'Invalid master API token.');

    return $next($request);
  }
}
