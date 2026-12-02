<?php

namespace App\Commands;

use App\Services\BookingService;
use CodeIgniter\CLI\BaseCommand;
use CodeIgniter\CLI\CLI;

/**
 * php spark bookings:expire
 * Pasang di cron tiap menit:  * * * * * cd /path/tiketin && php spark bookings:expire
 */
class ExpireBookings extends BaseCommand
{
    protected $group       = 'Tiketin';
    protected $name        = 'bookings:expire';
    protected $description = 'Expire booking Pending yang lewat batas bayar dan lepas stok reserved.';

    public function run(array $params)
    {
        $n = (new BookingService())->expireOverdue();
        CLI::write("{$n} booking di-expire.", 'green');
    }
}
