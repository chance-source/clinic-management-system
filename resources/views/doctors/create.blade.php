@extends('layouts.app')

@section('title', 'Add Doctor | Clinic AMS')
@section('page-title', 'Add Doctor')

@section('content')
    @include('doctors.form', ['action' => route('doctors.store'), 'method' => 'POST', 'doctor' => null])
@endsection
