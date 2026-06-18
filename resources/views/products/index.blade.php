<x-app-layout>
    @section('title', 'Daftar Barang')

    <div class="py-4">
        <!-- Title & Action Button -->
        <div class="d-flex flex-column flex-sm-row justify-content-between align-items-start align-items-sm-center gap-3 mb-4">
            <div>
                <h1 class="fw-bold text-dark mb-1" style="font-size: 1.75rem; letter-spacing: -0.5px;">Daftar Barang</h1>
                <p class="text-muted mb-0" style="font-size: 0.875rem;">Kelola barang toko kelontong, unggah foto, kelola stok, dan atur harga penjualan multi-unit.</p>
            </div>
            
            <a href="{{ route('products.create') }}" class="btn btn-primary d-flex align-items-center gap-2 px-4 py-2" style="border-radius: 8px; background: linear-gradient(135deg, #818CF8, #6366F1); border: none; font-weight: 500;">
                <i class="ti ti-plus" style="font-size: 1.1rem;"></i>
                <span>Tambah Barang</span>
            </a>
        </div>


        <!-- Filter Card -->
        <div class="card bg-white p-4 mb-4" style="border: 1px solid #E5E7EB; box-shadow: 0 1px 3px rgba(0,0,0,0.02); border-radius: 12px;">
            <form action="{{ route('products.index') }}" method="GET" class="row g-3">
                <!-- Search Input -->
                <div class="col-12 col-md-5">
                    <label class="form-label text-muted fw-semibold" style="font-size: 0.75rem;">CARI BARANG</label>
                    <div class="d-flex align-items-center px-3 py-1.5 rounded-2 bg-light border border-gray-200" style="height: 38px;">
                        <i class="ti ti-search text-muted me-2" style="font-size: 1.1rem;"></i>
                        <input
                            type="text"
                            name="search"
                            class="form-control p-0 border-0 bg-transparent text-dark"
                            placeholder="Cari nama barang..."
                            value="{{ request('search') }}"
                            style="box-shadow: none !important; font-size: 0.875rem;" />
                    </div>
                </div>

                <!-- Category Filter -->
                <div class="col-12 col-md-4">
                    <label class="form-label text-muted fw-semibold" style="font-size: 0.75rem;">KATEGORI</label>
                    <select name="category_id" class="form-select border-gray-200 text-dark" style="height: 38px; font-size: 0.875rem; border-radius: 6px; box-shadow: none;">
                        <option value="">Semua Kategori</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" {{ request('category_id') == $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Submit and Clear Buttons -->
                <div class="col-12 col-md-3 d-flex align-items-end gap-2">
                    <button type="submit" class="btn btn-secondary w-100 py-2" style="height: 38px; border-radius: 6px; font-size: 0.875rem; background: #4B5563; border: none; color: white;">
                        Filter
                    </button>
                    @if(request('search') || request('category_id'))
                        <a href="{{ route('products.index') }}" class="btn btn-outline-secondary w-100 py-2 d-flex align-items-center justify-content-center" style="height: 38px; border-radius: 6px; font-size: 0.875rem; border-color: #D1D5DB; color: #4B5563; background: white;">
                            Reset
                        </a>
                    @endif
                </div>
            </form>
        </div>

        <!-- Table Card -->
        <div class="card bg-white" style="border: 1px solid #E5E7EB; box-shadow: 0 1px 3px rgba(0,0,0,0.02); border-radius: 12px;">
            <div class="table-responsive">
                <table class="table align-middle mb-0" style="width: 100%;">
                    <thead>
                        <tr style="border-bottom: 1px solid #F3F4F6; font-size: 0.7rem; font-weight: 700; color: #9CA3AF; letter-spacing: 0.5px;">
                            <th class="ps-4 py-3" style="width: 70px;">FOTO</th>
                            <th class="py-3">NAMA BARANG</th>
                            <th class="py-3">KATEGORI</th>
                            <th class="py-3">TIPE PENJUALAN</th>
                            <th class="py-3 text-end">HARGA UTAMA</th>
                            <th class="py-3 text-end">HARGA SATUAN</th>
                            <th class="py-3 text-center">STOK</th>
                            <th class="pe-4 py-3 text-end" style="width: 120px;">AKSI</th>
                        </tr>
                    </thead>
                    <tbody style="border-top: none;">
                        @forelse($products as $product)
                            <tr style="border-bottom: 1px solid #F9FAFB;">
                                <!-- Image Column -->
                                <td class="ps-4 py-3">
                                    @if($product->image)
                                        <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="rounded" style="width: 45px; height: 45px; object-fit: cover; border: 1px solid #E5E7EB;" />
                                    @else
                                        <div class="rounded d-flex align-items-center justify-content-center bg-light text-muted" style="width: 45px; height: 45px; border: 1px solid #E5E7EB;">
                                            <i class="ti ti-photo" style="font-size: 1.2rem;"></i>
                                        </div>
                                    @endif
                                </td>
                                <!-- Name -->
                                <td class="py-3">
                                    <span class="fw-semibold text-dark" style="font-size: 0.875rem;">
                                        {{ $product->name }}
                                    </span>
                                </td>
                                <!-- Category -->
                                <td class="py-3">
                                    @if($product->category)
                                        <span class="badge" style="background-color: #E0E7FF; color: #4338CA; font-size: 0.725rem; font-weight: 600; padding: 3px 8px; border-radius: 4px;">
                                            {{ $product->category->name }}
                                        </span>
                                    @else
                                        <span class="text-muted" style="font-size: 0.8rem; font-style: italic;">Tanpa Kategori</span>
                                    @endif
                                </td>
                                <!-- Sales Type -->
                                <td class="py-3">
                                    <span class="badge" style="background-color: {{ $product->sales_type === 'Multi-Unit' ? '#FEF3C7' : '#F3F4F6' }}; color: {{ $product->sales_type === 'Multi-Unit' ? '#D97706' : '#4B5563' }}; font-size: 0.725rem; font-weight: 600; padding: 3px 8px; border-radius: 4px;">
                                        {{ $product->sales_type }}
                                    </span>
                                </td>
                                <!-- Main Price -->
                                <td class="py-3 text-end fw-medium text-muted" style="font-size: 0.85rem;">
                                    @if($product->price_main)
                                        Rp {{ number_format($product->price_main, 0, ',', '.') }}
                                    @else
                                        <span class="text-muted" style="font-size: 0.8rem; font-style: italic;">-</span>
                                    @endif
                                </td>
                                <!-- Unit Price -->
                                <td class="py-3 text-end fw-bold text-dark" style="font-size: 0.875rem;">
                                    Rp {{ number_format($product->price_unit, 0, ',', '.') }}
                                </td>
                                <!-- Stock -->
                                <td class="py-3 text-center">
                                    @if($product->stock <= 5)
                                        <span class="badge" style="background-color: #FEE2E2; color: #EF4444; font-size: 0.75rem; font-weight: 700; padding: 4px 8px; border-radius: 6px;">
                                            {{ $product->stock }} Pcs
                                        </span>
                                    @else
                                        <span class="badge" style="background-color: #E0E7FF; color: #4338CA; font-size: 0.75rem; font-weight: 700; padding: 4px 8px; border-radius: 6px;">
                                            {{ $product->stock }} Pcs
                                        </span>
                                    @endif
                                </td>
                                <!-- Actions -->
                                <td class="pe-4 py-3 text-end">
                                    <div class="d-flex align-items-center justify-content-end gap-1.5">
                                        <!-- Edit -->
                                        <a href="{{ route('products.edit', $product) }}" class="btn btn-sm btn-icon p-1 rounded-circle hover-bg-light text-warning" title="Edit Barang">
                                            <i class="ti ti-edit" style="font-size: 1.15rem;"></i>
                                        </a>
                                        <!-- Delete -->
                                        <form action="{{ route('products.destroy', $product) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus barang ini?');" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-icon p-1 rounded-circle hover-bg-light text-danger border-0 bg-transparent" title="Hapus Barang">
                                                <i class="ti ti-trash" style="font-size: 1.15rem;"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center py-5">
                                    <div class="d-flex flex-column align-items-center justify-content-center text-muted">
                                        <i class="ti ti-package-off mb-2" style="font-size: 2.5rem; color: #9CA3AF;"></i>
                                        <h6 class="fw-semibold text-dark" style="font-size: 0.95rem;">Tidak Ada Barang</h6>
                                        <p class="mb-0" style="font-size: 0.825rem;">Mulai dengan menambahkan barang baru ke katalog toko kelontong Anda.</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination Wrapper -->
            @if($products->hasPages())
                <div class="card-footer bg-white border-top border-gray-100 px-4 py-3">
                    {{ $products->links() }}
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
