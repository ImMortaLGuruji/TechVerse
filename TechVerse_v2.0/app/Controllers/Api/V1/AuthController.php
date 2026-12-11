<?php

namespace App\Controllers\Api\V1;

use App\Models\ApiTokenModel;
use App\Models\UserModel;
use CodeIgniter\RESTful\ResourceController;

class AuthController extends ResourceController
{
    protected $format = 'json';

    public function login()
    {
        $payload = $this->request->getJSON(true) ?? $this->request->getPost();
        $email = trim((string) ($payload['email'] ?? ''));
        $password = (string) ($payload['password'] ?? '');

        if (empty($email) || empty($password)) {
            return $this->failValidationErrors([
                'email'    => empty($email) ? 'Email is required.' : null,
                'password' => empty($password) ? 'Password is required.' : null,
            ]);
        }

        $userModel = new UserModel();
        $user = $userModel->findByEmail($email);

        if (!$user || !password_verify($password, $user['password_hash'])) {
            return $this->failUnauthorized('Invalid email or password.');
        }

        $tokenModel = new ApiTokenModel();
        $token = $tokenModel->issueToken((int) $user['id'], 86400);

        return $this->respond([
            'status'     => 'ok',
            'token'      => $token,
            'token_type' => 'Bearer',
            'expires_in' => 86400,
            'user'       => [
                'id'    => (int) $user['id'],
                'name'  => $user['name'],
                'email' => $user['email'],
                'role'  => $user['role'],
            ],
        ], 200);
    }

    public function logout()
    {
        $authHeader = $this->request->getHeaderLine('Authorization');
        if (preg_match('/^Bearer\s+(\S+)$/i', $authHeader, $matches)) {
            (new ApiTokenModel())->revokeToken($matches[1]);
        }

        return $this->respond([
            'status'  => 'ok',
            'message' => 'Token revoked.',
        ], 200);
    }

    public function me()
    {
        return $this->respond([
            'status' => 'ok',
            'user'   => $this->request->apiUser ?? null,
        ], 200);
    }
}
