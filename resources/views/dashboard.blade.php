<x-app-layout>
    @section('title', 'Dashboard')

    <!-- Dashboard Main Wrapper -->
    <div class="py-4">
        <!-- Title & Greetings Row -->
        <div class="d-flex flex-column flex-sm-row justify-content-between align-items-start align-items-sm-center gap-3 mb-4">
            <div>
                <h1 class="fw-bold text-dark mb-1" style="font-size: 1.75rem; letter-spacing: -0.5px;">Dashboard</h1>
                <p class="text-muted mb-0" style="font-size: 0.875rem;">Selamat datang kembali, <strong>{{ Auth::user()->name }}</strong>. Berikut adalah ringkasan performa Toko Tawekal hari ini.</p>
            </div>
            
            <!-- Quick POS Transaction Button -->
            <a href="{{ route('transactions.index') }}" class="btn btn-primary d-flex align-items-center gap-2 px-4 py-2" style="border-radius: 8px; background: linear-gradient(135deg, #818CF8, #6366F1); border: none; font-weight: 500;">
                <i class="ti ti-shopping-cart" style="font-size: 1.1rem;"></i>
                <span>Mulai Transaksi POS</span>
            </a>
        </div>

        <!-- Top Widgets Row (3 Cards) -->
        <div class="row g-4 mb-4">
            <!-- Today's Omset -->
            <div class="col-12 col-md-4">
                <div class="card p-4 bg-white" style="border: 1px solid #E5E7EB; box-shadow: 0 1px 3px rgba(0,0,0,0.02); border-radius: 12px; height: 100%;">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <div class="d-flex align-items-center gap-2 text-muted" style="font-size: 0.825rem; font-weight: 500; letter-spacing: 0.2px;">
                            <div class="rounded d-flex align-items-center justify-content-center" style="width: 32px; height: 32px; background-color: #ECECFF; color: #6366F1;">
                                <i class="ti ti-wallet" style="font-size: 1.1rem;"></i>
                            </div>
                            <span>OMSET HARI INI</span>
                        </div>
                        <span class="badge bg-label-primary rounded-pill" style="font-size: 0.75rem;">Revenue</span>
                    </div>
                    <div class="d-flex align-items-baseline gap-2 flex-wrap">
                        <span class="fw-bold text-dark" style="font-size: 1.85rem; letter-spacing: -0.5px;">Rp{{ number_format($todaySales, 0, ',', '.') }}</span>
                        
                        @if($salesChange >= 0)
                            <span class="badge d-flex align-items-center gap-0.5" style="background-color: #ECFDF5; color: #059669; font-size: 0.725rem; font-weight: 600; padding: 2px 6px; border-radius: 4px;">
                                +{{ number_format($salesChange, 1) }}% <i class="ti ti-arrow-up-right" style="font-size: 0.75rem;"></i>
                            </span>
                        @else
                            <span class="badge d-flex align-items-center gap-0.5" style="background-color: #FEF2F2; color: #DC2626; font-size: 0.725rem; font-weight: 600; padding: 2px 6px; border-radius: 4px;">
                                {{ number_format($salesChange, 1) }}% <i class="ti ti-arrow-down-left" style="font-size: 0.75rem;"></i>
                            </span>
                        @endif
                    </div>
                    <span class="text-muted d-block mt-1" style="font-size: 0.75rem;">Kemarin: Rp{{ number_format($yesterdaySales, 0, ',', '.') }}</span>
                </div>
            </div>

            <!-- Today's Transaction Count -->
            <div class="col-12 col-md-4">
                <div class="card p-4 bg-white" style="border: 1px solid #E5E7EB; box-shadow: 0 1px 3px rgba(0,0,0,0.02); border-radius: 12px; height: 100%;">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <div class="d-flex align-items-center gap-2 text-muted" style="font-size: 0.825rem; font-weight: 500; letter-spacing: 0.2px;">
                            <div class="rounded d-flex align-items-center justify-content-center" style="width: 32px; height: 32px; background-color: #D1FAE5; color: #10B981;">
                                <i class="ti ti-receipt" style="font-size: 1.1rem;"></i>
                            </div>
                            <span>TRANSAKSI HARI INI</span>
                        </div>
                        <span class="badge bg-label-success rounded-pill" style="font-size: 0.75rem;">Orders</span>
                    </div>
                    <div class="d-flex align-items-baseline gap-2 flex-wrap">
                        <span class="fw-bold text-dark" style="font-size: 1.85rem; letter-spacing: -0.5px;">{{ number_format($todayTransactions, 0, ',', '.') }}</span>
                        
                        @if($transactionsChange >= 0)
                            <span class="badge d-flex align-items-center gap-0.5" style="background-color: #ECFDF5; color: #059669; font-size: 0.725rem; font-weight: 600; padding: 2px 6px; border-radius: 4px;">
                                +{{ number_format($transactionsChange, 1) }}% <i class="ti ti-arrow-up-right" style="font-size: 0.75rem;"></i>
                            </span>
                        @else
                            <span class="badge d-flex align-items-center gap-0.5" style="background-color: #FEF2F2; color: #DC2626; font-size: 0.725rem; font-weight: 600; padding: 2px 6px; border-radius: 4px;">
                                {{ number_format($transactionsChange, 1) }}% <i class="ti ti-arrow-down-left" style="font-size: 0.75rem;"></i>
                            </span>
                        @endif
                    </div>
                    <span class="text-muted d-block mt-1" style="font-size: 0.75rem;">Kemarin: {{ number_format($yesterdayTransactions, 0, ',', '.') }} transaksi</span>
                </div>
            </div>

            <!-- Low Stock Warnings -->
            <div class="col-12 col-md-4">
                <div class="card p-4 bg-white" style="border: 1px solid #E5E7EB; box-shadow: 0 1px 3px rgba(0,0,0,0.02); border-radius: 12px; height: 100%;">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <div class="d-flex align-items-center gap-2 text-muted" style="font-size: 0.825rem; font-weight: 500; letter-spacing: 0.2px;">
                            <div class="rounded d-flex align-items-center justify-content-center" style="width: 32px; height: 32px; background-color: #FEF3C7; color: #D97706;">
                                <i class="ti ti-alert-triangle" style="font-size: 1.1rem;"></i>
                            </div>
                            <span>STOK MENIPIS</span>
                        </div>
                        <span class="badge bg-label-warning rounded-pill" style="font-size: 0.75rem;">Stock Alert</span>
                    </div>
                    <div class="d-flex align-items-baseline gap-2 flex-wrap">
                        <span class="fw-bold text-dark" style="font-size: 1.85rem; letter-spacing: -0.5px;">{{ number_format($lowStockCount, 0, ',', '.') }}</span>
                        
                        @if($lowStockCount > 0)
                            <span class="badge d-flex align-items-center gap-0.5 animate-pulse" style="background-color: #FEF2F2; color: #DC2626; font-size: 0.725rem; font-weight: 600; padding: 2px 6px; border-radius: 4px;">
                                Butuh Restock
                            </span>
                        @else
                            <span class="badge d-flex align-items-center gap-0.5" style="background-color: #ECFDF5; color: #059669; font-size: 0.725rem; font-weight: 600; padding: 2px 6px; border-radius: 4px;">
                                Aman
                            </span>
                        @endif
                    </div>
                    <span class="text-muted d-block mt-1" style="font-size: 0.75rem;">
                        <a href="{{ route('stocks.index') }}" class="text-decoration-none" style="color: var(--pos-primary); font-weight: 500;">
                            Tambah Stok Barang <i class="ti ti-chevron-right" style="font-size: 0.75rem;"></i>
                        </a>
                    </span>
                </div>
            </div>
        </div>

        <!-- Middle Row (Sales Trend & Top Products) -->
        <div class="row g-4 mb-4">
            <!-- Weekly Sales Chart -->
            <div class="col-12 col-lg-8">
                <div class="card p-4 bg-white" style="border: 1px solid #E5E7EB; box-shadow: 0 1px 3px rgba(0,0,0,0.02); border-radius: 12px; height: 100%;">
                    <!-- Header -->
                    <div class="d-flex align-items-center justify-content-between mb-4">
                        <div class="d-flex align-items-center gap-2" style="font-size: 0.95rem; font-weight: 600; color: #111827;">
                            <i class="ti ti-chart-bar-popular" style="font-size: 1.25rem; color: #6366F1;"></i>
                            <span>Tren Penjualan Mingguan</span>
                        </div>
                        <span class="text-muted" style="font-size: 0.75rem;">7 Hari Terakhir</span>
                    </div>

                    <!-- Chart Container -->
                    <div id="weeklySalesChart" style="min-height: 250px;"></div>
                </div>
            </div>

            <!-- Top Selling Products -->
            <div class="col-12 col-lg-4">
                <div class="card p-4 bg-white" style="border: 1px solid #E5E7EB; box-shadow: 0 1px 3px rgba(0,0,0,0.02); border-radius: 12px; height: 100%;">
                    <!-- Header -->
                    <div class="d-flex align-items-center justify-content-between mb-4">
                        <div class="fw-bold text-dark" style="font-size: 0.95rem;">Produk Paling Laris</div>
                        <i class="ti ti-crown text-warning" style="font-size: 1.25rem;"></i>
                    </div>

                    <div class="d-flex flex-column gap-3">
                        @forelse($topProducts as $index => $item)
                            <div class="d-flex align-items-center justify-content-between p-2 rounded" style="background-color: #F9FAFB; border: 1px solid #F3F4F6;">
                                <div class="d-flex align-items-center gap-3">
                                    <span class="fw-bold text-muted" style="font-size: 0.875rem; width: 15px;">{{ $index + 1 }}</span>
                                    <div>
                                        <div class="fw-semibold text-dark" style="font-size: 0.825rem; max-width: 140px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">{{ $item->product_name }}</div>
                                        <div class="text-muted" style="font-size: 0.725rem;">{{ $item->unit_type }}</div>
                                    </div>
                                </div>
                                <div class="text-end">
                                    <div class="fw-bold text-dark" style="font-size: 0.825rem;">{{ number_format($item->total_qty, 0, ',', '.') }} Terjual</div>
                                    <div class="text-muted" style="font-size: 0.725rem;">Rp{{ number_format($item->total_sales, 0, ',', '.') }}</div>
                                </div>
                            </div>
                        @empty
                            <div class="py-5 text-center text-muted">
                                <i class="ti ti-package d-block mb-2 text-muted-light" style="font-size: 2rem;"></i>
                                Belum ada transaksi penjualan.
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>

        <!-- Bottom Row (Recent Transactions) -->
        <div class="row g-4">
            <!-- Recent Transactions Table -->
            <div class="col-12">
                <div class="card p-4 bg-white" style="border: 1px solid #E5E7EB; box-shadow: 0 1px 3px rgba(0,0,0,0.02); border-radius: 12px; height: 100%;">
                    <!-- Header -->
                    <div class="d-flex align-items-center justify-content-between mb-4">
                        <div class="fw-bold text-dark" style="font-size: 0.95rem;">Transaksi Terkini</div>
                        <a href="{{ route('transactions.history') }}" class="text-decoration-none d-flex align-items-center gap-1" style="font-size: 0.75rem; font-weight: 600; color: #6366F1;">
                            Lihat Semua Riwayat <i class="ti ti-chevron-right" style="font-size: 0.85rem;"></i>
                        </a>
                    </div>

                    <!-- Table -->
                    <div class="table-responsive">
                        <table class="table align-middle" style="margin-bottom: 0; width: 100%;">
                            <thead>
                                <tr style="border-bottom: 1px solid #F3F4F6; font-size: 0.7rem; font-weight: 700; color: #9CA3AF; letter-spacing: 0.5px;">
                                    <th class="ps-0 py-2">NO. NOTA</th>
                                    <th class="py-2">WAKTU TRANSAKSI</th>
                                    <th class="py-2 text-center">METODE BAYAR</th>
                                    <th class="py-2 text-end">TOTAL BELANJA</th>
                                    <th class="pe-0 py-2 text-end">STATUS</th>
                                </tr>
                            </thead>
                            <tbody style="border-top: none;">
                                @forelse($recentTransactions as $tx)
                                    <tr>
                                        <!-- Invoice No -->
                                        <td class="ps-0 py-3">
                                            <span class="fw-bold text-primary" style="font-size: 0.85rem;">{{ $tx->invoice_number }}</span>
                                        </td>
                                        <!-- Time -->
                                        <td class="text-muted" style="font-size: 0.825rem; font-weight: 500;">
                                            {{ $tx->created_at->format('d/m/Y H:i:s') }}
                                        </td>
                                        <!-- Payment Method -->
                                        <td class="py-3 text-center">
                                            @if($tx->payment_method === 'Cash')
                                                <span class="badge bg-label-warning text-warning rounded-pill px-2.5 py-0.5" style="font-size: 0.725rem; font-weight: 600;">Tunai</span>
                                            @else
                                                <span class="badge bg-label-info text-info rounded-pill px-2.5 py-0.5" style="font-size: 0.725rem; font-weight: 600;">QRIS</span>
                                            @endif
                                        </td>
                                        <!-- Total Price -->
                                        <td class="text-end fw-bold text-dark" style="font-size: 0.85rem;">
                                            Rp{{ number_format($tx->total_price, 0, ',', '.') }}
                                        </td>
                                        <!-- Status (Success always for POS checkout) -->
                                        <td class="pe-0 text-end">
                                            <span class="badge bg-label-success text-success rounded-pill px-2.5 py-0.5" style="font-size: 0.725rem; font-weight: 600;">Selesai</span>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="py-5 text-center text-muted">
                                            <i class="ti ti-history d-block mb-2 text-muted-light" style="font-size: 2rem;"></i>
                                            Belum ada transaksi terekam.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Charts Scripts -->
    @push('myscript')
    <script>
    document.addEventListener('DOMContentLoaded', function () {
        // Initialize weekly sales trend
        const chartData = @json($chartData);
        const categories = chartData.map(item => item.day);
        const seriesData = chartData.map(item => item.revenue);

        const isDark = document.documentElement.classList.contains('dark-style');
        const gridBorderColor = isDark ? '#374151' : '#E5E7EB';
        const labelColor = isDark ? '#9CA3AF' : '#6B7280';

        const weeklySalesEl = document.querySelector('#weeklySalesChart');
        if (weeklySalesEl) {
            const config = {
                series: [{
                    name: 'Omset Penjualan',
                    data: seriesData
                }],
                chart: {
                    type: 'bar',
                    height: 250,
                    toolbar: { show: false },
                    parentHeightOffset: 0
                },
                plotOptions: {
                    bar: {
                        horizontal: false,
                        columnWidth: '35%',
                        borderRadius: 6,
                        borderRadiusApplication: 'around'
                    }
                },
                colors: ['#6366F1'],
                dataLabels: { enabled: false },
                grid: {
                    show: true,
                    borderColor: gridBorderColor,
                    strokeDashArray: 5,
                    xaxis: { lines: { show: false } },
                    yaxis: { lines: { show: true } },
                    padding: { top: 0, right: 0, bottom: 0, left: 10 }
                },
                xaxis: {
                    categories: categories,
                    axisBorder: { show: false },
                    axisTicks: { show: false },
                    labels: {
                        style: {
                            colors: labelColor,
                            fontSize: '11px',
                            fontFamily: 'Public Sans, sans-serif'
                        }
                    }
                },
                yaxis: {
                    labels: {
                        formatter: function(val) {
                            return 'Rp ' + val.toLocaleString('id-ID');
                        },
                        style: {
                            colors: labelColor,
                            fontSize: '11px',
                            fontFamily: 'Public Sans, sans-serif'
                        }
                    }
                },
                tooltip: {
                    y: {
                        formatter: function (val) {
                            return 'Rp ' + val.toLocaleString('id-ID');
                        }
                    }
                },
                fill: { opacity: 1 }
            };
            const weeklySalesChart = new ApexCharts(weeklySalesEl, config);
            weeklySalesChart.render();
        }
    });
    </script>
    @endpush
</x-app-layout>
