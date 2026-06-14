@extends('layouts.app')

@section('title', 'Edit Doctor | Clinic AMS')
@section('page-title', 'Edit Doctor')

@section('content')
    @include('doctors.form', ['action' => route('doctors.update', $doctor), 'method' => 'PUT', 'doctor' => $doctor])
@endsection
