@extends('layouts.app')

@section('title', 'Patients | Clinic AMS')
@section('page-title', 'Patients')

@section('content')
    <div class="panel">
        <div class="panel-header">
            <form class="search-form" method="GET">
                <input type="search" name="search" value="{{ $search }}" placeholder="Search patients">
                <button class="button button-ghost" type="submit">Search</button>
            </form>
            <a class="button button-primary" href="{{ route('patients.create') }}">Add Patient</a>
        </div>
        <div class="table-wrap">
            <table>
                <thead><tr><th>Name</th><th>Phone</th><th>Created</th><th>Actions</th></tr></thead>
                <tbody>
                    @forelse ($patients as $patient)
                        <tr>
                            <td>{{ $patient->name }}</td>
                            <td>{{ $patient->phone }}</td>
                            <td>{{ $patient->created_at->format('M d, Y') }}</td>
                            <td class="actions">
                                <a class="button button-small" href="{{ route('patients.edit', $patient) }}">Edit</a>
                                <form method="POST" action="{{ route('patients.destroy', $patient) }}" data-confirm="Delete this patient?">
                                    @csrf @method('DELETE')
                                    <button class="button button-danger button-small" type="submit">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="empty-state">No patients found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        {{ $patients->links('pagination::simple-default') }}
    </div>
@endsection
