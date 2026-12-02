<?php

namespace App\Models;

use CodeIgniter\Model;

class EventCategoryModel extends Model
{
    protected $table         = 'event_categories';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    // $allowedFields = whitelist kolom yang boleh diisi lewat insert()/update().
    // Mencegah "mass assignment" (user nyelipin field lain, mis. role_id / status).
    protected $allowedFields = [
        'category_name',
        'description',
    ];
}
