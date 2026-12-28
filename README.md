# Clearpath Service Booking System

A Laravel 13 booking management web application for service businesses offering **cleaning**, **repairs**, and **consultations**.

## Features

- **Bookings CRUD** — Create, view, update, and delete bookings with an in-page delete confirmation modal.
- **Complete Booking Details** — Captures customer name, email, phone, selected service, preferred date and time, street address / city / postal code, estimated price (with optional override), status, and special instructions.
- **Status Workflow** — Track bookings through `Pending`, `Confirmed`, `In Progress`, `Completed`, and `Cancelled`, including one-click status updates on the detail page.
- **Validation** — Server-side Form Request validation (`StoreBookingRequest`, `UpdateBookingRequest`) with inline field errors, input normalization, `old()` persistence, and smart past-date handling (allows editing historical bookings without changing their original date, while blocking rescheduling into the past).
- **Search & Filtering** — Search by customer name, email, phone, booking reference, or address; filter by service, category, status, exact date, or date range; sort by date, customer, or creation time; clickable quick-summary cards.
- **Scheduling Notice** — Highlights other active bookings scheduled for the same date and time on the detail view.
- **Service Catalog** — Browse all Cleaning, Repairs, and Consultations services with durations, standard pricing, and quick-book links.
- **Zero Build Step UI** — Bespoke responsive Vanilla CSS & Vanilla JS assets in `public/css/app.css` and `public/js/app.js`.

## Requirements

- PHP 8.3+ (with `pdo_sqlite`, `mbstring`, `xml`, `curl`, `zip`, `intl`, `openssl`)
- Composer

## Local Setup

```bash
git clone https://github.com/MeetJadav126864/clearpath-booking-system.git
cd clearpath-booking-system

composer install
cp .env.example .env
php artisan key:generate

touch database/database.sqlite
php artisan migrate --seed

php artisan serve
```

Then open `http://127.0.0.1:8000` in your browser.

## Running Tests

```bash
php artisan test
```

## Project Structure

- `app/Enums/BookingStatus.php` — Strongly typed booking lifecycle statuses
- `app/Models/Booking.php` & `app/Models/Service.php` — Eloquent models, relationships, scopes & formatters
- `app/Http/Controllers/BookingController.php` & `ServiceController.php` — Resource & catalog controllers
- `app/Http/Requests/StoreBookingRequest.php` & `UpdateBookingRequest.php` — Validation & normalization
- `database/migrations/` — `services` and `bookings` schemas
- `database/seeders/` — 10 sample services and 14 realistic bookings
- `resources/views/` — Layout, bookings CRUD views, service catalog, and custom pagination
- `public/css/app.css` & `public/js/app.js` — Styling, live summary preview, delete modal, quick date controls
- `tests/Feature/BookingManagementTest.php` — Automated feature test suite
