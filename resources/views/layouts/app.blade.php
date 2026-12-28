<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="@yield('meta_description', 'Manage cleaning, repair, and consultation appointments with Clearpath Services booking management.')">
    <title>@yield('title', 'Bookings') — {{ config('app.name', 'Clearpath Services') }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
    <header class="site-header">
        <div class="container header-inner">
            <a href="{{ route('bookings.index') }}" class="brand" id="brand-home-link">
                <span class="brand-mark" aria-hidden="true">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                        <rect x="3" y="4" width="18" height="18" rx="3"></rect>
                        <line x1="16" y1="2" x2="16" y2="6"></line>
                        <line x1="8" y1="2" x2="8" y2="6"></line>
                        <line x1="3" y1="10" x2="21" y2="10"></line>
                        <path d="m9 16 2 2 4-4"></path>
                    </svg>
                </span>
                <span>
                    Clearpath
                    <span class="brand-sub">Service Bookings</span>
                </span>
            </a>

            <button
                type="button"
                id="mobile-menu-toggle"
                class="mobile-menu-btn"
                aria-label="Toggle navigation menu"
                aria-expanded="false"
                aria-controls="primary-nav-wrap"
            >
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
                    <line x1="4" y1="7" x2="20" y2="7"></line>
                    <line x1="4" y1="12" x2="20" y2="12"></line>
                    <line x1="4" y1="17" x2="20" y2="17"></line>
                </svg>
            </button>

            <div class="nav-wrap" id="primary-nav-wrap">
                <nav class="nav-links" aria-label="Primary navigation">
                    <a
                        href="{{ route('bookings.index') }}"
                        id="nav-bookings"
                        class="nav-link {{ request()->routeIs('home', 'bookings.index', 'bookings.show', 'bookings.edit') ? 'is-active' : '' }}"
                    >
                        Bookings
                    </a>
                    <a
                        href="{{ route('services.index') }}"
                        id="nav-services"
                        class="nav-link {{ request()->routeIs('services.*') ? 'is-active' : '' }}"
                    >
                        Services
                    </a>
                </nav>

                <a href="{{ route('bookings.create') }}" class="btn btn-primary btn-sm" id="nav-new-booking">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round">
                        <line x1="12" y1="5" x2="12" y2="19"></line>
                        <line x1="5" y1="12" x2="19" y2="12"></line>
                    </svg>
                    New Booking
                </a>
            </div>
        </div>
    </header>

    <main class="main-content">
        <div class="container">
            @if (session('success'))
                <div class="alert alert-success" role="status" data-alert data-auto-dismiss>
                    <div class="alert-body">
                        <svg class="alert-icon" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <circle cx="12" cy="12" r="10"></circle>
                            <path d="m9 12 2 2 4-4"></path>
                        </svg>
                        <span>{{ session('success') }}</span>
                    </div>
                    <button type="button" class="alert-close" data-alert-close aria-label="Dismiss message">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
                            <line x1="18" y1="6" x2="6" y2="18"></line>
                            <line x1="6" y1="6" x2="18" y2="18"></line>
                        </svg>
                    </button>
                </div>
            @endif

            @if (session('error'))
                <div class="alert alert-error" role="alert" data-alert>
                    <div class="alert-body">
                        <svg class="alert-icon" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <circle cx="12" cy="12" r="10"></circle>
                            <line x1="12" y1="8" x2="12" y2="12"></line>
                            <line x1="12" y1="16" x2="12.01" y2="16"></line>
                        </svg>
                        <span>{{ session('error') }}</span>
                    </div>
                    <button type="button" class="alert-close" data-alert-close aria-label="Dismiss message">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
                            <line x1="18" y1="6" x2="6" y2="18"></line>
                            <line x1="6" y1="6" x2="18" y2="18"></line>
                        </svg>
                    </button>
                </div>
            @endif

            @yield('content')
        </div>
    </main>

    <footer class="site-footer">
        <div class="container footer-inner">
            <span>Clearpath Services · Cleaning, Repairs &amp; Consultations</span>
            <span>{{ now()->format('l, M j, Y') }}</span>
        </div>
    </footer>

    <div
        class="modal-backdrop"
        id="delete-booking-modal"
        role="dialog"
        aria-modal="true"
        aria-hidden="true"
        aria-labelledby="delete-modal-title"
    >
        <div class="modal-dialog">
            <div class="modal-icon" aria-hidden="true">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <polyline points="3 6 5 6 21 6"></polyline>
                    <path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"></path>
                    <path d="M10 11v6"></path>
                    <path d="M14 11v6"></path>
                    <path d="M9 6V4a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v2"></path>
                </svg>
            </div>
            <h3 id="delete-modal-title">Delete this booking?</h3>
            <p>
                You are about to permanently delete <strong id="delete-booking-ref">this booking</strong>.
                This action cannot be undone.
            </p>
            <div class="modal-actions">
                <button type="button" class="btn btn-secondary" id="delete-modal-cancel">Cancel</button>
                <form method="POST" id="delete-booking-form" action="">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger" id="delete-modal-confirm">Delete Booking</button>
                </form>
            </div>
        </div>
    </div>

    <script src="{{ asset('js/app.js') }}" defer></script>
</body>
</html>
