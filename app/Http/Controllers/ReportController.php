<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ReportController extends Controller
{
    public function appointments(Request $request): View
    {
        $filters = $request->validate([
            'type' => ['nullable', 'in:daily,weekly,monthly,yearly,range'],
            'date' => ['nullable', 'date'],
            'month' => ['nullable', 'date_format:Y-m'],
            'year' => ['nullable', 'integer', 'min:1900', 'max:2100'],
            'start_date' => ['nullable', 'date'],
            'end_date' => ['nullable', 'date', 'after_or_equal:start_date'],
        ]);

        $type = $filters['type'] ?? 'daily';
        [$startDate, $endDate, $reportTitle] = $this->reportPeriod($type, $filters);

        $appointments = Appointment::with(['patient', 'doctor'])
            ->whereBetween('appointment_date', [$startDate->toDateString(), $endDate->toDateString()])
            ->orderBy('appointment_date')
            ->orderBy('appointment_time')
            ->get();

        $statusCounts = [
            'Pending' => $appointments->where('status', 'Pending')->count(),
            'Completed' => $appointments->where('status', 'Completed')->count(),
            'Cancelled' => $appointments->where('status', 'Cancelled')->count(),
        ];

        return view('reports.appointments', [
            'appointments' => $appointments,
            'type' => $type,
            'reportTitle' => $reportTitle,
            'startDate' => $startDate,
            'endDate' => $endDate,
            'statusCounts' => $statusCounts,
            'selectedDate' => $filters['date'] ?? today()->toDateString(),
            'selectedMonth' => $filters['month'] ?? today()->format('Y-m'),
            'selectedYear' => $filters['year'] ?? today()->year,
        ]);
    }

    private function reportPeriod(string $type, array $filters): array
    {
        return match ($type) {
            'weekly' => $this->weeklyPeriod($filters),
            'monthly' => $this->monthlyPeriod($filters),
            'yearly' => $this->yearlyPeriod($filters),
            'range' => $this->rangePeriod($filters),
            default => $this->dailyPeriod($filters),
        };
    }

    private function dailyPeriod(array $filters): array
    {
        $date = Carbon::parse($filters['date'] ?? today());

        return [$date->copy()->startOfDay(), $date->copy()->endOfDay(), 'Daily Appointments'];
    }

    private function weeklyPeriod(array $filters): array
    {
        $date = Carbon::parse($filters['date'] ?? today());
        $start = $date->copy()->startOfWeek();
        $end = $date->copy()->endOfWeek();

        return [$start, $end, 'Weekly Appointments'];
    }

    private function monthlyPeriod(array $filters): array
    {
        $date = Carbon::createFromFormat('Y-m', $filters['month'] ?? today()->format('Y-m'))->startOfMonth();

        return [$date->copy(), $date->copy()->endOfMonth(), 'Monthly Appointments'];
    }

    private function yearlyPeriod(array $filters): array
    {
        $year = (int) ($filters['year'] ?? today()->year);
        $start = Carbon::create($year, 1, 1)->startOfDay();
        $end = Carbon::create($year, 12, 31)->endOfDay();

        return [$start, $end, 'Yearly Appointments'];
    }

    private function rangePeriod(array $filters): array
    {
        $start = Carbon::parse($filters['start_date'] ?? today()->startOfYear());
        $end = Carbon::parse($filters['end_date'] ?? today());

        return [$start->copy()->startOfDay(), $end->copy()->endOfDay(), 'Custom Range Appointments'];
    }
}
