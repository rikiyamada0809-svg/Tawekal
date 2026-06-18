<!-- Fonts -->
<link rel="preconnect" href="https://fonts.googleapis.com" />
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
<link
    href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;1,300;1,400;1,500;1,600;1,700&display=swap"
    rel="stylesheet" />

<!-- Icons -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/tabler-icons.min.css" />
<link rel="stylesheet" href="{{ asset('assets/vendor/fonts/iconify-icons.css') }}" />

<!-- Core CSS -->
<link rel="stylesheet" href="{{ asset('assets/vendor/css/core.css') }}" class="template-customizer-core-css" />
<link rel="stylesheet" href="{{ asset('assets/vendor/css/theme-default.css') }}" class="template-customizer-theme-css" />
<link rel="stylesheet" href="{{ asset('assets/css/demo.css') }}" />

<!-- Vendors CSS -->
<link rel="stylesheet" href="{{ asset('assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.css') }}" />
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/node-waves/0.7.6/waves.min.css" />
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap5.min.css" />
<link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.5.0/css/responsive.bootstrap5.min.css" />

<!-- Page CSS -->

<style>
    /* Use modern Plus Jakarta Sans typography */
    body, html, .layout-menu, .layout-navbar, .content-wrapper, h1, h2, h3, h4, h5, h6, .btn {
        font-family: 'Plus Jakarta Sans', sans-serif !important;
    }

    .swal2-container {
        z-index: 9999;
    }

    /* Core Nexus Purple Theme Colors */
    :root {
        --bs-primary: #6366F1 !important;
        --bs-primary-rgb: 99, 102, 241 !important;
        --bs-link-color: #6366F1 !important;
        --bs-link-hover-color: #4F46E5 !important;
        --bs-primary-border-color: #6366F1 !important;
        --bs-purple: #6366F1 !important;
    }

    /* Primary buttons */
    .btn-primary {
        background-color: #6366F1 !important;
        border-color: #6366F1 !important;
        box-shadow: 0 0.125rem 0.25rem 0 rgba(99, 102, 241, 0.4) !important;
    }
    .btn-primary:hover, .btn-primary:focus, .btn-primary:active, .btn-primary.active {
        background-color: #4F46E5 !important;
        border-color: #4F46E5 !important;
        box-shadow: 0 0.125rem 0.25rem 0 rgba(79, 70, 229, 0.4) !important;
    }

    /* Outlined buttons */
    .btn-outline-primary {
        color: #6366F1 !important;
        border-color: #6366F1 !important;
    }
    .btn-outline-primary:hover, .btn-outline-primary:focus, .btn-outline-primary:active {
        background-color: #6366F1 !important;
        color: #fff !important;
    }

    /* Text & background utilities */
    .text-primary {
        color: #6366F1 !important;
    }
    .bg-primary {
        background-color: #6366F1 !important;
    }
    .border-primary {
        border-color: #6366F1 !important;
    }
    .bg-label-primary {
        background-color: rgba(99, 102, 241, 0.08) !important;
        color: #6366F1 !important;
    }

    /* Light Theme Global Styles */
    .light-style body {
        background-color: #F9FAFB !important;
        color: #374151 !important;
    }
    .light-style .content-wrapper {
        background-color: #F9FAFB !important;
    }
    .light-style .bg-menu-theme {
        background-color: #ffffff !important;
        border-right: 1px solid #E5E7EB !important;
    }

    /* Active & Hover sidebar menu items */
    .menu-vertical .menu-item.active > .menu-link:not(.menu-toggle) {
        background: #F3F4F6 !important;
        color: #111827 !important;
        box-shadow: none !important;
    }
    .menu-vertical .menu-item.active > .menu-link:not(.menu-toggle) i {
        color: #6366F1 !important;
    }
    .menu-vertical .menu-item .menu-link:hover {
        background-color: #F9FAFB !important;
        color: #111827 !important;
    }

    /* Dropdown active item */
    .dropdown-item.active, .dropdown-item:active {
        background-color: #6366F1 !important;
        color: #fff !important;
    }

    /* Input borders and shadows on focus */
    .form-control:focus, .form-select:focus {
        border-color: #6366F1 !important;
        box-shadow: 0 0 0.25rem 0.05rem rgba(99, 102, 241, 0.25) !important;
    }

    /* Waves effect */
    .waves-effect.waves-primary .waves-ripple {
        background: rgba(99, 102, 241, 0.3) !important;
    }

    /* Badges */
    .badge.bg-primary {
        background-color: #6366F1 !important;
    }

    /* Hover backgrounds for action icons */
    .hover-bg {
        transition: background-color 0.2s ease;
    }
    .hover-bg:hover {
        background-color: #F3F4F6 !important;
    }

    /* ==================== DARK MODE STYLES ==================== */
    .dark-style {
        --bs-body-bg: #111827;
        --bs-body-color: #E5E7EB;
        --bs-card-bg: #1F2937;
        --bs-border-color: #374151;
    }

    .dark-style body {
        background-color: #111827 !important;
        color: #E5E7EB !important;
    }

    .dark-style .bg-navbar-theme,
    .dark-style .layout-navbar,
    .dark-style .layout-navbar.navbar-detached {
        background-color: #1F2937 !important;
        border: 1px solid #374151 !important;
        box-shadow: none !important;
    }

    .dark-style .bg-menu-theme {
        background-color: #111827 !important;
        color: #E5E7EB !important;
        border-right: 1px solid #374151 !important;
    }

    .dark-style .bg-menu-theme .menu-link {
        color: #9CA3AF !important;
    }

    .dark-style .bg-menu-theme .menu-link:hover {
        background-color: #1F2937 !important;
        color: #ffffff !important;
    }

    .dark-style .menu-vertical .menu-item.active > .menu-link:not(.menu-toggle) {
        background-color: #1F2937 !important;
        color: #ffffff !important;
    }

    .dark-style .bg-menu-theme .app-brand-text {
        color: #ffffff !important;
    }

    .dark-style .content-wrapper {
        background-color: #111827 !important;
    }

    .dark-style .card,
    .dark-style .dropdown-menu {
        background-color: #1F2937 !important;
        color: #E5E7EB !important;
        border-color: #374151 !important;
    }

    .dark-style .dropdown-item {
        color: #E5E7EB !important;
    }

    .dark-style .dropdown-item:hover {
        background-color: #374151 !important;
        color: #fff !important;
    }

    .dark-style .table {
        color: #E5E7EB !important;
        border-color: #374151 !important;
    }

    .dark-style .table thead th {
        background-color: #1F2937 !important;
        border-color: #374151 !important;
        color: #E5E7EB !important;
    }

    .dark-style .table td {
        border-color: #374151 !important;
    }

    .dark-style .form-control,
    .dark-style .form-select {
        background-color: #1F2937 !important;
        color: #E5E7EB !important;
        border-color: #374151 !important;
    }

    .dark-style .form-control::placeholder {
        color: #6B7280 !important;
    }

    .dark-style .text-muted {
        color: #9CA3AF !important;
    }

    .dark-style .fw-bold,
    .dark-style h1, .dark-style h2, .dark-style h3, 
    .dark-style h4, .dark-style h5, .dark-style h6 {
        color: #ffffff !important;
    }

    .dark-style .content-footer {
        background-color: #111827 !important;
        color: #9CA3AF !important;
    }

    .dark-style .layout-overlay {
        background-color: rgba(0, 0, 0, 0.6) !important;
    }

    .dark-style .menu-inner-shadow {
        background: linear-gradient(#111827 41%, rgba(17, 24, 39, 0.11) 95%, rgba(17, 24, 39, 0)) !important;
    }

    .dark-style .list-group-item {
        background-color: #1F2937 !important;
        color: #E5E7EB !important;
        border-color: #374151 !important;
    }

    .dark-style .dropdown-menu-header {
        background-color: #1F2937 !important;
    }

    .dark-style .badge-dot {
        background-color: #6366F1 !important;
    }

    .dark-style .content-backdrop {
        background-color: #111827 !important;
    }

    .dark-style .text-body {
        color: #E5E7EB !important;
    }

    .dark-style .hover-bg:hover {
        background-color: #374151 !important;
        color: #ffffff !important;
    }

    .dark-style .sidebar-bottom-container {
        border-top: 1px solid #374151 !important;
    }

    .dark-style .sidebar-bottom-container .d-flex {
        background-color: #1F2937 !important;
        border: 1px solid #374151 !important;
    }

    .dark-style .sidebar-bottom-container .team-text-container div {
        color: #E5E7EB !important;
    }

    .dark-style .sidebar-bottom-container button {
        background-color: #1F2937 !important;
        border-color: #374151 !important;
        color: #ffffff !important;
    }

    .dark-style .navbar-search-custom {
        background-color: #111827 !important;
        border: 1px solid #374151 !important;
    }

    .dark-style #navbar-collapse .d-flex.align-items-center.px-3.py-2.rounded-2 {
        background-color: #111827 !important;
        border: 1px solid #374151 !important;
    }

    .dark-style #navbar-collapse .badge {
        background-color: #1F2937 !important;
        border: 1px solid #374151 !important;
        color: #9CA3AF !important;
    }

    /* ==================== SIDEBAR COLLAPSIBLE STYLES ==================== */
    .layout-menu {
        transition: width 0.3s ease-in-out, inline-size 0.3s ease-in-out !important;
    }

    /* Collapsed sidebar (not hovered): force size and hide text + toggle button */
    .layout-menu-collapsed:not(.layout-menu-hover) .layout-menu {
        width: 5.25rem !important;
        inline-size: 5.25rem !important;
        overflow-x: hidden !important;
    }

    .layout-menu-collapsed:not(.layout-menu-hover) .layout-menu .menu-inner > .menu-item > .menu-link .menu-text,
    .layout-menu-collapsed:not(.layout-menu-hover) .layout-menu .app-brand-text,
    .layout-menu-collapsed:not(.layout-menu-hover) .layout-menu .menu-inner-shadow,
    .layout-menu-collapsed:not(.layout-menu-hover) .layout-menu #sidebar-toggle-btn,
    .layout-menu-collapsed:not(.layout-menu-hover) .layout-menu .menu-header,
    .layout-menu-collapsed:not(.layout-menu-hover) .layout-menu .badge {
        opacity: 0 !important;
        visibility: hidden !important;
        display: none !important;
    }

    /* Collapsed sidebar (hovered): expand and show all elements */
    .layout-menu-collapsed.layout-menu-hover .layout-menu {
        width: 16.25rem !important;
        inline-size: 16.25rem !important;
        box-shadow: 0 0.25rem 1rem rgba(0, 0, 0, 0.25) !important;
    }

    .layout-menu-collapsed.layout-menu-hover .layout-menu .menu-inner > .menu-item > .menu-link .menu-text,
    .layout-menu-collapsed.layout-menu-hover .layout-menu .app-brand-text,
    .layout-menu-collapsed.layout-menu-hover .layout-menu #sidebar-toggle-btn,
    .layout-menu-collapsed.layout-menu-hover .layout-menu .menu-header,
    .layout-menu-collapsed.layout-menu-hover .layout-menu .badge {
        opacity: 1 !important;
        visibility: visible !important;
    }
    
    .layout-menu-collapsed.layout-menu-hover .layout-menu .app-brand-text {
        display: block !important;
    }
    
    .layout-menu-collapsed.layout-menu-hover .layout-menu #sidebar-toggle-btn {
        display: flex !important;
    }

    /* Sidebar bottom container collapsed states */
    .layout-menu-collapsed:not(.layout-menu-hover) .sidebar-bottom-container {
        padding: 0.75rem !important;
    }
    .layout-menu-collapsed:not(.layout-menu-hover) .sidebar-bottom-container .team-text-container,
    .layout-menu-collapsed:not(.layout-menu-hover) .sidebar-bottom-container .ti-selector,
    .layout-menu-collapsed:not(.layout-menu-hover) .sidebar-bottom-container button,
    .layout-menu-collapsed:not(.layout-menu-hover) .sidebar-bottom-container div.text-center {
        display: none !important;
    }
    .layout-menu-collapsed:not(.layout-menu-hover) .sidebar-bottom-container .d-flex {
        justify-content: center !important;
        padding: 0.25rem !important;
        background-color: transparent !important;
        border: none !important;
    }

    /* Sidebar toggle icon animation */
    .menu-toggle-icon {
        transition: transform 0.3s ease;
    }

    .layout-menu-collapsed .menu-toggle-icon {
        transform: rotate(180deg);
    }

    /* Brand layout styling to prevent text wrapping and align logo */
    .app-brand-link {
        display: flex !important;
        align-items: center !important;
        gap: 8px !important;
        flex-grow: 1;
    }

    .app-brand-text {
        white-space: nowrap !important;
        overflow: hidden;
        text-overflow: ellipsis;
        font-size: 1.25rem !important;
    }

    /* Sidebar toggle button override to match reference image */
    .app-brand #sidebar-toggle-btn.layout-menu-toggle {
        background-color: transparent !important;
        border: none !important;
        box-shadow: none !important;
        width: 28px !important;
        height: 28px !important;
        display: flex !important;
        align-items: center !important;
        justify-content: center !important;
        color: #7c8ea0 !important;
        padding: 0 !important;
        position: relative !important;
        left: auto !important;
        right: auto !important;
    }

    .app-brand #sidebar-toggle-btn.layout-menu-toggle i {
        color: #7c8ea0 !important;
        font-size: 1.25rem !important;
    }

    .app-brand #sidebar-toggle-btn.layout-menu-toggle:hover i {
        color: #6366F1 !important;
    }

    .dark-style .app-brand #sidebar-toggle-btn.layout-menu-toggle:hover i {
        color: #fff !important;
    }

    /* Remove standard Sneat absolute layout border circle style for toggle btn */
    .layout-menu-toggle.menu-link::after {
        display: none !important;
    }

    /* Custom Table overrides for integrations list */
    .table th {
        font-weight: 700 !important;
        font-size: 0.75rem !important;
    }

    /* Navbar User Profile colors for Light/Dark mode consistency */
    .navbar-user-name {
        color: #111827;
    }
    .navbar-user-role {
        color: #6B7280;
    }
    .dark-style .navbar-user-name {
        color: #ffffff !important;
    }
    .dark-style .navbar-user-role {
        color: #a3a4cc !important;
    }
</style>
