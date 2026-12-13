<?php

namespace App\Models;

use CodeIgniter\Model;

class RefreshTokenModel extends Model
{
    protected $table            = 'refresh_tokens';
    protected $primaryKey       = 'id';
    protected $useTimestamps    = true;
    protected $returnType       = 'array';

    protected $allowedFields    = [
        'user_id',
        'token_hash',
        'revoked_at',
        'grace_until',
        'expires_at',
    ];

    public function findValidToken(string $tokenPlain)
    {
        $hash = hash('sha256', $tokenPlain);
        $now  = date('Y-m-d H:i:s');

        return $this->where('token_hash', $hash)
            ->groupStart()
                ->groupStart()
                    ->where('revoked_at', null)
                    ->where('expires_at >=', $now)
                ->groupEnd()
                ->orGroupStart()
                    ->where('revoked_at IS NOT NULL', null, false)
                    ->where('grace_until >=', $now)
                ->groupEnd()
            ->groupEnd()
            ->first();
    }
}
