<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SanitizeInput
{
    private const EXCEPT = [
        'password',
        'password_confirmation',
        'current_password',
    ];

    /**
     * @param  Closure(Request): Response  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $request->merge($this->sanitize($request->all()));

        return $next($request);
    }

    /**
     * @param  array<string, mixed>  $input
     * @return array<string, mixed>
     */
    private function sanitize(array $input): array
    {
        foreach ($input as $key => $value) {
            if (in_array($key, self::EXCEPT, true)) {
                continue;
            }

            if (is_array($value)) {
                $input[$key] = $this->sanitize($value);
                continue;
            }

            if (is_string($value)) {
                $input[$key] = trim(strip_tags($value));
            }
        }

        return $input;
    }
}
