<?php

namespace App\Controllers;

use App\Models\BookingModel;
use App\Models\PaymentModel;
use App\Services\BookingService;
use App\Services\PaymentService;
use CodeIgniter\Exceptions\PageNotFoundException;
use RuntimeException;

/** Booking sisi customer (FR-026 .. FR-035) */
class BookingController extends BaseController
{
    public function index()
    {
        (new BookingService())->expireOverdue(); // lazy expire, jaga-jaga cron belum jalan

        return view('bookings/index', [
            'title'    => 'Riwayat Pemesanan',
            'bookings' => model(BookingModel::class)
                ->select('bookings.*, events.event_name, events.event_date')
                ->join('events', 'events.id = bookings.event_id')
                ->where('bookings.user_id', $this->userId())
                ->orderBy('bookings.id', 'DESC')->findAll(),
        ]);
    }

    public function store()
    {
        $rules = [
            'event_id'      => 'required|is_natural_no_zero',
            'contact_name'  => 'required|min_length[3]|max_length[100]',
            'contact_email' => 'required|valid_email|max_length[150]',
            'contact_phone' => 'permit_empty|regex_match[/^[0-9+\-\s]{8,20}$/]',
            'qty'           => 'required',
            'qty.*'         => 'permit_empty|is_natural|less_than_equal_to[20]',
        ];
        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $data = $this->validator->getValidated();

        try {
            $booking = (new BookingService())->create(
                $this->userId(),
                (int) $data['event_id'],
                (array) $this->request->getPost('qty'),
                ['name' => $data['contact_name'], 'email' => $data['contact_email'], 'phone' => $data['contact_phone'] ?? null]
            );
        } catch (RuntimeException $e) {
            return redirect()->back()->withInput()->with('error', $e->getMessage());
        }

        return redirect()->to('/customer/bookings/' . $booking['booking_code'])
            ->with('success', 'Booking dibuat. Selesaikan pembayaran sebelum batas waktu.');
    }

    public function show(string $code)
    {
        (new BookingService())->expireOverdue();

        // where user_id = user login -> cegah IDOR (lihat booking orang lain dengan ganti kode di URL)
        $booking = model(BookingModel::class)
            ->select('bookings.*, events.event_name, events.event_date, events.start_time, events.venue')
            ->join('events', 'events.id = bookings.event_id')
            ->where(['bookings.booking_code' => $code, 'bookings.user_id' => $this->userId()])
            ->first();
        if (! $booking) {
            throw PageNotFoundException::forPageNotFound();
        }

        $items = db_connect()->table('booking_items bi')
            ->select('bi.*, tc.ticket_name')
            ->join('ticket_categories tc', 'tc.id = bi.ticket_category_id')
            ->where('bi.booking_id', $booking['id'])->get()->getResultArray();

        return view('bookings/show', [
            'title'    => 'Booking ' . $code,
            'booking'  => $booking,
            'items'    => $items,
            'payments' => model(PaymentModel::class)->where('booking_id', $booking['id'])->orderBy('id', 'DESC')->findAll(),
            'methods'  => PaymentService::METHODS,
        ]);
    }

    public function cancel(string $code)
    {
        $booking = model(BookingModel::class)->where(['booking_code' => $code, 'user_id' => $this->userId()])->first();
        if ($booking && (new BookingService())->cancel((int) $booking['id'], $this->userId())) {
            return redirect()->to('/customer/bookings')->with('success', 'Booking dibatalkan, stok tiket dikembalikan.');
        }

        return redirect()->back()->with('error', 'Booking tidak bisa dibatalkan.');
    }
}
