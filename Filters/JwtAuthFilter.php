<?php

namespace App\Filters;

use App\Libraries\JwtService;
use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\Shield\Models\UserModel;

class JwtAuthFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        $authHeader = $request->getHeaderLine('Authorization');

        if (! str_starts_with($authHeader, 'Bearer ')) {
            return service('response')
                ->setStatusCode(401)
                ->setJSON(['message' => 'Missing or invalid Authorization header']);
        }

        $token      = substr($authHeader, 7);
        $jwtService = new JwtService();
        $claims     = $jwtService->validateToken($token);

        if ($claims === null) {
            return service('response')
                ->setStatusCode(401)
                ->setJSON(['message' => 'Invalid or expired token']);
        }

        $user = (new UserModel())->find($claims['sub'] ?? 0);
        if (! $user) {
            return service('response')
                ->setStatusCode(401)
                ->setJSON(['message' => 'User not found']);
        }

        // KEIN service('authentication')->setUser() mehr

        // User & Claims am Request hinterlegen
        $request->user      = $user;
        $request->jwtClaims = $claims;

        return null;
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        // nichts
    }
}
