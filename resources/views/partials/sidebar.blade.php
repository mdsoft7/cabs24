@php
    $siteSetting = \App\Models\SiteSetting::first();
@endphp
<div class="app-menu navbar-menu">
    <!-- LOGO -->
    <div class="navbar-brand-box">
        <!-- Dark Logo-->
        <a href="{{ url('/') }}" class="logo logo-dark">
            <span class="logo-sm">
                <img src="{{ (!empty($siteSetting) && !empty($siteSetting->favicon)) ? asset('storage/' . $siteSetting->favicon) : asset('assets/images/logo-sm.png') }}" alt="" style="max-height: 35px; width: auto; object-fit: contain;">
            </span>
            <span class="logo-lg">
                <img src="{{ (!empty($siteSetting) && !empty($siteSetting->logo)) ? asset('storage/' . $siteSetting->logo) : asset('assets/images/logo-dark.png') }}" alt="" style="max-height: 55px; width: auto; object-fit: contain;">
            </span>
        </a>
        <!-- Light Logo-->
        <a href="{{ url('/') }}" class="logo logo-light">
            <span class="logo-sm">
                <img src="{{ (!empty($siteSetting) && !empty($siteSetting->favicon)) ? asset('storage/' . $siteSetting->favicon) : asset('assets/images/logo-sm.png') }}" alt="" style="max-height: 35px; width: auto; object-fit: contain;">
            </span>
            <span class="logo-lg">
                <img src="{{ (!empty($siteSetting) && !empty($siteSetting->logo)) ? asset('storage/' . $siteSetting->logo) : asset('assets/images/logo-light.png') }}" alt="" style="max-height: 55px; width: auto; object-fit: contain;">
            </span>
        </a>
        <button type="button" class="btn btn-sm p-0 fs-20 header-item float-end btn-vertical-sm-hover"
            id="vertical-hover">
            <i class="ri-record-circle-line"></i>
        </button>
    </div>

    <div id="scrollbar">
        <div class="container-fluid">

            <div id="two-column-menu">
            </div>
            <ul class="navbar-nav" id="navbar-nav">
                <li class="menu-title"><span data-key="t-menu">Menu</span></li>
                
                @if(auth()->user()->hasRole('admin'))
                    {{-- Admin Module --}}
                    <li class="nav-item">
                        <a class="nav-link menu-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">
                            <i class="ri-dashboard-2-line"></i> <span data-key="t-dashboard">Dashboard</span>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link menu-link {{ request()->routeIs('admin.cars.*') ? 'active' : '' }}" href="{{ route('admin.cars.index') }}">
                            <i class="ri-car-line"></i> <span data-key="t-cars">Cars Management</span>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link menu-link {{ request()->routeIs('admin.drivers.*') ? 'active' : '' }}" href="{{ route('admin.drivers.index') }}">
                            <i class="ri-steering-line"></i> <span data-key="t-drivers">Drivers Management</span>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link menu-link {{ request()->routeIs('admin.bookings.*') ? 'active' : '' }}" href="{{ route('admin.bookings.index') }}">
                            <i class="ri-calendar-check-line"></i> <span data-key="t-bookings">Bookings</span>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link menu-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}" href="{{ route('admin.users.index') }}">
                            <i class="ri-team-line"></i> <span data-key="t-users">User Management</span>
                        </a>
                    </li>

                    {{-- Dynamic Modules if using them --}}
                    @php
                        $modulesByCategory = App\Models\Module::all()->groupBy(function($item) {
                            return $item->category ?: 'General';
                        });
                    @endphp

                    @foreach($modulesByCategory as $category => $categoryModules)
                        @php
                            $visibleModules = $categoryModules->filter(function($m) {
                                return auth()->user()->hasModule($m->slug);
                            });
                        @endphp

                        @if($visibleModules->count() > 0)
                            <li class="menu-title mt-2"><span data-key="t-{{ \Illuminate\Support\Str::slug($category) }}">{{ $category }}</span></li>
                            @foreach($visibleModules as $module)
                                <li class="nav-item">
                                    <a class="nav-link menu-link {{ request()->routeIs($module->route_name) ? 'active' : '' }}" href="{{ route($module->route_name) }}">
                                        <i class="{{ $module->icon }}"></i> <span data-key="t-{{ $module->slug }}">{{ $module->name }}</span>
                                    </a>
                                </li>
                            @endforeach
                        @endif
                    @endforeach

                @elseif(auth()->user()->hasRole('traveller'))
                    {{-- Traveller Module --}}
                    <li class="nav-item">
                        <a class="nav-link menu-link {{ request()->routeIs('traveller.dashboard') ? 'active' : '' }}" href="{{ route('traveller.dashboard') }}">
                            <i class="ri-dashboard-2-line"></i> <span data-key="t-dashboard">Dashboard</span>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link menu-link {{ request()->routeIs('traveller.search-cars') ? 'active' : '' }}" href="{{ route('traveller.search-cars') }}">
                            <i class="ri-search-line"></i> <span data-key="t-search">Search Cars</span>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link menu-link {{ request()->routeIs('traveller.bookings') ? 'active' : '' }}" href="{{ route('traveller.bookings') }}">
                            <i class="ri-history-line"></i> <span data-key="t-history">My Bookings</span>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link menu-link {{ request()->routeIs('traveller.profile') ? 'active' : '' }}" href="{{ route('traveller.profile') }}">
                            <i class="ri-user-settings-line"></i> <span data-key="t-profile">Profile</span>
                        </a>
                    </li>

                @elseif(auth()->user()->hasRole('driver'))
                    {{-- Driver Module --}}
                    <li class="nav-item">
                        <a class="nav-link menu-link {{ request()->routeIs('driver.dashboard') ? 'active' : '' }}" href="{{ route('driver.dashboard') }}">
                            <i class="ri-dashboard-2-line"></i> <span data-key="t-dashboard">Dashboard</span>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link menu-link {{ request()->routeIs('driver.bookings') ? 'active' : '' }}" href="{{ route('driver.bookings') }}">
                            <i class="ri-calendar-line"></i> <span data-key="t-bookings">New & Active Rides</span>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link menu-link {{ request()->routeIs('driver.trip-history') ? 'active' : '' }}" href="{{ route('driver.trip-history') }}">
                            <i class="ri-history-line"></i> <span data-key="t-history">Trip History</span>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link menu-link {{ request()->routeIs('driver.profile') ? 'active' : '' }}" href="{{ route('driver.profile') }}">
                            <i class="ri-user-settings-line"></i> <span data-key="t-profile">Profile & Documents</span>
                        </a>
                    </li>
                @endif
            </ul>
        </div>
        <!-- Sidebar -->
    </div>

    <div class="sidebar-background"></div>
</div>