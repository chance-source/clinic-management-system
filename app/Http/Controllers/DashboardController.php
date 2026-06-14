<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Doctor;
use App\Models\Patient;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        return view('dashboard.index', [
            'totalPatients' => Patient::count(),
            'totalDoctors' => Doctor::count(),
            'totalAppointments' => Appointment::count(),
            'todaysAppointments' => Appointment::whereDate('appointment_date', today())->count(),
            'upcomingAppointments' => Appointment::with(['patient', 'doctor'])
                ->orderBy('appointment_date')
                ->orderBy('appointment_time')
                ->limit(6)
                ->get(),
        ]);
    }
}
