<?php

namespace App\Catalog\Tmdb;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class TmdbClient
{
    private const CACHE_SECONDS = 3600;

    private bool $reachable = true;

    public function get(string $path, array $query = []): array
    {
        $key = 'tmdb:'.hash('xxh128', $path.'?'.http_build_query($query));
        $cached = Cache::get($key);

        if (is_array($cached)) {
            return $cached;
        }

        $payload = $this->reachable ? $this->fetch($path, $query) : [];

        if ($payload !== []) {
            Cache::put($key, $payload, self::CACHE_SECONDS);
        }

        return $payload;
    }

    private function fetch(string $path, array $query): array
    {
        try {
            $response = $this->request($path, $query);
        } catch (ConnectionException) {
            $this->reachable = false;
            Log::warning('TMDB could not be reached.', ['path' => $path]);

            return [];
        }

        if ($response->failed()) {
            $this->logFailure($path, $response);

            return [];
        }

        $payload = $response->json();

        return is_array($payload) ? $payload : [];
    }

    private function request(string $path, array $query): Response
    {
        return Http::baseUrl(config('services.tmdb.url'))
            ->withToken(config('services.tmdb.token'))
            ->acceptJson()
            ->connectTimeout(2)
            ->timeout(4)
            ->get($path, $query);
    }

    private function logFailure(string $path, Response $response): void
    {
        if (! $response->notFound()) {
            Log::warning('TMDB request failed.', ['path' => $path, 'status' => $response->status()]);
        }
    }
}
