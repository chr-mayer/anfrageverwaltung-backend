<?php

namespace App\Libraries;

use Firebase\JWT\JWT;
use Firebase\JWT\Key;
use CodeIgniter\Shield\Entities\User;

class JwtService
{
    protected string $secret;
    protected string $issuer;
    protected string $audience;
    protected int $expiration;

    public function __construct()
    {
        $config          = config('App');
        $this->secret    = getenv('JWT_SECRET') ?: 'change-me';
        $this->issuer    = getenv('JWT_ISS') ?: $config->baseURL;
        $this->audience  = getenv('JWT_AUD') ?: $config->baseURL;
        $this->expiration = (int) (getenv('JWT_EXPIRATION') ?: 900);
    }

    public function generateAccessToken(User $user): string
    {
        $now   = time();
        $exp   = $now + $this->expiration;

        $payload = [
            'sub'   => (string) $user->id,
            'email' => $user->email,
            'iat'   => $now,
            'nbf'   => $now,
            'exp'   => $exp,
            'iss'   => $this->issuer,
            'aud'   => $this->audience,
            'roles' => $user->getGroups(), // je nach Shield-Konfig
        ];

        // typ: JWT im Header
        $headers = [
            'typ' => 'JWT',
            'alg' => 'HS256',
        ];

        return JWT::encode($payload, $this->secret, 'HS256', null, $headers);
    }

    public function validateToken(string $jwt): ?array
    {
        try {
            $decoded = JWT::decode($jwt, new Key($this->secret, 'HS256'));
            return (array) $decoded;
        } catch (\Throwable $e) {
            return null;
        }
    }
}
