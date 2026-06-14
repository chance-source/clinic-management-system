@extends('layouts.app')

@section('title', 'Doctors | Clinic AMS')
@section('page-title', 'Doctors')

@section('content')
    <div class="panel">
        <div class="panel-header">
            <form class="search-form" method="GET">
                <input type="search" name="search" value="{{ $search }}" placeholder="Search doctors">
                <button class="button button-ghost" type="submit">Search</button>
            </form>
            <a class="button button-primary" href="{{ route('doctors.create') }}">Add Doctor</a>
        </div>
        <div class="table-wrap">
            <table>
                <thead><tr><th>Name</th><th>Specialization</th><th>Created</th><th>Actions</th></tr></thead>
                <tbody>
                    @forelse ($doctors as $doctor)
                        <tr>
                            <td>{{ $doctor->name }}</td>
                            <td>{{ $doctor->specialization }}</td>
                            <td>{{ $doctor->created_at->format('M d, Y') }}</td>
                            <td class="actions">
                                <a class="button button-small" href="{{ route('doctors.edit', $doctor) }}">Edit</a>
                                <form method="POST" action="{{ route('doctors.destroy', $doctor) }}" data-confirm="Delete this doctor?">
                                    @csrf @method('DELETE')
                                    <button class="button button-danger button-small" type="submit">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="empty-state">No doctors found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        {{ $doctors->links('pagination::simple-default') }}
    </div>
@endsection
