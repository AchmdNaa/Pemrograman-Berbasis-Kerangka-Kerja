<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\MasterDataRequest;
use App\Support\MasterData;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\View\View;

/**
 * CRUD generik untuk 7 data master (A3). Perilaku tiap jenis data diatur oleh App\Support\MasterData.
 */
class MasterDataController extends Controller
{
    public function index(Request $request, string $resource): View
    {
        $cfg = MasterData::get($resource);
        $q = $request->string('q')->limit(100)->toString();
        $model = $cfg['model'];

        $items = $model::query()
            ->withCount(array_keys($cfg['counts'] ?? []))
            ->when($q, fn ($w) => $w->where(function ($x) use ($cfg, $q) {
                foreach ($cfg['search'] as $col) {
                    $x->orWhere($col, 'like', "%{$q}%");
                }
            }))
            ->orderBy('name')->paginate(15)->withQueryString();

        return view('admin.master.index', ['cfg' => $cfg, 'items' => $items, 'q' => $q, 'menu' => MasterData::all()]);
    }

    public function create(string $resource): View
    {
        $cfg = MasterData::get($resource);

        return view('admin.master.form', ['cfg' => $cfg, 'item' => new $cfg['model'](), 'links' => [], 'menu' => MasterData::all()]);
    }

    public function store(MasterDataRequest $request, string $resource): RedirectResponse
    {
        $cfg = MasterData::get($resource);
        $error = $this->consistency($cfg, $request->validated());
        if ($error) {
            return back()->withInput()->withErrors($error);
        }

        DB::transaction(function () use ($cfg, $request) {
            $item = $cfg['model']::create($this->data($cfg, $request->validated()));
            $this->syncPivot($cfg, $item, $request->validated());
        });

        return redirect()->route('admin.master.index', $resource)->with('success', "{$cfg['label']} berhasil ditambahkan.");
    }

    public function edit(string $resource, int $id): View
    {
        $cfg = MasterData::get($resource);
        $item = $cfg['model']::findOrFail($id);
        $links = [];
        if ($p = $cfg['pivot'] ?? null) {
            $links = $item->{$p['relation']}()->get()->map(function ($rel) use ($p) {
                $row = ['id' => $rel->id];
                foreach (array_keys($p['extra'] ?? []) as $col) {
                    $row[$col] = $rel->pivot->{$col};
                }

                return $row;
            })->all();
        }

        return view('admin.master.form', ['cfg' => $cfg, 'item' => $item, 'links' => $links, 'menu' => MasterData::all()]);
    }

    public function update(MasterDataRequest $request, string $resource, int $id): RedirectResponse
    {
        $cfg = MasterData::get($resource);
        $item = $cfg['model']::findOrFail($id);
        $error = $this->consistency($cfg, $request->validated());
        if ($error) {
            return back()->withInput()->withErrors($error);
        }

        DB::transaction(function () use ($cfg, $item, $request) {
            $item->update($this->data($cfg, $request->validated()));
            $this->syncPivot($cfg, $item, $request->validated());
        });

        return redirect()->route('admin.master.index', $resource)->with('success', "{$cfg['label']} berhasil diperbarui.");
    }

    public function destroy(string $resource, int $id): RedirectResponse
    {
        $cfg = MasterData::get($resource);
        $item = $cfg['model']::withCount(array_keys($cfg['counts'] ?? []))->findOrFail($id);

        // Cegah penghapusan data master yang masih dipakai (integritas data)
        foreach ($cfg['guard'] ?? array_keys($cfg['counts'] ?? []) as $rel) {
            if ($rel === 'skills') {
                continue; // relasi pivot ikut terhapus (cascade), tidak menghalangi
            }
            $count = $item->{Str::snake($rel) . '_count'};
            if ($count > 0) {
                return back()->with('error', "\"{$item->name}\" masih dipakai oleh {$count} " . strtolower($cfg['counts'][$rel]) . ' dan tidak dapat dihapus.');
            }
        }
        $item->delete();

        return back()->with('success', "{$cfg['label']} \"{$item->name}\" berhasil dihapus.");
    }

    private function data(array $cfg, array $validated): array
    {
        $data = array_intersect_key($validated, $cfg['fields']);
        if ($cfg['slug'] ?? false) {
            $data['slug'] = MasterData::slug($data['name']);
        }

        return $data;
    }

    private function syncPivot(array $cfg, $item, array $validated): void
    {
        if (! ($p = $cfg['pivot'] ?? null)) {
            return;
        }
        $sync = collect($validated['links'] ?? [])->mapWithKeys(fn ($row) => [
            $row['id'] => collect($p['extra'] ?? [])->keys()->mapWithKeys(fn ($col) => [$col => $row[$col]])->all(),
        ])->all();
        $item->{$p['relation']}()->sync($sync);
    }

    /** Aturan lintas field yang tidak bisa diungkapkan dengan rule sederhana. */
    private function consistency(array $cfg, array $v): ?array
    {
        if (($cfg['consistency'] ?? false) && isset($v['type'], $v['category'])) {
            if ($v['type'] === 'soft' && $v['category'] !== 'soft') {
                return ['category' => 'Soft skill harus berkategori "Soft skill".'];
            }
            if ($v['type'] === 'hard' && $v['category'] === 'soft') {
                return ['category' => 'Hard skill tidak boleh berkategori "Soft skill".'];
            }
        }

        return null;
    }
}
