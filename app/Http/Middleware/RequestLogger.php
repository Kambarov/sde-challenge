<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\Response;

class RequestLogger
{
    protected string $uuid;

    public function __construct()
    {
        $this->uuid = Str::uuid()->toString();
    }

    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next)
    {
        // In the future we can switch logging channel to some external system like Kibana

        $data = [
            'uri' => $request->getUri(),
            'method' => $request->method(),
            'payload' => $request->except([
                'password',
            ]),
            'requestUuid' => $this->uuid,
        ];
        // Request
        try {
            Log::debug('Request', $data);
        } catch (\Throwable $exception) {
            Log::channel('daily')
                ->debug('Request', $data);
        }

        return $next($request);
    }

    /**
     * Handle tasks after the response has been sent to the browser.
     */
    public function terminate(Request $request, Response $response): void
    {
        $content = collect(json_decode($response->getContent()));
        $content->except([
            'access_token', 'refreshToken',
        ]);

        $data = [
            'uri' => $request->getUri(),
            'responseTime' => microtime(true) - LARAVEL_START,
            'headers' => $response->headers,
            'body' => json_encode($content->toArray()),
            'requestUuid' => $this->uuid,
        ];

        try {
            Log::debug('Response', $data);
        } catch (\Throwable $exception) {
            Log::channel('daily')
                ->debug('Response', $data);
        }
    }
}
