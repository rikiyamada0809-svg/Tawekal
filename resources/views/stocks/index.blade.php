<x-app-layout>
    @section('title', 'Tambah Stok')

    <!-- Custom CSS to match the mockup design -->
    <style>
        :root {
            --pos-primary: #696cff;
            --border-color: #E5E7EB;
        }

        .stock-card {
            border-radius: 16px;
            background-color: #FFFFFF;
            padding: 16px 24px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.02);
            transition: all 0.2s ease-in-out;
            margin-bottom: 12px;
        }
        .stock-card-low {
            border: 1px solid #FCA5A5 !important;
        }
        .stock-card-normal {
            border: 1px solid var(--border-color) !important;
        }

        .btn-qty-ctrl-dec {
            width: 38px;
            height: 38px;
            border-radius: 8px;
            border: 1px solid #D1D5DB;
            background-color: #FFFFFF;
            color: #4B5563;
            font-weight: bold;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.25rem;
            cursor: pointer;
            transition: all 0.15s;
            user-select: none;
        }
        .btn-qty-ctrl-dec:hover {
            background-color: #F3F4F6;
        }

        .btn-qty-ctrl-inc {
            width: 38px;
            height: 38px;
            border-radius: 8px;
            border: 1px solid #71dd37;
            background-color: #71dd37;
            color: #FFFFFF;
            font-weight: bold;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.25rem;
            cursor: pointer;
            transition: all 0.15s;
            user-select: none;
        }
        .btn-qty-ctrl-inc:hover {
            background-color: #64c330;
            border-color: #64c330;
        }

        .input-stock-level {
            width: 75px;
            height: 38px;
            border-radius: 8px;
            border: 1px solid #D1D5DB;
            font-weight: 700;
            text-align: center;
            color: #1F2937;
            box-shadow: none !important;
            outline: none;
        }

        .btn-save-stock {
            height: 38px;
            border-radius: 8px;
            font-weight: 600;
            background-color: var(--pos-primary); /* Sneat Purple */
            border: none;
            color: white;
            padding: 0 24px;
            transition: all 0.15s;
        }
        .btn-save-stock:hover:not(:disabled) {
            background-color: var(--pos-primary-hover);
        }
        .btn-save-stock:disabled {
            background-color: #E2E8F0;
            color: #94A3B8;
            cursor: not-allowed;
        }

        /* ==================== DARK MODE OVERRIDES ==================== */
        .dark-style .bg-white,
        .dark-style .card.bg-white {
            background-color: #2b2c40 !important;
            color: #dbdade !important;
        }
        .dark-style .stock-card {
            background-color: #2b2c40 !important;
        }
        .dark-style .stock-card-normal {
            border-color: #444564 !important;
        }
        .dark-style .stock-card-low {
            border-color: #ff3e1d !important;
        }
        .dark-style .stock-card h5,
        .dark-style .stock-card .text-dark {
            color: #dbdade !important;
        }
        .dark-style .stock-card .text-muted {
            color: #a3a4cc !important;
        }
        .dark-style .input-stock-level {
            background-color: #232333 !important;
            border-color: #444564 !important;
            color: #dbdade !important;
        }
        .dark-style .btn-qty-ctrl-dec {
            background-color: #232333 !important;
            border-color: #444564 !important;
            color: #dbdade !important;
        }
        .dark-style .btn-qty-ctrl-dec:hover {
            background-color: #374151 !important;
        }
        .dark-style .flex-grow-1.bg-white {
            background-color: #2b2c40 !important;
            border-color: #444564 !important;
        }
        .dark-style .flex-grow-1.bg-white input {
            color: #dbdade !important;
        }
    </style>

    <div class="py-4">
        <!-- Search bar at the top -->
        <div class="mb-4">
            <form action="{{ route('stocks.index') }}" method="GET" class="d-flex gap-2">
                <div class="d-flex align-items-center px-3 py-1.5 rounded-3 bg-white border border-gray-200 flex-grow-1" style="height: 48px; box-shadow: 0 1px 3px rgba(0,0,0,0.02);">
                    <i class="ti ti-search text-muted me-2" style="font-size: 1.25rem;"></i>
                    <input
                        type="text"
                        name="search"
                        class="form-control p-0 border-0 bg-transparent text-dark"
                        placeholder="Cari barang..."
                        value="{{ request('search') }}"
                        style="box-shadow: none !important; font-size: 0.95rem;" />
                </div>
                @if($search)
                    <a href="{{ route('stocks.index') }}" class="btn btn-outline-secondary d-flex align-items-center justify-content-center px-4" style="height: 48px; border-radius: 8px; border-color: #D1D5DB; color: #4B5563; background: white;">
                        Reset
                    </a>
                @endif
            </form>
        </div>

        <!-- 1. STOK RENDAH SECTION (Only visible if low stock items exist and not searching) -->
        @if($lowStockProducts->isNotEmpty())
            <div class="mb-4">
                <h4 class="fw-bold text-danger mb-3 d-flex align-items-center gap-1.5" style="font-size: 1.25rem; letter-spacing: -0.3px;">
                    ⚠️ Stok Rendah (Kurang dari 10)
                </h4>
                
                <div class="d-flex flex-column">
                    @foreach($lowStockProducts as $product)
                        <div class="stock-card stock-card-low d-flex align-items-center justify-content-between flex-wrap gap-3">
                            <!-- Left: Product Details -->
                            <div>
                                <h5 class="fw-bold text-dark mb-1" style="font-size: 1.05rem; letter-spacing: -0.2px;">{{ $product->name }}</h5>
                                <span class="text-muted" style="font-size: 0.8rem; font-weight: 500;">{{ $product->category->name ?? 'Tanpa Kategori' }}</span>
                            </div>
                            
                            <!-- Right: Stock controls and Simpan action -->
                            <div class="d-flex align-items-center gap-3.5 flex-wrap">
                                <div class="fw-bold text-danger" style="font-size: 0.95rem; min-width: 70px;">
                                    Stok: {{ $product->stock }}
                                </div>
                                
                                <form action="{{ route('stocks.adjust', $product) }}" method="POST" class="stock-adjust-form d-flex align-items-center gap-2 m-0">
                                    @csrf
                                    <input type="hidden" name="type" class="form-stock-type" value="Masuk">
                                    <input type="hidden" name="quantity" class="form-stock-qty" value="0">
                                    <input type="hidden" name="note" value="Tambah Stok Manual">
                                    
                                    <div class="d-flex align-items-center gap-1.5">
                                        <div class="btn-qty-ctrl-dec">-</div>
                                        <input type="number" 
                                               class="input-stock-level" 
                                               data-original-stock="{{ $product->stock }}"
                                               value="{{ $product->stock }}" 
                                               readonly>
                                        <div class="btn-qty-ctrl-inc">+</div>
                                    </div>
                                    
                                    <button type="submit" class="btn-save-stock" disabled>Simpan</button>
                                </form>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

        <!-- 2. SEMUA PRODUK / HASIL PENCARIAN SECTION -->
        <div class="mb-4 mt-2">
            @if($search)
                <h4 class="fw-bold text-dark mb-3" style="font-size: 1.25rem; letter-spacing: -0.3px;">
                    Hasil Pencarian untuk "{{ $search }}"
                </h4>
            @else
                <h4 class="fw-bold text-dark mb-3" style="font-size: 1.25rem; letter-spacing: -0.3px;">
                    Semua Produk
                </h4>
            @endif

            <div class="d-flex flex-column">
                @forelse($products as $product)
                    @php
                        $isLow = $product->stock < 10;
                    @endphp
                    <div class="stock-card {{ $isLow ? 'stock-card-low' : 'stock-card-normal' }} d-flex align-items-center justify-content-between flex-wrap gap-3">
                        <!-- Left: Product Details -->
                        <div>
                            <h5 class="fw-bold text-dark mb-1" style="font-size: 1.05rem; letter-spacing: -0.2px;">{{ $product->name }}</h5>
                            <span class="text-muted" style="font-size: 0.8rem; font-weight: 500;">{{ $product->category->name ?? 'Tanpa Kategori' }}</span>
                        </div>
                        
                        <!-- Right: Stock controls and Simpan action -->
                        <div class="d-flex align-items-center gap-3.5 flex-wrap">
                            <div class="fw-bold {{ $isLow ? 'text-danger' : 'text-success' }}" style="font-size: 0.95rem; min-width: 70px;">
                                Stok: {{ $product->stock }}
                            </div>
                            
                            <form action="{{ route('stocks.adjust', $product) }}" method="POST" class="stock-adjust-form d-flex align-items-center gap-2 m-0">
                                @csrf
                                <input type="hidden" name="type" class="form-stock-type" value="Masuk">
                                <input type="hidden" name="quantity" class="form-stock-qty" value="0">
                                <input type="hidden" name="note" value="Tambah Stok Manual">
                                
                                <div class="d-flex align-items-center gap-1.5">
                                    <div class="btn-qty-ctrl-dec">-</div>
                                    <input type="number" 
                                           class="input-stock-level" 
                                           data-original-stock="{{ $product->stock }}"
                                           value="{{ $product->stock }}" 
                                           readonly>
                                    <div class="btn-qty-ctrl-inc">+</div>
                                </div>
                                
                                <button type="submit" class="btn-save-stock" disabled>Simpan</button>
                            </form>
                        </div>
                    </div>
                @empty
                    <div class="card bg-white p-5 text-center text-muted" style="border: 1px solid var(--border-color); border-radius: 16px;">
                        <i class="ti ti-package-off mb-2" style="font-size: 2.5rem; color: #9CA3AF;"></i>
                        <h6 class="fw-semibold text-dark" style="font-size: 0.95rem;">Tidak Ada Barang Ditemukan</h6>
                        <p class="mb-0" style="font-size: 0.825rem;">Silakan cari dengan kata kunci lain.</p>
                    </div>
                @endforelse
            </div>

            <!-- Pagination Footer -->
            @if($products->hasPages())
                <div class="d-flex justify-content-center mt-4">
                    {{ $products->links('pagination::bootstrap-5') }}
                </div>
            @endif
        </div>

        <!-- 3. SIDE LOG / HISTORY VIEW (Positioned neatly at the bottom) -->
        <div class="card bg-white p-4 mt-5" style="border: 1px solid var(--border-color); box-shadow: 0 1px 3px rgba(0,0,0,0.02); border-radius: 16px;">
            <div class="d-flex align-items-center justify-content-between mb-3">
                <div>
                    <h5 class="fw-bold text-dark mb-1" style="font-size: 1.1rem; letter-spacing: -0.2px;">Riwayat Perubahan Stok</h5>
                    <p class="text-muted mb-0" style="font-size: 0.8rem;">Log 10 aktivitas penyesuaian stok barang terakhir.</p>
                </div>
                <i class="ti ti-history text-muted" style="font-size: 1.3rem;"></i>
            </div>

            <div class="row g-3">
                @forelse($adjustments as $adj)
                    <div class="col-12 col-md-6 col-lg-4">
                        <div class="p-3 rounded-3 border border-gray-200" style="background-color: #F9FAFB; height: 100%;">
                            <div class="d-flex justify-content-between align-items-start mb-2">
                                <span class="fw-bold text-dark text-truncate" style="font-size: 0.825rem; max-width: 180px;" title="{{ $adj->product->name }}">
                                    {{ $adj->product->name }}
                                </span>
                                <span class="badge" style="background-color: {{ $adj->type === 'Masuk' ? '#EEF2FF' : '#FEF2F2' }}; color: {{ $adj->type === 'Masuk' ? '#4F46E5' : '#DC2626' }}; font-size: 0.7rem; font-weight: 600; padding: 2px 6px;">
                                    {{ $adj->type === 'Masuk' ? '+' : '-' }} {{ $adj->quantity }} Pcs
                                </span>
                            </div>
                            @if($adj->note)
                                <div class="text-muted mb-2 text-truncate" style="font-size: 0.775rem; font-style: italic;" title="{{ $adj->note }}">
                                    "{{ $adj->note }}"
                                </div>
                            @endif
                            <div class="d-flex align-items-center gap-1.5 text-muted" style="font-size: 0.7rem; font-weight: 500;">
                                <i class="ti ti-calendar-event"></i>
                                <span>{{ $adj->created_at->timezone('Asia/Jakarta')->format('d M Y, H:i') }} WIB</span>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12 text-center py-4 text-muted">
                        Belum ada riwayat penyesuaian stok.
                    </div>
                @endforelse
            </div>
        </div>
    </div>

    <!-- Script to handle dynamic stock adjustments counter calculation and submission mapping -->
    @push('myscript')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Select all forms
            document.querySelectorAll('.stock-adjust-form').forEach(form => {
                const input = form.querySelector('.input-stock-level');
                const origStock = parseInt(input.getAttribute('data-original-stock'));
                const btnDec = form.querySelector('.btn-qty-ctrl-dec');
                const btnInc = form.querySelector('.btn-qty-ctrl-inc');
                const btnSave = form.querySelector('.btn-save-stock');
                const hiddenType = form.querySelector('.form-stock-type');
                const hiddenQty = form.querySelector('.form-stock-qty');

                const updateFormState = () => {
                    const currentVal = parseInt(input.value) || 0;
                    if (currentVal > origStock) {
                        hiddenType.value = 'Masuk';
                        hiddenQty.value = currentVal - origStock;
                        btnSave.removeAttribute('disabled');
                    } else if (currentVal < origStock) {
                        hiddenType.value = 'Keluar';
                        hiddenQty.value = origStock - currentVal;
                        btnSave.removeAttribute('disabled');
                    } else {
                        btnSave.setAttribute('disabled', 'disabled');
                    }
                };

                btnDec.addEventListener('click', function() {
                    let val = parseInt(input.value) || 0;
                    if (val > 0) {
                        input.value = val - 1;
                        updateFormState();
                    }
                });

                btnInc.addEventListener('click', function() {
                    let val = parseInt(input.value) || 0;
                    input.value = val + 1;
                    updateFormState();
                });

                // Prevent typing invalid values directly if they edit it manually
                input.addEventListener('change', function() {
                    let val = parseInt(this.value);
                    if (isNaN(val) || val < 0) {
                        this.value = origStock;
                    }
                    updateFormState();
                });
            });
        });
    </script>
    @endpush
</x-app-layout>
