@extends('layouts.app')

@section('title', 'Edit ' . $booking->booking_reference)
@section('meta_description', 'Update customer contact details, schedule, service, location, or status for an existing booking.')

@section('content')
    <nav class="breadcrumb" aria-label="Breadcrumb">
        <a href="{{ route('bookings.index') }}">Bookings</a>
        <span aria-hidden="true">/</span>
        <a href="{{ route('bookings.show', $booking) }}" class="tabular">{{ $booking->booking_reference }}</a>
        <span aria-hidden="true">/</span>
        <span>Edit</span>
    </nav>

    <div class="page-header">
        <div>
            <h1 class="page-title">Edit Booking <span class="tabular" style="color: var(--accent);">{{ $booking->booking_reference }}</span></h1>
            <p class="page-subtitle">Update details for {{ $booking->customer_name }}. Changes take effect immediately.</p>
        </div>
        <div class="header-actions">
            <a href="{{ route('bookings.show', $booking) }}" class="btn btn-secondary">Back to Details</a>
        </div>
    </div>

    <form method="POST" action="{{ route('bookings.update', $booking) }}" id="booking-form" novalidate>
        @csrf
        @method('PUT')
        @include('bookings._form', ['submitLabel' => 'Save Changes'])
    </form>
@endsection
