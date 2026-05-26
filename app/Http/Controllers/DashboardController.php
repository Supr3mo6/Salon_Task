<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Payment;
use App\Models\Service;

class DashboardController extends Controller
{
    public function index()
    {
        $totalServices     = Service::count();
        $totalAppointments = Appointment::count();
        $totalPaid         = Payment::where('status', 'paid')->sum('amount');
        $totalUnpaid       = Payment::where('status', 'unpaid')->count();
        $recentAppointments = Appointment::with(['service', 'payment'])
            ->latest()
            ->take(5)
            ->get();

        return view('dashboard', compact(
            'totalServices',
            'totalAppointments',
            'totalPaid',
            'totalUnpaid',
            'recentAppointments'
        ));
    }
}
