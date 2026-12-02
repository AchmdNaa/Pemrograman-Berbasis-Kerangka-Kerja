<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\EventModel;
use App\Models\TicketCategoryModel;
use CodeIgniter\Exceptions\PageNotFoundException;

/** Ticket Management (FR-018 .. FR-025) */
class TicketController extends BaseController
{
    private array $rules = [
        'ticket_name'   => 'required|max_length[100]',
        'price'         => 'required|decimal|greater_than_equal_to[0]',
        'quota'         => 'required|is_natural',
        'max_per_order' => 'required|is_natural_no_zero|less_than_equal_to[20]',
        'sale_start'    => 'permit_empty|valid_date',
        'sale_end'      => 'permit_empty|valid_date',
        'status'        => 'required|in_list[active,inactive]',
    ];

    private function guardEvent(int $eventId): void
    {
        if (! model(EventModel::class)->canAccess($eventId, $this->userId(), $this->role())) {
            throw PageNotFoundException::forPageNotFound();
        }
    }

    private function payload(): array
    {
        $v = $this->validator->getValidated();

        return [
            'ticket_name'   => $v['ticket_name'],
            'price'         => $v['price'],
            'quota'         => (int) $v['quota'],
            'max_per_order' => (int) $v['max_per_order'],
            'sale_start'    => ($v['sale_start'] ?? '') ? date('Y-m-d H:i:s', strtotime($v['sale_start'])) : null,
            'sale_end'      => ($v['sale_end'] ?? '') ? date('Y-m-d H:i:s', strtotime($v['sale_end'])) : null,
            'status'        => $v['status'],
        ];
    }

    public function create(int $eventId)
    {
        $this->guardEvent($eventId);
        if (! $this->validate($this->rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }
        model(TicketCategoryModel::class)->insert($this->payload() + ['event_id' => $eventId]);

        return redirect()->back()->with('success', 'Kategori tiket ditambahkan.');
    }

    public function update(int $id)
    {
        $ticket = model(TicketCategoryModel::class)->find($id) ?? throw PageNotFoundException::forPageNotFound();
        $this->guardEvent((int) $ticket['event_id']);

        if (! $this->validate($this->rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }
        $data = $this->payload();
        // Kuota tidak boleh lebih kecil dari tiket yang sudah dipesan/terjual
        if ($data['quota'] < $ticket['reserved_qty'] + $ticket['sold_qty']) {
            return redirect()->back()->with('error', 'Kuota tidak boleh kurang dari tiket yang sudah dipesan/terjual (' . ($ticket['reserved_qty'] + $ticket['sold_qty']) . ').');
        }
        model(TicketCategoryModel::class)->update($id, $data);

        return redirect()->back()->with('success', 'Kategori tiket diperbarui.');
    }
}
