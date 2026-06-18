<aside id="layout-menu" class="layout-menu menu-vertical menu bg-menu-theme d-flex flex-column h-full">
          <!-- Brand Section -->
          <div class="app-brand demo d-flex align-items-center justify-content-between px-4" style="height: 76px; border-bottom: 1px solid #F3F4F6;">
            <a href="{{ route('dashboard') }}" class="app-brand-link d-flex align-items-center gap-2">
              <span class="app-brand-logo demo d-flex align-items-center justify-content-center rounded" style="width: 32px; height: 32px; background: linear-gradient(135deg, #818CF8, #6366F1);">
                <!-- Clean minimalist SVG Nexus X-Logo -->
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                  <path d="M4 4L20 20M20 4L4 20" stroke="white" stroke-width="3.5" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
              </span>
              <span class="app-brand-text demo menu-text fw-bold" style="color: #111827; font-size: 1.35rem; letter-spacing: -0.5px;">Tawekal</span>
            </a>

            <a href="javascript:void(0);" class="layout-menu-toggle menu-link text-large ms-auto" id="sidebar-toggle-btn">
              <i class="ti ti-chevron-left menu-toggle-icon d-none d-xl-block ti-sm align-middle" style="color: #9CA3AF;"></i>
              <i class="ti ti-x d-block d-xl-none ti-sm align-middle" style="color: #9CA3AF;"></i>
            </a>
          </div>

          <div class="menu-inner-shadow"></div>

          <!-- Navigation Menu -->
          <ul class="menu-inner py-3 flex-grow-1 overflow-y-auto" style="list-style: none; padding-left: 0;">
            <!-- GENERAL Section -->
            <li class="menu-header small text-uppercase px-4 py-2" style="font-size: 0.7rem; font-weight: 700; color: #9CA3AF; letter-spacing: 0.5px;">
              <span class="menu-header-text">GENERAL</span>
            </li>
            
            <!-- Dashboard -->
            <li class="menu-item {{ request()->routeIs('dashboard') ? 'active' : '' }} px-3 mb-1">
              <a href="{{ route('dashboard') }}" class="menu-link d-flex align-items-center gap-3 px-3 py-2 rounded">
                <i class="menu-icon tf-icons ti ti-layout-dashboard" style="font-size: 1.25rem;"></i>
                <div class="menu-text" style="font-size: 0.875rem; font-weight: 500;">Dashboard</div>
              </a>
            </li>

            <!-- Transaksi -->
            <li class="menu-item {{ request()->routeIs('transactions.*') ? 'active' : '' }} px-3 mb-1">
              <a href="{{ route('transactions.index') }}" class="menu-link d-flex align-items-center gap-3 px-3 py-2 rounded">
                <i class="menu-icon tf-icons ti ti-shopping-cart" style="font-size: 1.25rem;"></i>
                <div class="menu-text" style="font-size: 0.875rem; font-weight: 500;">Transaksi</div>
              </a>
            </li>

            <!-- MASTER DATA Section -->
            <li class="menu-header small text-uppercase px-4 py-2 mt-3" style="font-size: 0.7rem; font-weight: 700; color: #9CA3AF; letter-spacing: 0.5px;">
              <span class="menu-header-text">MASTER DATA</span>
            </li>

            <!-- Produk -->
            <li class="menu-item {{ request()->routeIs('products.*') ? 'active' : '' }} px-3 mb-1">
              <a href="{{ route('products.index') }}" class="menu-link d-flex align-items-center gap-3 px-3 py-2 rounded">
                <i class="menu-icon tf-icons ti ti-package" style="font-size: 1.25rem;"></i>
                <div class="menu-text" style="font-size: 0.875rem; font-weight: 500;">Produk</div>
              </a>
            </li>

            <!-- Tambah Stok -->
            <li class="menu-item {{ request()->routeIs('stocks.*') ? 'active' : '' }} px-3 mb-1">
              <a href="{{ route('stocks.index') }}" class="menu-link d-flex align-items-center gap-3 px-3 py-2 rounded">
                <i class="menu-icon tf-icons ti ti-boxes" style="font-size: 1.25rem;"></i>
                <div class="menu-text" style="font-size: 0.875rem; font-weight: 500;">Tambah Stok</div>
              </a>
            </li>

            <!-- Kategori -->
            <li class="menu-item {{ request()->routeIs('categories.*') ? 'active' : '' }} px-3 mb-1">
              <a href="{{ route('categories.index') }}" class="menu-link d-flex align-items-center gap-3 px-3 py-2 rounded">
                <i class="menu-icon tf-icons ti ti-category" style="font-size: 1.25rem;"></i>
                <div class="menu-text" style="font-size: 0.875rem; font-weight: 500;">Kategori</div>
              </a>
            </li>

            <!-- SUPPORT Section -->
            <li class="menu-header small text-uppercase px-4 py-2 mt-3" style="font-size: 0.7rem; font-weight: 700; color: #9CA3AF; letter-spacing: 0.5px;">
              <span class="menu-header-text">SUPPORT</span>
            </li>

            <!-- Laporan Penjualan -->
            <li class="menu-item {{ request()->routeIs('reports.*') ? 'active' : '' }} px-3 mb-1">
              <a href="{{ route('reports.index') }}" class="menu-link d-flex align-items-center gap-3 px-3 py-2 rounded">
                <i class="menu-icon tf-icons ti ti-file-analytics" style="font-size: 1.25rem;"></i>
                <div class="menu-text" style="font-size: 0.875rem; font-weight: 500;">Laporan Penjualan</div>
              </a>
            </li>

            <!-- Riwayat Transaksi -->
            <li class="menu-item {{ request()->routeIs('transactions.history') ? 'active' : '' }} px-3 mb-1">
              <a href="{{ route('transactions.history') }}" class="menu-link d-flex align-items-center gap-3 px-3 py-2 rounded">
                <i class="menu-icon tf-icons ti ti-history" style="font-size: 1.25rem;"></i>
                <div class="menu-text" style="font-size: 0.875rem; font-weight: 500;">Riwayat Transaksi</div>
              </a>
            </li>

            <!-- Settings -->
            <li class="menu-item px-3 mb-1">
              <a href="#" class="menu-link d-flex align-items-center gap-3 px-3 py-2 rounded">
                <i class="menu-icon tf-icons ti ti-settings" style="font-size: 1.25rem;"></i>
                <div class="menu-text" style="font-size: 0.875rem; font-weight: 500;">Settings</div>
              </a>
            </li>

            <!-- Security -->
            <li class="menu-item px-3 mb-1">
              <a href="#" class="menu-link d-flex align-items-center gap-3 px-3 py-2 rounded">
                <i class="menu-icon tf-icons ti ti-lock" style="font-size: 1.25rem;"></i>
                <div class="menu-text" style="font-size: 0.875rem; font-weight: 500;">Security</div>
              </a>
            </li>

            <!-- Help -->
            <li class="menu-item px-3 mb-1">
              <a href="#" class="menu-link d-flex align-items-center gap-3 px-3 py-2 rounded">
                <i class="menu-icon tf-icons ti ti-help" style="font-size: 1.25rem;"></i>
                <div class="menu-text" style="font-size: 0.875rem; font-weight: 500;">Help</div>
              </a>
            </li>
          </ul>

          <!-- Sidebar Bottom Card Section -->
          <div class="sidebar-bottom-container p-4 mt-auto" style="border-top: 1px solid #F3F4F6;">
            <!-- Team switcher card -->
            <div class="d-flex align-items-center justify-content-between p-2 mb-3 rounded" style="background-color: #F9FAFB; border: 1px solid #E5E7EB; cursor: pointer; height: 48px;">
              <div class="d-flex align-items-center gap-2">
                <div class="rounded d-flex align-items-center justify-content-center" style="width: 32px; height: 32px; background-color: #6366F1; color: white;">
                  <i class="ti ti-grid-dots" style="font-size: 1rem;"></i>
                </div>
                <div class="team-text-container">
                  <div style="font-size: 0.65rem; color: #6B7280; font-weight: 500; line-height: 1;">Team</div>
                  <div style="font-size: 0.8rem; color: #111827; font-weight: 600; line-height: 1.2;">Marketing</div>
                </div>
              </div>
              <i class="ti ti-selector text-muted" style="font-size: 1rem;"></i>
            </div>

            <!-- Logout button -->
            <button id="btnSidebarLogout" class="btn btn-outline-danger w-100 py-2 mb-3 fw-semibold d-flex align-items-center justify-content-center gap-2" style="font-size: 0.85rem; border-radius: 6px; box-shadow: 0 1px 2px rgba(0,0,0,0.05);">
              <i class="ti ti-logout" style="font-size: 1.1rem;"></i>
              <span>Logout</span>
            </button>
            <form id="logout-sidebar-form" action="{{ route('logout') }}" method="POST" style="display: none;">
              @csrf
            </form>

            <script>
              document.addEventListener('DOMContentLoaded', function() {
                const btnLogout = document.getElementById('btnSidebarLogout');
                if (btnLogout) {
                  btnLogout.addEventListener('click', function(e) {
                    e.preventDefault();
                    Swal.fire({
                      title: 'Yakin mau keluar?',
                      text: 'Anda akan keluar dari sesi POS Toko Tawekal.',
                      icon: 'warning',
                      showCancelButton: true,
                      confirmButtonColor: '#ff3e1d',
                      cancelButtonColor: '#6366F1',
                      confirmButtonText: 'Ya, Keluar!',
                      cancelButtonText: 'Batal',
                      customClass: {
                        confirmButton: 'btn btn-danger me-2',
                        cancelButton: 'btn btn-outline-primary'
                      },
                      buttonsStyling: false
                    }).then((result) => {
                      if (result.isConfirmed) {
                        document.getElementById('logout-sidebar-form').submit();
                      }
                    });
                  });
                }
              });
            </script>

            <!-- Copyright -->
            <div class="text-center text-muted" style="font-size: 0.65rem; font-weight: 500;">
              © 2026 Tawekal, Inc.
            </div>
          </div>
        </aside>
