@extends('layouts.app')

@section('title', 'Bookings')
@section('meta_description', 'Browse, search, filter, and manage customer service bookings for cleaning, repairs, and consultations.')

@section('content')
    <div class="page-header">
        <div>
            <h1 class="page-title">Bookings</h1>
            <p class="page-subtitle">Schedule, track, and update cleaning, repair, and consultation appointments.</p>
        </div>

        <div class="header-actions">
            <a href="{{ route('services.index') }}" class="btn btn-secondary" id="browse-services-btn">Browse Services</a>
            <a href="{{ route('bookings.create') }}" class="btn btn-primary" id="header-new-booking-btn">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round">
                    <line x1="12" y1="5" x2="12" y2="19"></line>
                    <line x1="5" y1="12" x2="19" y2="12"></line>
                </svg>
                New Booking
            </a>
        </div>
    </div>

    @php
        $isAllActive = ! $hasActiveFilters;
        $isTodayActive = ($filters['date'] ?? '') === today()->format('Y-m-d') && empty($filters['status']) && empty($filters['search']) && empty($filters['service_id']);
        $isPendingActive = ($filters['status'] ?? '') === \App\Enums\BookingStatus::Pending->value && empty($filters['date']);
        $isConfirmedActive = ($filters['status'] ?? '') === \App\Enums\BookingStatus::Confirmed->value && empty($filters['date']);
        $rangeOpen = filled($filters['date_from'] ?? null) || filled($filters['date_to'] ?? null) || (($filters['sort'] ?? 'date_asc') !== 'date_asc');
    @endphp

    <!-- Compact Clickable Summary Strip -->
    <div class="summary-strip" aria-label="Quick booking filters">
        <a href="{{ route('bookings.index') }}" class="summary-chip {{ $isAllActive ? 'is-active' : '' }}" id="stat-all">
            <div>
                <div class="summary-label">Total Bookings</div>
                <div class="summary-value tabular">{{ $counts['total'] }}</div>
            </div>
            <span class="summary-dot dot-all" aria-hidden="true"></span>
        </a>

        <a href="{{ route('bookings.index', ['date' => today()->format('Y-m-d')]) }}" class="summary-chip {{ $isTodayActive ? 'is-active' : '' }}" id="stat-today">
            <div>
                <div class="summary-label">Scheduled Today</div>
                <div class="summary-value tabular">{{ $counts['today'] }}</div>
            </div>
            <span class="summary-dot dot-today" aria-hidden="true"></span>
        </a>

        <a href="{{ route('bookings.index', ['status' => 'pending']) }}" class="summary-chip {{ $isPendingActive ? 'is-active' : '' }}" id="stat-pending">
            <div>
                <div class="summary-label">Pending Review</div>
                <div class="summary-value tabular">{{ $counts['pending'] }}</div>
            </div>
            <span class="summary-dot dot-pending" aria-hidden="true"></span>
        </a>

        <a href="{{ route('bookings.index', ['status' => 'confirmed']) }}" class="summary-chip {{ $isConfirmedActive ? 'is-active' : '' }}" id="stat-confirmed">
            <div>
                <div class="summary-label">Confirmed</div>
                <div class="summary-value tabular">{{ $counts['confirmed'] }}</div>
            </div>
            <span class="summary-dot dot-confirmed" aria-hidden="true"></span>
        </a>
    </div>

    <!-- Search & Filter Toolbar -->
    <form method="GET" action="{{ route('bookings.index') }}" class="filter-panel" id="booking-filter-form" role="search" aria-label="Filter bookings">
        <div class="filter-grid">
            <div class="filter-field">
                <label for="filter-search">Customer / Reference / Address</label>
                <div class="input-with-icon">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <circle cx="11" cy="11" r="8"></circle>
                        <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                    </svg>
                    <input
                        type="search"
                        id="filter-search"
                        name="search"
                        value="{{ $filters['search'] ?? '' }}"
                        placeholder="Search name, email, phone, BK-..."
                        class="input"
                    >
                </div>
            </div>

            <div class="filter-field">
                <label for="filter-service">Service</label>
                <select id="filter-service" name="service_id" class="select">
                    <option value="">All services</option>
                    @foreach ($groupedServices as $category => $items)
                        <optgroup label="{{ $category }}">
                            @foreach ($items as $service)
                                <option value="{{ $service->id }}" @selected((string) ($filters['service_id'] ?? '') === (string) $service->id)>
                                    {{ $service->name }}
                                </option>
                            @endforeach
                        </optgroup>
                    @endforeach
                </select>
            </div>

            <div class="filter-field">
                <label for="filter-category">Category</label>
                <select id="filter-category" name="category" class="select">
                    <option value="">All types</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category }}" @selected(($filters['category'] ?? '') === $category)>
                            {{ $category }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="filter-field">
                <label for="filter-status">Status</label>
                <select id="filter-status" name="status" class="select">
                    <option value="">All statuses</option>
                    @foreach ($statuses as $status)
                        <option value="{{ $status->value }}" @selected(($filters['status'] ?? '') === $status->value)>
                            {{ $status->label() }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="filter-field">
                <label for="filter-date">Date</label>
                <input
                    type="date"
                    id="filter-date"
                    name="date"
                    value="{{ $filters['date'] ?? '' }}"
                    class="input tabular"
                >
            </div>

            <div class="filter-actions">
                <button type="submit" class="btn btn-primary" id="apply-filters-btn">Filter</button>
                @if ($hasActiveFilters || (($filters['sort'] ?? 'date_asc') !== 'date_asc'))
                    <a href="{{ route('bookings.index') }}" class="btn btn-subtle" id="clear-filters-btn">Clear</a>
                @endif
            </div>
        </div>

        <div class="filter-range-row" id="range-filters-panel" @unless ($rangeOpen) hidden @endunless>
            <div class="filter-field">
                <label for="filter-date-from">From date</label>
                <input
                    type="date"
                    id="filter-date-from"
                    name="date_from"
                    value="{{ $filters['date_from'] ?? '' }}"
                    class="input tabular"
                >
            </div>
            <div class="filter-field">
                <label for="filter-date-to">To date</label>
                <input
                    type="date"
                    id="filter-date-to"
                    name="date_to"
                    value="{{ $filters['date_to'] ?? '' }}"
                    class="input tabular"
                >
            </div>
            <div class="filter-field">
                <label for="filter-sort">Sort by</label>
                <select id="filter-sort" name="sort" class="select">
                    <option value="date_asc" @selected(($filters['sort'] ?? 'date_asc') === 'date_asc')>Date (soonest first)</option>
                    <option value="date_desc" @selected(($filters['sort'] ?? '') === 'date_desc')>Date (latest first)</option>
                    <option value="newest" @selected(($filters['sort'] ?? '') === 'newest')>Recently created</option>
                    <option value="customer_asc" @selected(($filters['sort'] ?? '') === 'customer_asc')>Customer (A–Z)</option>
                </select>
            </div>
        </div>

        <div class="filter-footer">
            <button
                type="button"
                class="filter-range-toggle"
                id="toggle-range-filters"
                aria-expanded="{{ $rangeOpen ? 'true' : 'false' }}"
                aria-controls="range-filters-panel"
            >
                {{ $rangeOpen ? 'Hide date range & sorting' : 'Date range & sorting' }}
            </button>

            <span class="active-filters-text tabular">
                @if ($hasActiveFilters)
                    Showing {{ $bookings->total() }} matching {{ \Illuminate\Support\Str::plural('booking', $bookings->total()) }}
                @else
                    {{ $bookings->total() }} total {{ \Illuminate\Support\Str::plural('booking', $bookings->total()) }}
                @endif
            </span>
        </div>
    </form>

    <!-- Bookings List Table -->
    <section class="surface" aria-label="Booking records">
        @if ($bookings->isEmpty())
            <div class="empty-state">
                <div class="empty-icon" aria-hidden="true">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <rect x="3" y="4" width="18" height="18" rx="3"></rect>
                        <line x1="16" y1="2" x2="16" y2="6"></line>
                        <line x1="8" y1="2" x2="8" y2="6"></line>
                        <line x1="3" y1="10" x2="21" y2="10"></line>
                    </svg>
                </div>
                @if ($hasActiveFilters)
                    <h3>No bookings match your filters</h3>
                    <p>Try broadening your search term, clearing the date filter, or switching status back to all bookings.</p>
                    <a href="{{ route('bookings.index') }}" class="btn btn-secondary" id="empty-clear-filters-btn">Clear all filters</a>
                @else
                    <h3>No bookings yet</h3>
                    <p>Create your first cleaning, repair, or consultation appointment to start managing your schedule.</p>
                    <a href="{{ route('bookings.create') }}" class="btn btn-primary" id="empty-new-booking-btn">Create Booking</a>
                @endif
            </div>
        @else
            <div class="table-wrap">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Booking</th>
                            <th>Customer</th>
                            <th>Service</th>
                            <th>Schedule</th>
                            <th>Location</th>
                            <th>Status</th>
                            <th style="text-align: right;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($bookings as $booking)
                            @php
                                $categoryClass = 'category-' . strtolower($booking->service->category);
                            @endphp
                            <tr>
                                <td data-label="Booking">
                                    <a href="{{ route('bookings.show', $booking) }}" class="ref-link tabular">
                                        {{ $booking->booking_reference }}
                                    </a>
                                    <span class="cell-muted tabular">{{ $booking->formatted_price }}</span>
                                </td>

                                <td data-label="Customer">
                                    <span class="cell-primary">{{ $booking->customer_name }}</span>
                                    <span class="cell-secondary">{{ $booking->customer_phone }}</span>
                                    <span class="cell-muted">{{ $booking->customer_email }}</span>
                                </td>

                                <td data-label="Service">
                                    <span class="cell-primary">{{ $booking->service->name }}</span>
                                    <span class="cell-muted" style="display: flex; align-items: center; gap: 6px; margin-top: 4px;">
                                        <span class="category-tag {{ $categoryClass }}">{{ $booking->service->category }}</span>
                                        <span class="tabular">{{ $booking->service->formatted_duration }}</span>
                                    </span>
                                </td>

                                <td data-label="Schedule">
                                    <span class="cell-primary tabular">
                                        {{ $booking->preferred_date->format('M j, Y') }}
                                        @if ($booking->preferred_date->isToday())
                                            <span class="today-pill">Today</span>
                                        @endif
                                    </span>
                                    <span class="cell-secondary tabular">{{ $booking->formatted_time }}</span>
                                </td>

                                <td data-label="Location">
                                    <span class="cell-secondary cell-address" title="{{ $booking->full_address }}">
                                        {{ $booking->address }}
                                    </span>
                                    @if ($booking->city || $booking->postal_code)
                                        <span class="cell-muted">{{ trim(($booking->city ?? '') . ' ' . ($booking->postal_code ?? '')) }}</span>
                                    @endif
                                </td>

                                <td data-label="Status">
                                    <span class="badge {{ $booking->status->cssClass() }}">
                                        {{ $booking->status->label() }}
                                    </span>
                                </td>

                                <td data-label="Actions">
                                    <div class="row-actions">
                                        <a
                                            href="{{ route('bookings.show', $booking) }}"
                                            class="btn-icon"
                                            title="View booking details"
                                            aria-label="View {{ $booking->booking_reference }}"
                                        >
                                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                                                <circle cx="12" cy="12" r="3"></circle>
                                            </svg>
                                        </a>
                                        <a
                                            href="{{ route('bookings.edit', $booking) }}"
                                            class="btn-icon"
                                            title="Edit booking"
                                            aria-label="Edit {{ $booking->booking_reference }}"
                                        >
                                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path>
                                                <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path>
                                            </svg>
                                        </a>
                                        <button
                                            type="button"
                                            class="btn-icon is-danger"
                                            title="Delete booking"
                                            aria-label="Delete {{ $booking->booking_reference }}"
                                            data-delete-trigger
                                            data-delete-action="{{ route('bookings.destroy', $booking) }}"
                                            data-delete-label="{{ $booking->booking_reference }} ({{ $booking->customer_name }})"
                                        >
                                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                <polyline points="3 6 5 6 21 6"></polyline>
                                                <path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"></path>
                                                <path d="M10 11v6"></path>
                                                <path d="M14 11v6"></path>
                                            </svg>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            {{ $bookings->links('vendor.pagination.clearpath') }}
        @endif
    </section>
@endsection
