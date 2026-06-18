<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="light-style">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=no, minimum-scale=1.0, maximum-scale=1.0">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>Sign In - Toko Tawekal</title>

        {{-- @vite is kept for vite asset bundling if required by Alpine/etc. --}}
        @vite(['resources/css/app.css', 'resources/js/app.js'])

        @include('layouts.style')

        <!-- Helpers -->
        <script src="{{ asset('assets/vendor/js/helpers.js') }}"></script>
        <!-- Theme config -->
        <script src="{{ asset('assets/js/config.js') }}"></script>

        <!-- Set initial theme (light/dark) from localStorage -->
        <script>
          (function() {
            var savedTheme = localStorage.getItem('sneat-theme') || 'light';
            var html = document.documentElement;
            if (savedTheme === 'dark') {
              html.classList.remove('light-style');
              html.classList.add('dark-style');
            } else {
              html.classList.remove('dark-style');
              html.classList.add('light-style');
            }
          })();
        </script>
    </head>
    <body>
        <div class="min-h-screen d-flex align-items-center justify-content-center p-3" style="background: linear-gradient(135deg, #EEF2F6, #E0E7FF); min-height: 100vh;">
            <div class="w-100" style="max-width: 440px;">
                {{ $slot }}
            </div>
        </div>

        @include('layouts.script')
    </body>
</html>
