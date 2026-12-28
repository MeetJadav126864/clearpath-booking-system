<?php

namespace App\Http\Controllers;

use App\Enums\BookingStatus;
use App\Http\Requests\StoreBookingRequest;
use App\Http\Requests\UpdateBookingRequest;
use App\Models\Booking;
use App\Models\Service;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class BookingController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->only([
            'search',
            'service_id',
            'category',
            'status',
            'date',
            'date_from',
            'date_to',
            'sort',
        ]);

        $query = Booking::query()
            ->with('service')
            ->filter($filters);

        $sort = $filters['sort'] ?? 'date_asc';

        match ($sort) {
            'date_desc' => $query->orderByDesc('preferred_date')->orderByDesc('preferred_time'),
            'newest' => $query->latest(),
            'customer_asc' => $query->orderBy('customer_name')->orderBy('preferred_date'),
            default => $query->orderBy('preferred_date')->orderBy('preferred_time'),
        };

        $bookings = $query->paginate(10)->withQueryString();

        $services = Service::active()
            ->orderBy('category')
            ->orderBy('name')
            ->get();

        $groupedServices = $services->groupBy('category');
        $categories = $groupedServices->keys();

        $counts = [
            'total' => Booking::count(),
            'pending' => Booking::where('status', BookingStatus::Pending->value)->count(),
            'confirmed' => Booking::where('status', BookingStatus::Confirmed->value)->count(),
            'today' => Booking::whereDate('preferred_date', today())->count(),
        ];

        $hasActiveFilters = collect($request->only([
            'search',
            'service_id',
            'category',
            'status',
            'date',
            'date_from',
            'date_to',
        ]))->contains(fn ($value): bool => filled($value));

        return view('bookings.index', [
            'bookings' => $bookings,
            'services' => $services,
            'groupedServices' => $groupedServices,
            'categories' => $categories,
            'statuses' => BookingStatus::cases(),
            'filters' => $filters,
            'counts' => $counts,
            'hasActiveFilters' => $hasActiveFilters,
        ]);
    }

    public function create(Request $request): View
    {
        $services = Service::active()
            ->orderBy('category')
            ->orderBy('name')
            ->get();

        $preselectedServiceId = $request->integer('service_id') ?: null;

        return view('bookings.create', [
            'booking' => new Booking([
                'service_id' => $preselectedServiceId,
                'preferred_date' => now()->addDay()->format('Y-m-d'),
                'preferred_time' => '10:00',
                'status' => BookingStatus::Pending,
            ]),
            'services' => $services,
            'groupedServices' => $services->groupBy('category'),
            'statuses' => BookingStatus::cases(),
        ]);
    }

    public function store(StoreBookingRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $service = Service::findOrFail($data['service_id']);

        $data['status'] = $data['status'] ?? BookingStatus::Pending->value;
        $data['estimated_price'] = array_key_exists('estimated_price', $data) && $data['estimated_price'] !== null
            ? $data['estimated_price']
            : $service->base_price;

        $booking = Booking::create($data);

        return redirect()
            ->route('bookings.show', $booking)
            ->with('success', "Booking {$booking->booking_reference} was created for {$booking->customer_name}.");
    }

    public function show(Booking $booking): View
    {
        $booking->load('service');

        $sameSlotBookings = Booking::with('service')
            ->where('id', '!=', $booking->id)
            ->whereDate('preferred_date', $booking->preferred_date)
            ->where('preferred_time', $booking->preferred_time)
            ->where('status', '!=', BookingStatus::Cancelled->value)
            ->get();

        return view('bookings.show', [
            'booking' => $booking,
            'statuses' => BookingStatus::cases(),
            'workflowSteps' => BookingStatus::workflowSteps(),
            'sameSlotBookings' => $sameSlotBookings,
        ]);
    }

    public function edit(Booking $booking): View
    {
        $services = Service::active()
            ->orderBy('category')
            ->orderBy('name')
            ->get();

        return view('bookings.edit', [
            'booking' => $booking,
            'services' => $services,
            'groupedServices' => $services->groupBy('category'),
            'statuses' => BookingStatus::cases(),
        ]);
    }

    public function update(UpdateBookingRequest $request, Booking $booking): RedirectResponse
    {
        $data = $request->validated();

        if (! array_key_exists('estimated_price', $data) || $data['estimated_price'] === null) {
            $service = Service::findOrFail($data['service_id']);
            $data['estimated_price'] = $service->base_price;
        }

        $booking->update($data);

        return redirect()
            ->route('bookings.show', $booking)
            ->with('success', "Booking {$booking->booking_reference} has been updated.");
    }

    public function updateStatus(Request $request, Booking $booking): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', Rule::enum(BookingStatus::class)],
        ], [
            'status.required' => 'Please select a valid status.',
        ]);

        $newStatus = BookingStatus::from($validated['status']);
        $booking->update(['status' => $newStatus]);

        return redirect()
            ->back()
            ->with('success', "Booking {$booking->booking_reference} status updated to {$newStatus->label()}.");
    }

    public function destroy(Booking $booking): RedirectResponse
    {
        $reference = $booking->booking_reference;
        $customer = $booking->customer_name;

        $booking->delete();

        return redirect()
            ->route('bookings.index')
            ->with('success', "Booking {$reference} ({$customer}) was permanently deleted.");
    }
}
