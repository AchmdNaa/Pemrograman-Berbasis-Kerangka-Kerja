<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\EventModel;
use App\Services\TicketService;

/** Data E-Tickets (PRD 9.3): daftar tiket + status, dibatasi ke event yang boleh diakses */
class ETicketController extends BaseController
{
    public function index()
    {
        $b = (new TicketService())->baseQuery()
            ->select('c.checkin_time')
            ->join('check_ins c', 'c.e_ticket_id = t.id', 'left')
            ->orderBy('t.id', 'DESC');

        $eventId = (int) $this->request->getGet('event');
        $status  = (string) $this->request->getGet('status');
        if ($eventId) {
            $b->where('b.event_id', $eventId);
        }
        if (in_array($status, ['Valid', 'Used', 'Cancelled'], true)) {
            $b->where('t.status', $status);
        }
        if (($ids = $this->scopedEventIds()) !== null) {
            $b->whereIn('b.event_id', $ids ?: [0]);
        }

        return view('admin/etickets', [
            'title'   => 'Data E-Ticket',
            'tickets' => $b->get()->getResultArray(),
            'events'  => model(EventModel::class)->accessibleBy($this->userId(), $this->role())->findAll(),
            'eventId' => $eventId,
            'status'  => $status,
        ]);
    }
}
