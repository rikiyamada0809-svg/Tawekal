<x-app-layout>
    @section('title', 'Edit Barang')

    <div class="py-4">
        <!-- Breadcrumb & Back button -->
        <div class="mb-4">
            <a href="{{ route('products.index') }}" class="d-flex align-items-center gap-1.5 text-decoration-none text-muted" style="font-size: 0.85rem; font-weight: 500;">
                <i class="ti ti-arrow-left"></i>
                <span>Kembali ke Daftar Barang</span>
            </a>
        </div>

        <!-- Title Row -->
        <div class="mb-4">
            <h1 class="fw-bold text-dark mb-1" style="font-size: 1.75rem; letter-spacing: -0.5px;">Edit Barang: {{ $product->name }}</h1>
            <p class="text-muted mb-0" style="font-size: 0.875rem;">Perbarui rincian data barang kelontong, harga satuan, atau stok produk Anda.</p>
        </div>

        <!-- Form Card -->
        <div class="card bg-white p-4" style="border: 1px solid #E5E7EB; box-shadow: 0 1px 3px rgba(0,0,0,0.02); border-radius: 12px; max-width: 850px;">
            <form action="{{ route('products.update', $product) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="row g-4">
                    <!-- Nama Barang Field -->
                    <div class="col-12">
                        <label for="name" class="form-label text-dark fw-semibold" style="font-size: 0.85rem; color: #374151 !important;">Nama Barang <span class="text-danger">*</span></label>
                        <input
                            type="text"
                            name="name"
                            id="name"
                            class="form-control border-gray-200 text-dark @error('name') is-invalid @enderror"
                            placeholder="Masukkan nama barang..."
                            value="{{ old('name', $product->name) }}"
                            style="border-radius: 8px; box-shadow: none; font-size: 0.875rem; height: 42px; background: #ffffff;"
                            required />
                        @error('name')
                            <div class="invalid-feedback" style="font-size: 0.775rem;">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Foto Barang Field -->
                    <div class="col-12">
                        <label for="image" class="form-label text-dark fw-semibold" style="font-size: 0.85rem; color: #374151 !important;">Foto Barang (Opsional)</label>
                        @if($product->image)
                            <div class="mb-3 d-flex align-items-center gap-3 p-2 border border-gray-100 rounded-2" style="max-width: 300px;">
                                <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="img-thumbnail rounded" style="width: 70px; height: 70px; object-fit: cover;" />
                                <div>
                                    <div style="font-size: 0.75rem; font-weight: 600; color: #4B5563;">Foto Saat Ini</div>
                                    <div style="font-size: 0.7rem; color: #9CA3AF;">Unggah foto baru untuk mengganti</div>
                                </div>
                            </div>
                        @endif
                        <input
                            type="file"
                            name="image"
                            id="image"
                            class="form-control border-gray-200 text-dark @error('image') is-invalid @enderror"
                            style="border-radius: 8px; box-shadow: none; font-size: 0.875rem; padding: 8px 12px;" />
                        @error('image')
                            <div class="invalid-feedback" style="font-size: 0.775rem;">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Kategori Field -->
                    <div class="col-12">
                        <label for="category_id" class="form-label text-dark fw-semibold" style="font-size: 0.85rem; color: #374151 !important;">Kategori</label>
                        <select name="category_id" id="category_id" class="form-select border-gray-200 text-dark @error('category_id') is-invalid @enderror" style="height: 42px; font-size: 0.875rem; border-radius: 8px; box-shadow: none;">
                            <option value="">Pilih Kategori</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}" {{ old('category_id', $product->category_id) == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('category_id')
                            <div class="invalid-feedback" style="font-size: 0.775rem;">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Stok Field -->
                    <div class="col-12">
                        <label for="stock" class="form-label text-dark fw-semibold" style="font-size: 0.85rem; color: #374151 !important;">Stok (Pcs) <span class="text-danger">*</span></label>
                        <input
                            type="number"
                            name="stock"
                            id="stock"
                            class="form-control border-gray-200 text-dark @error('stock') is-invalid @enderror"
                            placeholder="Masukkan jumlah stok awal..."
                            value="{{ old('stock', $product->stock) }}"
                            min="0"
                            style="border-radius: 8px; box-shadow: none; font-size: 0.875rem; height: 42px;"
                            required />
                        @error('stock')
                            <div class="invalid-feedback" style="font-size: 0.775rem;">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Nama Satuan Utama Field -->
                    <div class="col-12">
                        <label for="unit_name" class="form-label text-dark fw-semibold" style="font-size: 0.85rem; color: #374151 !important;">Nama Satuan Utama <span class="text-danger">*</span></label>
                        <input
                            type="text"
                            name="unit_name"
                            id="unit_name"
                            class="form-control border-gray-200 text-dark @error('unit_name') is-invalid @enderror"
                            placeholder="Contoh: Pcs, Batang, Bungkus, Sachet, Galon..."
                            value="{{ old('unit_name', $product->unit_name) }}"
                            style="border-radius: 8px; box-shadow: none; font-size: 0.875rem; height: 42px;"
                            required />
                        @error('unit_name')
                            <div class="invalid-feedback" style="font-size: 0.775rem;">{{ $message }}</div>
                        @enderror
                    </div>

                    <hr class="my-4" style="border-color: #F3F4F6;">

                    <!-- MULTI-UNIT SECTION HEADER -->
                    <div class="col-12 mt-1">
                        <h4 class="fw-bold text-dark mb-1" style="font-size: 1.15rem; letter-spacing: -0.2px;">Pengaturan Satuan & Harga Multi-Unit</h4>
                    </div>

                    <!-- Tipe Penjualan & Harga Utama -->
                    <div class="col-12 col-md-6">
                        <label for="sales_type" class="form-label text-dark fw-semibold" style="font-size: 0.825rem;">Tipe Penjualan</label>
                        <select name="sales_type" id="sales_type" class="form-select border-gray-200 text-dark" style="height: 42px; font-size: 0.875rem; border-radius: 8px; box-shadow: none;">
                            <option value="Satuan (Pcs) Saja" {{ old('sales_type', $product->sales_type) == 'Satuan (Pcs) Saja' ? 'selected' : '' }}>Satuan (Pcs) Saja</option>
                            <option value="Multi-Unit" {{ old('sales_type', $product->sales_type) == 'Multi-Unit' ? 'selected' : '' }}>Multi-Unit (Bungkus/Renteng/Pack)</option>
                        </select>
                    </div>

                    <div class="col-12 col-md-6">
                        <label for="price_main" class="form-label text-dark fw-semibold" style="font-size: 0.825rem; color: #4B5563;">Harga Utama (Terpakai jika unit kosong)</label>
                        <input
                            type="number"
                            name="price_main"
                            id="price_main"
                            class="form-control border-gray-200 text-dark"
                            placeholder="Masukkan harga utama..."
                            value="{{ old('price_main', $product->price_main ? intval($product->price_main) : '') }}"
                            min="0"
                            style="border-radius: 8px; box-shadow: none; font-size: 0.875rem; height: 42px;" />
                    </div>

                    <!-- Row 1 of Multi-Unit Fields -->
                    <div class="col-12 col-md-4">
                        <label for="price_unit" class="form-label text-dark fw-semibold" style="font-size: 0.825rem; color: #4B5563;">Harga Satuan (Pcs)</label>
                        <input
                            type="number"
                            name="price_unit"
                            id="price_unit"
                            class="form-control border-gray-200 text-dark"
                            value="{{ old('price_unit', intval($product->price_unit)) }}"
                            min="0"
                            style="border-radius: 8px; box-shadow: none; font-size: 0.875rem; height: 42px;" />
                    </div>

                    <div class="col-12 col-md-4 extra-unit-field">
                        <label for="price_half_pack" class="form-label text-dark fw-semibold" style="font-size: 0.825rem; color: #4B5563;">Harga Setengah Bungkus</label>
                        <input
                            type="number"
                            name="price_half_pack"
                            id="price_half_pack"
                            class="form-control border-gray-200 text-dark"
                            value="{{ old('price_half_pack', intval($product->price_half_pack)) }}"
                            min="0"
                            style="border-radius: 8px; box-shadow: none; font-size: 0.875rem; height: 42px;" />
                    </div>

                    <div class="col-12 col-md-4 extra-unit-field">
                        <label for="qty_half_pack" class="form-label text-dark fw-semibold" style="font-size: 0.825rem; color: #4B5563;">Isi 1/2 Bungkus (Pcs)</label>
                        <input
                            type="number"
                            name="qty_half_pack"
                            id="qty_half_pack"
                            class="form-control border-gray-200 text-dark"
                            value="{{ old('qty_half_pack', $product->qty_half_pack) }}"
                            min="1"
                            style="border-radius: 8px; box-shadow: none; font-size: 0.875rem; height: 42px;" />
                    </div>

                    <!-- Row 2 of Multi-Unit Fields -->
                    <div class="col-12 col-md-4 extra-unit-field">
                        <label for="price_pack" class="form-label text-dark fw-semibold" style="font-size: 0.825rem; color: #4B5563;">Harga Pack (Bungkus)</label>
                        <input
                            type="number"
                            name="price_pack"
                            id="price_pack"
                            class="form-control border-gray-200 text-dark"
                            value="{{ old('price_pack', intval($product->price_pack)) }}"
                            min="0"
                            style="border-radius: 8px; box-shadow: none; font-size: 0.875rem; height: 42px;" />
                    </div>

                    <div class="col-12 col-md-4 extra-unit-field">
                        <label for="price_renteng" class="form-label text-dark fw-semibold" style="font-size: 0.825rem; color: #4B5563;">Harga Renteng</label>
                        <input
                            type="number"
                            name="price_renteng"
                            id="price_renteng"
                            class="form-control border-gray-200 text-dark"
                            value="{{ old('price_renteng', intval($product->price_renteng)) }}"
                            min="0"
                            style="border-radius: 8px; box-shadow: none; font-size: 0.875rem; height: 42px;" />
                    </div>

                    <div class="col-12 col-md-4 extra-unit-field">
                        <label for="qty_per_pack" class="form-label text-dark fw-semibold" style="font-size: 0.825rem; color: #4B5563;">Isi per Pack/Renceng (Pcs)</label>
                        <input
                            type="number"
                            name="qty_per_pack"
                            id="qty_per_pack"
                            class="form-control border-gray-200 text-dark"
                            value="{{ old('qty_per_pack', $product->qty_per_pack) }}"
                            min="1"
                            style="border-radius: 8px; box-shadow: none; font-size: 0.875rem; height: 42px;" />
                    </div>

                    <!-- Form Actions -->
                    <div class="col-12 d-flex justify-content-end gap-2 mt-4">
                        <a href="{{ route('products.index') }}" class="btn btn-outline-secondary px-4 py-2" style="border-radius: 8px; border-color: #D1D5DB; color: #4B5563; font-size: 0.875rem; font-weight: 500; background: white;">
                            Batal
                        </a>
                        <button type="submit" class="btn btn-primary px-4 py-2" style="border-radius: 8px; background: linear-gradient(135deg, #818CF8, #6366F1); border: none; font-size: 0.875rem; font-weight: 500; color: white;">
                            Perbarui Barang
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Script for Dynamic Toggle of Multi-Unit Fields -->
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const salesTypeSelect = document.getElementById('sales_type');
            const extraFields = document.querySelectorAll('.extra-unit-field');

            function handleSalesTypeToggle() {
                const isMultiUnit = salesTypeSelect.value === 'Multi-Unit';
                extraFields.forEach(field => {
                    const inputs = field.querySelectorAll('input');
                    if (isMultiUnit) {
                        field.style.opacity = '1';
                        field.style.pointerEvents = 'auto';
                        inputs.forEach(input => input.removeAttribute('disabled'));
                    } else {
                        field.style.opacity = '0.4';
                        field.style.pointerEvents = 'none';
                        inputs.forEach(input => input.setAttribute('disabled', 'disabled'));
                    }
                });
            }

            salesTypeSelect.addEventListener('change', handleSalesTypeToggle);
            handleSalesTypeToggle(); // Run initially
        });
    </script>
</x-app-layout>
