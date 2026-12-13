<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

/**
 * Adds the current CSRF token to JSON responses so the client can stay in sync
 * when the server rotates the token (e.g. after each validation).
 */
class InjectCsrfTokenFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        $contentType = $response->getHeaderLine('Content-Type');
        if (strpos($contentType, 'application/json') === false) {
            return $response;
        }

        $body = $response->getBody();
        if ($body === null || $body === '') {
            return $response;
        }

        $data = json_decode($body, true);
        if (! is_array($data)) {
            return $response;
        }

        $data['csrf_token'] = csrf_hash();
        $response->setBody(json_encode($data));

        return $response;
    }
}
