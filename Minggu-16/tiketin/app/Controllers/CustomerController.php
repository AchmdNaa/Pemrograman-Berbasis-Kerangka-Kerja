<?php

namespace App\Controllers;

use App\Models\BookingModel;
use App\Services\TicketService;

class CustomerController extends BaseController
{
    public function index()
    {
        $bookings = model(BookingModel::class)
            ->select('bookings.*, events.event_name')
            ->join('events', 'events.id = bookings.event_id')
            ->where('bookings.user_id', $this->userId())
            ->orderBy('bookings.id', 'DESC')->findAll(5);

        $tickets = (new TicketService())->forUser($this->userId());

        return view('customer/dashboard', [
            'title'    => 'Dashboard',
            'bookings' => $bookings,
            'tickets'  => array_slice($tickets, 0, 5),
            'valid'    => count(array_filter($tickets, static fn ($t) => $t['status'] === 'Valid')),
        ]);
    }
}
