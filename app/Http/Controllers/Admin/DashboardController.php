<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Company;
use App\Models\Employee;
use Illuminate\Http\Request;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $timezone = auth()->user()?->timezone ?? 'Asia/Kolkata';

        $today = Carbon::now($timezone)->toDateString();

        $stats = [
            'total_companies' => Company::count(),
            'total_employees' => Employee::count(),
            'new_companies_today' => Company::whereDate('created_at', $today)->count(),
            'new_employees_today' => Employee::whereDate('created_at', $today)->count(),
            'companies_with_employees' => Company::has('employees')->count(),
            'companies_without_employees' => Company::doesntHave('employees')->count(),
        ];

        $recentCompanies = Company::with(['creator', 'updater'])
            ->latest()
            ->limit(5)
            ->get();

        $recentEmployees = Employee::with(['company', 'creator'])
            ->latest()
            ->limit(5)
            ->get();

        return view('admin.dashboard', compact('stats', 'recentCompanies', 'recentEmployees'));
    }
}