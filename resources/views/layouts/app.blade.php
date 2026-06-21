<!DOCTYPE html>
<html lang="en" data-layout="vertical" data-topbar="light" data-sidebar="dark">

<head>
    @include('partials.head')
    @stack('styles')
    <!-- Toastr CSS -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">
    <!-- Select2 CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css">
    <!-- Flatpickr CSS -->
    <link rel="stylesheet" href="{{ asset('assets/libs/flatpickr/flatpickr.min.css') }}">
    <!-- Admin Responsive CSS -->
    <link rel="stylesheet" href="{{ asset('assets/css/admin-responsive.css') }}">
    <!-- PWA Meta Tags -->
    <link rel="manifest" href="{{ asset('manifest.json') }}">
    <meta name="theme-color" content="#f5c518">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
    <meta name="apple-mobile-web-app-title" content="Cabs24 Admin">
    <link rel="apple-touch-icon" href="{{ asset('pwa/icon-192x192.png') }}">
    <meta name="mobile-web-app-capable" content="yes">
    <!-- Google Maps -->
    <script src="https://maps.googleapis.com/maps/api/js?key={{ config('services.google.maps_api_key') }}&libraries=places"></script>
</head>

<body>
    <div id="layout-wrapper">

        @include('partials.header')
        @include('partials.sidebar')

        <div class="main-content">
            <div class="page-content">
                <div class="container-fluid">
                    @yield('content')
                </div>
            </div>

            @include('partials.footer')
        </div>

    </div>

    @include('partials.settup')

    <!-- Core JS -->
    <script src="{{ asset('assets/libs/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('assets/libs/simplebar/simplebar.min.js') }}"></script>
    <script src="{{ asset('assets/libs/node-waves/waves.min.js') }}"></script>
    <script src="{{ asset('assets/libs/feather-icons/feather.min.js') }}"></script>
    <script src="{{ asset('assets/js/plugins.js') }}"></script>
    <script src="{{ asset('assets/js/app.js') }}"></script>

    <!-- JQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <!-- Select2 JS -->
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

    <!-- Flatpickr JS -->
    <script src="{{ asset('assets/libs/flatpickr/flatpickr.min.js') }}"></script>

    <!-- Toastr & Moment JS -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.29.4/moment.min.js"></script>
    
    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <!-- Global Init: Select2 + Flatpickr -->
    <script>
    $(document).ready(function() {
        // Auto-init Select2 on any .select2 or .js-example-basic-single element
        if (typeof $.fn.select2 !== 'undefined') {
            $('.select2, .js-example-basic-single').each(function() {
                var $el = $(this);
                if (!$el.data('select2')) {
                    $el.select2({
                        theme: 'bootstrap-5',
                        width: '100%',
                        placeholder: $el.data('placeholder') || 'Select an option',
                        allowClear: true
                    });
                }
            });
        }

        // Auto-init Flatpickr for data-provider="flatpickr"
        if (typeof flatpickr !== 'undefined') {
            $('[data-provider="flatpickr"]').each(function() {
                var format = $(this).data('date-format') || 'd M, Y';
                // Convert common display format to flatpickr format
                flatpickr(this, {
                    dateFormat: format,
                    allowInput: true
                });
            });
        }
    });
    </script>

    @stack('scripts')

    <!-- PWA Service Worker Registration -->
    <script>
    if ('serviceWorker' in navigator) {
        window.addEventListener('load', function() {
            navigator.serviceWorker.register('/sw.js')
                .then(function(registration) {
                    console.log('SW registered: ', registration.scope);
                })
                .catch(function(error) {
                    console.log('SW registration failed: ', error);
                });
        });
    }
    </script>
</body>
</html>
