<?php

namespace App\Services;

class JwtService
{
    private string $key;

    public function __construct()
    {
        $this->key = config('app.key');
    }

    public function encode(array $payload): string
    {
        $header = json_encode(['alg' => 'HS256', 'typ' => 'JWT']);

        $base64UrlHeader = $this->base64UrlEncode($header);
        $base64UrlPayload = $this->base64UrlEncode(json_encode($payload));

        $signature = hash_hmac('sha256', $base64UrlHeader.'.'.$base64UrlPayload, $this->key, true);
        $base64UrlSignature = $this->base64UrlEncode($signature);

        return $base64UrlHeader.'.'.$base64UrlPayload.'.'.$base64UrlSignature;
    }

    public function decode(string $jwt): ?array
    {
        $tokenParts = explode('.', $jwt);
        if (count($tokenParts) !== 3) {
            return null;
        }

        [$base64UrlHeader, $base64UrlPayload, $base64UrlSignature] = $tokenParts;

        $signature = hash_hmac('sha256', $base64UrlHeader.'.'.$base64UrlPayload, $this->key, true);
        $validSignature = $this->base64UrlEncode($signature);

        if (! hash_equals($validSignature, $base64UrlSignature)) {
            return null;
        }

        $payload = json_decode(base64_decode(str_replace(['-', '_'], ['+', '/'], $base64UrlPayload)), true);

        if (isset($payload['exp']) && time() >= $payload['exp']) {
            return null;
        }

        return $payload;
    }

    private function base64UrlEncode(string $data): string
    {
        return str_replace(['+', '/', '='], ['-', '_', ''], base64_encode($data));
    }
}
