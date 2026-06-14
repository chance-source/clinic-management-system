@extends('layouts.app')

@section('title', 'Dashboard | Clinic AMS')
@section('page-title', 'Dashboard')

@section('content')
    <div class="stats-grid">
        <article class="stat-card"><span>Total Patients</span><strong>{{ $totalPatients }}</strong></article>
        <article class="stat-card"><span>Total Doctors</span><strong>{{ $totalDoctors }}</strong></article>
        <article class="stat-card"><span>Total Appointments</span><strong>{{ $totalAppointments }}</strong></article>
        <article class="stat-card"><span>Today</span><strong>{{ $todaysAppointments }}</strong></article>
    </div>

    <div class="panel">
        <div class="panel-header">
            <div>
                <p class="eyebrow">Schedule</p>
                <h2>Upcoming Appointments</h2>
            </div>
            <a class="button button-primary" href="{{ route('appointments.create') }}">Schedule Appointment</a>
        </div>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Patient</th>
                        <th>Doctor</th>
                        <th>Date</th>
                        <th>Time</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($upcomingAppointments as $appointment)
                        <tr>
                            <td>{{ $appointment->patient->name }}</td>
                            <td>{{ $appointment->doctor->name }}</td>
                            <td>{{ $appointment->appointment_date->format('M d, Y') }}</td>
                            <td>{{ substr($appointment->appointment_time, 0, 5) }}</td>
                            <td><span class="status status-{{ strtolower($appointment->status) }}">{{ $appointment->status }}</span></td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="empty-state">No appointments yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
