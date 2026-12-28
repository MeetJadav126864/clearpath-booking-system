@php
    $isEdit = $booking->exists;
    $selectedServiceId = old('service_id', $booking->service_id);
    $selectedStatus = old('status', $booking->status instanceof \App\Enums\BookingStatus ? $booking->status->value : ($booking->status ?? \App\Enums\BookingStatus::Pending->value));
    $selectedDate = old('preferred_date', $booking->preferred_date?->format('Y-m-d'));
    $selectedTime = old('preferred_time', $booking->preferred_time ? substr((string) $booking->preferred_time, 0, 5) : '10:00');
    $selectedPrice = old('estimated_price', $booking->estimated_price !== null ? number_format((float) $booking->estimated_price, 2, '.', '') : '');
@endphp

@if ($errors->any())
    <div class="alert alert-error" role="alert" data-alert>
        <div class="alert-body">
            <svg class="alert-icon" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <circle cx="12" cy="12" r="10"></circle>
                <line x1="12" y1="8" x2="12" y2="12"></line>
                <line x1="12" y1="16" x2="12.01" y2="16"></line>
            </svg>
            <div>
                <strong>Please fix {{ $errors->count() }} {{ \Illuminate\Support\Str::plural('issue', $errors->count()) }} before saving:</strong>
                <ul class="alert-list">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
        <button type="button" class="alert-close" data-alert-close aria-label="Dismiss error summary">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
                <line x1="18" y1="6" x2="6" y2="18"></line>
                <line x1="6" y1="6" x2="18" y2="18"></line>
            </svg>
        </button>
    </div>
@endif

<div class="form-layout">
    <div class="form-stack">
        <!-- Section 1: Customer Details -->
        <section class="form-section" aria-labelledby="section-customer">
            <div class="form-section-head">
                <span class="section-step" aria-hidden="true">1</span>
                <div>
                    <h2 id="section-customer">Customer Details</h2>
                    <p>Contact information for appointment reminders and on-site arrival updates.</p>
                </div>
            </div>

            <div class="field-grid">
                <div class="field is-full">
                    <label for="customer_name">Full name <span class="required-mark">*</span></label>
                    <input
                        type="text"
                        id="customer_name"
                        name="customer_name"
                        value="{{ old('customer_name', $booking->customer_name) }}"
                        placeholder="e.g. Jordan Rivera"
                        maxlength="120"
                        required
                        class="input @error('customer_name') is-invalid @enderror"
                    >
                    @error('customer_name')
                        <span class="field-error" role="alert">{{ $message }}</span>
                    @enderror
                </div>

                <div class="field">
                    <label for="customer_email">Email address <span class="required-mark">*</span></label>
                    <input
                        type="email"
                        id="customer_email"
                        name="customer_email"
                        value="{{ old('customer_email', $booking->customer_email) }}"
                        placeholder="jordan@example.com"
                        maxlength="160"
                        required
                        class="input @error('customer_email') is-invalid @enderror"
                    >
                    @error('customer_email')
                        <span class="field-error" role="alert">{{ $message }}</span>
                    @enderror
                </div>

                <div class="field">
                    <label for="customer_phone">Phone number <span class="required-mark">*</span></label>
                    <input
                        type="tel"
                        id="customer_phone"
                        name="customer_phone"
                        value="{{ old('customer_phone', $booking->customer_phone) }}"
                        placeholder="+1 (512) 555-0194"
                        maxlength="30"
                        required
                        class="input @error('customer_phone') is-invalid @enderror"
                    >
                    @error('customer_phone')
                        <span class="field-error" role="alert">{{ $message }}</span>
                    @enderror
                </div>
            </div>
        </section>

        <!-- Section 2: Service & Schedule -->
        <section class="form-section" aria-labelledby="section-service">
            <div class="form-section-head">
                <span class="section-step" aria-hidden="true">2</span>
                <div>
                    <h2 id="section-service">Service &amp; Preferred Schedule</h2>
                    <p>Choose the requested service, date, start time, and optional quote adjustment.</p>
                </div>
            </div>

            <div class="field-grid">
                <div class="field is-full">
                    <label for="service_id">Service selected <span class="required-mark">*</span></label>
                    <select
                        id="service_id"
                        name="service_id"
                        required
                        class="select @error('service_id') is-invalid @enderror"
                    >
                        <option value="">Select a cleaning, repair, or consultation service...</option>
                        @foreach ($groupedServices as $category => $items)
                            <optgroup label="{{ $category }}">
                                @foreach ($items as $service)
                                    <option
                                        value="{{ $service->id }}"
                                        data-name="{{ $service->name }}"
                                        data-category="{{ $service->category }}"
                                        data-duration="{{ $service->formatted_duration }}"
                                        data-price="{{ number_format((float) $service->base_price, 2, '.', '') }}"
                                        @selected((string) $selectedServiceId === (string) $service->id)
                                    >
                                        {{ $service->name }} ({{ $service->formatted_duration }} · {{ $service->formatted_price }})
                                    </option>
                                @endforeach
                            </optgroup>
                        @endforeach
                    </select>
                    @error('service_id')
                        <span class="field-error" role="alert">{{ $message }}</span>
                    @enderror
                </div>

                <div class="field">
                    <label for="preferred_date">Preferred date <span class="required-mark">*</span></label>
                    <input
                        type="date"
                        id="preferred_date"
                        name="preferred_date"
                        value="{{ $selectedDate }}"
                        @unless ($isEdit) min="{{ now()->format('Y-m-d') }}" @endunless
                        required
                        class="input tabular @error('preferred_date') is-invalid @enderror"
                    >
                    <div class="quick-date-row">
                        <button type="button" class="quick-pill" data-set-date="0" data-target="preferred_date">Today</button>
                        <button type="button" class="quick-pill" data-set-date="1" data-target="preferred_date">Tomorrow</button>
                        <button type="button" class="quick-pill" data-set-date="7" data-target="preferred_date">+7 days</button>
                    </div>
                    @error('preferred_date')
                        <span class="field-error" role="alert">{{ $message }}</span>
                    @enderror
                </div>

                <div class="field">
                    <label for="preferred_time">Preferred time <span class="required-mark">*</span></label>
                    <input
                        type="time"
                        id="preferred_time"
                        name="preferred_time"
                        value="{{ $selectedTime }}"
                        required
                        class="input tabular @error('preferred_time') is-invalid @enderror"
                    >
                    <span class="field-hint">Local business hours are typically 8:00 AM – 6:30 PM.</span>
                    @error('preferred_time')
                        <span class="field-error" role="alert">{{ $message }}</span>
                    @enderror
                </div>

                <div class="field">
                    <label for="status">Booking status <span class="required-mark">*</span></label>
                    <select
                        id="status"
                        name="status"
                        required
                        class="select @error('status') is-invalid @enderror"
                    >
                        @foreach ($statuses as $status)
                            <option value="{{ $status->value }}" @selected($selectedStatus === $status->value)>
                                {{ $status->label() }}
                            </option>
                        @endforeach
                    </select>
                    @error('status')
                        <span class="field-error" role="alert">{{ $message }}</span>
                    @enderror
                </div>

                <div class="field">
                    <label for="estimated_price">
                        Estimated price (INR)
                        <span class="optional-mark">(Optional override)</span>
                    </label>
                    <div class="input-prefix-wrap">
                        <span class="input-prefix">₹</span>
                        <input
                            type="number"
                            step="0.01"
                            min="0"
                            max="999999.99"
                            id="estimated_price"
                            name="estimated_price"
                            value="{{ $selectedPrice }}"
                            data-prefilled="{{ $selectedPrice !== '' ? 'true' : 'false' }}"
                            placeholder="Uses service base rate"
                            class="input tabular @error('estimated_price') is-invalid @enderror"
                        >
                    </div>
                    <span class="field-hint">Leave blank to use the selected service's standard rate.</span>
                    @error('estimated_price')
                        <span class="field-error" role="alert">{{ $message }}</span>
                    @enderror
                </div>
            </div>
        </section>

        <!-- Section 3: Address & Notes -->
        <section class="form-section" aria-labelledby="section-location">
            <div class="form-section-head">
                <span class="section-step" aria-hidden="true">3</span>
                <div>
                    <h2 id="section-location">Service Location &amp; Notes</h2>
                    <p>Exact street address, suite or unit number, and helpful access instructions.</p>
                </div>
            </div>

            <div class="field-grid">
                <div class="field is-full">
                    <label for="address">Street address / location <span class="required-mark">*</span></label>
                    <input
                        type="text"
                        id="address"
                        name="address"
                        value="{{ old('address', $booking->address) }}"
                        placeholder="e.g. 742 Evergreen Terrace, Apt 4B"
                        maxlength="255"
                        required
                        class="input @error('address') is-invalid @enderror"
                    >
                    @error('address')
                        <span class="field-error" role="alert">{{ $message }}</span>
                    @enderror
                </div>

                <div class="field">
                    <label for="city">City <span class="optional-mark">(Optional)</span></label>
                    <input
                        type="text"
                        id="city"
                        name="city"
                        value="{{ old('city', $booking->city) }}"
                        placeholder="e.g. Austin"
                        maxlength="120"
                        class="input @error('city') is-invalid @enderror"
                    >
                    @error('city')
                        <span class="field-error" role="alert">{{ $message }}</span>
                    @enderror
                </div>

                <div class="field">
                    <label for="postal_code">Postal / ZIP code <span class="optional-mark">(Optional)</span></label>
                    <input
                        type="text"
                        id="postal_code"
                        name="postal_code"
                        value="{{ old('postal_code', $booking->postal_code) }}"
                        placeholder="e.g. 78704"
                        maxlength="20"
                        class="input tabular @error('postal_code') is-invalid @enderror"
                    >
                    @error('postal_code')
                        <span class="field-error" role="alert">{{ $message }}</span>
                    @enderror
                </div>

                <div class="field is-full">
                    <label for="notes">Special instructions / issue details <span class="optional-mark">(Optional)</span></label>
                    <textarea
                        id="notes"
                        name="notes"
                        rows="4"
                        maxlength="2000"
                        placeholder="Parking guidance, gate code, pet notes, repair symptoms, or consultation goals..."
                        class="textarea @error('notes') is-invalid @enderror"
                    >{{ old('notes', $booking->notes) }}</textarea>
                    @error('notes')
                        <span class="field-error" role="alert">{{ $message }}</span>
                    @enderror
                </div>
            </div>
        </section>

        <div class="form-submit-bar">
            <a
                href="{{ $isEdit ? route('bookings.show', $booking) : route('bookings.index') }}"
                class="btn btn-secondary"
                id="form-cancel-btn"
            >
                Cancel
            </a>
            <button type="submit" class="btn btn-primary" id="form-submit-btn">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"></path>
                    <polyline points="17 21 17 13 7 13 7 21"></polyline>
                    <polyline points="7 3 7 8 15 8"></polyline>
                </svg>
                {{ $submitLabel }}
            </button>
        </div>
    </div>

    <!-- Live Sticky Summary Preview -->
    <aside class="summary-sidebar" aria-label="Booking summary preview">
        <div class="summary-card">
            <div class="summary-card-head">
                <h3>Booking Summary</h3>
                <span class="badge badge-pending" id="preview-status">Pending</span>
            </div>
            <div class="summary-card-body">
                <div>
                    <p class="preview-item-label">Customer</p>
                    <p class="preview-item-value" id="preview-customer-name">Not entered yet</p>
                    <p class="preview-item-sub" id="preview-customer-contact">Email and phone appear here</p>
                </div>

                <div class="preview-divider"></div>

                <div>
                    <p class="preview-item-label">Service</p>
                    <p class="preview-item-value" id="preview-service-name">No service selected</p>
                    <p class="preview-item-sub" id="preview-service-meta">Choose cleaning, repair, or consultation</p>
                </div>

                <div>
                    <p class="preview-item-label">Schedule</p>
                    <p class="preview-item-value tabular" id="preview-schedule">Choose date &amp; time</p>
                </div>

                <div>
                    <p class="preview-item-label">Location</p>
                    <p class="preview-item-value" id="preview-address">Address will appear here</p>
                </div>

                <div class="preview-divider"></div>

                <div class="preview-total-row">
                    <span class="preview-item-label" style="margin: 0;">Estimated Total</span>
                    <span class="preview-total-price tabular" id="preview-price">₹0.00</span>
                </div>

                <p class="preview-note">
                    @if ($isEdit)
                        Reference <strong class="tabular">{{ $booking->booking_reference }}</strong> stays unchanged when updating details.
                    @else
                        A unique booking reference is automatically generated when this booking is saved.
                    @endif
                </p>
            </div>
        </div>
    </aside>
</div>
