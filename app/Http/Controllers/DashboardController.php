<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\Permit;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        // Data Ringkasan untuk Dashboard
        $totalEmployees = Employee::count();

        // Menghitung jumlah orang yang sedang izin hari ini (berdasarkan surat hari ini)
        $permitsToday = Permit::whereDate('created_at', now())->count();

        return view('dashboard', compact('totalEmployees', 'permitsToday'));
    }
}
