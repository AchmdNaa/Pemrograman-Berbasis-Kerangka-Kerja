<?php

namespace App\Models;

use CodeIgniter\Model;

class EventOfficerModel extends Model
{
    protected $table         = 'event_officers';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    // $allowedFields = whitelist kolom yang boleh diisi lewat insert()/update().
    // Mencegah "mass assignment" (user nyelipin field lain, mis. role_id / status).
    protected $allowedFields = [
        'event_id',
        'officer_id',
        'assigned_at',
    ];
}
