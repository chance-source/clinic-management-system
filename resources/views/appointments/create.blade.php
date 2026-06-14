@extends('layouts.app')

@section('title', 'Schedule Appointment | Clinic AMS')
@section('page-title', 'Schedule Appointment')

@section('content')
    @include('appointments.form', ['action' => route('appointments.store'), 'method' => 'POST', 'appointment' => null])
@endsection
