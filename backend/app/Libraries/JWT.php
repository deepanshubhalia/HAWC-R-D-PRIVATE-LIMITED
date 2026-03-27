<?php

namespace App\Libraries;

class JWT
{
    private $secret;
    private $algorithm = 'HS256';

    public function __construct()
    {
        $this->secret = getenv('JWT_SECRET') ?: 'default-secret-key';
    }

    public function encode($payload)
    {
        $header = $this->base64UrlEncode(json_encode(['typ' => 'JWT', 'alg' => $this->algorithm]));
        $payload['iat'] = time();
        $payload['exp'] = time() + getenv('JWT_TIME_LIMIT');
        $payload = $this->base64UrlEncode(json_encode($payload));
        $signature = $this->base64UrlEncode(
            hash_hmac('sha256', "$header.$payload", $this->secret, true)
        );

        return "$header.$payload.$signature";
    }

    public function decode($token)
    {
        $parts = explode('.', $token);

        if (count($parts) !== 3) {
            return null;
        }

        list($header, $payload, $signature) = $parts;

        $expectedSignature = $this->base64UrlEncode(
            hash_hmac('sha256', "$header.$payload", $this->secret, true)
        );

        if ($signature !== $expectedSignature) {
            return null;
        }

        $decodedPayload = json_decode($this->base64UrlDecode($payload), true);

        if ($decodedPayload['exp'] < time()) {
            return null;
        }

        return $decodedPayload;
    }

    private function base64UrlEncode($data)
    {
        return rtrim(strtr(base64_encode($data), '+/', '-_'), '=');
    }

    private function base64UrlDecode($data)
    {
        $padding = 4 - (strlen($data) % 4);
        $data .= str_repeat('=', $padding);

        return base64_decode(strtr($data, '-_', '+/'));
    }
}
