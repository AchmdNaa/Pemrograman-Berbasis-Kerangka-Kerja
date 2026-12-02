<?php

namespace App\Models;

use CodeIgniter\Model;

class EventModel extends Model
{
    protected $table         = 'events';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    // $allowedFields = whitelist kolom yang boleh diisi lewat insert()/update().
    // Mencegah "mass assignment" (user nyelipin field lain, mis. role_id / status).
    protected $allowedFields = [
        'organizer_id',
        'category_id',
        'event_name',
        'slug',
        'description',
        'poster',
        'event_date',
        'start_time',
        'end_time',
        'venue',
        'address',
        'status',
    ];
    protected $useTimestamps = true;
    protected $useSoftDeletes = true; // delete() = arsipkan, data tetap ada untuk histori

    /** Event yang tampil ke publik: published & tanggalnya belum lewat */
    public function published(?string $keyword = null, ?int $categoryId = null)
    {
        $this->select('events.*, event_categories.category_name, (SELECT MIN(tc.price) FROM ticket_categories tc WHERE tc.event_id = events.id) AS min_price', false)
            ->join('event_categories', 'event_categories.id = events.category_id')
            ->where('events.status', 'published')
            ->where('events.event_date >=', date('Y-m-d'));

        if ($keyword) {
            // like() juga di-escape oleh Query Builder
            $this->groupStart()->like('events.event_name', $keyword)->orLike('events.venue', $keyword)->groupEnd();
        }
        if ($categoryId) {
            $this->where('events.category_id', $categoryId);
        }

        return $this->orderBy('events.event_date', 'ASC');
    }

    /**
     * Batasi query ke event yang boleh diakses user (otorisasi berbasis kepemilikan data).
     *  - admin     : semua event
     *  - organizer : event miliknya (organizer_id)
     *  - officer   : event yang ditugaskan (event_officers)
     */
    public function accessibleBy(int $userId, string $role)
    {
        $this->select('events.*, event_categories.category_name')
            ->join('event_categories', 'event_categories.id = events.category_id');

        if ($role === 'organizer') {
            $this->where('events.organizer_id', $userId);
        } elseif ($role === 'officer') {
            $this->join('event_officers eo', 'eo.event_id = events.id')->where('eo.officer_id', $userId);
        } elseif ($role !== 'admin') {
            $this->where('1 = 0', null, false); // role lain: tidak dapat apa-apa
        }

        return $this;
    }

    public function canAccess(int $eventId, int $userId, string $role): bool
    {
        return $this->accessibleBy($userId, $role)->where('events.id', $eventId)->countAllResults() > 0;
    }
}
