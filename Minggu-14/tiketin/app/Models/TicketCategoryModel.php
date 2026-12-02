<?php

namespace App\Models;

use CodeIgniter\Model;

class TicketCategoryModel extends Model
{
    protected $table         = 'ticket_categories';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    // $allowedFields = whitelist kolom yang boleh diisi lewat insert()/update().
    // Mencegah "mass assignment" (user nyelipin field lain, mis. role_id / status).
    protected $allowedFields = [
        'event_id',
        'ticket_name',
        'price',
        'quota',
        'max_per_order',
        'sale_start',
        'sale_end',
        'status',
    ];
    protected $useTimestamps = true;
}
