<x-app-layout>
    @section('title', 'Kelola Kategori')

    <div class="py-4">
        <!-- Title & Subtitle -->
        <div class="mb-4">
            <h1 class="fw-bold text-dark mb-1" style="font-size: 1.75rem; letter-spacing: -0.5px;">Kelola Kategori</h1>
            <p class="text-muted mb-0" style="font-size: 0.875rem;">Kelola klasifikasi kategori barang untuk penataan produk toko kelontong Anda.</p>
        </div>


        <div class="row g-4">
            <!-- LEFT COLUMN: CREATE / EDIT FORM -->
            <div class="col-12 col-lg-4">
                <div class="card bg-white p-4" style="border: 1px solid #E5E7EB; box-shadow: 0 1px 3px rgba(0,0,0,0.02); border-radius: 12px; position: sticky; top: 20px;">
                    <h4 class="fw-bold text-dark mb-3" style="font-size: 1.15rem; letter-spacing: -0.2px;">
                        {{ $category->exists ? 'Edit Kategori' : 'Tambah Kategori Baru' }}
                    </h4>
                    
                    <form action="{{ $category->exists ? route('categories.update', $category) : route('categories.store') }}" method="POST">
                        @csrf
                        @if($category->exists)
                            @method('PUT')
                        @endif

                        <!-- Name Field -->
                        <div class="mb-4">
                            <label for="name" class="form-label text-dark fw-semibold" style="font-size: 0.825rem; color: #374151 !important;">Nama Kategori <span class="text-danger">*</span></label>
                            <input
                                type="text"
                                name="name"
                                id="name"
                                class="form-control border-gray-200 text-dark @error('name') is-invalid @enderror"
                                placeholder="Contoh: Sabun Mandi, Kopi, dll."
                                value="{{ old('name', $category->name) }}"
                                style="border-radius: 8px; box-shadow: none; font-size: 0.875rem; height: 42px;"
                                required
                                autofocus />
                            @error('name')
                                <div class="invalid-feedback" style="font-size: 0.775rem;">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Form Actions -->
                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary w-100 py-2" style="border-radius: 8px; background: linear-gradient(135deg, #818CF8, #6366F1); border: none; font-size: 0.875rem; font-weight: 500; color: white;">
                                {{ $category->exists ? 'Perbarui Kategori' : 'Simpan Kategori' }}
                            </button>
                            @if($category->exists)
                                <a href="{{ route('categories.index') }}" class="btn btn-outline-secondary w-100 py-2 d-flex align-items-center justify-content-center" style="border-radius: 8px; border-color: #D1D5DB; color: #4B5563; font-size: 0.875rem; font-weight: 500; background: white;">
                                    Batal
                                </a>
                            @endif
                        </div>
                    </form>
                </div>
            </div>

            <!-- RIGHT COLUMN: LIST TABLE -->
            <div class="col-12 col-lg-8">
                <!-- Search & Filters in table header context -->
                <div class="card bg-white p-3 mb-3" style="border: 1px solid #E5E7EB; box-shadow: 0 1px 3px rgba(0,0,0,0.02); border-radius: 12px;">
                    <form action="{{ route('categories.index') }}" method="GET" class="d-flex gap-2">
                        <div class="d-flex align-items-center px-3 py-1.5 rounded-2 bg-light border border-gray-200 flex-grow-1" style="height: 38px;">
                            <i class="ti ti-search text-muted me-2" style="font-size: 1.1rem;"></i>
                            <input
                                type="text"
                                name="search"
                                class="form-control p-0 border-0 bg-transparent text-dark"
                                placeholder="Cari nama kategori..."
                                value="{{ request('search') }}"
                                style="box-shadow: none !important; font-size: 0.875rem;" />
                        </div>
                        <button type="submit" class="btn btn-secondary px-4" style="height: 38px; border-radius: 6px; font-size: 0.875rem; background: #4B5563; border: none; color: white;">
                            Cari
                        </button>
                        @if(request('search'))
                            <a href="{{ route('categories.index') }}" class="btn btn-outline-secondary px-3 d-flex align-items-center justify-content-center" style="height: 38px; border-radius: 6px; font-size: 0.875rem; border-color: #D1D5DB; color: #4B5563; background: white;">
                                Reset
                            </a>
                        @endif
                    </form>
                </div>

                <!-- Table Card -->
                <div class="card bg-white" style="border: 1px solid #E5E7EB; box-shadow: 0 1px 3px rgba(0,0,0,0.02); border-radius: 12px;">
                    <div class="table-responsive">
                        <table class="table align-middle mb-0" style="width: 100%;">
                            <thead>
                                <tr style="border-bottom: 1px solid #F3F4F6; font-size: 0.7rem; font-weight: 700; color: #9CA3AF; letter-spacing: 0.5px;">
                                    <th class="ps-4 py-3" style="width: 80px;">SLUG</th>
                                    <th class="py-3">NAMA KATEGORI</th>
                                    <th class="py-3 text-center" style="width: 150px;">JUMLAH PRODUK</th>
                                    <th class="pe-4 py-3 text-end" style="width: 120px;">AKSI</th>
                                </tr>
                            </thead>
                            <tbody style="border-top: none;">
                                @forelse($categories as $cat)
                                    <tr style="border-bottom: 1px solid #F9FAFB;">
                                        <!-- Slug -->
                                        <td class="ps-4 py-3">
                                            <span class="badge text-monospace font-semibold px-2 py-0.5 rounded" style="background-color: #EEF2F6; color: #4B5563; font-size: 0.7rem; font-family: monospace;">
                                                {{ $cat->slug }}
                                            </span>
                                        </td>
                                        <!-- Name -->
                                        <td class="py-3">
                                            <span class="fw-semibold text-dark" style="font-size: 0.875rem;">
                                                {{ $cat->name }}
                                            </span>
                                        </td>
                                        <!-- Products Count -->
                                        <td class="py-3 text-center">
                                            <span class="badge rounded-pill" style="background-color: #E0E7FF; color: #4338CA; font-size: 0.75rem; font-weight: 600; padding: 4px 10px;">
                                                {{ $cat->products_count }} Barang
                                            </span>
                                        </td>
                                        <!-- Actions -->
                                        <td class="pe-4 py-3 text-end">
                                            <div class="d-flex align-items-center justify-content-end gap-1.5">
                                                <!-- Edit -->
                                                <a href="{{ route('categories.edit', $cat) }}" class="btn btn-sm btn-icon p-1 rounded-circle hover-bg-light text-warning" title="Edit Kategori">
                                                    <i class="ti ti-edit" style="font-size: 1.15rem;"></i>
                                                </a>
                                                <!-- Delete -->
                                                <form action="{{ route('categories.destroy', $cat) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus kategori ini? Seluruh produk di bawah kategori ini akan diubah statusnya menjadi Tanpa Kategori.');" class="d-inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-icon p-1 rounded-circle hover-bg-light text-danger border-0 bg-transparent" title="Hapus Kategori">
                                                        <i class="ti ti-trash" style="font-size: 1.15rem;"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="text-center py-5">
                                            <div class="d-flex flex-column align-items-center justify-content-center text-muted">
                                                <i class="ti ti-category mb-2" style="font-size: 2.5rem; color: #9CA3AF;"></i>
                                                <h6 class="fw-semibold text-dark" style="font-size: 0.95rem;">Tidak Ada Kategori</h6>
                                                <p class="mb-0" style="font-size: 0.825rem;">Mulai dengan menambahkan kategori baru di form sebelah kiri.</p>
                                            </div>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination Wrapper -->
                    @if($categories->hasPages())
                        <div class="card-footer bg-white border-top border-gray-100 px-4 py-3">
                            {{ $categories->links() }}
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
