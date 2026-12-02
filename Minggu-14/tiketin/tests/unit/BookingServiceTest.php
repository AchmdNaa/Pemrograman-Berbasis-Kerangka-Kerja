<?php

use App\Services\BookingService;
use CodeIgniter\Test\CIUnitTestCase;

/**
 * Unit test perhitungan harga (PRD 12.1 "Ticket: penghitungan stok dan harga").
 * Jalankan: vendor/bin/phpunit tests/unit/BookingServiceTest.php
 */
final class BookingServiceTest extends CIUnitTestCase
{
    public function testContohPrd(): void
    {
        // PRD 11.1: VIP Rp250.000 x 2 + admin Rp5.000 - diskon 0 = Rp505.000
        $r = BookingService::calculateTotal([['price' => '250000.00', 'quantity' => 2]], 5000);
        $this->assertSame(500000, $r['subtotal']);
        $this->assertSame(505000, $r['total']);
    }

    public function testMultiKategoriDanDiskon(): void
    {
        $r = BookingService::calculateTotal([
            ['price' => 50000, 'quantity' => 2],
            ['price' => 75000, 'quantity' => 1],
        ], 5000, 10000);
        $this->assertSame(175000, $r['subtotal']);
        $this->assertSame(170000, $r['total']);
    }

    public function testTotalTidakPernahNegatif(): void
    {
        $r = BookingService::calculateTotal([['price' => 10000, 'quantity' => 1]], 0, 50000);
        $this->assertSame(0, $r['total']);
    }
}
