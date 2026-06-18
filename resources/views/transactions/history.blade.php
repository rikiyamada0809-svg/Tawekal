<x-app-layout>
    @section('title', 'Riwayat Transaksi')

    <!-- Custom CSS for receipt preview and printing -->
    <style>
        :root {
            --pos-primary: #696cff; /* Sneat Purple */
            --pos-primary-hover: #5f61e6;
            --pos-border: #E5E7EB;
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
        
        /* Pagination Styling overriding bootstrap default to match Sneat */
        .pagination {
            margin-bottom: 0;
        }
        .page-item.active .page-link {
            background-color: var(--pos-primary);
            border-color: var(--pos-primary);
        }
        .page-link {
            color: #4B5563;
        }
    </style>

    <div class="py-4">
        <!-- Title Section -->
        <div class="d-flex flex-column flex-sm-row justify-content-between align-items-start align-items-sm-center gap-3 mb-4">
            <div>
                <h1 class="fw-bold text-dark mb-1" style="font-size: 1.75rem; letter-spacing: -0.5px;">Riwayat Transaksi</h1>
                <p class="text-muted mb-0" style="font-size: 0.875rem;">Cari, tinjau detail item, dan cetak ulang struk thermal untuk seluruh transaksi pelanggan.</p>
            </div>
        </div>

        <!-- Search Filter Card -->
        <div class="card bg-white p-4 mb-4" style="border: 1px solid #E5E7EB; box-shadow: 0 1px 3px rgba(0,0,0,0.02); border-radius: 12px;">
            <form action="{{ route('transactions.history') }}" method="GET" class="row g-3 align-items-end">
                <!-- Search Input -->
                <div class="col-12 col-md-8">
                    <label class="form-label text-muted fw-semibold" style="font-size: 0.75rem;">NOMOR INVOICE</label>
                    <div class="d-flex align-items-center px-3 py-1.5 rounded-2 bg-light border border-gray-200" style="height: 38px;">
                        <i class="ti ti-search text-muted me-2" style="font-size: 1.1rem;"></i>
                        <input
                            type="text"
                            name="search"
                            class="form-control p-0 border-0 bg-transparent text-dark"
                            placeholder="Cari berdasarkan nomor nota (misal: TR-20260615-0001)..."
                            value="{{ request('search') }}"
                            style="box-shadow: none !important; font-size: 0.875rem;" />
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="col-12 col-md-4 d-flex gap-2">
                    <button type="submit" class="btn btn-secondary w-100" style="height: 38px; border-radius: 8px; font-size: 0.875rem; background-color: #4B5563; border: none; color: white;">
                        Cari
                    </button>
                    @if($search)
                        <a href="{{ route('transactions.history') }}" class="btn btn-outline-secondary w-100 d-flex align-items-center justify-content-center" style="height: 38px; border-radius: 8px; font-size: 0.875rem; border-color: #D1D5DB; color: #4B5563; background: white;">
                            Reset
                        </a>
                    @endif
                </div>
            </form>
        </div>

        <!-- Table Card -->
        <div class="card bg-white mb-4" style="border: 1px solid #E5E7EB; box-shadow: 0 1px 3px rgba(0,0,0,0.02); border-radius: 12px; overflow: hidden;">
            <div class="table-responsive">
                <table class="table align-middle mb-0" style="width: 100%;">
                    <thead>
                        <tr style="border-bottom: 1px solid #F3F4F6; font-size: 0.7rem; font-weight: 700; color: #9CA3AF; letter-spacing: 0.5px;">
                            <th class="ps-4 py-3" style="width: 200px;">NO. NOTA</th>
                            <th class="py-3">WAKTU TRANSAKSI</th>
                            <th class="py-3 text-center">METODE BAYAR</th>
                            <th class="py-3 text-end">TOTAL BELANJA</th>
                            <th class="py-3 text-end">BAYAR</th>
                            <th class="py-3 text-end">KEMBALIAN</th>
                            <th class="pe-4 py-3 text-center" style="width: 150px;">AKSI</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($transactions as $transaction)
                            <tr style="border-bottom: 1px solid #F9FAFB;">
                                <!-- Invoice No -->
                                <td class="ps-4 py-3">
                                    <span class="fw-bold text-primary" style="font-size: 0.875rem;">
                                        {{ $transaction->invoice_number }}
                                    </span>
                                </td>
                                <!-- Date Time -->
                                <td class="py-3">
                                    <span class="text-dark" style="font-size: 0.875rem;">
                                        {{ $transaction->created_at->format('d/m/Y H:i:s') }}
                                    </span>
                                </td>
                                <!-- Payment Method -->
                                <td class="py-3 text-center">
                                    @if($transaction->payment_method === 'Cash')
                                        <span class="badge bg-label-warning text-warning rounded-pill px-3 py-1" style="font-size: 0.75rem; font-weight: 600;">Tunai</span>
                                    @else
                                        <span class="badge bg-label-info text-info rounded-pill px-3 py-1" style="font-size: 0.75rem; font-weight: 600;">QRIS</span>
                                    @endif
                                </td>
                                <!-- Total Price -->
                                <td class="py-3 text-end">
                                    <span class="fw-bold text-dark" style="font-size: 0.875rem;">
                                        Rp{{ number_format($transaction->total_price, 0, ',', '.') }}
                                    </span>
                                </td>
                                <!-- Amount Paid -->
                                <td class="py-3 text-end text-muted" style="font-size: 0.875rem;">
                                    Rp{{ number_format($transaction->amount_paid, 0, ',', '.') }}
                                </td>
                                <!-- Change -->
                                <td class="py-3 text-end text-muted" style="font-size: 0.875rem;">
                                    Rp{{ number_format($transaction->change, 0, ',', '.') }}
                                </td>
                                <!-- Actions -->
                                <td class="pe-4 py-3 text-center">
                                    <button 
                                        type="button" 
                                        class="btn btn-sm btn-outline-primary btn-view-receipt d-flex align-items-center justify-content-center gap-1 mx-auto"
                                        style="border-radius: 6px;"
                                        data-json="{{ json_encode([
                                            'invoice_number' => $transaction->invoice_number,
                                            'created_at' => $transaction->created_at->format('d/m/Y H:i'),
                                            'total_price' => $transaction->total_price,
                                            'payment_method' => $transaction->payment_method,
                                            'amount_paid' => $transaction->amount_paid,
                                            'change' => $transaction->change,
                                            'items' => $transaction->items->map(function($item) {
                                                return [
                                                    'product_name' => $item->product_name,
                                                    'quantity' => $item->quantity,
                                                    'unit_type' => $item->unit_type,
                                                    'price' => $item->price,
                                                    'subtotal' => $item->subtotal
                                                ];
                                            })
                                        ]) }}">
                                        <i class="ti ti-receipt" style="font-size: 1rem;"></i>
                                        <span>Lihat Struk</span>
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="py-5 text-center text-muted">
                                    <i class="ti ti-history d-block mb-2 text-muted-light" style="font-size: 2rem;"></i>
                                    Tidak ada riwayat transaksi yang cocok dengan pencarian Anda.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination Footer -->
            @if($transactions->hasPages())
                <div class="card-footer bg-white border-top border-gray-100 p-4 d-flex justify-content-between align-items-center">
                    <div class="text-muted" style="font-size: 0.825rem;">
                        Menampilkan {{ $transactions->firstItem() }} - {{ $transactions->lastItem() }} dari {{ $transactions->total() }} transaksi
                    </div>
                    <div>
                        {{ $transactions->links('pagination::bootstrap-5') }}
                    </div>
                </div>
            @endif
        </div>
    </div>

    <!-- HIDDEN THERMAL RECEIPT CONTAINER FOR PRINTING -->
    <div id="receiptPrintArea" class="d-none"></div>

    <!-- POPUP MODAL: RECEIPT PREVIEW -->
    <div class="modal fade" id="thermalReceiptModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" style="max-width: 400px;">
            <div class="modal-content border-0" style="border-radius: 16px; box-shadow: 0 10px 25px rgba(0,0,0,0.1); background-color: #F3F4F6;">
                <div class="modal-header border-0 pb-0 pt-4 px-4 d-flex justify-content-between align-items-center">
                    <h5 class="modal-title fw-bold text-dark" style="font-size: 1.15rem; font-family: sans-serif;">Nota Cetak Struk</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body px-4 py-3">
                    <!-- Target Area for Dynamic Receipt Loading -->
                    <div class="receipt-container" id="screenReceiptArea"></div>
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

    @push('myscript')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const receiptModalEl = document.getElementById('thermalReceiptModal');
            document.body.appendChild(receiptModalEl); // Avoid overlay issues
            
            const thermalReceiptModal = new bootstrap.Modal(receiptModalEl);
            
            // View Receipt button triggers
            document.querySelectorAll('.btn-view-receipt').forEach(btn => {
                btn.addEventListener('click', function() {
                    const data = JSON.parse(this.getAttribute('data-json'));
                    
                    // Populate modal receipt preview
                    populateReceipt(data, '#screenReceiptArea', true);
                    
                    // Populate raw print area
                    populateReceipt(data, '#receiptPrintArea', false);
                    
                    // Display receipt modal
                    thermalReceiptModal.show();
                });
            });

            function populateReceipt(data, containerSelector, isScreen) {
                const container = document.querySelector(containerSelector);
                
                // Format helpers
                const formatIDR = (num) => 'Rp ' + num.toLocaleString('id-ID');
                
                // Build items table rows
                let itemsRows = '';
                data.items.forEach(item => {
                    if (isScreen) {
                        itemsRows += `
                            <tr>
                                <td colspan="3" style="font-size: 8.5pt; font-weight: bold; padding-top: 4px; color: #000;">${item.product_name}</td>
                            </tr>
                            <tr>
                                <td style="font-size: 8.5pt; width: 45%; color: #000;">${item.quantity} x ${formatIDR(item.price)}</td>
                                <td style="font-size: 8pt; width: 20%; text-align: center; color: #4B5563;">(${item.unit_type})</td>
                                <td style="font-size: 8.5pt; width: 35%; text-align: right; color: #000;">${formatIDR(item.subtotal)}</td>
                            </tr>
                        `;
                    } else {
                        itemsRows += `
                            <tr>
                                <td colspan="3" style="font-size: 10pt; font-weight: bold; padding-top: 5px;">${item.product_name}</td>
                            </tr>
                            <tr>
                                <td style="font-size: 9pt; width: 40%;">${item.quantity} x ${formatIDR(item.price)}</td>
                                <td style="font-size: 9pt; width: 20%; text-align: center;">(${item.unit_type})</td>
                                <td style="font-size: 9pt; width: 40%; text-align: right;">${formatIDR(item.subtotal)}</td>
                            </tr>
                        `;
                    }
                });

                const qrData = encodeURIComponent(`${data.invoice_number}|Total:${data.total_price}`);
                const qrSize = isScreen ? '90px' : '100px';
                const qrMargin = isScreen ? '15px' : '15px';
                
                const htmlContent = `
                    <div class="receipt-header" style="text-align: center; ${isScreen ? '' : 'margin-bottom: 15px;'}">
                        <h4 style="margin: 0; font-weight: bold; font-size: ${isScreen ? '13pt' : '14pt'};">${isScreen ? 'TOKO TAWEKAL' : 'TOKO TAWEKAL'}</h4>
                        <div style="font-size: ${isScreen ? '8pt' : '9pt'}; color: ${isScreen ? '#4B5563' : '#000'};">Jl. Masjid Jami No. 88, Tawekal</div>
                        <div style="font-size: ${isScreen ? '8pt' : '9pt'}; color: ${isScreen ? '#4B5563' : '#000'};">HP: 0812-3456-7890</div>
                    </div>
                    <div class="receipt-line" style="border-top: 1px dashed #333; margin: 10px 0;"></div>
                    <div class="receipt-row" style="display: flex; justify-content: space-between; margin-bottom: 4px; font-size: ${isScreen ? '0.85rem' : '11pt'};">
                        <span>Nota: ${data.invoice_number}</span>
                    </div>
                    <div class="receipt-row" style="display: flex; justify-content: space-between; margin-bottom: 4px; font-size: ${isScreen ? '0.85rem' : '11pt'};">
                        <span>Tgl : ${data.created_at}</span>
                    </div>
                    <div class="receipt-row" style="display: flex; justify-content: space-between; margin-bottom: 4px; font-size: ${isScreen ? '0.85rem' : '11pt'};">
                        <span>Ksr : Admin</span>
                    </div>
                    <div class="receipt-line" style="border-top: 1px dashed #333; margin: 10px 0;"></div>
                    
                    <table style="width: 100%; border-collapse: collapse; margin-bottom: 5px;">
                        ${itemsRows}
                    </table>
                    
                    <div class="receipt-line" style="border-top: 1px dashed #333; margin: 10px 0;"></div>
                    <div class="receipt-row" style="display: flex; justify-content: space-between; margin-bottom: 4px; font-size: ${isScreen ? '0.85rem' : '11pt'}; font-weight: bold; color: #000;">
                        <span>TOTAL BELANJA</span>
                        <span>${formatIDR(data.total_price)}</span>
                    </div>
                    <div class="receipt-row" style="display: flex; justify-content: space-between; margin-bottom: 4px; font-size: ${isScreen ? '0.85rem' : '11pt'};">
                        <span>Metode Bayar</span>
                        <span>${data.payment_method}</span>
                    </div>
                    <div class="receipt-row" style="display: flex; justify-content: space-between; margin-bottom: 4px; font-size: ${isScreen ? '0.85rem' : '11pt'};">
                        <span>Bayar</span>
                        <span>${formatIDR(data.amount_paid)}</span>
                    </div>
                    <div class="receipt-row" style="display: flex; justify-content: space-between; margin-bottom: 4px; font-size: ${isScreen ? '0.85rem' : '11pt'};">
                        <span>Kembalian</span>
                        <span>${formatIDR(data.change)}</span>
                    </div>
                    <div class="receipt-line" style="border-top: 1px dashed #333; margin: 10px 0;"></div>
                    
                    <!-- QR Code -->
                    <div style="text-align: center; margin-top: ${qrMargin}; margin-bottom: ${isScreen ? '5px' : '10px'};">
                        <img src="https://api.qrserver.com/v1/create-qr-code/?size=100x100&data=${qrData}" alt="Receipt QR Code" style="width: ${qrSize}; height: ${qrSize};" />
                        <div style="font-size: ${isScreen ? '7.5pt' : '8pt'}; margin-top: 5px; color: ${isScreen ? '#4B5563' : '#000'};">Pindai untuk verifikasi nota</div>
                    </div>
                    
                    <div style="text-align: center; font-size: ${isScreen ? '8pt' : '9pt'}; font-weight: bold; margin-top: 8px;">
                        -- TERIMA KASIH --<br>
                        <span style="font-size: ${isScreen ? '7.5pt' : '8pt'}; font-weight: normal; color: ${isScreen ? '#4B5563' : '#000'};">Barang yang sudah dibeli tidak dapat ditukar/dikembalikan.</span>
                    </div>
                `;
                
                container.innerHTML = htmlContent;
            }

            // Bind print trigger
            document.getElementById('btnPrintReceiptTrigger').addEventListener('click', function() {
                window.print();
            });
        });
    </script>
    @endpush
</x-app-layout>
