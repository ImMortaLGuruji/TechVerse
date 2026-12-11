<?php

namespace App\Filters;

use App\Models\ApiTokenModel;
use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class ApiAuthFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        $authHeader = $request->getHeaderLine('Authorization');
        if (!preg_match('/^Bearer\s+(\S+)$/i', $authHeader, $matches)) {
            return service('response')
                ->setStatusCode(401)
                ->setJSON([
                    'status'  => 'error',
                    'message' => 'Missing or invalid Authorization Bearer token.',
                ]);
        }

        $tokenModel = new ApiTokenModel();
        $user = $tokenModel->findUserByToken($matches[1]);
        if (!$user) {
            return service('response')
                ->setStatusCode(401)
                ->setJSON([
                    'status'  => 'error',
                    'message' => 'Invalid or expired API token.',
                ]);
        }

        // Check role arguments if specified on route filter (e.g. apiauth:reporter,editor,admin)
        if (!empty($arguments) && !in_array($user['role'], $arguments, true)) {
            return service('response')
                ->setStatusCode(403)
                ->setJSON([
                    'status'  => 'error',
                    'message' => 'Forbidden: your role (' . $user['role'] . ') cannot perform this action.',
                ]);
        }

        // Attach authenticated user to request for controllers
        $request->apiUser = $user;
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        // Do nothing
    }
}
