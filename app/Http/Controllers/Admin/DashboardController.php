<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Report;

class DashboardController extends Controller
{
    public function index()
    {
        $usersCount = User::count();
        $reportsCount = Report::count();
        $recentReports = Report::latest()->limit(5)->with('user')->get();
        return view('admin.dashboard', compact('usersCount','reportsCount','recentReports'));
    }
}
