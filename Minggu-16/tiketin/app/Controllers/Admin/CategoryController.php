<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\ActivityLogModel;
use App\Models\EventCategoryModel;
use App\Models\EventModel;
use CodeIgniter\Exceptions\PageNotFoundException;

/** Event Categories (PRD 9.3, FR-012): tabel + form kategori. Admin only. */
class CategoryController extends BaseController
{
    private array $rules = [
        'category_name' => 'required|min_length[3]|max_length[100]',
        'description'   => 'permit_empty|max_length[255]',
    ];

    public function index()
    {
        $categories = model(EventCategoryModel::class)
            ->select('event_categories.*, (SELECT COUNT(*) FROM events e WHERE e.category_id = event_categories.id AND e.deleted_at IS NULL) AS total_events')
            ->orderBy('category_name')->findAll();

        return view('admin/categories/index', ['title' => 'Kategori Event', 'categories' => $categories]);
    }

    public function create()
    {
        if (! $this->validate($this->rules + ['category_name' => $this->rules['category_name'] . '|is_unique[event_categories.category_name]'])) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }
        $v = $this->validator->getValidated();
        model(EventCategoryModel::class)->insert(['category_name' => $v['category_name'], 'description' => $v['description'] ?? null]);
        cache()->delete('nav_categories');
        model(ActivityLogModel::class)->log('category.create', $v['category_name']);

        return redirect()->back()->with('success', 'Kategori ditambahkan.');
    }

    public function update(int $id)
    {
        model(EventCategoryModel::class)->find($id) ?? throw PageNotFoundException::forPageNotFound();
        $rules = $this->rules;
        $rules['category_name'] .= "|is_unique[event_categories.category_name,id,{$id}]";
        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }
        $v = $this->validator->getValidated();
        model(EventCategoryModel::class)->update($id, ['category_name' => $v['category_name'], 'description' => $v['description'] ?? null]);
        cache()->delete('nav_categories');

        return redirect()->back()->with('success', 'Kategori diperbarui.');
    }

    public function delete(int $id)
    {
        $cat = model(EventCategoryModel::class)->find($id) ?? throw PageNotFoundException::forPageNotFound();
        // Tolak hapus kalau masih dipakai event (termasuk event yang diarsipkan) -> jaga integritas FK
        if (model(EventModel::class)->withDeleted()->where('category_id', $id)->countAllResults() > 0) {
            return redirect()->back()->with('error', "Kategori {$cat['category_name']} masih dipakai event, tidak bisa dihapus.");
        }
        model(EventCategoryModel::class)->delete($id);
        cache()->delete('nav_categories');
        model(ActivityLogModel::class)->log('category.delete', $cat['category_name']);

        return redirect()->back()->with('success', 'Kategori dihapus.');
    }
}
