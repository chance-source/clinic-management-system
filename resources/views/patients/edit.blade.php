@extends('layouts.app')

@section('title', 'Edit Patient | Clinic AMS')
@section('page-title', 'Edit Patient')

@section('content')
    @include('patients.form', ['action' => route('patients.update', $patient), 'method' => 'PUT', 'patient' => $patient])
@endsection
