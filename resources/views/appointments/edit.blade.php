@extends('layouts.app')

@section('title', 'Edit Appointment | Clinic AMS')
@section('page-title', 'Edit Appointment')

@section('content')
    @include('appointments.form', ['action' => route('appointments.update', $appointment), 'method' => 'PUT', 'appointment' => $appointment])
@endsection
