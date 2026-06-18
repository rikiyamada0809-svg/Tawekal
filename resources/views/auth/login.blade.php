<x-guest-layout>
    <div class="card p-4 shadow-sm" style="border: 1px solid #E5E7EB; border-radius: 16px; background-color: #ffffff;">
        <!-- Logo & Brand Name -->
        <div class="d-flex flex-column align-items-center mb-4">
            <span class="d-flex align-items-center justify-content-center rounded mb-2" style="width: 42px; height: 42px; background: linear-gradient(135deg, #818CF8, #6366F1);">
                <!-- Nexus SVG X-Logo -->
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M4 4L20 20M20 4L4 20" stroke="white" stroke-width="3.5" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </span>
            <h3 class="fw-bold text-dark mb-1" style="font-size: 1.5rem; letter-spacing: -0.5px;">Toko Tawekal</h3>
            <p class="text-muted text-center mb-0" style="font-size: 0.825rem;">Silakan masuk untuk mengelola toko Anda 👋</p>
        </div>

        <!-- Session Status -->
        @if (session('status'))
            <div class="alert alert-success py-2 px-3 mb-3" role="alert" style="font-size: 0.8rem; border-radius: 6px;">
                {{ session('status') }}
            </div>
        @endif

        <form method="POST" action="{{ route('login') }}">
            @csrf

            <!-- Username -->
            <div class="mb-3">
                <label for="username" class="form-label text-dark fw-semibold mb-1" style="font-size: 0.8rem;">Username</label>
                <div class="input-group">
                    <span class="input-group-text border-gray-200 text-muted" style="background: #F9FAFB; border-radius: 8px 0 0 8px; border-right: none;">
                        <i class="ti ti-user" style="font-size: 1.1rem;"></i>
                    </span>
                    <input
                        id="username"
                        type="text"
                        name="username"
                        class="form-control border-gray-200 text-dark @error('username') is-invalid @enderror"
                        placeholder="Masukkan username..."
                        value="{{ old('username') }}"
                        style="border-radius: 0 8px 8px 0; border-left: none; font-size: 0.875rem; height: 42px; box-shadow: none;"
                        required
                        autofocus
                        autocomplete="username" />
                </div>
                @error('username')
                    <div class="text-danger mt-1" style="font-size: 0.775rem;">{{ $message }}</div>
                @enderror
            </div>

            <!-- Password -->
            <div class="mb-3">
                <div class="d-flex justify-content-between align-items-center mb-1">
                    <label for="password" class="form-label text-dark fw-semibold mb-0" style="font-size: 0.8rem;">Password</label>
                </div>
                <div class="input-group">
                    <span class="input-group-text border-gray-200 text-muted" style="background: #F9FAFB; border-radius: 8px 0 0 8px; border-right: none;">
                        <i class="ti ti-lock" style="font-size: 1.1rem;"></i>
                    </span>
                    <input
                        id="password"
                        type="password"
                        name="password"
                        class="form-control border-gray-200 text-dark @error('password') is-invalid @enderror"
                        placeholder="••••••••"
                        style="border-radius: 0; border-left: none; border-right: none; font-size: 0.875rem; height: 42px; box-shadow: none;"
                        required
                        autocomplete="current-password" />
                    <button type="button" class="btn btn-outline-secondary border-gray-200 px-3" id="togglePasswordBtn" style="border-radius: 0 8px 8px 0; border-left: none; background: #F9FAFB; box-shadow: none; z-index: 5;">
                        <i class="ti ti-eye text-muted" id="togglePasswordIcon" style="font-size: 1.15rem;"></i>
                    </button>
                </div>
                @error('password')
                    <div class="text-danger mt-1" style="font-size: 0.775rem;">{{ $message }}</div>
                @enderror
            </div>

            <!-- Remember Me -->
            <div class="form-check mb-4">
                <input
                    id="remember_me"
                    type="checkbox"
                    name="remember"
                    class="form-check-input border-gray-300"
                    style="cursor: pointer; box-shadow: none;" />
                <label class="form-check-label text-muted" for="remember_me" style="font-size: 0.825rem; cursor: pointer; user-select: none;">
                    Ingat Saya
                </label>
            </div>

            <!-- Login Button -->
            <button type="submit" class="btn btn-primary w-100 py-2.5" style="border-radius: 8px; background: linear-gradient(135deg, #818CF8, #6366F1); border: none; font-weight: 600; font-size: 0.9rem; color: white;">
                Masuk ke Akun
            </button>
        </form>
    </div>

    <!-- Script for interactive eye icon toggle -->
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const toggleBtn = document.getElementById('togglePasswordBtn');
            const passwordInput = document.getElementById('password');
            const icon = document.getElementById('togglePasswordIcon');

            if (toggleBtn && passwordInput && icon) {
                toggleBtn.addEventListener('click', function () {
                    if (passwordInput.type === 'password') {
                        passwordInput.type = 'text';
                        icon.classList.remove('ti-eye');
                        icon.classList.add('ti-eye-off');
                    } else {
                        passwordInput.type = 'password';
                        icon.classList.remove('ti-eye-off');
                        icon.classList.add('ti-eye');
                    }
                });
            }
        });
    </script>
</x-guest-layout>
