<x-app-layout>
    @section('title', 'Transaksi Kasir')

    <!-- Custom CSS for Premium Design & Print Layout -->
    <style>
        /* CSS variables for uniform color scheme consistent with Sneat theme */
        :root {
            --pos-primary: #696cff; /* Sneat Theme Purple */
            --pos-primary-hover: #5f61e6;
            --pos-bg-light: #F9FAFB;
            --pos-text-dark: #1F2937;
            --pos-text-muted: #6B7280;
            --pos-border: #E5E7EB;
        }

        /* Restrict container-xxl width on this page to make layout compact and neat */
        .layout-wrapper .container-xxl,
        .content-wrapper .container-xxl,
        .container-xxl {
            max-width: 1200px !important;
            margin-left: auto !important;
            margin-right: auto !important;
            width: 100% !important;
        }

        .category-pill {
            cursor: pointer;
            padding: 8px 16px;
            border-radius: 50px;
            background-color: #F3F4F6;
            color: #4B5563;
            font-size: 0.875rem;
            font-weight: 500;
            border: 1px solid transparent;
            transition: all 0.2s ease-in-out;
            white-space: nowrap;
        }
        .category-pill:hover {
            background-color: #E5E7EB;
            color: #1F2937;
        }
        .category-pill.active {
            background-color: var(--pos-primary);
            color: white;
            border-color: var(--pos-primary);
            box-shadow: 0 4px 12px rgba(105, 108, 255, 0.2);
        }

        .stock-widget {
            border-radius: 12px;
            border: 1px solid var(--pos-border);
            background: white;
            padding: 16px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.02);
            transition: transform 0.2s;
        }
        .stock-widget:hover {
            transform: translateY(-2px);
        }
        .dark-style .stock-widget {
            background-color: #1F2937 !important;
            border-color: #374151 !important;
        }
        #widgetTotalProducts { color: var(--pos-primary) !important; }
        #widgetAvailable { color: #7367F0 !important; }
        #widgetLowStock { color: #ffab00 !important; }
        #widgetOutStock { color: #ff3e1d !important; }

        .product-grid-card {
            border-radius: 12px;
            border: 1px solid var(--pos-border);
            background: white;
            overflow: hidden;
            position: relative;
            display: flex;
            flex-direction: column;
            height: 100%;
            transition: all 0.2s ease-in-out;
        }
        .product-grid-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.05);
        }
        .product-grid-card.out-of-stock {
            opacity: 0.6;
        }
        .product-grid-card.out-of-stock .habis-overlay {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(255, 255, 255, 0.7);
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 2;
        }
        .product-grid-card.out-of-stock .habis-badge {
            background-color: #EF4444;
            color: white;
            font-weight: 700;
            padding: 6px 16px;
            border-radius: 20px;
            font-size: 0.9rem;
            letter-spacing: 0.5px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }

        .unit-badge {
            position: absolute;
            top: 8px;
            left: 8px;
            z-index: 3;
            font-size: 0.75rem;
            font-weight: 600;
            padding: 4px 8px;
            border-radius: 6px;
            color: white;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            text-transform: capitalize;
        }

        /* Fallback placeholder style matching mockup - Large, visible & clear */
        .product-fallback-image {
            width: 100%;
            height: 160px;
            background-color: #F3F4F6;
            color: #4B5563;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2.75rem;
            font-weight: 800;
            letter-spacing: 1px;
            user-select: none;
            border-bottom: 1px solid var(--pos-border);
        }

        .product-img-fixed {
            width: 100%;
            height: 160px;
            object-fit: cover;
            border-bottom: 1px solid var(--pos-border);
        }

        .add-cart-btn {
            background-color: var(--pos-primary);
            color: white;
            border: none;
            width: 100%;
            padding: 8px 16px;
            font-size: 0.875rem;
            font-weight: 600;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            transition: all 0.2s;
        }
        .add-cart-btn:hover:not(:disabled) {
            background-color: var(--pos-primary-hover);
        }
        .add-cart-btn:disabled {
            background-color: #E5E7EB;
            color: #9CA3AF;
            cursor: not-allowed;
        }

        .quick-cash-btn {
            background-color: #F2F2FF;
            color: var(--pos-primary);
            border: 1px solid #D2D4FF;
            border-radius: 8px;
            padding: 8px 12px;
            font-weight: 600;
            font-size: 0.85rem;
            transition: all 0.2s;
        }
        .quick-cash-btn:hover {
            background-color: var(--pos-primary);
            color: white;
            border-color: var(--pos-primary);
        }

        /* Thermal receipt printer stylesheet */
        @media print {
            body * {
                visibility: hidden;
            }
            #receiptPrintArea, #receiptPrintArea * {
                visibility: visible;
            }
            #receiptPrintArea {
                position: absolute;
                left: 0;
                top: 0;
                width: 80mm;
                margin: 0;
                padding: 5mm;
                background: white;
                color: black;
                font-family: 'Courier New', Courier, monospace;
                font-size: 11pt;
            }
            .no-print {
                display: none !important;
            }
            .modal-backdrop, .modal, .layout-navbar, .layout-menu, .content-footer {
                display: none !important;
            }
        }

        .receipt-container {
            width: 100%;
            max-width: 320px;
            background: white;
            border: 1px solid var(--pos-border);
            border-radius: 8px;
            padding: 20px;
            font-family: 'Courier New', Courier, monospace;
            box-shadow: 0 4px 6px rgba(0,0,0,0.05);
            margin: 0 auto;
            color: #000;
        }
        .receipt-header {
            text-align: center;
            margin-bottom: 15px;
        }
        .receipt-line {
            border-top: 1px dashed #333;
            margin: 10px 0;
        }
        .receipt-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 4px;
            font-size: 0.85rem;
        }
        .receipt-items td {
            padding: 4px 0;
            font-size: 0.85rem;
        }

        .payment-option-card {
            border: 2px solid var(--pos-border);
            border-radius: 12px;
            cursor: pointer;
            transition: all 0.2s;
        }
        .payment-option-card:hover {
            border-color: var(--pos-primary);
            background-color: #F5F5FF;
        }
        .payment-option-card.active {
            border-color: var(--pos-primary);
            background-color: #ECECFF;
        }

        /* ==================== DARK MODE SPECIFIC OVERRIDES ==================== */
        .dark-style .bg-white,
        .dark-style .card.bg-white {
            background-color: #2b2c40 !important;
            color: #dbdade !important;
        }

        .dark-style .product-grid-card {
            background-color: #2b2c40 !important;
            border-color: #444564 !important;
        }

        .dark-style .product-grid-card h6,
        .dark-style .product-grid-card .text-dark,
        .dark-style .product-grid-card .fw-bold {
            color: #dbdade !important;
        }

        .dark-style .product-grid-card .text-muted,
        .dark-style .product-grid-card span.text-muted {
            color: #a3a4cc !important;
        }

        .dark-style .product-fallback-image {
            background-color: #232333 !important;
            color: #ffffff !important;
            border-bottom-color: #444564 !important;
        }

        .dark-style .category-pill {
            background-color: #232333 !important;
            color: #a3a4cc !important;
        }

        .dark-style .category-pill:hover {
            background-color: #444564 !important;
            color: #dbdade !important;
        }

        .dark-style .category-pill.active {
            background-color: var(--pos-primary) !important;
            color: white !important;
        }

        .dark-style #posProductSearchInput {
            color: #dbdade !important;
        }

        .dark-style #btnFilterAll {
            background-color: #2b2c40 !important;
            border-color: #444564 !important;
            color: #dbdade !important;
        }

        .dark-style #btnFilterAll:hover {
            background-color: #3b3c54 !important;
        }

        .dark-style .stock-widget {
            background-color: #2b2c40 !important;
            border-color: #444564 !important;
        }

        .dark-style .stock-widget .text-muted {
            color: #a3a4cc !important;
        }

        /* Search input container */
        .dark-style .flex-grow-1.bg-white {
            background-color: #2b2c40 !important;
            border-color: #444564 !important;
        }

        /* Cart and sidebar inputs dark mode */
        .dark-style .bg-light {
            background-color: #232333 !important;
            color: #dbdade !important;
        }

        .dark-style .border-gray-100,
        .dark-style .border-gray-200 {
            border-color: #444564 !important;
        }

        .dark-style .btn-cart-delete-item {
            color: #ff3e1d !important;
        }

        .dark-style .unit-change-select {
            background-color: #2b2c40 !important;
            border-color: #444564 !important;
            color: #dbdade !important;
        }

        .dark-style .input-cart-qty {
            color: #dbdade !important;
        }

        .dark-style .btn-cart-qty-minus,
        .dark-style .btn-cart-qty-plus {
            color: #dbdade !important;
        }

        .dark-style .bg-white.rounded-2 {
            background-color: #2b2c40 !important;
            border-color: #444564 !important;
        }

        .dark-style #posAmountPaid {
            color: #dbdade !important;
        }

        .dark-style .input-group-text {
            background-color: #2b2c40 !important;
            border-color: #444564 !important;
            color: #dbdade !important;
        }
    </style>

    <div class="py-4">

        <div class="row g-4">
            <!-- LEFT COLUMN: POS SEARCH & GRID -->
            <div class="col-12 col-xl-8">
                <!-- Search row -->
                <div class="d-flex gap-3 mb-4">
                    <div class="flex-grow-1 bg-white d-flex align-items-center px-3 py-2 rounded-3" style="border: 1px solid var(--pos-border); box-shadow: 0 1px 2px rgba(0,0,0,0.02); height: 46px;">
                        <i class="ti ti-search text-muted me-2" style="font-size: 1.25rem;"></i>
                        <input
                            type="text"
                            id="posProductSearchInput"
                            class="form-control p-0 border-0 bg-transparent text-dark w-100"
                            placeholder="Cari nama produk atau barcode..."
                            style="box-shadow: none !important; font-size: 0.9rem;" />
                    </div>
                    <button type="button" class="btn bg-white d-flex align-items-center gap-2 px-4 border border-gray-200" id="btnFilterAll" style="border-radius: 8px; height: 46px; color: var(--pos-text-dark); font-weight: 500; font-size: 0.9rem;">
                        <i class="ti ti-adjustments-horizontal" style="font-size: 1.1rem;"></i>
                        <span>Semua</span>
                    </button>
                </div>

                <!-- Horizontal categories pills -->
                <div class="d-flex gap-2 overflow-x-auto pb-3 mb-4 scrollbar-none" id="categoriesPillContainer">
                    <div class="category-pill active" data-category-id="">Semua</div>
                    @foreach($categories as $category)
                        <div class="category-pill" data-category-id="{{ $category->id }}">{{ $category->name }}</div>
                    @endforeach
                </div>

                <!-- Stock widgets matching mockup -->
                <div class="row g-3 mb-4">
                    <div class="col-6 col-sm-3">
                        <div class="stock-widget d-flex flex-column">
                            <span class="text-muted fw-semibold" style="font-size: 0.8rem;">Total Produk</span>
                            <span class="fw-bold mt-1 text-primary" style="font-size: 1.5rem;" id="widgetTotalProducts">
                                {{ $products->count() }}
                            </span>
                        </div>
                    </div>
                    <div class="col-6 col-sm-3">
                        <div class="stock-widget d-flex flex-column">
                            <span class="text-muted fw-semibold" style="font-size: 0.8rem;">Tersedia</span>
                            <span class="fw-bold mt-1" style="font-size: 1.5rem;" id="widgetAvailable">
                                {{ $products->filter(fn($p) => $p->stock > 5)->count() }}
                            </span>
                        </div>
                    </div>
                    <div class="col-6 col-sm-3">
                        <div class="stock-widget d-flex flex-column">
                            <span class="text-muted fw-semibold" style="font-size: 0.8rem;">Stok Menipis</span>
                            <span class="fw-bold mt-1 text-warning" style="font-size: 1.5rem;" id="widgetLowStock">
                                {{ $products->filter(fn($p) => $p->stock > 0 && $p->stock <= 5)->count() }}
                            </span>
                        </div>
                    </div>
                    <div class="col-6 col-sm-3">
                        <div class="stock-widget d-flex flex-column">
                            <span class="text-muted fw-semibold" style="font-size: 0.8rem;">Stok Habis</span>
                            <span class="fw-bold mt-1 text-danger" style="font-size: 1.5rem;" id="widgetOutStock">
                                {{ $products->filter(fn($p) => $p->stock == 0)->count() }}
                            </span>
                        </div>
                    </div>
                </div>

                <!-- Scrollable Products Grid Container -->
                <div style="max-height: calc(100vh - 420px); overflow-y: auto; overflow-x: hidden; padding-right: 4px; padding-bottom: 30px;">
                    <div class="row row-cols-2 row-cols-sm-3 row-cols-md-3 row-cols-lg-4 g-3" id="productsGridContainer">
                        @forelse($products as $product)
                            <div class="col product-item-container" 
                                 data-product-name="{{ strtolower($product->name) }}"
                                 data-category-id="{{ $product->category_id }}"
                                 data-sku="{{ strtolower($product->sku) }}">
                                <div class="product-grid-card {{ $product->stock <= 0 ? 'out-of-stock' : '' }}">
                                    <!-- Satuan Badge dynamic color based on name -->
                                    @php
                                        $unitColors = [
                                            'batang' => '#EF4444',
                                            'sachet' => '#8B5CF6',
                                            'bungkus' => '#F59E0B',
                                            'galon' => '#3B82F6',
                                            'ons' => '#00CFE8',
                                            '1 kg' => '#696cff',
                                            'kotak' => '#06B6D4'
                                        ];
                                        $loweredUnit = strtolower($product->unit_name);
                                        $badgeBg = '#6B7280'; // fallback gray
                                        foreach ($unitColors as $key => $color) {
                                            if (str_contains($loweredUnit, $key)) {
                                                $badgeBg = $color;
                                                break;
                                            }
                                        }
                                    @endphp
                                    <span class="unit-badge" style="background-color: {{ $badgeBg }};">{{ $product->unit_name }}</span>

                                    @if($product->stock <= 0)
                                        <div class="habis-overlay">
                                            <span class="habis-badge">Habis</span>
                                        </div>
                                    @endif

                                    <!-- Product Image or Fallback Initials -->
                                    <div>
                                        @if($product->image && file_exists(public_path('storage/' . $product->image)))
                                            <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="product-img-fixed" />
                                        @elseif($product->image && (str_contains($product->image, 'products/') || str_contains($product->image, 'http')))
                                            <!-- Fallback for seeder paths if actual files are missing -->
                                            @php
                                                // Get initials for fallback
                                                $words = explode(' ', $product->name);
                                                $initials = '';
                                                if (count($words) >= 2) {
                                                    $initials = strtoupper(substr($words[0], 0, 1) . substr($words[1], 0, 1));
                                                } else {
                                                    $initials = strtoupper(substr($product->name, 0, 2));
                                                }
                                            @endphp
                                            <div class="product-fallback-image">{{ $initials }}</div>
                                        @else
                                            @php
                                                $words = explode(' ', $product->name);
                                                $initials = '';
                                                if (count($words) >= 2) {
                                                    $initials = strtoupper(substr($words[0], 0, 1) . substr($words[1], 0, 1));
                                                } else {
                                                    $initials = strtoupper(substr($product->name, 0, 2));
                                                }
                                            @endphp
                                            <div class="product-fallback-image">{{ $initials }}</div>
                                        @endif
                                    </div>

                                    <!-- Card body details -->
                                    <div class="p-3 d-flex flex-column flex-grow-1 justify-content-between">
                                        <div>
                                            <h6 class="fw-bold text-dark mb-1" style="font-size: 0.85rem; line-height: 1.3; height: 2.6rem; overflow: hidden; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical;">
                                                {{ $product->name }}
                                            </h6>
                                            <span class="text-muted d-block mb-2" style="font-size: 0.725rem;">
                                                {{ $product->category->name ?? 'Tanpa Kategori' }}
                                            </span>
                                        </div>

                                        <div>
                                            <div class="d-flex justify-content-between align-items-center mb-2">
                                                <span class="text-muted" style="font-size: 0.75rem;">Stok: {{ $product->stock }}</span>
                                                <span class="fw-bold" style="color: var(--pos-primary); font-size: 0.9rem;">
                                                    Rp {{ number_format($product->price_main ?? $product->price_unit, 0, ',', '.') }}
                                                </span>
                                            </div>

                                            <button type="button" class="add-cart-btn"
                                                    data-id="{{ $product->id }}"
                                                    data-name="{{ $product->name }}"
                                                    data-stock="{{ $product->stock }}"
                                                    data-price-unit="{{ $product->price_unit }}"
                                                    data-price-half-pack="{{ $product->price_half_pack }}"
                                                    data-qty-half-pack="{{ $product->qty_half_pack }}"
                                                    data-price-pack="{{ $product->price_pack }}"
                                                    data-price-renteng="{{ $product->price_renteng }}"
                                                    data-qty-per-pack="{{ $product->qty_per_pack }}"
                                                    data-price-main="{{ $product->price_main ?? $product->price_unit }}"
                                                    data-unit-name="{{ $product->unit_name }}"
                                                    {{ $product->stock <= 0 ? 'disabled' : '' }}>
                                                <i class="ti ti-plus" style="font-size: 0.9rem;"></i>
                                                <span>Tambah</span>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="col-12 py-5 text-center text-muted bg-white border border-gray-100 rounded-3">
                                <i class="ti ti-package-off mb-2" style="font-size: 2.5rem; color: #9CA3AF;"></i>
                                <div style="font-size: 0.875rem;">Tidak ada barang kelontong yang sesuai.</div>
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>

            <!-- RIGHT COLUMN: CASHIER CART & TOTAL SUMMARY -->
            <div class="col-12 col-xl-4">
                <div class="card bg-white p-4 d-flex flex-column" style="border: 1px solid var(--pos-border); box-shadow: 0 1px 3px rgba(0,0,0,0.02); border-radius: 12px; min-height: 580px; position: sticky; top: 95px; z-index: 10;">
                    <div class="d-flex align-items-center justify-content-between mb-3 pb-2 border-bottom border-gray-100">
                        <div class="d-flex align-items-center gap-2">
                            <i class="ti ti-shopping-cart text-primary" style="font-size: 1.25rem;"></i>
                            <h5 class="fw-bold text-dark mb-0" style="font-size: 1.1rem;">Keranjang Belanja</h5>
                        </div>
                        <button type="button" class="btn btn-sm btn-outline-danger d-none" id="btnClearAllCart" style="font-size: 0.75rem; padding: 4px 8px; border-radius: 6px;">
                            <i class="ti ti-trash-x me-1"></i> Hapus Semua
                        </button>
                    </div>

                    <!-- Cart List Container -->
                    <div class="flex-grow-1 overflow-y-auto overflow-x-hidden mb-4 pe-1" style="max-height: 350px;" id="posCartContainer">
                        <!-- Empty Cart Illustration -->
                        <div id="cartEmptyPlaceholder" class="d-flex flex-column align-items-center justify-content-center py-5 h-100 text-center text-muted">
                            <div class="mb-3 d-flex align-items-center justify-content-center bg-light rounded-circle" style="width: 80px; height: 80px;">
                                <i class="ti ti-shopping-bag text-muted" style="font-size: 2.25rem; color: #9CA3AF !important;"></i>
                            </div>
                            <h6 class="fw-semibold text-dark mb-1" style="font-size: 0.95rem;">Keranjang kosong</h6>
                            <p class="mb-0 text-muted" style="font-size: 0.775rem; max-width: 200px;">Klik produk untuk menambahkan ke keranjang</p>
                        </div>

                        <!-- Active Cart Items List -->
                        <div id="cartItemsList" class="d-none d-flex flex-column gap-3">
                            <!-- Injected dynamically by JS -->
                        </div>
                    </div>

                    <!-- Cart Summary Area -->
                    <div class="border-top border-gray-100 pt-3">
                        <!-- Total Belanja Display Box -->
                        <div class="d-flex justify-content-between align-items-center mb-3 p-3 rounded-3" style="background-color: #F2F2FF; border: 1px solid #D2D4FF;">
                            <span class="fw-semibold" style="font-size: 0.9rem; color: #696cff;">Total Belanja</span>
                            <span class="fw-bold text-primary" id="posGrandTotalLabel" style="font-size: 1.6rem; letter-spacing: -0.5px;">Rp 0</span>
                        </div>

                        <!-- Cash Payment Form Details -->
                        <div class="mb-3">
                            <label for="posAmountPaid" class="form-label text-dark fw-bold mb-1" style="font-size: 0.8rem;">Uang Tunai (Rp)</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0 border-gray-200 text-muted fw-bold" style="font-size: 0.875rem;">Rp</span>
                                <input
                                    type="number"
                                    id="posAmountPaid"
                                    class="form-control border-start-0 border-gray-200 text-dark fw-bold"
                                    placeholder="0"
                                    min="0"
                                    style="box-shadow: none; font-size: 1.1rem; height: 42px;" />
                            </div>
                        </div>

                        <!-- Quick Cash Buttons -->
                        <div class="row row-cols-3 g-2 mb-3">
                            <div class="col"><button type="button" class="btn quick-cash-btn w-100" data-value="5000">+5K</button></div>
                            <div class="col"><button type="button" class="btn quick-cash-btn w-100" data-value="10000">+10K</button></div>
                            <div class="col"><button type="button" class="btn quick-cash-btn w-100" data-value="20000">+20K</button></div>
                            <div class="col"><button type="button" class="btn quick-cash-btn w-100" data-value="50000">+50K</button></div>
                            <div class="col"><button type="button" class="btn quick-cash-btn w-100" data-value="100000">+100K</button></div>
                            <div class="col"><button type="button" class="btn quick-cash-btn w-100" id="btnQuickCashPas">Pas</button></div>
                        </div>

                        <!-- Cash Return / Kembalian -->
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <span class="text-muted fw-semibold" style="font-size: 0.85rem;">Kembalian</span>
                            <span class="fw-bold" id="posChangeLabel" style="font-size: 1.15rem; color: var(--pos-text-dark);">Rp 0</span>
                        </div>

                        <!-- Pay Button -->
                        <button type="button" class="btn btn-primary w-100 py-2.5" id="btnOpenCheckoutModal" style="border-radius: 8px; background: var(--pos-primary); border: none; font-weight: 700; font-size: 1rem; color: white;" disabled>
                            <i class="ti ti-credit-card me-1.5" style="font-size: 1.25rem;"></i>
                            BAYAR SEKARANG
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Hidden standard form to process the actual POST submission -->
    <form action="{{ route('transactions.store') }}" method="POST" id="posCheckoutPostForm" class="d-none">
        @csrf
        <div id="posHiddenSubmitFields"></div>
    </form>

    <!-- POPUP MODAL: PAYMENT SELECTOR (CASH / QRIS) -->
    <div class="modal fade" id="paymentSelectorModal" data-bs-backdrop="static" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" style="max-width: 480px;">
            <div class="modal-content border-0" style="border-radius: 16px; box-shadow: 0 10px 25px rgba(0,0,0,0.1);">
                <div class="modal-header border-0 pb-0 pt-4 px-4 d-flex justify-content-between align-items-center">
                    <h5 class="modal-title fw-bold text-dark" style="font-size: 1.2rem;">Pilih Metode Pembayaran</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body px-4 py-4">
                    <div class="text-center mb-4">
                        <div class="text-muted mb-1" style="font-size: 0.85rem;">TOTAL BELANJA</div>
                        <h3 class="fw-extrabold text-primary mb-0" id="modalTotalLabel" style="font-size: 1.85rem; font-weight: 800; color: var(--pos-primary) !important;">Rp 0</h3>
                    </div>

                    <!-- Payment option cards -->
                    <div class="row g-3 mb-4">
                        <!-- Cash option -->
                        <div class="col-6">
                            <div class="payment-option-card p-3 text-center active d-flex flex-column align-items-center gap-2" id="paymentOptionCash">
                                <i class="ti ti-cash text-primary" style="font-size: 2.2rem; color: var(--pos-primary) !important;"></i>
                                <span class="fw-bold text-dark" style="font-size: 0.9rem;">Tunai / Cash</span>
                            </div>
                        </div>
                        <!-- QRIS option -->
                        <div class="col-6">
                            <div class="payment-option-card p-3 text-center d-flex flex-column align-items-center gap-2" id="paymentOptionQris">
                                <i class="ti ti-qrcode text-primary" style="font-size: 2.2rem; color: var(--pos-primary) !important;"></i>
                                <span class="fw-bold text-dark" style="font-size: 0.9rem;">QRIS</span>
                            </div>
                        </div>
                    </div>

                    <!-- Dynamic Payment Screen Container -->
                    <div id="paymentDetailsCashContainer" class="p-3 bg-light rounded-3">
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted" style="font-size: 0.85rem;">Uang Bayar</span>
                            <span class="fw-bold text-dark" id="modalCashPaid" style="font-size: 0.9rem;">Rp 0</span>
                        </div>
                        <div class="d-flex justify-content-between">
                            <span class="text-muted" style="font-size: 0.85rem;">Uang Kembalian</span>
                            <span class="fw-bold text-primary" id="modalCashChange" style="font-size: 0.9rem; color: var(--pos-primary) !important;">Rp 0</span>
                        </div>
                    </div>

                    <div id="paymentDetailsQrisContainer" class="d-none text-center">
                        <div class="p-3 bg-white border border-gray-200 rounded-3 d-inline-block mb-3">
                            <!-- QRIS Code API -->
                            <img id="qrisQrCodeImage" src="" alt="QRIS QR Code" class="img-fluid" style="width: 200px; height: 200px;" />
                        </div>
                        <p class="text-muted mb-0" style="font-size: 0.775rem; max-width: 320px; margin: 0 auto;">Pindai QR Code di atas menggunakan aplikasi dompet digital Anda (Gopay, OVO, Dana, LinkAja, atau M-Banking).</p>
                    </div>
                </div>
                <div class="modal-footer border-0 pt-0 pb-4 px-4">
                    <button type="button" class="btn btn-outline-secondary w-100" data-bs-dismiss="modal" style="height: 44px; border-radius: 8px;">Batal</button>
                    <button type="button" class="btn btn-primary w-100" id="btnSubmitTransaction" style="height: 44px; border-radius: 8px; font-weight: 600; background-color: var(--pos-primary); border: none;">
                        Konfirmasi & Cetak Struk
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- POPUP MODAL: THERMAL RECEIPT PREVIEW -->
    @if($printTransaction)
        <!-- Hidden print container optimized for thermal printers -->
        <div id="receiptPrintArea" class="d-none">
            <div class="receipt-header">
                <h4 style="margin: 0; font-weight: bold; font-size: 14pt;">TOKO TAWEKAL</h4>
                <div style="font-size: 9pt;">Jl. Masjid Jami No. 88, Tawekal</div>
                <div style="font-size: 9pt;">HP: 0812-3456-7890</div>
            </div>
            <div class="receipt-line"></div>
            <div class="receipt-row">
                <span>Nota: {{ $printTransaction->invoice_number }}</span>
            </div>
            <div class="receipt-row">
                <span>Tgl : {{ $printTransaction->created_at->format('d/m/Y H:i') }}</span>
            </div>
            <div class="receipt-row">
                <span>Ksr : Admin</span>
            </div>
            <div class="receipt-line"></div>
            
            <table style="width: 100%; border-collapse: collapse;">
                @foreach($printTransaction->items as $item)
                    <tr>
                        <td colspan="3" style="font-size: 10pt; font-weight: bold; padding-top: 5px;">{{ $item->product_name }}</td>
                    </tr>
                    <tr>
                        <td style="font-size: 9pt; width: 40%;">{{ $item->quantity }} x Rp{{ number_format($item->price, 0, ',', '.') }}</td>
                        <td style="font-size: 9pt; width: 20%; text-align: center;">({{ $item->unit_type }})</td>
                        <td style="font-size: 9pt; width: 40%; text-align: right;">Rp{{ number_format($item->subtotal, 0, ',', '.') }}</td>
                    </tr>
                @endforeach
            </table>
            
            <div class="receipt-line"></div>
            <div class="receipt-row">
                <span>TOTAL BELANJA</span>
                <span style="font-weight: bold;">Rp{{ number_format($printTransaction->total_price, 0, ',', '.') }}</span>
            </div>
            <div class="receipt-row">
                <span>Metode Bayar</span>
                <span>{{ $printTransaction->payment_method }}</span>
            </div>
            <div class="receipt-row">
                <span>Bayar</span>
                <span>Rp{{ number_format($printTransaction->amount_paid, 0, ',', '.') }}</span>
            </div>
            <div class="receipt-row">
                <span>Kembalian</span>
                <span>Rp{{ number_format($printTransaction->change, 0, ',', '.') }}</span>
            </div>
            <div class="receipt-line"></div>
            
            <!-- QR Code on print invoice -->
            <div style="text-align: center; margin-top: 15px; margin-bottom: 10px;">
                <img src="https://api.qrserver.com/v1/create-qr-code/?size=100x100&data={{ urlencode($printTransaction->invoice_number . '|Total:' . $printTransaction->total_price) }}" alt="Receipt QR Code" style="width: 100px; height: 100px;" />
                <div style="font-size: 8pt; margin-top: 5px;">Pindai untuk verifikasi nota</div>
            </div>
            
            <div style="text-align: center; font-size: 8pt; font-weight: bold; margin-top: 10px;">
                -- TERIMA KASIH --<br>
                Barang yang sudah dibeli tidak dapat ditukar/dikembalikan.
            </div>
        </div>

        <!-- On Screen Modal Preview -->
        <div class="modal fade" id="thermalReceiptModal" data-bs-backdrop="static" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered" style="max-width: 400px;">
                <div class="modal-content border-0" style="border-radius: 16px; box-shadow: 0 10px 25px rgba(0,0,0,0.1); background-color: #F3F4F6;">
                    <div class="modal-header border-0 pb-0 pt-4 px-4 d-flex justify-content-between align-items-center">
                        <h5 class="modal-title fw-bold text-dark" style="font-size: 1.15rem; font-family: sans-serif;">Nota Cetak Struk</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body px-4 py-3">
                        <!-- Thermal Receipt On Screen Card -->
                        <div class="receipt-container" id="screenReceiptArea">
                            <div class="receipt-header">
                                <h4 style="margin: 0; font-weight: bold; font-size: 13pt;">TOKO TAWEKAL</h4>
                                <div style="font-size: 8pt; color: #4B5563;">Jl. Masjid Jami No. 88, Tawekal</div>
                                <div style="font-size: 8pt; color: #4B5563;">HP: 0812-3456-7890</div>
                            </div>
                            <div class="receipt-line"></div>
                            <div class="receipt-row">
                                <span>Nota: {{ $printTransaction->invoice_number }}</span>
                            </div>
                            <div class="receipt-row">
                                <span>Tgl : {{ $printTransaction->created_at->format('d/m/Y H:i') }}</span>
                            </div>
                            <div class="receipt-row">
                                <span>Ksr : Admin</span>
                            </div>
                            <div class="receipt-line"></div>
                            
                            <table style="width: 100%; border-collapse: collapse; margin-bottom: 5px;">
                                @foreach($printTransaction->items as $item)
                                    <tr>
                                        <td colspan="3" style="font-size: 8.5pt; font-weight: bold; padding-top: 4px; color: #000;">{{ $item->product_name }}</td>
                                    </tr>
                                    <tr>
                                        <td style="font-size: 8.5pt; width: 45%; color: #000;">{{ $item->quantity }} x Rp{{ number_format($item->price, 0, ',', '.') }}</td>
                                        <td style="font-size: 8pt; width: 20%; text-align: center; color: #4B5563;">({{ $item->unit_type }})</td>
                                        <td style="font-size: 8.5pt; width: 35%; text-align: right; color: #000;">Rp{{ number_format($item->subtotal, 0, ',', '.') }}</td>
                                    </tr>
                                @endforeach
                            </table>
                            
                            <div class="receipt-line"></div>
                            <div class="receipt-row">
                                <span>TOTAL BELANJA</span>
                                <span style="font-weight: bold;">Rp{{ number_format($printTransaction->total_price, 0, ',', '.') }}</span>
                            </div>
                            <div class="receipt-row">
                                <span>Metode Bayar</span>
                                <span>{{ $printTransaction->payment_method }}</span>
                            </div>
                            <div class="receipt-row">
                                <span>Bayar</span>
                                <span>Rp{{ number_format($printTransaction->amount_paid, 0, ',', '.') }}</span>
                            </div>
                            <div class="receipt-row">
                                <span>Kembalian</span>
                                <span>Rp{{ number_format($printTransaction->change, 0, ',', '.') }}</span>
                            </div>
                            <div class="receipt-line"></div>
                            
                            <!-- QR Code on on-screen modal -->
                            <div style="text-align: center; margin-top: 15px; margin-bottom: 5px;">
                                <img src="https://api.qrserver.com/v1/create-qr-code/?size=100x100&data={{ urlencode($printTransaction->invoice_number . '|Total:' . $printTransaction->total_price) }}" alt="Receipt QR Code" style="width: 90px; height: 90px;" />
                                <div style="font-size: 7.5pt; margin-top: 5px; color: #4B5563;">Pindai untuk verifikasi nota</div>
                            </div>
                            
                            <div style="text-align: center; font-size: 8pt; font-weight: bold; margin-top: 8px;">
                                -- TERIMA KASIH --<br>
                                <span style="font-size: 7.5pt; font-weight: normal; color: #4B5563;">Barang yang sudah dibeli tidak dapat ditukar/dikembalikan.</span>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer border-0 pt-0 pb-4 px-4 d-flex gap-2">
                        <button type="button" class="btn btn-outline-secondary flex-grow-1" data-bs-dismiss="modal" style="height: 44px; border-radius: 8px;">Tutup</button>
                        <button type="button" class="btn btn-primary flex-grow-1" id="btnPrintReceiptTrigger" style="height: 44px; border-radius: 8px; font-weight: 600; background-color: var(--pos-primary); border: none; color: white;">
                            <i class="ti ti-printer me-1" style="font-size: 1.1rem;"></i>
                            Cetak Struk
                        </button>
                    </div>
                </div>
            </div>
        </div>
    @endif

    <!-- POS Javascript Client-Side Application state -->
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // Cart State
            let cart = [];

            // DOM Elements - Left POS Grid
            const posSearchInput = document.getElementById('posProductSearchInput');
            const btnFilterAll = document.getElementById('btnFilterAll');
            const categoriesPills = document.querySelectorAll('.category-pill');
            const productItems = document.querySelectorAll('.product-item-container');
            const addCartBtns = document.querySelectorAll('.add-cart-btn');

            // DOM Elements - Right Sidebar POS
            const cartEmptyPlaceholder = document.getElementById('cartEmptyPlaceholder');
            const cartItemsList = document.getElementById('cartItemsList');
            const posGrandTotalLabel = document.getElementById('posGrandTotalLabel');
            const posAmountPaid = document.getElementById('posAmountPaid');
            const posChangeLabel = document.getElementById('posChangeLabel');
            const quickCashBtns = document.querySelectorAll('.quick-cash-btn');
            const btnQuickCashPas = document.getElementById('btnQuickCashPas');
            const btnOpenCheckoutModal = document.getElementById('btnOpenCheckoutModal');
            const btnClearAllCart = document.getElementById('btnClearAllCart');

            // DOM Elements - Payment Selector Modal
            const paymentSelectorModalEl = document.getElementById('paymentSelectorModal');
            const modalTotalLabel = document.getElementById('modalTotalLabel');
            const paymentOptionCash = document.getElementById('paymentOptionCash');
            const paymentOptionQris = document.getElementById('paymentOptionQris');
            const paymentDetailsCashContainer = document.getElementById('paymentDetailsCashContainer');
            const paymentDetailsQrisContainer = document.getElementById('paymentDetailsQrisContainer');
            const qrisQrCodeImage = document.getElementById('qrisQrCodeImage');
            const modalCashPaid = document.getElementById('modalCashPaid');
            const modalCashChange = document.getElementById('modalCashChange');
            const btnSubmitTransaction = document.getElementById('btnSubmitTransaction');

            // Post Form Hidden Inputs
            const posCheckoutPostForm = document.getElementById('posCheckoutPostForm');
            const posHiddenSubmitFields = document.getElementById('posHiddenSubmitFields');

            // Set up Bootstrap Modals
            const paymentSelectorModal = new bootstrap.Modal(paymentSelectorModalEl);

            // Active Payment Method State inside checkout popup
            let selectedPaymentMethod = 'Cash'; // Default: Cash

            // Move modals to body to prevent layering issues
            document.body.appendChild(paymentSelectorModalEl);

            // Clear All Cart items
            btnClearAllCart.addEventListener('click', function () {
                Swal.fire({
                    title: 'Hapus Semua?',
                    text: 'Apakah Anda yakin ingin menghapus semua produk dari keranjang?',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#6366F1',
                    cancelButtonColor: '#ff3e1d',
                    confirmButtonText: 'Ya, Hapus!',
                    cancelButtonText: 'Batal',
                    customClass: {
                        confirmButton: 'btn btn-primary me-2',
                        cancelButton: 'btn btn-outline-danger'
                    },
                    buttonsStyling: false
                }).then((result) => {
                    if (result.isConfirmed) {
                        cart = [];
                        renderCart();
                        Swal.fire({
                            icon: 'success',
                            title: 'Dihapus!',
                            text: 'Semua produk telah dihapus dari keranjang.',
                            timer: 1500,
                            showConfirmButton: false
                        });
                    }
                });
            });

            @if($printTransaction)
                const thermalReceiptModalEl = document.getElementById('thermalReceiptModal');
                document.body.appendChild(thermalReceiptModalEl);
                const thermalReceiptModal = new bootstrap.Modal(thermalReceiptModalEl);
                
                // Show thermal receipt modal automatically on page reload
                thermalReceiptModal.show();

                // Bind print trigger
                document.getElementById('btnPrintReceiptTrigger').addEventListener('click', function() {
                    window.print();
                });
            @endif

            // Helper format Rupiah
            function formatRupiah(num) {
                return 'Rp ' + num.toLocaleString('id-ID');
            }

            // --- A. SEARCH & FILTER LOGIC ---
            let currentSearch = '';
            let currentCategoryId = '';

            function filterPOSProducts() {
                productItems.forEach(item => {
                    const name = item.getAttribute('data-product-name');
                    const categoryId = item.getAttribute('data-category-id');
                    const sku = item.getAttribute('data-sku');

                    const matchesSearch = currentSearch === '' || name.includes(currentSearch) || sku.includes(currentSearch);
                    const matchesCategory = currentCategoryId === '' || categoryId === currentCategoryId;

                    if (matchesSearch && matchesCategory) {
                        item.classList.remove('d-none');
                    } else {
                        item.classList.add('d-none');
                    }
                });
            }

            posSearchInput.addEventListener('input', function () {
                currentSearch = this.value.toLowerCase().trim();
                filterPOSProducts();
            });

            btnFilterAll.addEventListener('click', function () {
                posSearchInput.value = '';
                currentSearch = '';
                currentCategoryId = '';
                categoriesPills.forEach(p => p.classList.remove('active'));
                categoriesPills[0].classList.add('active');
                filterPOSProducts();
            });

            categoriesPills.forEach(pill => {
                pill.addEventListener('click', function () {
                    categoriesPills.forEach(p => p.classList.remove('active'));
                    this.classList.add('active');
                    currentCategoryId = this.getAttribute('data-category-id') || '';
                    filterPOSProducts();
                });
            });

            // --- B. ADD TO CART LOGIC ---
            addCartBtns.forEach(btn => {
                btn.addEventListener('click', function () {
                    const productId = parseInt(this.getAttribute('data-id'));
                    const productName = this.getAttribute('data-name');
                    const stock = parseInt(this.getAttribute('data-stock'));
                    const priceMain = parseFloat(this.getAttribute('data-price-main'));
                    const priceUnit = parseFloat(this.getAttribute('data-price-unit'));
                    const priceHalfPack = parseFloat(this.getAttribute('data-price-half-pack'));
                    const qtyHalfPack = parseInt(this.getAttribute('data-qty-half-pack')) || 1;
                    const pricePack = parseFloat(this.getAttribute('data-price-pack'));
                    const priceRenteng = parseFloat(this.getAttribute('data-price-renteng'));
                    const qtyPerPack = parseInt(this.getAttribute('data-qty-per-pack')) || 1;

                    const unitName = this.getAttribute('data-unit-name') || 'Pcs';

                    // Check if already in cart
                    const existingItem = cart.find(item => item.product_id === productId);
                    if (existingItem) {
                        existingItem.quantity += 1;
                    } else {
                        cart.push({
                            product_id: productId,
                            name: productName,
                            stock: stock,
                            unit_type: 'Pcs',
                            unit_name: unitName,
                            quantity: 1,
                            
                            // Pricing metadata
                            price_main: priceMain,
                            price_unit: priceUnit,
                            price_half_pack: priceHalfPack,
                            qty_half_pack: qtyHalfPack,
                            price_pack: pricePack,
                            price_renteng: priceRenteng,
                            qty_per_pack: qtyPerPack
                        });
                    }

                    renderCart();
                });
            });

            // Get Price for specific unit type selected in Cart
            function getCartItemUnitPrice(item) {
                switch (item.unit_type) {
                    case 'Pcs':
                        return item.price_main > 0 ? item.price_main : item.price_unit;
                    case '1/2 Bungkus':
                        return item.price_half_pack > 0 ? item.price_half_pack : item.price_main;
                    case 'Pack':
                        return item.price_pack > 0 ? item.price_pack : item.price_main;
                    case 'Renteng':
                        return item.price_renteng > 0 ? item.price_renteng : item.price_main;
                    default:
                        return item.price_main;
                }
            }

            // Calculate Stock deduction in Pcs
            function getCartItemRequiredPcs(item) {
                let factor = 1;
                if (item.unit_type === '1/2 Bungkus') {
                    factor = item.qty_half_pack > 0 ? item.qty_half_pack : 1;
                } else if (item.unit_type === 'Pack' || item.unit_type === 'Renteng') {
                    factor = item.qty_per_pack > 0 ? item.qty_per_pack : 1;
                }
                return item.quantity * factor;
            }

            // --- C. RENDER CART UI ---
            function renderCart() {
                cartItemsList.innerHTML = '';

                if (cart.length === 0) {
                    cartEmptyPlaceholder.classList.remove('d-none');
                    cartItemsList.classList.add('d-none');
                    btnClearAllCart.classList.add('d-none');
                    posGrandTotalLabel.textContent = formatRupiah(0);
                    posAmountPaid.value = '';
                    posChangeLabel.textContent = formatRupiah(0);
                    posChangeLabel.style.color = 'var(--pos-text-dark)';
                    btnOpenCheckoutModal.setAttribute('disabled', 'disabled');
                    return;
                }

                cartEmptyPlaceholder.classList.add('d-none');
                cartItemsList.classList.remove('d-none');
                btnClearAllCart.classList.remove('d-none');

                let grandTotal = 0;

                cart.forEach((item, index) => {
                    const price = getCartItemUnitPrice(item);
                    const subtotal = price * item.quantity;
                    grandTotal += subtotal;

                    // Validate stock sufficiency
                    const requiredPcs = getCartItemRequiredPcs(item);
                    const isOverStock = requiredPcs > item.stock;

                    // Check if there are other units configured
                    const hasMultiUnits = (item.price_half_pack > 0) || (item.price_pack > 0) || (item.price_renteng > 0);

                    let unitSelectorHtml = '';
                    if (hasMultiUnits) {
                        let optionsHtml = `<option value="Pcs" ${item.unit_type === 'Pcs' ? 'selected' : ''}>${item.unit_name} (${formatRupiah(item.price_main > 0 ? item.price_main : item.price_unit)})</option>`;
                        if (item.price_half_pack > 0) {
                            optionsHtml += `<option value="1/2 Bungkus" ${item.unit_type === '1/2 Bungkus' ? 'selected' : ''}>1/2 Bks (${formatRupiah(item.price_half_pack)})</option>`;
                        }
                        if (item.price_pack > 0) {
                            optionsHtml += `<option value="Pack" ${item.unit_type === 'Pack' ? 'selected' : ''}>Pack (${formatRupiah(item.price_pack)})</option>`;
                        }
                        if (item.price_renteng > 0) {
                            optionsHtml += `<option value="Renteng" ${item.unit_type === 'Renteng' ? 'selected' : ''}>Renteng (${formatRupiah(item.price_renteng)})</option>`;
                        }

                        unitSelectorHtml = `
                            <select class="form-select form-select-sm border-gray-200 text-dark unit-change-select" 
                                    data-index="${index}"
                                    style="font-size: 0.725rem; border-radius: 6px; box-shadow: none; height: 28px; width: 100%; padding: 2px 4px;">
                                ${optionsHtml}
                            </select>
                        `;
                    } else {
                        unitSelectorHtml = `
                            <div class="text-muted text-start fw-semibold ps-1" style="font-size: 0.775rem; width: 100%; line-height: 28px;">
                                ${item.unit_name}
                            </div>
                        `;
                    }

                    // Create item node
                    const itemDiv = document.createElement('div');
                    itemDiv.className = 'd-flex flex-column p-3 rounded-3 bg-light border border-gray-100';
                    itemDiv.innerHTML = `
                        <!-- Top Row: Product Name & Delete Button -->
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <div class="flex-grow-1 me-2" style="max-width: 85%;">
                                <h6 class="fw-bold text-dark mb-0" style="font-size: 0.85rem; line-height: 1.4;">${item.name}</h6>
                                <span class="text-muted d-block" style="font-size: 0.725rem;">Stok: ${item.stock} Pcs</span>
                                ${isOverStock ? `<div class="text-danger fw-bold" style="font-size: 0.725rem; margin-top: 2px;">Stok kurang!</div>` : ''}
                            </div>
                            <button type="button" class="btn text-danger p-0 border-0 bg-transparent btn-cart-delete-item ms-2" data-index="${index}" style="font-size: 1.15rem; line-height: 1;">
                                <i class="ti ti-trash"></i>
                            </button>
                        </div>
                        
                        <!-- Bottom Row: Unit Selection & Qty & Subtotal -->
                        <div class="d-flex justify-content-between align-items-center mt-1">
                            <!-- Unit selection -->
                            <div style="width: 105px;">
                                ${unitSelectorHtml}
                            </div>

                            <!-- Qty & Subtotal section -->
                            <div class="d-flex align-items-center gap-2">
                                <!-- Qty field with +- buttons -->
                                <div class="d-flex align-items-center border border-gray-200 bg-white rounded-2" style="height: 28px;">
                                    <button type="button" class="btn btn-sm px-2 py-0 border-0 bg-transparent text-muted btn-cart-qty-minus" data-index="${index}" style="font-weight: bold; font-size: 0.9rem; line-height: 1;">-</button>
                                    <input type="number" class="border-0 bg-transparent text-center text-dark fw-bold input-cart-qty" 
                                           data-index="${index}"
                                           value="${item.quantity}"
                                           min="1"
                                           style="width: 28px; font-size: 0.75rem; box-shadow: none !important; padding: 0;" />
                                    <button type="button" class="btn btn-sm px-2 py-0 border-0 bg-transparent text-muted btn-cart-qty-plus" data-index="${index}" style="font-weight: bold; font-size: 0.9rem; line-height: 1;">+</button>
                                </div>

                                <!-- Subtotal display -->
                                <div class="fw-bold text-dark text-end ms-1" style="font-size: 0.85rem; min-width: 70px;">
                                    ${formatRupiah(subtotal)}
                                </div>
                            </div>
                        </div>
                    `;

                    cartItemsList.appendChild(itemDiv);
                });

                posGrandTotalLabel.textContent = formatRupiah(grandTotal);
                updatePOSCalculation(grandTotal);
                bindCartActionListeners();
            }

            // --- D. BIND ACTION LISTENERS ON GENERATED CART ITEMS ---
            function bindCartActionListeners() {
                // Unit dropdown change
                document.querySelectorAll('.unit-change-select').forEach(sel => {
                    sel.addEventListener('change', function () {
                        const index = parseInt(this.getAttribute('data-index'));
                        cart[index].unit_type = this.value;
                        renderCart();
                    });
                });

                // Qty direct input change
                document.querySelectorAll('.input-cart-qty').forEach(inp => {
                    inp.addEventListener('change', function () {
                        const index = parseInt(this.getAttribute('data-index'));
                        let val = parseInt(this.value);
                        if (isNaN(val) || val < 1) val = 1;
                        cart[index].quantity = val;
                        renderCart();
                    });
                });

                // Qty plus button
                document.querySelectorAll('.btn-cart-qty-plus').forEach(btn => {
                    btn.addEventListener('click', function () {
                        const index = parseInt(this.getAttribute('data-index'));
                        cart[index].quantity += 1;
                        renderCart();
                    });
                });

                // Qty minus button
                document.querySelectorAll('.btn-cart-qty-minus').forEach(btn => {
                    btn.addEventListener('click', function () {
                        const index = parseInt(this.getAttribute('data-index'));
                        if (cart[index].quantity > 1) {
                            cart[index].quantity -= 1;
                            renderCart();
                        } else {
                            Swal.fire({
                                title: 'Hapus Produk?',
                                text: `Hapus "${cart[index].name}" dari keranjang?`,
                                icon: 'warning',
                                showCancelButton: true,
                                confirmButtonColor: '#6366F1',
                                cancelButtonColor: '#ff3e1d',
                                confirmButtonText: 'Ya, Hapus!',
                                cancelButtonText: 'Batal',
                                customClass: {
                                    confirmButton: 'btn btn-primary me-2',
                                    cancelButton: 'btn btn-outline-danger'
                                },
                                buttonsStyling: false
                            }).then((result) => {
                                if (result.isConfirmed) {
                                    cart.splice(index, 1);
                                    renderCart();
                                }
                            });
                        }
                    });
                });

                // Delete item from cart
                document.querySelectorAll('.btn-cart-delete-item').forEach(btn => {
                    btn.addEventListener('click', function () {
                        const index = parseInt(this.getAttribute('data-index'));
                        cart.splice(index, 1);
                        renderCart();
                    });
                });
            }

            // --- E. UPDATE CALCULATIONS & BUTTON STATUSES ---
            function updatePOSCalculation(grandTotal = null) {
                if (grandTotal === null) {
                    const totalStr = posGrandTotalLabel.textContent.replace(/[^\d]/g, '');
                    grandTotal = parseFloat(totalStr) || 0;
                }

                const cashPaid = parseFloat(posAmountPaid.value) || 0;
                const change = cashPaid - grandTotal;

                if (change >= 0) {
                    posChangeLabel.textContent = formatRupiah(change);
                    posChangeLabel.style.color = 'var(--pos-primary)'; // Consistent Purple
                } else {
                    posChangeLabel.textContent = '-' + formatRupiah(Math.abs(change));
                    posChangeLabel.style.color = '#EF4444'; // Red
                }

                // Check if any cart item has insufficient stock
                let anyStockIssues = false;
                cart.forEach(item => {
                    const req = getCartItemRequiredPcs(item);
                    if (req > item.stock) {
                        anyStockIssues = true;
                    }
                });

                // Enable checkout modal trigger button
                if (cart.length > 0 && !anyStockIssues && (cashPaid >= grandTotal || selectedPaymentMethod === 'QRIS')) {
                    btnOpenCheckoutModal.removeAttribute('disabled');
                } else {
                    btnOpenCheckoutModal.setAttribute('disabled', 'disabled');
                }
            }

            posAmountPaid.addEventListener('input', () => {
                updatePOSCalculation();
            });

            // --- F. QUICK CASH BUTTONS ---
            quickCashBtns.forEach(btn => {
                btn.addEventListener('click', function () {
                    const val = parseFloat(this.getAttribute('data-value'));
                    const currentVal = parseFloat(posAmountPaid.value) || 0;
                    posAmountPaid.value = currentVal + val;
                    updatePOSCalculation();
                });
            });

            btnQuickCashPas.addEventListener('click', function () {
                const totalStr = posGrandTotalLabel.textContent.replace(/[^\d]/g, '');
                const grandTotal = parseFloat(totalStr) || 0;
                posAmountPaid.value = grandTotal;
                updatePOSCalculation();
            });

            // --- G. CHECKOUT MODAL LOGIC (TUNAI vs QRIS) ---
            btnOpenCheckoutModal.addEventListener('click', function () {
                const totalStr = posGrandTotalLabel.textContent.replace(/[^\d]/g, '');
                const grandTotal = parseFloat(totalStr) || 0;
                const cashPaid = parseFloat(posAmountPaid.value) || 0;
                const change = cashPaid - grandTotal;

                modalTotalLabel.textContent = formatRupiah(grandTotal);
                modalCashPaid.textContent = formatRupiah(cashPaid);
                modalCashChange.textContent = formatRupiah(Math.max(0, change));

                // Generate dynamic QRIS QR Code using total belanja and a random reference
                const ref = 'TR' + Date.now();
                const qrisUrl = `https://api.qrserver.com/v1/create-qr-code/?size=250x250&data=TOKO_TAWEKAL_QRIS|Ref:${ref}|Amt:${grandTotal}`;
                qrisQrCodeImage.src = qrisUrl;

                // Reset payment option views to default (Cash)
                selectedPaymentMethod = 'Cash';
                paymentOptionCash.classList.add('active');
                paymentOptionQris.classList.remove('active');
                paymentDetailsCashContainer.classList.remove('d-none');
                paymentDetailsQrisContainer.classList.add('d-none');

                paymentSelectorModal.show();
            });

            paymentOptionCash.addEventListener('click', function () {
                selectedPaymentMethod = 'Cash';
                this.classList.add('active');
                paymentOptionQris.classList.remove('active');
                paymentDetailsCashContainer.classList.remove('d-none');
                paymentDetailsQrisContainer.classList.add('d-none');
                updatePOSCalculation();
            });

            paymentOptionQris.addEventListener('click', function () {
                selectedPaymentMethod = 'QRIS';
                this.classList.add('active');
                paymentOptionCash.classList.remove('active');
                paymentDetailsCashContainer.classList.add('d-none');
                paymentDetailsQrisContainer.classList.remove('d-none');
                updatePOSCalculation();
            });

            // --- H. CONFIRM AND SUBMIT TRANSACTION ---
            btnSubmitTransaction.addEventListener('click', function () {
                const totalStr = posGrandTotalLabel.textContent.replace(/[^\d]/g, '');
                const grandTotal = parseFloat(totalStr) || 0;
                const cashPaid = parseFloat(posAmountPaid.value) || 0;
                const change = cashPaid - grandTotal;

                // Clear hidden fields container first
                posHiddenSubmitFields.innerHTML = '';

                // Build hidden inputs for post submission
                cart.forEach((item, index) => {
                    const price = getCartItemUnitPrice(item);
                    const subtotal = price * item.quantity;

                    posHiddenSubmitFields.innerHTML += `
                        <input type="hidden" name="items[${index}][product_id]" value="${item.product_id}" />
                        <input type="hidden" name="items[${index}][unit_type]" value="${item.unit_type}" />
                        <input type="hidden" name="items[${index}][quantity]" value="${item.quantity}" />
                        <input type="hidden" name="items[${index}][price]" value="${price}" />
                        <input type="hidden" name="items[${index}][subtotal]" value="${subtotal}" />
                    `;
                });

                // Add calculations inputs
                posHiddenSubmitFields.innerHTML += `
                    <input type="hidden" name="total_price" value="${grandTotal}" />
                    <input type="hidden" name="amount_paid" value="${selectedPaymentMethod === 'QRIS' ? grandTotal : cashPaid}" />
                    <input type="hidden" name="change" value="${selectedPaymentMethod === 'QRIS' ? 0 : Math.max(0, change)}" />
                    <input type="hidden" name="payment_method" value="${selectedPaymentMethod}" />
                `;

                // Submit post form
                posCheckoutPostForm.submit();
            });

            // --- I. DYNAMIC IMAGE ERROR HANDLER ---
            // If any image fails to load, draw a fallback card dynamically
            document.querySelectorAll('img.product-img-fixed').forEach(img => {
                img.addEventListener('error', function() {
                    const card = this.closest('.product-grid-card');
                    const name = this.alt;
                    
                    // Generate initials
                    const words = name.split(' ');
                    let initials = '';
                    if (words.length >= 2) {
                        initials = (words[0].substring(0,1) + words[1].substring(0,1)).toUpperCase();
                    } else {
                        initials = name.substring(0,2).toUpperCase();
                    }
                    
                    // Replace img with fallback div
                    const fallbackDiv = document.createElement('div');
                    fallbackDiv.className = 'product-fallback-image';
                    fallbackDiv.textContent = initials;
                    this.replaceWith(fallbackDiv);
                });
            });
        });
    </script>
</x-app-layout>
