@extends('layouts.app')

@section('title', 'Appointments | Clinic AMS')
@section('page-title', 'Appointments')

@section('content')
    <div class="panel">
        <div class="panel-header">
            <form class="search-form" method="GET">
                <input type="search" name="search" value="{{ $search }}" placeholder="Search appointments">
                <button class="button button-ghost" type="submit">Search</button>
            </form>
            <a class="button button-primary" href="{{ route('appointments.create') }}">Schedule Appointment</a>
        </div>
        <div class="table-wrap">
            <table>
                <thead><tr><th>Patient</th><th>Doctor</th><th>Date</th><th>Time</th><th>Status</th><th>Actions</th></tr></thead>
                <tbody>
                    @forelse ($appointments as $appointment)
                        <tr>
                            <td>{{ $appointment->patient->name }}</td>
                            <td>{{ $appointment->doctor->name }}</td>
                            <td>{{ $appointment->appointment_date->format('M d, Y') }}</td>
                            <td>{{ substr($appointment->appointment_time, 0, 5) }}</td>
                            <td><span class="status status-{{ strtolower($appointment->status) }}">{{ $appointment->status }}</span></td>
                            <td class="actions">
                                <a class="button button-small" href="{{ route('appointments.edit', $appointment) }}">Edit</a>
                                <form method="POST" action="{{ route('appointments.destroy', $appointment) }}" data-confirm="Delete this appointment?">
                                    @csrf @method('DELETE')
                                    <button class="button button-danger button-small" type="submit">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="empty-state">No appointments found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        {{ $appointments->links('pagination::simple-default') }}
    </div>
@endsection
