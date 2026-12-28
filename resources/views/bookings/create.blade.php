@extends('layouts.app')

@section('title', 'New Booking')
@section('meta_description', 'Create a new cleaning, repair, or consultation booking with customer contact, schedule, and location details.')

@section('content')
    <nav class="breadcrumb" aria-label="Breadcrumb">
        <a href="{{ route('bookings.index') }}">Bookings</a>
        <span aria-hidden="true">/</span>
        <span>New Booking</span>
    </nav>

    <div class="page-header">
        <div>
            <h1 class="page-title">Create Booking</h1>
            <p class="page-subtitle">Enter customer contact information, preferred date and time, service address, and notes.</p>
        </div>
    </div>

    <form method="POST" action="{{ route('bookings.store') }}" id="booking-form" novalidate>
        @csrf
        @include('bookings._form', ['submitLabel' => 'Create Booking'])
    </form>
@endsection
