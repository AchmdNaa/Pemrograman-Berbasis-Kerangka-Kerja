<?php

namespace App\Controllers;

use App\Models\EventCategoryModel;
use App\Models\EventModel;
use App\Models\TicketCategoryModel;
use CodeIgniter\Exceptions\PageNotFoundException;

/** Halaman publik daftar & detail event (FR-016, FR-017, FR-026) */
class EventController extends BaseController
{
    public function index()
    {
        $q   = trim((string) $this->request->getGet('q'));
        $cat = (int) $this->request->getGet('category');

        return view('events/index', [
            'title'      => 'Daftar Event',
            'events'     => model(EventModel::class)->published($q ?: null, $cat ?: null)->paginate(9),
            'pager'      => model(EventModel::class)->pager,
            'categories' => model(EventCategoryModel::class)->findAll(),
            'q'          => $q,
            'cat'        => $cat,
        ]);
    }

    public function show(string $slug)
    {
        $event = model(EventModel::class)->published()->where('events.slug', $slug)->first();
        if (! $event) {
            throw PageNotFoundException::forPageNotFound();
        }

        $tickets = model(TicketCategoryModel::class)
            ->select('*, (quota - reserved_qty - sold_qty) AS available')
            ->where(['event_id' => $event['id'], 'status' => 'active'])
            ->orderBy('price')->findAll();

        return view('events/show', ['title' => $event['event_name'], 'event' => $event, 'tickets' => $tickets]);
    }
}
