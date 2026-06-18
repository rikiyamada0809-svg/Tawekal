<x-guest-layout>
    <div class="card p-4 shadow-sm" style="border: 1px solid #E5E7EB; border-radius: 16px; background-color: #ffffff;">
        <!-- Logo & Brand Name -->
        <div class="d-flex flex-column align-items-center mb-4">
            <span class="d-flex align-items-center justify-content-center rounded mb-2" style="width: 42px; height: 42px; background: linear-gradient(135deg, #818CF8, #6366F1);">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M4 4L20 20M20 4L4 20" stroke="white" stroke-width="3.5" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </span>
            <h3 class="fw-bold text-dark mb-1" style="font-size: 1.5rem; letter-spacing: -0.5px;">Daftar Akun</h3>
            <p class="text-muted text-center mb-0" style="font-size: 0.825rem;">Buat akun admin baru Toko Tawekal Anda 👋</p>
        </div>

        <form method="POST" action="{{ route('register') }}">
            @csrf

            <!-- Name -->
            <div class="mb-3">
                <label for="name" class="form-label text-dark fw-semibold mb-1" style="font-size: 0.8rem;">Nama Lengkap</label>
                <div class="input-group">
                    <span class="input-group-text border-gray-200 text-muted" style="background: #F9FAFB; border-radius: 8px 0 0 8px; border-right: none;">
                        <i class="ti ti-user" style="font-size: 1.1rem;"></i>
                    </span>
                    <input
                        id="name"
                        type="text"
                        name="name"
                        class="form-control border-gray-200 text-dark @error('name') is-invalid @enderror"
                        placeholder="Nama Anda"
                        value="{{ old('name') }}"
                        style="border-radius: 0 8px 8px 0; border-left: none; font-size: 0.875rem; height: 42px; box-shadow: none;"
                        required
                        autofocus
                        autocomplete="name" />
                </div>
                @error('name')
                    <div class="text-danger mt-1" style="font-size: 0.775rem;">{{ $message }}</div>
                @enderror
            </div>

            <!-- Email Address -->
            <div class="mb-3">
                <label for="email" class="form-label text-dark fw-semibold mb-1" style="font-size: 0.8rem;">Alamat Email</label>
                <div class="input-group">
                    <span class="input-group-text border-gray-200 text-muted" style="background: #F9FAFB; border-radius: 8px 0 0 8px; border-right: none;">
                        <i class="ti ti-mail" style="font-size: 1.1rem;"></i>
                    </span>
                    <input
                        id="email"
                        type="email"
                        name="email"
                        class="form-control border-gray-200 text-dark @error('email') is-invalid @enderror"
                        placeholder="nama@email.com"
                        value="{{ old('email') }}"
                        style="border-radius: 0 8px 8px 0; border-left: none; font-size: 0.875rem; height: 42px; box-shadow: none;"
                        required
                        autocomplete="username" />
                </div>
                @error('email')
                    <div class="text-danger mt-1" style="font-size: 0.775rem;">{{ $message }}</div>
                @enderror
            </div>

            <!-- Password -->
            <div class="mb-3">
                <label for="password" class="form-label text-dark fw-semibold mb-1" style="font-size: 0.8rem;">Password</label>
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
                        style="border-radius: 0 8px 8px 0; border-left: none; font-size: 0.875rem; height: 42px; box-shadow: none;"
                        required
                        autocomplete="new-password" />
                </div>
                @error('password')
                    <div class="text-danger mt-1" style="font-size: 0.775rem;">{{ $message }}</div>
                @enderror
            </div>

            <!-- Confirm Password -->
            <div class="mb-4">
                <label for="password_confirmation" class="form-label text-dark fw-semibold mb-1" style="font-size: 0.8rem;">Konfirmasi Password</label>
                <div class="input-group">
                    <span class="input-group-text border-gray-200 text-muted" style="background: #F9FAFB; border-radius: 8px 0 0 8px; border-right: none;">
                        <i class="ti ti-lock-check" style="font-size: 1.1rem;"></i>
                    </span>
                    <input
                        id="password_confirmation"
                        type="password"
                        name="password_confirmation"
                        class="form-control border-gray-200 text-dark @error('password_confirmation') is-invalid @enderror"
                        placeholder="••••••••"
                        style="border-radius: 0 8px 8px 0; border-left: none; font-size: 0.875rem; height: 42px; box-shadow: none;"
                        required
                        autocomplete="new-password" />
                </div>
                @error('password_confirmation')
                    <div class="text-danger mt-1" style="font-size: 0.775rem;">{{ $message }}</div>
                @enderror
            </div>

            <!-- Register Button -->
            <button type="submit" class="btn btn-primary w-100 py-2.5 mb-3" style="border-radius: 8px; background: linear-gradient(135deg, #818CF8, #6366F1); border: none; font-weight: 600; font-size: 0.9rem; color: white;">
                Daftar Akun Baru
            </button>

            <div class="text-center">
                <span class="text-muted" style="font-size: 0.8rem;">Sudah punya akun? </span>
                <a href="{{ route('login') }}" class="text-decoration-none" style="font-weight: 600; color: #6366F1; font-size: 0.8rem;">
                    Masuk Di Sini
                </a>
            </div>
        </form>
    </div>
</x-guest-layout>
