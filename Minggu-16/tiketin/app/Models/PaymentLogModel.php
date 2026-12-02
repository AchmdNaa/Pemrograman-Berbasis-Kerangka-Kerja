<?php

namespace App\Models;

use CodeIgniter\Model;

class PaymentLogModel extends Model
{
    protected $table         = 'payment_logs';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    // $allowedFields = whitelist kolom yang boleh diisi lewat insert()/update().
    // Mencegah "mass assignment" (user nyelipin field lain, mis. role_id / status).
    protected $allowedFields = [
        'payment_id',
        'gateway_event_id',
        'payload',
        'signature_valid',
        'processed_at',
    ];
}
