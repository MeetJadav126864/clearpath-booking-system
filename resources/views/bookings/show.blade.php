@extends('layouts.app')

@section('title', $booking->booking_reference . ' — ' . $booking->customer_name)
@section('meta_description', 'Booking details, service schedule, contact details, location, and status controls for ' . $booking->booking_reference)

@section('content')
    @php
        $categoryClass = 'category-' . strtolower($booking->service->category);
        $stepValues = array_map(fn ($s) => $s->value, $workflowSteps);
        $currentIndex = array_search($booking->status->value, $stepValues, true);
        $isCancelled = $booking->status === \App\Enums\BookingStatus::Cancelled;
    @endphp

    <nav class="breadcrumb" aria-label="Breadcrumb">
        <a href="{{ route('bookings.index') }}">Bookings</a>
        <span aria-hidden="true">/</span>
        <span class="tabular">{{ $booking->booking_reference }}</span>
    </nav>

    <div class="page-header">
        <div>
            <div style="display: flex; align-items: center; gap: 12px; flex-wrap: wrap;">
                <h1 class="page-title tabular">{{ $booking->booking_reference }}</h1>
                <span class="badge {{ $booking->status->cssClass() }}">{{ $booking->status->label() }}</span>
                @if ($booking->preferred_date->isToday() && ! $isCancelled)
                    <span class="today-pill" style="margin-left: 0; font-size: 0.7rem; padding: 3px 8px;">Scheduled Today</span>
                @endif
            </div>
            <p class="page-subtitle">
                {{ $booking->service->name }} for <strong>{{ $booking->customer_name }}</strong>
                · {{ $booking->preferred_date->format('l, M j, Y') }} at {{ $booking->formatted_time }}
            </p>
        </div>

        <div class="header-actions">
            <a href="{{ route('bookings.index') }}" class="btn btn-secondary" id="detail-back-btn">&larr; All Bookings</a>
            <a href="{{ route('bookings.edit', $booking) }}" class="btn btn-primary" id="detail-edit-btn">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path>
                    <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path>
                </svg>
                Edit Booking
            </a>
            <button
                type="button"
                class="btn btn-danger-outline"
                id="detail-delete-btn"
                data-delete-trigger
                data-delete-action="{{ route('bookings.destroy', $booking) }}"
                data-delete-label="{{ $booking->booking_reference }} ({{ $booking->customer_name }})"
            >
                Delete
            </button>
        </div>
    </div>

    @if ($sameSlotBookings->isNotEmpty() && ! $isCancelled)
        <div class="alert alert-warning" role="status">
            <div class="alert-body">
                <svg class="alert-icon" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"></path>
                    <line x1="12" y1="9" x2="12" y2="13"></line>
                    <line x1="12" y1="17" x2="12.01" y2="17"></line>
                </svg>
                <div>
                    <strong>Scheduling notice:</strong> {{ $sameSlotBookings->count() }} other active
                    {{ \Illuminate\Support\Str::plural('booking', $sameSlotBookings->count()) }}
                    {{ $sameSlotBookings->count() === 1 ? 'is' : 'are' }} booked for {{ $booking->preferred_date->format('M j, Y') }} at {{ $booking->formatted_time }}.
                    <ul class="same-slot-list">
                        @foreach ($sameSlotBookings as $other)
                            <li>
                                <a href="{{ route('bookings.show', $other) }}" class="tabular" style="color: inherit; font-weight: 600; text-decoration: underline;">
                                    {{ $other->booking_reference }}
                                </a>
                                — {{ $other->customer_name }} ({{ $other->service->name }})
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
    @endif

    <div class="detail-grid">
        <div class="detail-stack">
            <!-- Status Workflow Card -->
            <section class="surface" aria-labelledby="heading-status">
                <div class="surface-header">
                    <div>
                        <h2 class="surface-title" id="heading-status">Booking Status</h2>
                        <p class="surface-meta">{{ $booking->status->description() }}</p>
                    </div>
                </div>
                <div class="surface-pad">
                    @if ($isCancelled)
                        <div class="alert alert-error" style="margin-bottom: 16px; box-shadow: none;">
                            <div class="alert-body">
                                <span>This booking is marked as <strong>Cancelled</strong>. You can reopen it below by selecting a new status.</span>
                            </div>
                        </div>
                    @else
                        <div class="workflow-steps" aria-label="Booking progress">
                            @foreach ($workflowSteps as $index => $step)
                                @php
                                    $stepClass = '';
                                    if ($currentIndex !== false) {
                                        if ($index < $currentIndex || ($step === \App\Enums\BookingStatus::Completed && $currentIndex === $index)) {
                                            $stepClass = 'is-done';
                                        } elseif ($index === $currentIndex) {
                                            $stepClass = 'is-current';
                                        }
                                    }
                                @endphp
                                <div class="workflow-step {{ $stepClass }}">
                                    <span class="workflow-num" aria-hidden="true">
                                        <span>{{ $stepClass === 'is-done' ? '✓' : ($index + 1) }}</span>
                                    </span>
                                    <span class="workflow-label">{{ $step->label() }}</span>
                                </div>
                            @endforeach
                        </div>
                    @endif

                    <form method="POST" action="{{ route('bookings.status', $booking) }}" class="status-update-form" id="quick-status-form">
                        @csrf
                        @method('PATCH')
                        <label for="quick-status-select" style="font-size: 0.85rem; font-weight: 600; color: var(--ink-secondary);">
                            Update status:
                        </label>
                        <select id="quick-status-select" name="status" class="select">
                            @foreach ($statuses as $status)
                                <option value="{{ $status->value }}" @selected($booking->status === $status)>
                                    {{ $status->label() }}
                                </option>
                            @endforeach
                        </select>
                        <button type="submit" class="btn btn-secondary btn-sm" id="quick-status-submit">Apply Status</button>
                    </form>
                </div>
            </section>

            <!-- Service & Schedule Card -->
            <section class="surface" aria-labelledby="heading-service">
                <div class="surface-header">
                    <h2 class="surface-title" id="heading-service">Service &amp; Schedule</h2>
                    <span class="category-tag {{ $categoryClass }}">{{ $booking->service->category }}</span>
                </div>
                <div class="surface-pad">
                    <div class="info-grid">
                        <div>
                            <p class="info-item-label">Selected Service</p>
                            <p class="info-item-value">{{ $booking->service->name }}</p>
                            @if ($booking->service->description)
                                <p class="info-item-sub">{{ $booking->service->description }}</p>
                            @endif
                        </div>

                        <div>
                            <p class="info-item-label">Preferred Date &amp; Time</p>
                            <p class="info-item-value tabular">{{ $booking->preferred_date->format('l, F j, Y') }}</p>
                            <p class="info-item-sub tabular">Starts at {{ $booking->formatted_time }} · Est. {{ $booking->service->formatted_duration }}</p>
                        </div>

                        <div>
                            <p class="info-item-label">Estimated Price</p>
                            <p class="info-item-value tabular" style="color: var(--accent); font-size: 1.15rem;">
                                {{ $booking->formatted_price }}
                            </p>
                            @if ((float) $booking->estimated_price !== (float) $booking->service->base_price)
                                <p class="info-item-sub tabular">Standard rate: {{ $booking->service->formatted_price }}</p>
                            @endif
                        </div>

                        <div>
                            <p class="info-item-label">Duration</p>
                            <p class="info-item-value tabular">{{ $booking->service->formatted_duration }}</p>
                            <p class="info-item-sub">Standard on-site appointment window</p>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Location & Notes Card -->
            <section class="surface" aria-labelledby="heading-location">
                <div class="surface-header">
                    <h2 class="surface-title" id="heading-location">Location &amp; Special Instructions</h2>
                </div>
                <div class="surface-pad" style="display: flex; flex-direction: column; gap: 20px;">
                    <div>
                        <p class="info-item-label">Service Address</p>
                        <p class="info-item-value">{{ $booking->full_address }}</p>
                    </div>

                    <div>
                        <p class="info-item-label">Notes &amp; Access Details</p>
                        @if (filled($booking->notes))
                            <div class="notes-box">{{ $booking->notes }}</div>
                        @else
                            <div class="notes-box notes-empty">No special instructions or notes provided for this booking.</div>
                        @endif
                    </div>
                </div>
            </section>
        </div>

        <!-- Right Column: Customer Contact & Metadata -->
        <aside class="detail-stack" aria-label="Customer and record metadata">
            <section class="surface" aria-labelledby="heading-customer">
                <div class="surface-header">
                    <h2 class="surface-title" id="heading-customer">Customer Contact</h2>
                </div>
                <div class="surface-pad">
                    <div class="contact-row">
                        <span class="contact-icon" aria-hidden="true">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                                <circle cx="12" cy="7" r="4"></circle>
                            </svg>
                        </span>
                        <div>
                            <p class="info-item-label">Name</p>
                            <p class="info-item-value">{{ $booking->customer_name }}</p>
                        </div>
                    </div>

                    <div class="contact-row">
                        <span class="contact-icon" aria-hidden="true">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path>
                                <polyline points="22,6 12,13 2,6"></polyline>
                            </svg>
                        </span>
                        <div style="min-width: 0;">
                            <p class="info-item-label">Email</p>
                            <a href="mailto:{{ $booking->customer_email }}" class="info-item-value" style="word-break: break-all;">
                                {{ $booking->customer_email }}
                            </a>
                        </div>
                    </div>

                    <div class="contact-row">
                        <span class="contact-icon" aria-hidden="true">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path>
                            </svg>
                        </span>
                        <div>
                            <p class="info-item-label">Phone</p>
                            <a href="tel:{{ preg_replace('/[^0-9+]/', '', $booking->customer_phone) }}" class="info-item-value tabular">
                                {{ $booking->customer_phone }}
                            </a>
                        </div>
                    </div>
                </div>
            </section>

            <section class="surface" aria-labelledby="heading-record">
                <div class="surface-header">
                    <h2 class="surface-title" id="heading-record">Record Details</h2>
                </div>
                <div class="surface-pad">
                    <div class="meta-list">
                        <div class="meta-row">
                            <span class="meta-row-label">Reference</span>
                            <span class="meta-row-value tabular">{{ $booking->booking_reference }}</span>
                        </div>
                        <div class="meta-row">
                            <span class="meta-row-label">Created</span>
                            <span class="meta-row-value tabular">{{ $booking->created_at->format('M j, Y · g:i A') }}</span>
                        </div>
                        <div class="meta-row">
                            <span class="meta-row-label">Last updated</span>
                            <span class="meta-row-value tabular">{{ $booking->updated_at->format('M j, Y · g:i A') }}</span>
                        </div>
                    </div>
                </div>
            </section>
        </aside>
    </div>
@endsection
