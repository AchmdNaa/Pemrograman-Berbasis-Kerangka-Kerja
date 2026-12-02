<?php

namespace App\Controllers;

use App\Models\EventCategoryModel;
use App\Models\EventModel;
use App\Services\ReportService;

/** Homepage (PRD 9.2): hero, pencarian, kategori, event populer, event terbaru */
class HomeController extends BaseController
{
    public function index()
    {
        $categories = model(EventCategoryModel::class)
            ->select("event_categories.*, (SELECT COUNT(*) FROM events e WHERE e.category_id = event_categories.id
                AND e.status = 'published' AND e.deleted_at IS NULL AND e.event_date >= CURDATE()) AS total_events")
            ->orderBy('id')->findAll();

        return view('home', [
            'title'      => 'TIKETIN - Temukan Event Favoritmu',
            'categories' => $categories,
            'popular'    => (new ReportService())->popularEvents(null, 4, true),
            'latest'     => model(EventModel::class)->published()->orderBy('events.created_at', 'DESC', false)->findAll(4),
        ]);
    }
}
