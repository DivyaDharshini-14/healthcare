<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class ApiClient
{
    /**
     * Get backend API base URL
     */
    protected static function getBaseUrl(): string
    {
        return config('services.backend.url', 'http://127.0.0.1:8000/api');
    }

    /**
     * Make GET request to backend API
     *
     * @param string $endpoint
     * @param string|null $token
     * @return array
     * @throws \Exception
     */
    public static function get(string $endpoint, ?string $token = null): array
    {
        try {
            $response = Http::withHeaders([
                'Accept' => 'application/json',
            ])
            ->when($token, function ($request) use ($token) {
                return $request->withToken($token);
            })
            ->get(self::getBaseUrl() . $endpoint);

            if ($response->successful()) {
                return $response->json();
            }

            throw new \Exception($response->json()['message'] ?? 'API request failed', $response->status());
        } catch (\Exception $e) {
            Log::error('API GET Error', [
                'endpoint' => $endpoint,
                'error' => $e->getMessage(),
            ]);

            throw $e;
        }
    }

    /**
     * Make POST request to backend API
     *
     * @param string $endpoint
     * @param array $data
     * @param string|null $token
     * @return array
     * @throws \Exception
     */
    public static function post(string $endpoint, array $data = [], ?string $token = null): array
    {
        try {
            $response = Http::withHeaders([
                'Accept' => 'application/json',
                'Content-Type' => 'application/json',
            ])
            ->when($token, function ($request) use ($token) {
                return $request->withToken($token);
            })
            ->post(self::getBaseUrl() . $endpoint, $data);

            if ($response->successful()) {
                return $response->json();
            }

            $errorData = $response->json();
            $errorMessage = $errorData['message'] ?? 'API request failed';
            $errors = $errorData['errors'] ?? [];

            throw new \Exception($errorMessage, $response->status());
        } catch (\Exception $e) {
            Log::error('API POST Error', [
                'endpoint' => $endpoint,
                'error' => $e->getMessage(),
            ]);

            throw $e;
        }
    }

    /**
     * Make PUT request to backend API
     *
     * @param string $endpoint
     * @param array $data
     * @param string|null $token
     * @return array
     * @throws \Exception
     */
    public static function put(string $endpoint, array $data = [], ?string $token = null): array
    {
        try {
            $response = Http::withHeaders([
                'Accept' => 'application/json',
                'Content-Type' => 'application/json',
            ])
            ->when($token, function ($request) use ($token) {
                return $request->withToken($token);
            })
            ->put(self::getBaseUrl() . $endpoint, $data);

            if ($response->successful()) {
                return $response->json();
            }

            throw new \Exception($response->json()['message'] ?? 'API request failed', $response->status());
        } catch (\Exception $e) {
            Log::error('API PUT Error', [
                'endpoint' => $endpoint,
                'error' => $e->getMessage(),
            ]);

            throw $e;
        }
    }

    /**
     * Make DELETE request to backend API
     *
     * @param string $endpoint
     * @param string|null $token
     * @return array
     * @throws \Exception
     */
    public static function delete(string $endpoint, ?string $token = null): array
    {
        try {
            $response = Http::withHeaders([
                'Accept' => 'application/json',
            ])
            ->when($token, function ($request) use ($token) {
                return $request->withToken($token);
            })
            ->delete(self::getBaseUrl() . $endpoint);

            if ($response->successful()) {
                return $response->json();
            }

            throw new \Exception($response->json()['message'] ?? 'API request failed', $response->status());
        } catch (\Exception $e) {
            Log::error('API DELETE Error', [
                'endpoint' => $endpoint,
                'error' => $e->getMessage(),
            ]);

            throw $e;
        }
    }
}

