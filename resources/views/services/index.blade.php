@extends('layouts.app')

@section('title', 'Services')
@section('meta_description', 'Browse available cleaning, repair, and consultation services with durations and standard pricing.')

@section('content')
    <div class="page-header">
        <div>
            <h1 class="page-title">Service Catalog</h1>
            <p class="page-subtitle">Standard rates and appointment durations across cleaning, repairs, and consultations.</p>
        </div>

        <div class="header-actions">
            <a href="{{ route('bookings.create') }}" class="btn btn-primary" id="services-new-booking-btn">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round">
                    <line x1="12" y1="5" x2="12" y2="19"></line>
                    <line x1="5" y1="12" x2="19" y2="12"></line>
                </svg>
                New Booking
            </a>
        </div>
    </div>

    <div class="category-tabs" role="navigation" aria-label="Filter services by category">
        <a
            href="{{ route('services.index') }}"
            class="category-tab {{ $activeCategory === '' ? 'is-active' : '' }}"
            id="cat-tab-all"
        >
            All Categories
        </a>
        @foreach ($categories as $category)
            <a
                href="{{ route('services.index', ['category' => $category]) }}"
                class="category-tab {{ $activeCategory === $category ? 'is-active' : '' }}"
                id="cat-tab-{{ \Illuminate\Support\Str::slug($category) }}"
            >
                {{ $category }}
            </a>
        @endforeach
    </div>

    @foreach ($groupedServices as $category => $items)
        @php
            $categoryClass = 'category-' . strtolower($category);
        @endphp
        <section class="catalog-group" aria-labelledby="group-{{ \Illuminate\Support\Str::slug($category) }}">
            <div class="catalog-group-head">
                <h2 id="group-{{ \Illuminate\Support\Str::slug($category) }}">{{ $category }}</h2>
                <span class="catalog-count tabular">{{ $items->count() }}</span>
            </div>

            <div class="service-grid">
                @foreach ($items as $service)
                    <article class="service-card">
                        <div class="service-card-top">
                            <div>
                                <span class="category-tag {{ $categoryClass }}" style="margin-bottom: 8px;">{{ $service->category }}</span>
                                <h3>{{ $service->name }}</h3>
                            </div>
                            <span class="service-price tabular">{{ $service->formatted_price }}</span>
                        </div>

                        <p class="service-desc">{{ $service->description }}</p>

                        <div class="service-card-foot">
                            <div class="service-meta tabular">
                                <span>{{ $service->formatted_duration }}</span>
                                <span>·</span>
                                <span>{{ $service->bookings_count }} {{ \Illuminate\Support\Str::plural('booking', $service->bookings_count) }}</span>
                            </div>
                            <a
                                href="{{ route('bookings.create', ['service_id' => $service->id]) }}"
                                class="btn btn-secondary btn-sm"
                            >
                                Book
                            </a>
                        </div>
                    </article>
                @endforeach
            </div>
        </section>
    @endforeach
@endsection
