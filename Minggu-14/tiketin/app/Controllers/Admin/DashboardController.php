<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Services\ReportService;

class DashboardController extends BaseController
{
    public function index()
    {
        return view('admin/dashboard', [
            'title' => 'Dashboard ' . ucfirst($this->role()),
            'stats' => (new ReportService())->dashboardStats($this->scopedEventIds()),
        ]);
    }
}
