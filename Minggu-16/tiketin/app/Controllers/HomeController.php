<?php

namespace App\Controllers;

use App\Models\EventCategoryModel;
use App\Models\EventModel;

class HomeController extends BaseController
{
    public function index()
    {
        return view('home', [
            'title'      => 'TIKETIN - Temukan Event Favoritmu',
            'events'     => model(EventModel::class)->published()->findAll(6),
            'categories' => model(EventCategoryModel::class)->findAll(),
        ]);
    }
}
