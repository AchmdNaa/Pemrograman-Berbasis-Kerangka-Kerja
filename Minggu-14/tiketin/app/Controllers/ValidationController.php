<?php

namespace App\Controllers;

use App\Models\EventModel;
use App\Services\TicketService;

/** Check-in QR oleh Ticket Officer (FR-052 .. FR-060) */
class ValidationController extends BaseController
{
    public function index()
    {
        $events  = model(EventModel::class)->accessibleBy($this->userId(), $this->role())
            ->where('events.status', 'published')->orderBy('events.event_date')->findAll();
        $eventId = (int) ($this->request->getGet('event') ?: ($events[0]['id'] ?? 0));

        $history = db_connect()->table('check_ins c')
            ->select('c.checkin_time, t.ticket_code, t.attendee_name, tc.ticket_name, u.name AS officer')
            ->join('e_tickets t', 't.id = c.e_ticket_id')
            ->join('booking_items bi', 'bi.id = t.booking_item_id')
            ->join('bookings b', 'b.id = bi.booking_id')
            ->join('ticket_categories tc', 'tc.id = bi.ticket_category_id')
            ->join('users u', 'u.id = c.officer_id')
            ->where('b.event_id', $eventId)
            ->orderBy('c.id', 'DESC')->limit(20)->get()->getResultArray();

        return view('officer/checkin', ['title' => 'Check-in Tiket', 'events' => $events, 'eventId' => $eventId, 'history' => $history]);
    }

    /** Menerima token dari form manual atau dari scanner kamera (AJAX, JSON) */
    public function scan()
    {
        $eventId = (int) $this->request->getPost('event_id');
        $token   = (string) $this->request->getPost('token');

        // Officer hanya boleh check-in di event yang ditugaskan
        if (! model(EventModel::class)->canAccess($eventId, $this->userId(), $this->role())) {
            $result = ['ok' => false, 'message' => 'Anda tidak ditugaskan di event ini.'];
        } else {
            $result = (new TicketService())->checkIn($token, $eventId, $this->userId());
        }

        // Hanya kirim field yang perlu (jangan bocorkan qr_token / email ke response)
        $t      = $result['ticket'] ?? null;
        $public = [
            'ok'      => $result['ok'],
            'message' => $result['message'],
            'ticket'  => $t ? [
                'ticket_code'   => $t['ticket_code'],
                'attendee_name' => $t['attendee_name'],
                'ticket_name'   => $t['ticket_name'],
                'event_name'    => $t['event_name'],
                'status'        => $t['status'],
            ] : null,
        ];

        if ($this->request->isAJAX()) {
            // kirim CSRF hash baru karena token di-regenerate tiap request
            return $this->response->setJSON($public + ['csrf' => csrf_hash()]);
        }

        return redirect()->to('/officer/checkin?event=' . $eventId)->with('scan', $public);
    }
}
