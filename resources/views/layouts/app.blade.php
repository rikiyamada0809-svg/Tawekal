<!DOCTYPE html>

<html lang="en" class="light-style layout-navbar-fixed layout-menu-fixed" dir="ltr" data-theme="theme-default"
    data-assets-path="/assets/" data-template="vertical-menu-template">

<head>
    <meta charset="utf-8" />
    <meta name="viewport"
        content="width=device-width, initial-scale=1.0, user-scalable=no, minimum-scale=1.0, maximum-scale=1.0" />

    <title>@yield('title')</title>

    <meta name="description" content="" />

    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="{{ asset('assets/img/favicon/favicon.ico') }}" />
    
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    @include('layouts.style')

    <!-- Helpers -->
    <script src="{{ asset('assets/vendor/js/helpers.js') }}"></script>

    <!--? Config:  Mandatory theme config file contain global vars & default theme options -->
    <script src="{{ asset('assets/js/config.js') }}"></script>

    <!-- Dark mode + Sidebar init (before body renders to prevent FOUC) -->
    <script>
      (function() {
        // Dark mode: restore from localStorage
        var savedTheme = localStorage.getItem('sneat-theme') || 'light';
        var html = document.documentElement;
        if (savedTheme === 'dark') {
          html.classList.remove('light-style');
          html.classList.add('dark-style');
        } else {
          html.classList.remove('dark-style');
          html.classList.add('light-style');
        }

        // Sidebar collapsed: restore from localStorage
        var sidebarCollapsed = localStorage.getItem('sneat-sidebar-collapsed');
        if (sidebarCollapsed === 'true' && window.innerWidth >= 1200) {
          html.classList.add('layout-menu-collapsed');
        }
      })();
    </script>
</head>

<body>
    <!-- Layout wrapper -->
    <div class="layout-wrapper layout-content-navbar">
        <div class="layout-container">
            <!-- Menu -->


            <!-- / Menu -->
            @include('layouts.sidebar')
            <!-- Layout container -->
            <div class="layout-page">
                <!-- Navbar -->

                @include('layouts.navbar')

                <!-- / Navbar -->

                <!-- Content wrapper -->
                <div class="content-wrapper">
                    <!-- Content -->

                    <div class="container-xxl flex-grow-1 container-p-y">
                        @if(isset($title))
                            <h1 class="fw-bold py-3 mb-4">{{ $title }}</h1>
                        @elseif(View::hasSection('title'))
                            <h1 class="fw-bold py-3 mb-4">@yield('title')</h1>
                        @endif
                        
                        @yield('content')
                        {{ $slot ?? '' }}
                    </div>

                    <!-- Footer -->
                    @include('layouts.footer')
                    <!-- / Footer -->

                    <div class="content-backdrop fade"></div>
                </div>
                <!-- Content wrapper -->
            </div>
            <!-- / Layout page -->
        </div>

        <!-- Overlay -->
        <div class="layout-overlay layout-menu-toggle"></div>

        <!-- Drag Target Area To SlideIn Menu On Small Screens -->
        <div class="drag-target"></div>
    </div>
    <!-- / Layout wrapper -->

    @include('layouts.script')

    <!-- Success & Error Alert Messages via SweetAlert2 Popups -->
    @if(session('success'))
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil!',
                    text: "{{ session('success') }}",
                    confirmButtonColor: '#6366F1',
                    customClass: {
                        confirmButton: 'btn btn-primary'
                    },
                    buttonsStyling: false
                });
            });
        </script>
    @endif

    @if(session('error'))
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                Swal.fire({
                    icon: 'error',
                    title: 'Gagal!',
                    text: "{{ session('error') }}",
                    confirmButtonColor: '#6366F1',
                    customClass: {
                        confirmButton: 'btn btn-primary'
                    },
                    buttonsStyling: false
                });
            });
        </script>
    @endif

    <!-- Dark Mode & Sidebar Toggle Script -->
    <script>
      document.addEventListener('DOMContentLoaded', function() {
        // ==================== DARK MODE TOGGLE ====================
        var darkModeToggle = document.getElementById('dark-mode-toggle');
        var darkModeIcon = document.getElementById('dark-mode-icon');
        var html = document.documentElement;

        function updateDarkModeIcon() {
          if (html.classList.contains('dark-style')) {
            darkModeIcon.classList.remove('ti-moon-stars');
            darkModeIcon.classList.add('ti-sun');
          } else {
            darkModeIcon.classList.remove('ti-sun');
            darkModeIcon.classList.add('ti-moon-stars');
          }
        }

        // Set initial icon
        updateDarkModeIcon();

        if (darkModeToggle) {
          darkModeToggle.addEventListener('click', function() {
            if (html.classList.contains('light-style')) {
              html.classList.remove('light-style');
              html.classList.add('dark-style');
              localStorage.setItem('sneat-theme', 'dark');
            } else {
              html.classList.remove('dark-style');
              html.classList.add('light-style');
              localStorage.setItem('sneat-theme', 'light');
            }
            updateDarkModeIcon();

            // Re-initialize config colors for charts
            if (window.config && typeof window.Helpers !== 'undefined') {
              window.config.colors.cardColor = window.Helpers.getCssVar('paper-bg');
              window.config.colors.bodyBg = window.Helpers.getCssVar('body-bg');
              window.config.colors.bodyColor = window.Helpers.getCssVar('body-color');
              window.config.colors.headingColor = window.Helpers.getCssVar('heading-color');
              window.config.colors.textMuted = window.Helpers.getCssVar('secondary-color');
              window.config.colors.borderColor = window.Helpers.getCssVar('border-color');
            }
          });
        }

        // ==================== SIDEBAR COLLAPSIBLE TOGGLE ====================
        var sidebarToggleBtn = document.querySelector('.layout-menu-toggle');
        var menuToggleIcons = document.querySelectorAll('.menu-toggle-icon');

        // Sidebar toggle on desktop (collapse/expand)
        menuToggleIcons.forEach(function(icon) {
          icon.closest('a').addEventListener('click', function(e) {
            e.preventDefault();
            if (window.innerWidth >= 1200) {
              html.classList.toggle('layout-menu-collapsed');
              var isCollapsed = html.classList.contains('layout-menu-collapsed');
              localStorage.setItem('sneat-sidebar-collapsed', isCollapsed);
            }
          });
        });

        // Sidebar hover expand when collapsed (desktop only)
        var layoutMenu = document.querySelector('.layout-menu');
        if (layoutMenu) {
          layoutMenu.addEventListener('mouseenter', function() {
            if (window.innerWidth >= 1200 && html.classList.contains('layout-menu-collapsed')) {
              html.classList.add('layout-menu-hover');
            }
          });
          layoutMenu.addEventListener('mouseleave', function() {
            if (window.innerWidth >= 1200) {
              html.classList.remove('layout-menu-hover');
            }
          });
        }
      });
    </script>
</body>

</html>
