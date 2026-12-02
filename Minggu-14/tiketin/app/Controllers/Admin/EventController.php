<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\ActivityLogModel;
use App\Models\EventCategoryModel;
use App\Models\EventModel;
use App\Models\EventOfficerModel;
use App\Models\TicketCategoryModel;
use App\Models\UserModel;
use CodeIgniter\Exceptions\PageNotFoundException;

/** Event Management (FR-008 .. FR-015). Organizer hanya event miliknya. */
class EventController extends BaseController
{
    private function rules(): array
    {
        return [
            'event_name'  => 'required|min_length[3]|max_length[150]',
            'category_id' => 'required|is_not_unique[event_categories.id]',
            'description' => 'permit_empty|max_length[5000]',
            'event_date'  => 'required|valid_date[Y-m-d]',
            'start_time'  => 'required|regex_match[/^\d{2}:\d{2}(:\d{2})?$/]',
            'end_time'    => 'permit_empty|regex_match[/^\d{2}:\d{2}(:\d{2})?$/]',
            'venue'       => 'required|max_length[150]',
            'address'     => 'permit_empty|max_length[255]',
            'status'      => 'required|in_list[draft,published,archived]',
        ];
    }

    /**
     * Validasi file poster TERPISAH dari rules form.
     *
     * Kenapa? Versi awal pakai 'if_exist|is_image[poster]|...' di rules utama, dan ternyata
     * file .php LOLOS: if_exist mengecek data POST, sedangkan file ada di $_FILES, jadi semua
     * rule di belakangnya dilewati. Pelajaran: selalu TES validasi upload dengan file jahat.
     */
    private function posterIsInvalid(): bool
    {
        $file = $this->request->getFile('poster');
        if (! $file || $file->getError() === UPLOAD_ERR_NO_FILE) {
            return false; // poster opsional
        }

        return ! $this->validate([
            // is_image = cek isi file benar-benar gambar; mime_in = MIME hasil deteksi server (finfo),
            // bukan Content-Type kiriman browser yang bisa dipalsukan
            'poster' => 'uploaded[poster]|is_image[poster]|mime_in[poster,image/jpeg,image/png,image/webp]|ext_in[poster,jpg,jpeg,png,webp]|max_size[poster,2048]',
        ]);
    }

    /** Ambil event + pastikan user berhak (admin semua, organizer miliknya) */
    private function findOwned(int $id): array
    {
        $event = model(EventModel::class)->accessibleBy($this->userId(), $this->role())->where('events.id', $id)->first();
        if (! $event) {
            throw PageNotFoundException::forPageNotFound(); // 404, bukan 403 -> tidak bocorkan keberadaan data
        }

        return $event;
    }

    public function index()
    {
        return view('admin/events/index', [
            'title'  => 'Kelola Event',
            'events' => model(EventModel::class)->accessibleBy($this->userId(), $this->role())->orderBy('events.event_date', 'DESC')->findAll(),
        ]);
    }

    public function new()
    {
        return view('admin/events/form', ['title' => 'Tambah Event', 'event' => null, 'categories' => model(EventCategoryModel::class)->findAll()]);
    }

    public function create()
    {
        if ($this->posterIsInvalid() || ! $this->validate($this->rules())) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }
        $data                 = $this->payload();
        $data['organizer_id'] = $this->userId(); // pemilik = user login (admin pun tercatat sebagai pembuat)
        $data['slug']         = $this->uniqueSlug($data['event_name']);
        $data['poster']       = $this->storePoster();

        $id = model(EventModel::class)->insert($data);
        model(ActivityLogModel::class)->log('event.create', "Event #{$id} {$data['event_name']}");

        return redirect()->to("/admin/events/{$id}/manage")->with('success', 'Event dibuat. Sekarang tambahkan kategori tiket.');
    }

    public function edit(int $id)
    {
        return view('admin/events/form', ['title' => 'Edit Event', 'event' => $this->findOwned($id), 'categories' => model(EventCategoryModel::class)->findAll()]);
    }

    public function update(int $id)
    {
        $event = $this->findOwned($id);
        if ($this->posterIsInvalid() || ! $this->validate($this->rules())) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }
        $data = $this->payload();
        if ($poster = $this->storePoster()) {
            $data['poster'] = $poster;
            $this->deletePoster($event['poster']);
        }
        model(EventModel::class)->update($id, $data);
        model(ActivityLogModel::class)->log('event.update', "Event #{$id}");

        return redirect()->to('/admin/events')->with('success', 'Event diperbarui.');
    }

    /** "Hapus" = soft delete / arsip, data booking & laporan tetap aman (FR-010) */
    public function delete(int $id)
    {
        $this->findOwned($id);
        model(EventModel::class)->update($id, ['status' => 'archived']);
        model(EventModel::class)->delete($id);
        model(ActivityLogModel::class)->log('event.archive', "Event #{$id}");

        return redirect()->to('/admin/events')->with('success', 'Event diarsipkan.');
    }

    /** Halaman kelola kategori tiket + petugas untuk 1 event */
    public function manage(int $id)
    {
        $event = $this->findOwned($id);

        return view('admin/events/manage', [
            'title'    => 'Kelola ' . $event['event_name'],
            'event'    => $event,
            'tickets'  => model(TicketCategoryModel::class)->select('*, (quota - reserved_qty - sold_qty) AS available')->where('event_id', $id)->findAll(),
            'officers' => model(UserModel::class)->withRole()->where('roles.role_name', 'officer')->where('users.status', 'active')->findAll(),
            'assigned' => array_column(model(EventOfficerModel::class)->where('event_id', $id)->findAll(), 'officer_id'),
        ]);
    }

    public function assignOfficers(int $id)
    {
        $this->findOwned($id);
        $officerIds = array_map('intval', (array) $this->request->getPost('officers'));

        // Validasi: ID yang dikirim benar-benar user ber-role officer
        $valid = $officerIds ? array_column(
            model(UserModel::class)->withRole()->where('roles.role_name', 'officer')->whereIn('users.id', $officerIds)->findAll(),
            'id'
        ) : [];

        $db = db_connect();
        $db->transStart();
        $db->table('event_officers')->where('event_id', $id)->delete();
        foreach ($valid as $oid) {
            $db->table('event_officers')->insert(['event_id' => $id, 'officer_id' => $oid, 'assigned_at' => date('Y-m-d H:i:s')]);
        }
        $db->transComplete();

        return redirect()->back()->with('success', 'Petugas diperbarui.');
    }

    private function payload(): array
    {
        $v = $this->validator->getValidated();

        return [
            'event_name'  => $v['event_name'],
            'category_id' => (int) $v['category_id'],
            'description' => $v['description'] ?? null,
            'event_date'  => $v['event_date'],
            'start_time'  => $v['start_time'],
            'end_time'    => ($v['end_time'] ?? '') ?: null,
            'venue'       => $v['venue'],
            'address'     => $v['address'] ?? null,
            'status'      => $v['status'],
        ];
    }

    private function storePoster(): ?string
    {
        $file = $this->request->getFile('poster');
        if (! $file || ! $file->isValid() || $file->hasMoved()) {
            return null;
        }
        // Ekstensi ditentukan dari MIME hasil deteksi server lewat whitelist,
        // BUKAN dari nama file user / getRandomName() (yang bisa menghasilkan ".php").
        $ext = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'][$file->getMimeType()] ?? null;
        if ($ext === null) {
            return null;
        }
        // Nama acak -> nama asli user (bisa "shell.php.jpg" / path traversal) tidak dipakai
        $name = bin2hex(random_bytes(16)) . '.' . $ext;
        $file->move(FCPATH . 'uploads/posters', $name);

        return $name;
    }

    private function deletePoster(?string $name): void
    {
        if ($name && is_file($path = FCPATH . 'uploads/posters/' . basename($name))) {
            @unlink($path);
        }
    }

    private function uniqueSlug(string $name): string
    {
        helper('text');
        $base = url_title($name, '-', true) ?: 'event';
        $slug = $base;
        $i    = 2;
        while (model(EventModel::class)->withDeleted()->where('slug', $slug)->countAllResults() > 0) {
            $slug = $base . '-' . $i++;
        }

        return $slug;
    }
}
