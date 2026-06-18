<nav class="layout-navbar container-xxl navbar navbar-expand-xl navbar-detached align-items-center bg-navbar-theme" id="layout-navbar" style="border: 1px solid #F3F4F6; box-shadow: none !important; border-radius: 8px; margin-top: 15px; background: #ffffff !important; height: 64px;">
    <!-- Small Screen Toggle Button -->
    <div class="layout-menu-toggle navbar-nav align-items-xl-center me-3 me-xl-0 d-xl-none">
      <a class="nav-item nav-link px-0 me-xl-4" href="javascript:void(0)">
        <i class="ti ti-menu-2 ti-sm" style="color: #4B5563;"></i>
      </a>
    </div>

    <div class="navbar-nav-right d-flex align-items-center justify-content-between w-100" id="navbar-collapse">
      <!-- Search Input (Left) -->
      <div class="navbar-nav align-items-center">
        <div class="nav-item mb-0" style="width: 320px;">
          <div class="d-flex align-items-center px-3 py-2 rounded-2" style="background-color: #F9FAFB; border: 1px solid #E5E7EB; height: 38px;">
            <i class="ti ti-search text-muted me-2" style="font-size: 1.1rem;"></i>
            <input
              type="text"
              class="form-control p-0 border-0 bg-transparent text-dark"
              placeholder="Search"
              aria-label="Search"
              id="navbar-search-input"
              style="box-shadow: none !important; font-size: 0.875rem;" />
            <span class="badge text-muted px-1.5 py-0.5 rounded" style="background-color: #ffffff; border: 1px solid #E5E7EB; font-size: 0.7rem; font-weight: 500; color: #9CA3AF !important;">⌘ + F</span>
          </div>
        </div>
      </div>
      <!-- /Search -->

      <!-- Right Elements Row -->
      <div class="d-flex align-items-center gap-3">
        <!-- Action Icons Group -->
        <ul class="navbar-nav flex-row align-items-center gap-2">
          <!-- Style Switcher (Dark Mode Toggle) -->
          <li class="nav-item">
            <a class="nav-link p-2 rounded-circle hover-bg" href="javascript:void(0);" id="dark-mode-toggle" title="Toggle Dark Mode" style="color: #4B5563;">
              <i class="ti ti-moon-stars ti-sm" id="dark-mode-icon"></i>
            </a>
          </li>
          <!--/ Style Switcher -->

          <!-- Gift Icon -->
          <li class="nav-item">
            <a class="nav-link p-2 rounded-circle hover-bg" href="javascript:void(0);" title="Gift" style="color: #4B5563;">
              <i class="ti ti-gift ti-sm"></i>
            </a>
          </li>

          <!-- Notification Bell -->
          <li class="nav-item dropdown dropdown-notifications me-1">
            <a
              class="nav-link dropdown-toggle hide-arrow p-2 rounded-circle hover-bg position-relative"
              href="javascript:void(0);"
              data-bs-toggle="dropdown"
              data-bs-auto-close="outside"
              aria-expanded="false"
              style="color: #4B5563;">
              <i class="ti ti-bell ti-sm"></i>
              <span class="position-absolute top-1 start-7 translate-middle badge rounded-pill bg-danger d-flex align-items-center justify-content-center" style="width: 16px; height: 16px; font-size: 0.65rem; padding: 0; border: 2px solid white; top: 6px !important; left: 24px !important;">5</span>
            </a>
            <ul class="dropdown-menu dropdown-menu-end py-0" style="border: 1px solid #F3F4F6; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.1);">
              <li class="dropdown-menu-header border-bottom">
                <div class="dropdown-header d-flex align-items-center py-3">
                  <h5 class="text-body mb-0 me-auto" style="font-size: 0.95rem; font-weight: 600;">Notifications</h5>
                  <a href="javascript:void(0)" class="dropdown-notifications-all text-muted" data-bs-toggle="tooltip" data-bs-placement="top" title="Mark all as read">
                    <i class="ti ti-mail-opened fs-4"></i>
                  </a>
                </div>
              </li>
              <li class="dropdown-notifications-list scrollable-container">
                <ul class="list-group list-group-flush">
                  <li class="list-group-item list-group-item-action dropdown-notifications-item">
                    <div class="d-flex">
                      <div class="flex-shrink-0 me-3">
                        <div class="avatar">
                          <span class="avatar-initial rounded-circle bg-label-primary"><i class="ti ti-shopping-cart"></i></span>
                        </div>
                      </div>
                      <div class="flex-grow-1">
                        <h6 class="mb-1" style="font-size: 0.85rem; font-weight: 600;">New Sale Received 🛒</h6>
                        <p class="mb-0 text-muted" style="font-size: 0.75rem;">$124.50 processed from Stripe</p>
                        <small class="text-muted" style="font-size: 0.7rem;">1 hr ago</small>
                      </div>
                    </div>
                  </li>
                  <li class="list-group-item list-group-item-action dropdown-notifications-item">
                    <div class="d-flex">
                      <div class="flex-shrink-0 me-3">
                        <div class="avatar">
                          <span class="avatar-initial rounded-circle bg-label-warning"><i class="ti ti-alert-triangle"></i></span>
                        </div>
                      </div>
                      <div class="flex-grow-1">
                        <h6 class="mb-1" style="font-size: 0.85rem; font-weight: 600;">High Bounce Rate Warning ⚠️</h6>
                        <p class="mb-0 text-muted" style="font-size: 0.75rem;">Bounce rate increased by 24%</p>
                        <small class="text-muted" style="font-size: 0.7rem;">3 hrs ago</small>
                      </div>
                    </div>
                  </li>
                </ul>
              </li>
            </ul>
          </li>

          <!-- Plus Icon -->
          <li class="nav-item">
            <a class="nav-link p-2 rounded-circle hover-bg" href="javascript:void(0);" title="Create New" style="color: #4B5563;">
              <i class="ti ti-circle-plus ti-sm"></i>
            </a>
          </li>
        </ul>

        <!-- Divider -->
        <div style="width: 1px; height: 28px; background-color: #E5E7EB;"></div>

        <!-- User Profile Dropdown -->
        <div class="dropdown">
          <a class="d-flex align-items-center gap-2 text-decoration-none dropdown-toggle hide-arrow" href="javascript:void(0);" data-bs-toggle="dropdown">
            <div class="avatar avatar-online" style="width: 36px; height: 36px;">
              <!-- Beautiful male profile avatar image -->
              <img src="https://images.unsplash.com/photo-1534528741775-53994a69daeb?auto=format&fit=crop&q=80&w=100&h=100" alt="Young Alaska" class="rounded-circle" style="object-fit: cover;" />
            </div>
            <div class="d-none d-md-block text-start">
              <div class="navbar-user-name" style="font-size: 0.85rem; font-weight: 600; line-height: 1.2;">Young Alaska</div>
              <div class="navbar-user-role" style="font-size: 0.7rem; font-weight: 500; line-height: 1;">Bussiness</div>
            </div>
          </a>
          <ul class="dropdown-menu dropdown-menu-end" style="border: 1px solid #F3F4F6; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.1);">
            <li>
              <a class="dropdown-item" href="#">
                <div class="d-flex align-items-center">
                  <div class="flex-shrink-0 me-3">
                    <div class="avatar avatar-online" style="width: 36px; height: 36px;">
                      <img src="https://images.unsplash.com/photo-1534528741775-53994a69daeb?auto=format&fit=crop&q=80&w=100&h=100" alt class="rounded-circle" style="object-fit: cover;" />
                    </div>
                  </div>
                  <div class="flex-grow-1">
                    <span class="fw-semibold d-block" style="font-size: 0.875rem;">Young Alaska</span>
                    <small class="text-muted" style="font-size: 0.75rem;">Business Owner</small>
                  </div>
                </div>
              </a>
            </li>
            <li><div class="dropdown-divider" style="border-top-color: #F3F4F6;"></div></li>
            <li>
              <a class="dropdown-item" href="#">
                <i class="ti ti-user-check me-2 ti-sm"></i>
                <span class="align-middle">My Profile</span>
              </a>
            </li>
            <li>
              <a class="dropdown-item" href="#">
                <i class="ti ti-settings me-2 ti-sm"></i>
                <span class="align-middle">Settings</span>
              </a>
            </li>
            <li><div class="dropdown-divider" style="border-top-color: #F3F4F6;"></div></li>
            <li>
              <a class="dropdown-item" href="javascript:void(0);" onclick="event.preventDefault(); document.getElementById('logout-navbar-form').submit();">
                <i class="ti ti-logout me-2 ti-sm"></i>
                <span class="align-middle">Log Out</span>
              </a>
              <form id="logout-navbar-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                @csrf
              </form>
            </li>
          </ul>
        </div>
      </div>
    </div>
  </nav>
