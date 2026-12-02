<?php

namespace App\Models;

use CodeIgniter\Model;

/** Audit log aktivitas penting (NFR-015) */
class ActivityLogModel extends Model
{
    protected $table         = 'activity_logs';
    protected $returnType    = 'array';
    protected $allowedFields = ['user_id', 'activity', 'description', 'ip_address', 'created_at'];

    public function log(string $activity, string $description = '', ?int $userId = null): void
    {
        $this->insert([
            'user_id'     => $userId ?? session('user_id'),
            'activity'    => $activity,
            'description' => mb_substr($description, 0, 255),
            'ip_address'  => service('request')->getIPAddress(),
            'created_at'  => date('Y-m-d H:i:s'),
        ]);
    }
}
