<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\EventModel;
use App\Services\BookingService;
use App\Services\PaymentService;
use RuntimeException;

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

    /** Ambil event_id dari booking/payment lalu pastikan user berhak atas event itu */
    private function guardEvent(int $eventId): bool
    {
        return model(EventModel::class)->canAccess($eventId, $this->userId(), $this->role());
    }

    /** Verifikasi pembayaran manual (matriks PRD: Admin & Organizer*) */
    public function verifyPayment(int $paymentId)
    {
        $row = db_connect()->table('payments p')->select('p.id, b.event_id')
            ->join('bookings b', 'b.id = p.booking_id')->where('p.id', $paymentId)->get()->getRowArray();
        if (! $row || ! $this->guardEvent((int) $row['event_id'])) {
            return redirect()->back()->with('error', 'Pembayaran tidak ditemukan.');
        }
        $approve = $this->request->getPost('action') === 'approve';
        $result  = (new PaymentService())->verifyManual($paymentId, $approve, $this->userId());

        $msg = match ($result['status']) {
            'paid'                => 'Pembayaran diverifikasi, e-ticket terbit.',
            'failed'              => 'Pembayaran ditolak.',
            'booking_not_payable' => 'Booking sudah kedaluwarsa/dibatalkan, pembayaran tidak bisa diverifikasi.',
            'amount_mismatch'     => 'Nominal tidak cocok.',
            default               => 'Pembayaran tidak bisa diproses (' . $result['status'] . ').',
        };

        return redirect()->back()->with(in_array($result['status'], ['paid', 'failed'], true) ? 'success' : 'error', $msg);
    }

    /** Refund booking lunas -> Refunded, tiket Cancelled, stok kembali */
    public function refund(int $bookingId)
    {
        $booking = db_connect()->table('bookings')->where('id', $bookingId)->get()->getRowArray();
        if (! $booking || ! $this->guardEvent((int) $booking['event_id'])) {
            return redirect()->back()->with('error', 'Booking tidak ditemukan.');
        }

        try {
            $ok = (new BookingService())->refund($bookingId, $this->userId());
        } catch (RuntimeException $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }

        return redirect()->back()->with($ok ? 'success' : 'error', $ok ? 'Booking di-refund, tiket dibatalkan.' : 'Hanya booking Paid yang bisa di-refund.');
    }
}
