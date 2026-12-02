<?php

namespace App\Models;

use CodeIgniter\Model;

class ETicketModel extends Model
{
    protected $table         = 'e_tickets';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    // $allowedFields = whitelist kolom yang boleh diisi lewat insert()/update().
    // Mencegah "mass assignment" (user nyelipin field lain, mis. role_id / status).
    protected $allowedFields = [
        'booking_item_id',
        'ticket_code',
        'attendee_name',
        'attendee_email',
        'qr_token',
        'status',
        'issued_at',
    ];
}
