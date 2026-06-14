@extends('layouts.app')

@section('title', 'Appointment Reports | Clinic AMS')
@section('page-title', 'Appointment Reports')

@section('content')
    <div class="panel report-panel">
        <div class="panel-header no-print">
            <div>
                <p class="eyebrow">Choose Report</p>
                <h2>{{ $reportTitle }}</h2>
            </div>
            <button class="button button-primary" type="button" onclick="window.print()">Print Report</button>
        </div>

        <nav class="report-links no-print" aria-label="Appointment report types">
            <a href="{{ route('reports.appointments', ['type' => 'daily']) }}" class="{{ $type === 'daily' ? 'active' : '' }}">See Daily Report</a>
            <a href="{{ route('reports.appointments', ['type' => 'weekly']) }}" class="{{ $type === 'weekly' ? 'active' : '' }}">See Weekly Report</a>
            <a href="{{ route('reports.appointments', ['type' => 'monthly']) }}" class="{{ $type === 'monthly' ? 'active' : '' }}">See Monthly Report</a>
            <a href="{{ route('reports.appointments', ['type' => 'yearly']) }}" class="{{ $type === 'yearly' ? 'active' : '' }}">See Yearly Report</a>
            <a href="{{ route('reports.appointments', ['type' => 'range']) }}" class="{{ $type === 'range' ? 'active' : '' }}">See Date Range Report</a>
        </nav>

        <form class="report-dependent-form no-print" method="GET">
            <input type="hidden" name="type" value="{{ $type }}">

            @if ($type === 'daily')
                <label>
                    <span>Choose Daily Report Date</span>
                    <input type="date" name="date" value="{{ old('date', $selectedDate) }}" required>
                </label>
            @elseif ($type === 'weekly')
                <label>
                    <span>Choose Any Date In The Week</span>
                    <input type="date" name="date" value="{{ old('date', $selectedDate) }}" required>
                </label>
            @elseif ($type === 'monthly')
                <label>
                    <span>Choose Report Month</span>
                    <input type="month" name="month" value="{{ old('month', $selectedMonth) }}" required>
                </label>
            @elseif ($type === 'yearly')
                <label>
                    <span>Choose Report Year</span>
                    <input type="number" name="year" value="{{ old('year', $selectedYear) }}" min="1900" max="2100" required>
                </label>
            @else
                <label>
                    <span>Starting Date</span>
                    <input type="date" name="start_date" value="{{ old('start_date', $startDate->toDateString()) }}" required>
                </label>
                <label>
                    <span>Ending Date</span>
                    <input type="date" name="end_date" value="{{ old('end_date', $endDate->toDateString()) }}" required>
                </label>
            @endif

            <button class="button button-ghost" type="submit">Show {{ str_replace(' Appointments', '', $reportTitle) }}</button>
        </form>

        <div class="report-title">
            <p class="eyebrow">Clinic Appointment Management System</p>
            <h2>{{ $reportTitle }}</h2>
            <p>{{ $startDate->format('M d, Y') }} to {{ $endDate->format('M d, Y') }}</p>
        </div>

        <div class="report-summary">
            <article>
                <span>Total</span>
                <strong>{{ $appointments->count() }}</strong>
            </article>
            <article>
                <span>Pending</span>
                <strong>{{ $statusCounts['Pending'] }}</strong>
            </article>
            <article>
                <span>Completed</span>
                <strong>{{ $statusCounts['Completed'] }}</strong>
            </article>
            <article>
                <span>Cancelled</span>
                <strong>{{ $statusCounts['Cancelled'] }}</strong>
            </article>
        </div>

        <div class="table-wrap">
            <table>
                <thead><tr><th>Date</th><th>Time</th><th>Patient</th><th>Phone</th><th>Doctor</th><th>Specialization</th><th>Status</th></tr></thead>
                <tbody>
                    @forelse ($appointments as $appointment)
                        <tr>
                            <td>{{ $appointment->appointment_date->format('M d, Y') }}</td>
                            <td>{{ substr($appointment->appointment_time, 0, 5) }}</td>
                            <td>{{ $appointment->patient->name }}</td>
                            <td>{{ $appointment->patient->phone }}</td>
                            <td>{{ $appointment->doctor->name }}</td>
                            <td>{{ $appointment->doctor->specialization }}</td>
                            <td><span class="status status-{{ strtolower($appointment->status) }}">{{ $appointment->status }}</span></td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="empty-state">No appointments found for this period.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
