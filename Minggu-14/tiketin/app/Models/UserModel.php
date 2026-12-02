<?php

namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table         = 'users';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    // $allowedFields = whitelist kolom yang boleh diisi lewat insert()/update().
    // Mencegah "mass assignment" (user nyelipin field lain, mis. role_id / status).
    protected $allowedFields = [
        'role_id',
        'name',
        'email',
        'password',
        'phone',
        'status',
        'reset_token_hash',
        'reset_expires_at',
    ];
    protected $useTimestamps = true;

    /** Ambil user + nama role (JOIN). Query Builder otomatis escape parameter -> aman dari SQL injection */
    public function findWithRole(string $email): ?array
    {
        return $this->select('users.*, roles.role_name')
            ->join('roles', 'roles.id = users.role_id')
            ->where('users.email', $email)
            ->first();
    }

    public function withRole()
    {
        return $this->select('users.*, roles.role_name')->join('roles', 'roles.id = users.role_id');
    }
}
