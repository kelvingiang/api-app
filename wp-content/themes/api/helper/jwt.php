<?php

function base64url_encode($data)
{
    return rtrim(strtr(base64_encode($data), '+/', '-_'), '=');
}

function base64url_decode($data)
{
    return base64_decode(strtr($data, '-_', '+/'));
}

function jwt_encode(array $payload)
{
    $header = ['typ' => 'JWT', 'alg' => 'HS256'];

    $payload['iat'] = time();
    $payload['exp'] = time() + JWT_EXPIRE_TIME;

    $segments = [
        base64url_encode(json_encode($header)),
        base64url_encode(json_encode($payload)),
    ];

    $signing_input = implode('.', $segments);

    $signature = hash_hmac('sha256', $signing_input, JWT_SECRET_KEY, true);
    $segments[] = base64url_encode($signature);

    return implode('.', $segments);
}

function jwt_decode($jwt)
{
    $parts = explode('.', $jwt);
    if (count($parts) !== 3) return false;

    [$header, $payload, $signature] = $parts;

    $valid_signature = base64url_encode(
        hash_hmac('sha256', "$header.$payload", JWT_SECRET_KEY, true)
    );

    if (!hash_equals($valid_signature, $signature)) {
        return false;
    }

    $payload = json_decode(base64url_decode($payload), true);

    if (!$payload || ($payload['exp'] ?? 0) < time()) {
        return false;
    }

    return $payload;
}
