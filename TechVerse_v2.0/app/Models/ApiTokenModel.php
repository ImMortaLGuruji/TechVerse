<?php

namespace App\Models;

use CodeIgniter\Model;

class ApiTokenModel extends Model
{
    protected $table            = 'api_tokens';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $protectFields    = true;
    protected $allowedFields    = ['user_id', 'token_hash', 'expires_at', 'created_at'];

    /**
     * Issue a new random Bearer token and store its SHA-256 hash.
     */
    public function issueToken(int $userId, int $ttlSeconds = 86400): string
    {
        $plainToken = bin2hex(random_bytes(32));
        $this->insert([
            'user_id'    => $userId,
            'token_hash' => hash('sha256', $plainToken),
            'expires_at' => date('Y-m-d H:i:s', time() + $ttlSeconds),
            'created_at' => date('Y-m-d H:i:s'),
        ]);
        return $plainToken;
    }

    /**
     * Validate a plain Bearer token and return the associated user row.
     */
    public function findUserByToken(string $plainToken): ?array
    {
        $hash = hash('sha256', $plainToken);
        $row = $this->select('api_tokens.*, users.id AS uid, users.name, users.email, users.role')
            ->join('users', 'users.id = api_tokens.user_id')
            ->where('api_tokens.token_hash', $hash)
            ->where('api_tokens.expires_at >', date('Y-m-d H:i:s'))
            ->first();

        if (!$row) {
            return null;
        }

        return [
            'id'    => (int) $row['uid'],
            'name'  => $row['name'],
            'email' => $row['email'],
            'role'  => $row['role'],
        ];
    }

    public function revokeToken(string $plainToken): void
    {
        $this->where('token_hash', hash('sha256', $plainToken))->delete();
    }
}
