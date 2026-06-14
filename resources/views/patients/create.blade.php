@extends('layouts.app')

@section('title', 'Add Patient | Clinic AMS')
@section('page-title', 'Add Patient')

@section('content')
    @include('patients.form', ['action' => route('patients.store'), 'method' => 'POST', 'patient' => null])
@endsection
