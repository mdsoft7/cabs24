<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>My Bookings – Cabs24</title>
  <meta name="description" content="View all your cab bookings, track status and manage your rides on Cabs24." />
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
  <link rel="stylesheet" href="{{ asset('cabx/style.css') }}" />
  <meta name="csrf-token" content="{{ csrf_token() }}">
  
  <!-- PWA Meta Tags -->
  <link rel="manifest" href="{{ asset('manifest.json') }}" />
  <meta name="theme-color" content="#f5c518" />
  <meta name="apple-mobile-web-app-capable" content="yes" />
  <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent" />
  <meta name="apple-mobile-web-app-title" content="Cabs24" />
  <link rel="apple-touch-icon" href="{{ asset('pwa/icon-192x192.png') }}" />
  <meta name="mobile-web-app-capable" content="yes" />
  <style>
    /*==== Page Layout ====*/
    .mb-page { min-height: 100vh; background: var(--bg-light); }

    .mb-banner {
      background: linear-gradient(135deg, #1a1a2e 0%, #16213e 50%, #0f3460 100%);
      padding: 50px 0 90px; position: relative; overflow: hidden;
    }
    .mb-banner::before {
      content: ''; position: absolute; inset: 0;
      background: url('https://images.unsplash.com/photo-1571068316344-75bc76f77890?w=1600&q=80') center/cover no-repeat;
      opacity: 0.07;
    }
    .mb-banner-inner {
      position: relative; z-index: 1;
      display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 16px;
    }
    .mb-banner-title h1 { color: #fff; font-size: 1.9rem; font-weight: 800; margin-bottom: 6px; }
    .mb-banner-title p  { color: rgba(255,255,255,0.55); font-size: 0.92rem; }
    .mb-breadcrumb { display: flex; align-items: center; gap: 8px; color: rgba(255,255,255,0.5); font-size: 0.82rem; margin-top: 8px; }
    .mb-breadcrumb a { color: rgba(255,255,255,0.6); transition: color 0.2s; }
    .mb-breadcrumb a:hover { color: var(--primary); }
    .mb-breadcrumb .sep { color: rgba(255,255,255,0.3); }

    /*==== Stat Cards pulled over banner ====*/
    .mb-body { margin-top: -50px; position: relative; z-index: 10; padding-bottom: 60px; }
    .mb-stats-row {
      display: grid; grid-template-columns: repeat(4, 1fr); gap: 18px;
      margin-bottom: 24px;
    }
    .stat-tile {
      background: var(--bg-card); border-radius: var(--radius-md);
      box-shadow: var(--shadow-md); padding: 20px 24px;
      display: flex; align-items: center; gap: 16px;
      border-left: 4px solid var(--primary);
      transition: var(--transition);
    }
    .stat-tile:hover { transform: translateY(-4px); box-shadow: var(--shadow-lg); }
    .stat-tile.blue  { border-left-color: #3b82f6; }
    .stat-tile.green { border-left-color: #10b981; }
    .stat-tile.red   { border-left-color: #ef4444; }
    .stat-tile-icon {
      width: 46px; height: 46px; border-radius: var(--radius-sm);
      display: flex; align-items: center; justify-content: center;
      font-size: 1.2rem; flex-shrink: 0;
    }
    .stat-tile-icon.yellow { background: rgba(245,197,24,0.12); color: var(--primary); }
    .stat-tile-icon.blue   { background: rgba(59,130,246,0.12); color: #3b82f6; }
    .stat-tile-icon.green  { background: rgba(16,185,129,0.12); color: #10b981; }
    .stat-tile-icon.red    { background: rgba(239,68,68,0.12);  color: #ef4444; }
    .stat-tile-num  { font-size: 1.7rem; font-weight: 800; line-height: 1; }
    .stat-tile-label{ font-size: 0.78rem; color: var(--text-muted); font-weight: 500; margin-top: 3px; }

    /*==== Main Card ====*/
    .mb-card {
      background: var(--bg-card); border: 1px solid var(--border);
      border-radius: var(--radius-lg); box-shadow: var(--shadow-md); overflow: hidden;
    }
    .mb-card-header {
      padding: 20px 24px; border-bottom: 1px solid var(--border);
      display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 12px;
    }
    .mb-card-title { font-size: 1.05rem; font-weight: 700; display: flex; align-items: center; gap: 10px; }
    .mb-card-title i { color: var(--primary); }

    /*==== Filter bar ====*/
    .mb-filter-bar {
      display: flex; gap: 10px; align-items: center; flex-wrap: wrap;
    }
    .mb-filter-bar .search-box {
      display: flex; align-items: center; gap: 8px;
      background: var(--bg-light); border: 1.5px solid var(--border);
      border-radius: var(--radius-sm); padding: 9px 14px;
      min-width: 220px;
    }
    .mb-filter-bar .search-box i { color: var(--text-muted); font-size: 0.85rem; }
    .mb-filter-bar .search-box input {
      border: none; background: transparent; font-family: var(--font);
      font-size: 0.9rem; color: var(--text-dark); outline: none; width: 100%;
    }
    .mb-filter-bar select {
      padding: 9px 14px; border: 1.5px solid var(--border);
      border-radius: var(--radius-sm); font-family: var(--font); font-size: 0.88rem;
      color: var(--text-dark); background: var(--bg-light); cursor: pointer;
      outline: none;
    }
    .mb-filter-bar select:focus { border-color: var(--primary); }
    .mb-filter-btn {
      padding: 9px 18px; border-radius: var(--radius-sm);
      font-weight: 600; font-size: 0.88rem; display: flex; align-items: center; gap: 6px;
      cursor: pointer; transition: var(--transition); border: none;
    }
    .mb-filter-btn.primary { background: var(--primary); color: var(--text-dark); }
    .mb-filter-btn.primary:hover { background: var(--primary-dark); }
    .mb-filter-btn.outline {
      background: transparent; color: var(--text-muted);
      border: 1.5px solid var(--border);
    }
    .mb-filter-btn.outline:hover { border-color: var(--primary); color: var(--primary); }

    /*==== Active filter badge ====*/
    .active-filter-badge {
      display: inline-flex; align-items: center; gap: 6px;
      background: rgba(245,197,24,0.1); border: 1px solid rgba(245,197,24,0.25);
      color: var(--primary); padding: 4px 10px; border-radius: 50px;
      font-size: 0.75rem; font-weight: 600;
    }
    .active-filter-badge a { color: var(--primary); opacity: 0.6; }
    .active-filter-badge a:hover { opacity: 1; }

    /*==== Booking Table ====*/
    .mb-table-wrap { overflow-x: auto; }
    table.mb-table { width: 100%; border-collapse: collapse; }
    .mb-table thead tr {
      background: var(--bg-light);
      border-bottom: 2px solid var(--border);
    }
    .mb-table thead th {
      padding: 16px 20px; font-size: 0.9rem; font-weight: 700;
      text-transform: uppercase; letter-spacing: 0.6px; color: var(--text-muted);
      text-align: left; white-space: nowrap;
    }
    .mb-table tbody tr {
      border-bottom: 1px solid var(--border); transition: background 0.15s;
    }
    .mb-table tbody tr:last-child { border-bottom: none; }
    .mb-table tbody tr:hover { background: rgba(245,197,24,0.03); }
    .mb-table td {
      padding: 18px 20px; font-size: 1rem; vertical-align: middle;
    }

    /* Booking ID cell */
    .bk-id  { font-weight: 700; color: var(--primary); font-size: 1.05rem; }
    .bk-car { font-size: 0.9rem; color: var(--text-muted); margin-top: 4px; }

    /* Route cell */
    .bk-route { max-width: 250px; }
    .bk-pickup { font-weight: 600; font-size: 0.95rem; display:flex; align-items:center; gap:8px; margin-bottom:6px; }
    .bk-pickup i { color: #10b981; font-size: 0.9rem; }
    .bk-drop   { font-size: 0.95rem; color: var(--text-muted); display:flex; align-items:center; gap:8px; }
    .bk-drop i { color: #ef4444; font-size: 0.9rem; }

    /* Date cell */
    .bk-date  { font-size: 0.95rem; white-space: nowrap; font-weight: 500; }
    .bk-time  { font-size: 0.88rem; color: var(--text-muted); margin-top: 4px; }

    /* Fare */
    .bk-fare  { font-weight: 700; font-size: 1.1rem; }
    .bk-km    { font-size: 0.88rem; color: var(--text-muted); margin-top: 2px; }

    /* Status badge */
    .status-badge {
      display: inline-flex; align-items: center; gap: 6px;
      padding: 6px 14px; border-radius: 50px;
      font-size: 0.85rem; font-weight: 700; letter-spacing: 0.4px; white-space: nowrap;
    }
    .status-badge::before { content: ''; width: 6px; height: 6px; border-radius: 50%; display: inline-block; }
    .sb-pending   { background: rgba(245,197,24,0.12); color: #c49b00; }
    .sb-pending::before { background: #c49b00; }
    .sb-confirmed { background: rgba(59,130,246,0.12); color: #2563eb; }
    .sb-confirmed::before { background: #2563eb; }
    .sb-driver_assigned { background: rgba(249,115,22,0.12); color: #ea580c; }
    .sb-driver_assigned::before { background: #ea580c; }
    .sb-started   { background: rgba(139,92,246,0.12); color: #7c3aed; }
    .sb-started::before { background: #7c3aed; }
    .sb-completed { background: rgba(16,185,129,0.12); color: #059669; }
    .sb-completed::before { background: #059669; }
    .sb-cancelled { background: rgba(239,68,68,0.12); color: #dc2626; }
    .sb-cancelled::before { background: #dc2626; }

    /*==== Empty state ====*/
    .mb-empty {
      padding: 60px 24px; text-align: center; color: var(--text-muted);
    }
    .mb-empty i { font-size: 3.5rem; opacity: 0.2; display: block; margin: 0 auto 18px; }
    .mb-empty p.title { font-size: 1.1rem; font-weight: 700; margin-bottom: 6px; color: var(--text-dark); }

    /*==== Pagination ====*/
    .mb-pagination {
      padding: 16px 24px; border-top: 1px solid var(--border);
      display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 12px;
    }
    .mb-pagination .pg-info { font-size: 0.82rem; color: var(--text-muted); }
    .mb-pagination .pg-links { display: flex; gap: 6px; }
    .mb-pagination .pg-links a,
    .mb-pagination .pg-links span {
      display: flex; align-items: center; justify-content: center;
      width: 36px; height: 36px; border-radius: var(--radius-sm);
      font-size: 0.85rem; font-weight: 600;
      border: 1.5px solid var(--border); color: var(--text-dark);
      transition: var(--transition);
    }
    .mb-pagination .pg-links a:hover { border-color: var(--primary); color: var(--primary); }
    .mb-pagination .pg-links span.active { background: var(--primary); color: var(--text-dark); border-color: var(--primary); }
    .mb-pagination .pg-links span.disabled { opacity: 0.35; cursor: default; }

    @media (max-width: 900px) {
      .mb-stats-row { grid-template-columns: 1fr 1fr; }
    }
    @media (max-width: 600px) {
      .mb-stats-row { grid-template-columns: 1fr 1fr; }
      .mb-banner-inner { flex-direction: column; }
      .mb-filter-bar { flex-direction: column; align-items: stretch; }
      .mb-filter-bar .search-box { min-width: unset; }
      .mb-card-header { flex-direction: column; align-items: flex-start; }
    }
  </style>
</head>
<body class="mb-page">

<!-- Navbar -->
<nav id="navbar" class="scrolled">
  <div class="container nav-inner">
    <a href="{{ route('home') }}" class="nav-logo">CAB<span>X</span></a>
    <ul class="nav-menu">
      <li><a href="{{ route('home') }}"><i class="fas fa-home"></i> Home</a></li>
      <li>
        <form action="{{ route('traveller.logout') }}" method="POST" style="margin: 0; display: inline;">
            @csrf
            <button type="submit" style="background:none; border:none; color:inherit; font:inherit; cursor:pointer; padding: 15px 20px;">
                <i class="fas fa-sign-out-alt"></i> Logout
            </button>
        </form>
      </li>
    </ul>
    <div class="nav-actions">
      <form method="POST" action="{{ route('traveller.logout') }}" style="margin:0">
        @csrf
        <button type="submit" class="btn-nav" style="background:rgba(239,68,68,0.15);color:#dc2626;border:1px solid rgba(239,68,68,0.3)">
          <i class="fas fa-sign-out-alt"></i> Logout
        </button>
      </form>
      <button class="hamburger" id="hamburger" aria-label="Menu">
        <span></span><span></span><span></span>
      </button>
    </div>
  </div>
</nav>

<!-- Banner -->
<div class="mb-banner">
  <div class="container">
    <div class="mb-banner-inner">
      <div class="mb-banner-title">
        <h1><i class="fas fa-history" style="color:var(--primary);margin-right:12px"></i>My Bookings</h1>
        <p>Track, manage and review all your rides in one place.</p>
        <div class="mb-breadcrumb">
          <a href="{{ route('home') }}"><i class="fas fa-home"></i> Home</a>
          <span class="sep">/</span>
          <a href="{{ route('frontend.profile') }}">My Profile</a>
          <span class="sep">/</span>
          <span style="color:#fff">My Bookings</span>
        </div>
      </div>
      <a href="{{ route('home') }}" class="btn-primary" style="padding:12px 24px;font-size:0.9rem">
        <i class="fas fa-plus"></i> New Booking
      </a>
    </div>
  </div>
</div>

<!-- Body -->
<div class="mb-body">
  <div class="container">

    <!-- Stats Row -->
    <div class="mb-stats-row">
      <a href="{{ route('frontend.my-bookings') }}" style="text-decoration:none">
        <div class="stat-tile">
          <div class="stat-tile-icon yellow"><i class="fas fa-ticket-alt"></i></div>
          <div>
            <div class="stat-tile-num">{{ $stats['total'] }}</div>
            <div class="stat-tile-label">Total Bookings</div>
          </div>
        </div>
      </a>
      <a href="{{ route('frontend.my-bookings', ['status' => 'pending']) }}" style="text-decoration:none">
        <div class="stat-tile blue">
          <div class="stat-tile-icon blue"><i class="fas fa-clock"></i></div>
          <div>
            <div class="stat-tile-num">{{ $stats['pending'] }}</div>
            <div class="stat-tile-label">Active / Pending</div>
          </div>
        </div>
      </a>
      <a href="{{ route('frontend.my-bookings', ['status' => 'completed']) }}" style="text-decoration:none">
        <div class="stat-tile green">
          <div class="stat-tile-icon green"><i class="fas fa-check-circle"></i></div>
          <div>
            <div class="stat-tile-num">{{ $stats['completed'] }}</div>
            <div class="stat-tile-label">Completed</div>
          </div>
        </div>
      </a>
      <a href="{{ route('frontend.my-bookings', ['status' => 'cancelled']) }}" style="text-decoration:none">
        <div class="stat-tile red">
          <div class="stat-tile-icon red"><i class="fas fa-times-circle"></i></div>
          <div>
            <div class="stat-tile-num">{{ $stats['cancelled'] }}</div>
            <div class="stat-tile-label">Cancelled</div>
          </div>
        </div>
      </a>
    </div>

    <!-- Bookings Card -->
    <div class="mb-card">

      <!-- Header with Filters -->
      <div class="mb-card-header">
        <div class="mb-card-title">
          <i class="fas fa-list-alt"></i>
          Booking History
          @if(request('status') || request('search'))
            <span class="active-filter-badge">
              {{ ucfirst(request('status', request('search'))) }}
              <a href="{{ route('frontend.my-bookings') }}"><i class="fas fa-times"></i></a>
            </span>
          @endif
        </div>

        <form method="GET" action="{{ route('frontend.my-bookings') }}" id="filter-form">
          <div class="mb-filter-bar">
            <div class="search-box">
              <i class="fas fa-search"></i>
              <input type="text" name="search" value="{{ request('search') }}" placeholder="Booking ID / Location…" id="search-input" />
            </div>
            <select name="status" onchange="document.getElementById('filter-form').submit()">
              <option value="">All Statuses</option>
              @foreach(['pending' => 'Pending', 'confirmed' => 'Confirmed', 'driver_assigned' => 'Driver Assigned', 'started' => 'Started', 'completed' => 'Completed', 'cancelled' => 'Cancelled'] as $val => $label)
                <option value="{{ $val }}" {{ request('status') === $val ? 'selected' : '' }}>{{ $label }}</option>
              @endforeach
            </select>
            <button type="submit" class="mb-filter-btn primary"><i class="fas fa-filter"></i> Filter</button>
            @if(request('status') || request('search'))
              <a href="{{ route('frontend.my-bookings') }}" class="mb-filter-btn outline"><i class="fas fa-undo"></i> Clear</a>
            @endif
          </div>
        </form>
      </div>

      <!-- Table -->
      @if($bookings->isEmpty())
        <div class="mb-empty">
          <i class="fas fa-car-side"></i>
          <p class="title">No bookings found</p>
          <p style="font-size:0.88rem;margin-bottom:20px">
            @if(request('status') || request('search'))
              Try changing your filter or search term.
            @else
              You haven't made any bookings yet. Let's change that!
            @endif
          </p>
          @if(request('status') || request('search'))
            <a href="{{ route('frontend.my-bookings') }}" class="btn-outline" style="padding:10px 24px;font-size:0.88rem">
              <i class="fas fa-undo"></i> Clear Filters
            </a>
          @else
            <a href="{{ route('home') }}" class="btn-primary" style="padding:12px 28px;font-size:0.9rem">
              <i class="fas fa-car"></i> Book a Ride Now
            </a>
          @endif
        </div>
      @else
        <div class="mb-table-wrap">
          <table class="mb-table">
            <thead>
              <tr>
                <th>#</th>
                <th>Booking ID</th>
                <th>Route</th>
                <th>Car & Driver</th>
                <th>Date & Time</th>
                <th>Fare / Dist</th>
                <th>Status</th>
              </tr>
            </thead>
            <tbody>
              @foreach($bookings as $i => $booking)
                <tr>
                  <td style="color:var(--text-muted);font-size:0.8rem">
                    {{ ($bookings->currentPage() - 1) * $bookings->perPage() + $loop->iteration }}
                  </td>
                  <td>
                    <div class="bk-id">#{{ $booking->booking_number }}</div>
                    @if($booking->car)
                      <div class="bk-car"><i class="fas fa-car" style="margin-right:4px"></i>{{ $booking->car->name }}</div>
                    @endif
                  </td>
                  <td class="bk-route">
                    <div class="bk-pickup">
                      <i class="fas fa-map-marker-alt"></i>
                      {{ Str::limit($booking->pickup_location, 30) }}
                    </div>
                    <div class="bk-drop">
                      <i class="fas fa-flag-checkered"></i>
                      {{ Str::limit($booking->drop_location, 30) }}
                    </div>
                  </td>
                  <td style="vertical-align:top; padding-top:18px;">
                    @if($booking->car)
                      <div style="font-size:1rem;font-weight:600">{{ $booking->car->car_type ? ucfirst($booking->car->car_type) : '—' }}</div>
                      <div style="font-size:0.9rem;color:var(--text-muted);margin-bottom:6px;">{{ $booking->car->brand ?? '' }} {{ $booking->car->model ?? '' }}</div>
                    @else
                      <div style="font-size:1rem;color:var(--text-muted);margin-bottom:6px;">—</div>
                    @endif

                    @if(in_array($booking->status, ['driver_assigned', 'started', 'completed']) && $booking->driver)
                      <div style="display:flex; align-items:center; gap:10px; margin-top:12px; padding-top:12px; border-top:1px dashed var(--border);">
                        @if($booking->driver->profile_photo)
                          <img src="{{ asset('storage/' . $booking->driver->profile_photo) }}" style="width:40px; height:40px; border-radius:50%; object-fit:cover; box-shadow:0 2px 4px rgba(0,0,0,0.1);" alt="Driver">
                        @else
                          <div style="width:40px; height:40px; border-radius:50%; background:rgba(245,197,24,0.2); color:#c49b00; display:flex; align-items:center; justify-content:center; font-size:1rem; font-weight:bold;">
                            {{ strtoupper(substr($booking->driver->user->name, 0, 1)) }}
                          </div>
                        @endif
                        <div>
                          <div style="font-size:1rem;font-weight:600; line-height:1.3; color:var(--text-dark);">{{ $booking->driver->user->name ?? '—' }}</div>
                          <div style="font-size:0.88rem;color:var(--text-muted); line-height:1.3; margin-top:4px;">
                            <i class="fas fa-phone-alt" style="margin-right:4px;font-size:0.85rem;"></i>{{ $booking->driver->phone ?? '—' }}
                          </div>
                        </div>
                      </div>
                    @else
                      <div style="font-size:0.9rem;color:var(--text-muted);margin-top:12px;padding-top:12px;border-top:1px dashed var(--border);font-style:italic;">
                        No driver assigned
                      </div>
                    @endif
                  </td>
                  <td>
                    <div class="bk-date">
                      <i class="fas fa-calendar-alt" style="color:var(--primary);margin-right:5px"></i>
                      {{ $booking->pickup_datetime ? \Carbon\Carbon::parse($booking->pickup_datetime)->format('d M Y') : '—' }}
                    </div>
                    <div class="bk-time">
                      <i class="fas fa-clock" style="margin-right:4px"></i>
                      {{ $booking->pickup_datetime ? \Carbon\Carbon::parse($booking->pickup_datetime)->format('h:i A') : '' }}
                    </div>
                  </td>
                  <td>
                    <div class="bk-fare">
                      {{ $booking->estimated_fare ? '₹'.number_format($booking->estimated_fare, 0) : '—' }}
                    </div>
                    @if($booking->estimated_km)
                      <div class="bk-km"><i class="fas fa-route" style="margin-right:3px"></i>{{ number_format($booking->estimated_km, 1) }} km</div>
                    @endif
                  </td>
                  <td>
                    <div class="status-badge sb-{{ $booking->status }}">
                      {{ ucfirst(str_replace('_', ' ', $booking->status)) }}
                    </div>
                  </td>
                </tr>
              @endforeach
            </tbody>
          </table>
        </div>

        <!-- Pagination -->
        @if($bookings->hasPages())
          <div class="mb-pagination">
            <div class="pg-info">
              Showing {{ $bookings->firstItem() }}–{{ $bookings->lastItem() }} of {{ $bookings->total() }} bookings
            </div>
            <div class="pg-links">
              {{-- Previous --}}
              @if($bookings->onFirstPage())
                <span class="disabled"><i class="fas fa-chevron-left"></i></span>
              @else
                <a href="{{ $bookings->previousPageUrl() }}"><i class="fas fa-chevron-left"></i></a>
              @endif

              {{-- Pages --}}
              @foreach($bookings->getUrlRange(max(1,$bookings->currentPage()-2), min($bookings->lastPage(),$bookings->currentPage()+2)) as $page => $url)
                @if($page == $bookings->currentPage())
                  <span class="active">{{ $page }}</span>
                @else
                  <a href="{{ $url }}">{{ $page }}</a>
                @endif
              @endforeach

              {{-- Next --}}
              @if($bookings->hasMorePages())
                <a href="{{ $bookings->nextPageUrl() }}"><i class="fas fa-chevron-right"></i></a>
              @else
                <span class="disabled"><i class="fas fa-chevron-right"></i></span>
              @endif
            </div>
          </div>
        @endif
      @endif

    </div>{{-- /mb-card --}}
  </div>{{-- /container --}}
</div>{{-- /mb-body --}}

<script src="{{ asset('cabx/script.js') }}"></script>
<script>
  // Service Worker Registration
  if ('serviceWorker' in navigator) {
    window.addEventListener('load', function() {
      navigator.serviceWorker.register('/sw.js').then(function(reg) {
        console.log('SW registered:', reg.scope);
      }).catch(function(err) {
        console.log('SW failed:', err);
      });
    });
  }

  // Live search with debounce
  let searchTimer;
  document.getElementById('search-input').addEventListener('input', function () {
    clearTimeout(searchTimer);
    searchTimer = setTimeout(() => document.getElementById('filter-form').submit(), 500);
  });
</script>
</body>
</html>
