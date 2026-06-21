<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>My Profile – Cabs24</title>
  <meta name="description" content="Manage your Cabs24 traveller profile and view your booking history." />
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
    /* ---- Profile Page Specific Styles ---- */
    .profile-wrapper {
      min-height: 100vh;
      background: var(--bg-light);
      padding: 100px 0 60px;
    }
    .profile-header-banner {
      background: linear-gradient(135deg, #1a1a2e 0%, #16213e 50%, #0f3460 100%);
      padding: 50px 0 80px;
      position: relative;
      overflow: hidden;
    }
    .profile-header-banner::before {
      content: '';
      position: absolute; inset: 0;
      background: url('https://images.unsplash.com/photo-1571068316344-75bc76f77890?w=1600&q=80') center/cover no-repeat;
      opacity: 0.08;
    }
    .profile-header-content {
      position: relative; z-index: 1;
      display: flex; align-items: center; gap: 28px;
    }
    .profile-avatar-lg {
      width: 90px; height: 90px; border-radius: 50%;
      background: var(--primary);
      display: flex; align-items: center; justify-content: center;
      font-size: 2.2rem; font-weight: 800; color: var(--text-dark);
      border: 4px solid rgba(255,255,255,0.2);
      flex-shrink: 0;
    }
    .profile-header-text h1 {
      color: #fff; font-size: 1.8rem; font-weight: 800; margin-bottom: 6px;
    }
    .profile-header-text p { color: rgba(255,255,255,0.6); font-size: 0.95rem; }
    .profile-header-text .verified-badge {
      display: inline-flex; align-items: center; gap: 6px;
      background: rgba(245,197,24,0.15); border: 1px solid rgba(245,197,24,0.3);
      color: var(--primary); padding: 4px 12px; border-radius: 50px;
      font-size: 0.78rem; font-weight: 600; margin-top: 8px;
    }

    /* Cards lift up over the banner */
    .profile-cards-row {
      margin-top: -50px;
      position: relative; z-index: 10;
    }
    .profile-grid {
      display: grid;
      grid-template-columns: 300px 1fr;
      gap: 24px;
    }
    .p-card {
      background: var(--bg-card);
      border: 1px solid var(--border);
      border-radius: var(--radius-lg);
      box-shadow: var(--shadow-md);
      overflow: hidden;
    }
    .p-card-header {
      padding: 20px 24px;
      border-bottom: 1px solid var(--border);
      display: flex; align-items: center; gap: 12px;
    }
    .p-card-header i {
      width: 38px; height: 38px; border-radius: 50%;
      background: rgba(245,197,24,0.1);
      display: flex; align-items: center; justify-content: center;
      color: var(--primary); font-size: 1rem;
    }
    .p-card-header h3 { font-size: 1rem; font-weight: 700; margin: 0; }
    .p-card-body { padding: 24px; }

    /* Sidebar info items */
    .info-item {
      display: flex; align-items: flex-start; gap: 14px;
      padding: 14px 0; border-bottom: 1px solid var(--border);
    }
    .info-item:last-child { border-bottom: none; padding-bottom: 0; }
    .info-item .info-icon {
      width: 36px; height: 36px; border-radius: 50%;
      background: rgba(245,197,24,0.08);
      display: flex; align-items: center; justify-content: center;
      color: var(--primary); font-size: 0.85rem; flex-shrink: 0;
    }
    .info-item .info-label { font-size: 0.75rem; color: var(--text-muted); margin-bottom: 2px; }
    .info-item .info-value { font-size: 0.9rem; font-weight: 600; }

    /* Form styles matching the booking form palette */
    .pf-group {
      display: flex; flex-direction: column; gap: 6px; margin-bottom: 18px;
    }
    .pf-group label { font-size: 0.85rem; font-weight: 600; color: var(--text-muted); }
    .pf-group input, .pf-group textarea, .pf-group select {
      padding: 12px 16px;
      background: var(--bg-light);
      border: 1.5px solid var(--border);
      border-radius: var(--radius-sm);
      font-size: 0.95rem; color: var(--text-dark);
      font-family: var(--font);
      transition: var(--transition);
      width: 100%;
    }
    .pf-group input:focus, .pf-group textarea:focus {
      border-color: var(--primary); outline: none;
      box-shadow: 0 0 0 3px rgba(245,197,24,0.15);
    }
    .pf-group input[disabled] {
      background: var(--border); cursor: not-allowed; opacity: 0.6;
    }
    .pf-row { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }

    /* Status badge for bookings */
    .status-pill {
      display: inline-block; padding: 3px 10px;
      border-radius: 50px; font-size: 0.72rem; font-weight: 700;
      text-transform: uppercase; letter-spacing: 0.5px;
    }
    .sp-pending   { background: rgba(245,197,24,0.15); color: #c49b00; }
    .sp-confirmed { background: rgba(59,130,246,0.15); color: #2563eb; }
    .sp-completed { background: rgba(16,185,129,0.15); color: #059669; }
    .sp-cancelled { background: rgba(239,68,68,0.15);  color: #dc2626; }
    .sp-started   { background: rgba(139,92,246,0.15); color: #7c3aed; }
    .sp-driver_assigned { background: rgba(249,115,22,0.15); color: #ea580c; }

    /* Booking mini cards */
    .booking-mini {
      display: flex; align-items: center; gap: 16px;
      padding: 14px; border-radius: var(--radius-sm);
      border: 1px solid var(--border); margin-bottom: 12px;
      background: var(--bg-light);
      transition: var(--transition);
    }
    .booking-mini:hover { border-color: var(--primary); background: rgba(245,197,24,0.03); }
    .booking-mini:last-child { margin-bottom: 0; }
    .booking-mini .bm-icon {
      width: 42px; height: 42px; border-radius: 50%;
      background: linear-gradient(135deg, var(--primary), var(--primary-dark));
      display: flex; align-items: center; justify-content: center;
      color: var(--text-dark); font-size: 1rem; flex-shrink: 0;
    }
    .booking-mini .bm-info { flex: 1; min-width: 0; }
    .booking-mini .bm-id { font-size: 0.78rem; font-weight: 700; color: var(--primary); }
    .booking-mini .bm-route { font-size: 0.82rem; color: var(--text-muted); overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
    .booking-mini .bm-date { font-size: 0.75rem; color: var(--text-muted); }
    .booking-mini .bm-fare { font-size: 0.9rem; font-weight: 700; }

    /* Alert */
    .profile-alert {
      padding: 14px 18px; border-radius: var(--radius-sm);
      margin-bottom: 20px; display: flex; align-items: center; gap: 10px;
      font-size: 0.9rem; font-weight: 500;
    }
    .profile-alert.success {
      background: rgba(16,185,129,0.1); border: 1px solid rgba(16,185,129,0.25); color: #059669;
    }
    .profile-alert.error {
      background: rgba(239,68,68,0.1); border: 1px solid rgba(239,68,68,0.25); color: #dc2626;
    }

    /* Nav */
    .pf-nav {
      display: flex; gap: 4px; margin-bottom: 0;
      border-bottom: 1px solid var(--border);
      padding: 0 24px;
    }
    .pf-tab {
      padding: 12px 18px; font-size: 0.88rem; font-weight: 600;
      color: var(--text-muted); cursor: pointer;
      border-bottom: 2px solid transparent; margin-bottom: -1px;
      transition: var(--transition);
    }
    .pf-tab.active { color: var(--primary); border-bottom-color: var(--primary); }
    .pf-tab-content { display: none; padding: 24px; }
    .pf-tab-content.active { display: block; }

    @media (max-width: 900px) {
      .profile-grid { grid-template-columns: 1fr; }
    }
    @media (max-width: 600px) {
      .pf-row { grid-template-columns: 1fr; }
      .profile-header-content { flex-direction: column; text-align: center; }
    }
  </style>
</head>
<body>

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

<!-- Hero Banner -->
<div class="profile-header-banner">
  <div class="container">
    <div class="profile-header-content">
      <div class="profile-avatar-lg">
        {{ strtoupper(substr($user->name, 0, 1)) }}
      </div>
      <div class="profile-header-text">
        <h1>{{ $user->name }}</h1>
        <p><i class="fas fa-envelope" style="margin-right:6px"></i>{{ $user->email }}</p>
        @if($profile->phone)
          <p><i class="fas fa-phone" style="margin-right:6px"></i>{{ $profile->phone }}</p>
        @endif
        <div class="verified-badge"><i class="fas fa-check-circle"></i> Verified Traveller</div>
      </div>
    </div>
  </div>
</div>

<!-- Profile Content -->
<div class="profile-wrapper" style="padding-top: 0;">
  <div class="container profile-cards-row">

    @if(session('success'))
      <div class="profile-alert success" style="margin-bottom:20px">
        <i class="fas fa-check-circle"></i> {{ session('success') }}
      </div>
    @endif

    @if($errors->any())
      <div class="profile-alert error" style="margin-bottom:20px">
        <i class="fas fa-exclamation-circle"></i> {{ $errors->first() }}
      </div>
    @endif

    <div class="profile-grid">

      <!-- Sidebar -->
      <div>
        <div class="p-card">
          <div class="p-card-header">
            <i class="fas fa-id-card"></i>
            <h3>Account Summary</h3>
          </div>
          <div class="p-card-body">
            <div class="info-item">
              <div class="info-icon"><i class="fas fa-user"></i></div>
              <div>
                <div class="info-label">Full Name</div>
                <div class="info-value">{{ $user->name }}</div>
              </div>
            </div>
            <div class="info-item">
              <div class="info-icon"><i class="fas fa-envelope"></i></div>
              <div>
                <div class="info-label">Email</div>
                <div class="info-value">{{ $user->email }}</div>
              </div>
            </div>
            <div class="info-item">
              <div class="info-icon"><i class="fas fa-phone"></i></div>
              <div>
                <div class="info-label">Phone</div>
                <div class="info-value">{{ $profile->phone ?? '—' }}</div>
              </div>
            </div>
            <div class="info-item">
              <div class="info-icon"><i class="fas fa-map-marker-alt"></i></div>
              <div>
                <div class="info-label">City / State</div>
                <div class="info-value">
                  {{ $profile->city ?? '—' }}{{ $profile->state ? ', ' . $profile->state : '' }}
                </div>
              </div>
            </div>
            <div class="info-item">
              <div class="info-icon"><i class="fas fa-calendar-alt"></i></div>
              <div>
                <div class="info-label">Member Since</div>
                <div class="info-value">{{ $user->created_at->format('M Y') }}</div>
              </div>
            </div>
          </div>
        </div>

        <!-- Quick Stats -->
        <div class="p-card" style="margin-top: 20px;">
          <div class="p-card-header">
            <i class="fas fa-chart-bar"></i>
            <h3>Booking Stats</h3>
          </div>
          <div class="p-card-body" style="display:grid;grid-template-columns:1fr 1fr;gap:16px;text-align:center;">
            @php
              $total     = $bookings->count();
              $completed = $bookings->where('status','completed')->count();
              $pending   = $bookings->whereIn('status',['pending','confirmed'])->count();
              $cancelled = $bookings->where('status','cancelled')->count();
            @endphp
            <div style="padding:12px;background:rgba(245,197,24,0.08);border-radius:10px;border:1px solid rgba(245,197,24,0.15)">
              <div style="font-size:1.6rem;font-weight:800;color:var(--primary)">{{ $total }}</div>
              <div style="font-size:0.75rem;color:var(--text-muted)">Total</div>
            </div>
            <div style="padding:12px;background:rgba(16,185,129,0.08);border-radius:10px;border:1px solid rgba(16,185,129,0.15)">
              <div style="font-size:1.6rem;font-weight:800;color:#059669">{{ $completed }}</div>
              <div style="font-size:0.75rem;color:var(--text-muted)">Completed</div>
            </div>
            <div style="padding:12px;background:rgba(59,130,246,0.08);border-radius:10px;border:1px solid rgba(59,130,246,0.15)">
              <div style="font-size:1.6rem;font-weight:800;color:#2563eb">{{ $pending }}</div>
              <div style="font-size:0.75rem;color:var(--text-muted)">Active</div>
            </div>
            <div style="padding:12px;background:rgba(239,68,68,0.08);border-radius:10px;border:1px solid rgba(239,68,68,0.15)">
              <div style="font-size:1.6rem;font-weight:800;color:#dc2626">{{ $cancelled }}</div>
              <div style="font-size:0.75rem;color:var(--text-muted)">Cancelled</div>
            </div>
          </div>
        </div>
      </div>

      <!-- Main Content -->
      <div class="p-card">
        <!-- Tabs -->
        <div class="pf-nav">
          <div class="pf-tab active" data-tab="edit"><i class="fas fa-edit" style="margin-right:6px"></i> Edit Profile</div>
          <div class="pf-tab" data-tab="bookings"><i class="fas fa-car" style="margin-right:6px"></i> Recent Bookings</div>
        </div>

        <!-- Edit Profile Tab -->
        <div class="pf-tab-content active" id="tab-edit">
          <form action="{{ route('frontend.profile.update') }}" method="POST">
            @csrf

            <div class="pf-row">
              <div class="pf-group">
                <label><i class="fas fa-user" style="margin-right:6px;color:var(--primary)"></i> Full Name *</label>
                <input type="text" name="name" value="{{ old('name', $user->name) }}" required placeholder="Your full name" />
              </div>
              <div class="pf-group">
                <label><i class="fas fa-envelope" style="margin-right:6px;color:var(--primary)"></i> Email Address</label>
                <input type="email" value="{{ $user->email }}" disabled placeholder="Email address" />
                <small style="color:var(--text-muted);font-size:0.75rem">Email cannot be changed</small>
              </div>
            </div>

            <div class="pf-row">
              <div class="pf-group">
                <label><i class="fas fa-phone" style="margin-right:6px;color:var(--primary)"></i> Phone Number</label>
                <input type="tel" name="phone" value="{{ old('phone', $profile->phone) }}" placeholder="e.g. 9876543210" />
              </div>
              <div class="pf-group">
                <label><i class="fas fa-calendar" style="margin-right:6px;color:var(--primary)"></i> Date of Birth</label>
                <input type="date" name="dob" value="{{ old('dob', $profile->dob ? \Carbon\Carbon::parse($profile->dob)->format('Y-m-d') : '') }}" />
              </div>
            </div>

            <div class="pf-group">
              <label><i class="fas fa-home" style="margin-right:6px;color:var(--primary)"></i> Full Address</label>
              <textarea name="address" rows="3" placeholder="House no., Street, Area...">{{ old('address', $profile->address) }}</textarea>
            </div>

            <div class="pf-row">
              <div class="pf-group">
                <label><i class="fas fa-city" style="margin-right:6px;color:var(--primary)"></i> City</label>
                <input type="text" name="city" value="{{ old('city', $profile->city) }}" placeholder="Your city" />
              </div>
              <div class="pf-group">
                <label><i class="fas fa-map" style="margin-right:6px;color:var(--primary)"></i> State</label>
                <input type="text" name="state" value="{{ old('state', $profile->state) }}" placeholder="Your state" />
              </div>
            </div>

            <div style="margin-top:8px; padding-top: 16px; border-top: 1px solid var(--border); display:flex; justify-content:flex-end; gap:12px;">
              <a href="{{ route('home') }}" class="btn-outline" style="padding:12px 28px; font-size:0.9rem;">
                <i class="fas fa-home"></i> Back to Home
              </a>
              <button type="submit" class="btn-primary" style="padding:12px 32px; font-size:0.9rem;">
                <i class="fas fa-save"></i> Save Changes
              </button>
            </div>
          </form>
        </div>

        <!-- Recent Bookings Tab -->
        <div class="pf-tab-content" id="tab-bookings">
          @if($bookings->isEmpty())
            <div style="text-align:center;padding:40px;color:var(--text-muted)">
              <i class="fas fa-car" style="font-size:3rem;opacity:0.3;display:block;margin-bottom:16px"></i>
              <p style="font-size:1rem;font-weight:600">No bookings yet</p>
              <p style="font-size:0.88rem">Book your first ride from the home page!</p>
              <a href="{{ route('home') }}" class="btn-primary" style="margin-top:16px;display:inline-flex;padding:12px 28px">
                <i class="fas fa-car"></i> Book a Ride
              </a>
            </div>
          @else
            @foreach($bookings as $booking)
              <div class="booking-mini">
                <div class="bm-icon">
                  <i class="fas fa-car"></i>
                </div>
                <div class="bm-info">
                  <div class="bm-id">#{{ $booking->booking_number }}</div>
                  <div class="bm-route">{{ Str::limit($booking->pickup_location, 25) }} → {{ Str::limit($booking->drop_location, 25) }}</div>
                  <div class="bm-date"><i class="fas fa-calendar" style="margin-right:4px"></i>{{ $booking->pickup_datetime ? \Carbon\Carbon::parse($booking->pickup_datetime)->format('d M Y, h:i A') : '—' }}</div>
                </div>
                <div style="text-align:right;flex-shrink:0">
                  <div class="status-pill sp-{{ $booking->status }}">{{ ucfirst(str_replace('_',' ',$booking->status)) }}</div>
                  @if($booking->estimated_fare)
                    <div class="bm-fare" style="margin-top:6px">₹{{ number_format($booking->estimated_fare, 0) }}</div>
                  @endif
                  @if($booking->car)
                    <div style="font-size:0.75rem;color:var(--text-muted);margin-top:3px">{{ $booking->car->name }}</div>
                  @endif
                </div>
              </div>
            @endforeach

            <div style="text-align:center;margin-top:20px">
              <a href="{{ route('frontend.my-bookings') }}" class="btn-primary" style="padding:10px 24px;font-size:0.88rem;display:inline-flex">
                <i class="fas fa-history"></i> View All Bookings
              </a>
            </div>
          @endif
        </div>
      </div>
    </div>

  </div>
</div>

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

  // Tab switching
  document.querySelectorAll('.pf-tab').forEach(tab => {
    tab.addEventListener('click', () => {
      document.querySelectorAll('.pf-tab').forEach(t => t.classList.remove('active'));
      document.querySelectorAll('.pf-tab-content').forEach(c => c.classList.remove('active'));
      tab.classList.add('active');
      document.getElementById('tab-' + tab.dataset.tab).classList.add('active');
    });
  });
</script>
</body>
</html>
