<?php

namespace App\Models;

use CodeIgniter\Model;

class BookingModel extends Model
{
    protected $table         = 'bookings';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    // $allowedFields = whitelist kolom yang boleh diisi lewat insert()/update().
    // Mencegah "mass assignment" (user nyelipin field lain, mis. role_id / status).
    protected $allowedFields = [
        'booking_code',
        'user_id',
        'event_id',
        'booking_date',
        'contact_name',
        'contact_email',
        'contact_phone',
        'subtotal',
        'admin_fee',
        'discount',
        'total_amount',
        'status',
        'expired_at',
    ];
    protected $useTimestamps = true;
}
