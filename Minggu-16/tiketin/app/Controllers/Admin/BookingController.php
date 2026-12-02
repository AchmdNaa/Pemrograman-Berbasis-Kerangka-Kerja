<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;

/** Daftar booking & pembayaran untuk admin/organizer (dibatasi ke event miliknya) */
class BookingController extends BaseController
{
    public function index()
    {
        $b = db_connect()->table('bookings b')
            ->select('b.*, e.event_name, u.name AS user_name')
            ->join('events e', 'e.id = b.event_id')
            ->join('users u', 'u.id = b.user_id')
            ->orderBy('b.id', 'DESC');
        $status = (string) $this->request->getGet('status');
        if (in_array($status, ['Pending', 'Paid', 'Expired', 'Cancelled', 'Refunded'], true)) {
            $b->where('b.status', $status);
        }
        if (($ids = $this->scopedEventIds()) !== null) {
            $b->whereIn('b.event_id', $ids ?: [0]);
        }

        return view('admin/bookings', ['title' => 'Data Booking', 'bookings' => $b->get()->getResultArray(), 'status' => $status]);
    }

    public function payments()
    {
        $b = db_connect()->table('payments p')
            ->select('p.*, b.booking_code, e.event_name')
            ->join('bookings b', 'b.id = p.booking_id')
            ->join('events e', 'e.id = b.event_id')
            ->orderBy('p.id', 'DESC');
        if (($ids = $this->scopedEventIds()) !== null) {
            $b->whereIn('b.event_id', $ids ?: [0]);
        }

        return view('admin/payments', ['title' => 'Data Pembayaran', 'payments' => $b->get()->getResultArray()]);
    }
}
