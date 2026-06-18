<x-app-layout>
    @section('title', 'Laporan Penjualan')

    @php
        $today = \Carbon\Carbon::now()->format('Y-m-d');
        $yesterday = \Carbon\Carbon::now()->subDay()->format('Y-m-d');
        $last7Days = \Carbon\Carbon::now()->subDays(6)->format('Y-m-d');
        $last30Days = \Carbon\Carbon::now()->subDays(29)->format('Y-m-d');
        
        $isToday = ($startDate === $today && $endDate === $today);
        $isYesterday = ($startDate === $yesterday && $endDate === $yesterday);
        $isLast7Days = ($startDate === $last7Days && $endDate === $today);
        $isLast30Days = ($startDate === $last30Days && $endDate === $today);
        $isCustom = !$isToday && !$isYesterday && !$isLast7Days && !$isLast30Days;
    @endphp

    <div class="py-4">
        <!-- Title & Subtitle -->
        <div class="d-flex flex-column flex-sm-row justify-content-between align-items-start align-items-sm-center gap-3 mb-4">
            <div>
                <h1 class="fw-bold text-dark mb-1" style="font-size: 1.75rem; letter-spacing: -0.5px;">Laporan Penjualan</h1>
                <p class="text-muted mb-0" style="font-size: 0.875rem;">Pantau omset harian, tren transaksi, barang terlaris, dan performa kategori produk Anda.</p>
            </div>
        </div>

        <!-- Date Range Filter Card -->
        <div class="card bg-white p-4 mb-4" style="border: 1px solid #E5E7EB; box-shadow: 0 1px 3px rgba(0,0,0,0.02); border-radius: 12px;">
            <div class="d-flex flex-column flex-lg-row align-items-stretch align-items-lg-center justify-content-between gap-3">
                <!-- Preset Buttons -->
                <div class="d-flex flex-wrap gap-2">
                    <a href="?start_date={{ $today }}&end_date={{ $today }}" class="btn {{ $isToday ? 'btn-primary' : 'btn-outline-secondary text-dark' }} px-3 py-1.5" style="border-radius: 8px; font-size: 0.85rem; font-weight: 500;">
                        Hari Ini
                    </a>
                    <a href="?start_date={{ $yesterday }}&end_date={{ $yesterday }}" class="btn {{ $isYesterday ? 'btn-primary' : 'btn-outline-secondary text-dark' }} px-3 py-1.5" style="border-radius: 8px; font-size: 0.85rem; font-weight: 500;">
                        Kemarin
                    </a>
                    <a href="?start_date={{ $last7Days }}&end_date={{ $today }}" class="btn {{ $isLast7Days ? 'btn-primary' : 'btn-outline-secondary text-dark' }} px-3 py-1.5" style="border-radius: 8px; font-size: 0.85rem; font-weight: 500;">
                        7 Hari Terakhir
                    </a>
                    <a href="?start_date={{ $last30Days }}&end_date={{ $today }}" class="btn {{ $isLast30Days ? 'btn-primary' : 'btn-outline-secondary text-dark' }} px-3 py-1.5" style="border-radius: 8px; font-size: 0.85rem; font-weight: 500;">
                        30 Hari Terakhir
                    </a>
                </div>

                <!-- Custom Date Range Form -->
                <form method="GET" class="d-flex align-items-center gap-2 flex-grow-1 flex-lg-grow-0">
                    <div class="d-flex align-items-center gap-1">
                        <div class="position-relative">
                            <input type="date" name="start_date" value="{{ $startDate }}" class="form-control text-dark px-3" style="height: 38px; border-radius: 8px; font-size: 0.875rem; border-color: #D1D5DB; box-shadow: none;">
                        </div>
                        <span class="text-muted px-1">s/d</span>
                        <div class="position-relative">
                            <input type="date" name="end_date" value="{{ $endDate }}" class="form-control text-dark px-3" style="height: 38px; border-radius: 8px; font-size: 0.875rem; border-color: #D1D5DB; box-shadow: none;">
                        </div>
                    </div>
                    <button type="submit" class="btn btn-secondary px-3 d-flex align-items-center justify-content-center" style="height: 38px; border-radius: 8px; font-size: 0.875rem; background-color: #4B5563; border: none; color: white;">
                        <i class="ti ti-filter me-1" style="font-size: 1rem;"></i> Terapkan
                    </button>
                </form>
            </div>
            
            <div class="mt-2 text-muted" style="font-size: 0.775rem;">
                <i class="ti ti-calendar me-1"></i> Menampilkan data dari tanggal <strong>{{ \Carbon\Carbon::parse($startDate)->format('d F Y') }}</strong> sampai dengan <strong>{{ \Carbon\Carbon::parse($endDate)->format('d F Y') }}</strong>.
            </div>
        </div>

        <!-- Summary Statistics Widgets Grid -->
        <div class="row g-4 mb-4">
            <!-- Total Revenue -->
            <div class="col-12 col-sm-6 col-lg-3">
                <div class="card bg-white p-4 h-100" style="border: 1px solid #E5E7EB; border-radius: 12px; box-shadow: 0 1px 3px rgba(0,0,0,0.02);">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <div class="rounded-3 d-flex align-items-center justify-content-center" style="width: 48px; height: 48px; background-color: #ECECFF; color: #6366F1;">
                            <i class="ti ti-wallet" style="font-size: 1.5rem;"></i>
                        </div>
                        <span class="badge bg-label-primary rounded-pill" style="font-size: 0.75rem;">Revenue</span>
                    </div>
                    <span class="text-muted d-block mb-1" style="font-size: 0.825rem; font-weight: 500; letter-spacing: 0.2px;">TOTAL OMSET</span>
                    <h3 class="fw-bold text-dark mb-0" style="font-size: 1.45rem; letter-spacing: -0.5px;">Rp{{ number_format($summary->total_revenue, 0, ',', '.') }}</h3>
                </div>
            </div>

            <!-- Transaction Count -->
            <div class="col-12 col-sm-6 col-lg-3">
                <div class="card bg-white p-4 h-100" style="border: 1px solid #E5E7EB; border-radius: 12px; box-shadow: 0 1px 3px rgba(0,0,0,0.02);">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <div class="rounded-3 d-flex align-items-center justify-content-center" style="width: 48px; height: 48px; background-color: #D1FAE5; color: #10B981;">
                            <i class="ti ti-receipt" style="font-size: 1.5rem;"></i>
                        </div>
                        <span class="badge bg-label-success rounded-pill" style="font-size: 0.75rem;">Orders</span>
                    </div>
                    <span class="text-muted d-block mb-1" style="font-size: 0.825rem; font-weight: 500; letter-spacing: 0.2px;">TOTAL TRANSAKSI</span>
                    <h3 class="fw-bold text-dark mb-0" style="font-size: 1.45rem; letter-spacing: -0.5px;">{{ number_format($summary->transaction_count, 0, ',', '.') }}</h3>
                </div>
            </div>

            <!-- Cash Revenue -->
            <div class="col-12 col-sm-6 col-lg-3">
                <div class="card bg-white p-4 h-100" style="border: 1px solid #E5E7EB; border-radius: 12px; box-shadow: 0 1px 3px rgba(0,0,0,0.02);">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <div class="rounded-3 d-flex align-items-center justify-content-center" style="width: 48px; height: 48px; background-color: #FEF3C7; color: #D97706;">
                            <i class="ti ti-cash" style="font-size: 1.5rem;"></i>
                        </div>
                        <span class="badge bg-label-warning rounded-pill" style="font-size: 0.75rem;">Tunai</span>
                    </div>
                    <span class="text-muted d-block mb-1" style="font-size: 0.825rem; font-weight: 500; letter-spacing: 0.2px;">PENDAPATAN TUNAI</span>
                    <h3 class="fw-bold text-dark mb-0" style="font-size: 1.45rem; letter-spacing: -0.5px;">Rp{{ number_format($summary->cash_revenue, 0, ',', '.') }}</h3>
                </div>
            </div>

            <!-- QRIS Revenue -->
            <div class="col-12 col-sm-6 col-lg-3">
                <div class="card bg-white p-4 h-100" style="border: 1px solid #E5E7EB; border-radius: 12px; box-shadow: 0 1px 3px rgba(0,0,0,0.02);">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <div class="rounded-3 d-flex align-items-center justify-content-center" style="width: 48px; height: 48px; background-color: #E0F2FE; color: #0284C7;">
                            <i class="ti ti-qrcode" style="font-size: 1.5rem;"></i>
                        </div>
                        <span class="badge bg-label-info rounded-pill" style="font-size: 0.75rem;">QRIS</span>
                    </div>
                    <span class="text-muted d-block mb-1" style="font-size: 0.825rem; font-weight: 500; letter-spacing: 0.2px;">PENDAPATAN QRIS</span>
                    <h3 class="fw-bold text-dark mb-0" style="font-size: 1.45rem; letter-spacing: -0.5px;">Rp{{ number_format($summary->qris_revenue, 0, ',', '.') }}</h3>
                </div>
            </div>
        </div>

        <!-- ApexCharts Daily Trend Chart -->
        <div class="card bg-white p-4 mb-4" style="border: 1px solid #E5E7EB; box-shadow: 0 1px 3px rgba(0,0,0,0.02); border-radius: 12px;">
            <div class="d-flex align-items-center justify-content-between mb-4">
                <div>
                    <h5 class="fw-bold text-dark mb-1" style="font-size: 1.1rem;">Tren Penjualan Harian</h5>
                    <p class="text-muted mb-0" style="font-size: 0.8rem;">Visualisasi omset dan total transaksi harian selama periode terpilih.</p>
                </div>
            </div>
            
            <div id="dailySalesChart" style="min-height: 350px; width: 100%;"></div>
        </div>

        <!-- Top Sellers & Category Share Row -->
        <div class="row g-4">
            <!-- Left: Top 5 Best Sellers -->
            <div class="col-12 col-lg-7">
                <div class="card bg-white h-100" style="border: 1px solid #E5E7EB; box-shadow: 0 1px 3px rgba(0,0,0,0.02); border-radius: 12px; overflow: hidden;">
                    <div class="p-4 border-bottom border-gray-100">
                        <h5 class="fw-bold text-dark mb-1" style="font-size: 1.1rem;">
                            <i class="ti ti-package me-1 text-primary"></i> 5 Barang Terlaris
                        </h5>
                        <p class="text-muted mb-0" style="font-size: 0.8rem;">Daftar barang dengan volume penjualan tertinggi selama periode filter.</p>
                    </div>
                    <div class="table-responsive">
                        <table class="table align-middle mb-0" style="width: 100%;">
                            <thead>
                                <tr style="border-bottom: 1px solid #F3F4F6; font-size: 0.7rem; font-weight: 700; color: #9CA3AF; letter-spacing: 0.5px;">
                                    <th class="ps-4 py-3" style="width: 50px;">NO</th>
                                    <th class="py-3">NAMA BARANG</th>
                                    <th class="py-3 text-center">SATUAN</th>
                                    <th class="py-3 text-center">QTY TERJUAL</th>
                                    <th class="pe-4 py-3 text-end">TOTAL OMSET</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($topProducts as $index => $item)
                                    <tr style="border-bottom: 1px solid #F9FAFB;">
                                        <td class="ps-4 py-3">
                                            <span class="d-flex align-items-center justify-content-center rounded-circle fw-bold text-white bg-primary" style="width: 24px; height: 24px; font-size: 0.75rem;">
                                                {{ $index + 1 }}
                                            </span>
                                        </td>
                                        <td class="py-3">
                                            <span class="fw-semibold text-dark" style="font-size: 0.875rem;">{{ $item->product_name }}</span>
                                        </td>
                                        <td class="py-3 text-center">
                                            <span class="badge bg-label-secondary text-dark" style="font-size: 0.75rem; font-weight: 500;">{{ $item->unit_type }}</span>
                                        </td>
                                        <td class="py-3 text-center">
                                            <span class="fw-bold text-dark" style="font-size: 0.875rem;">{{ number_format($item->total_qty, 0, ',', '.') }}</span>
                                        </td>
                                        <td class="pe-4 py-3 text-end">
                                            <span class="fw-bold text-primary" style="font-size: 0.875rem;">Rp{{ number_format($item->total_sales, 0, ',', '.') }}</span>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="py-5 text-center text-muted">
                                            <i class="ti ti-package d-block mb-2 text-muted-light" style="font-size: 2rem;"></i>
                                            Belum ada data transaksi di tanggal ini.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Right: Sales Share by Category -->
            <div class="col-12 col-lg-5">
                <div class="card bg-white h-100" style="border: 1px solid #E5E7EB; box-shadow: 0 1px 3px rgba(0,0,0,0.02); border-radius: 12px; overflow: hidden;">
                    <div class="p-4 border-bottom border-gray-100">
                        <h5 class="fw-bold text-dark mb-1" style="font-size: 1.1rem;">
                            <i class="ti ti-category me-1 text-primary"></i> Kontribusi Kategori
                        </h5>
                        <p class="text-muted mb-0" style="font-size: 0.8rem;">Pembagian kontribusi omset penjualan berdasarkan kategori produk.</p>
                    </div>
                    
                    <div class="p-4 d-flex flex-column gap-3">
                        @php
                            $totalCatSalesSum = $categorySales->sum('total_sales');
                        @endphp
                        
                        @forelse($categorySales as $category)
                            @php
                                $percent = $totalCatSalesSum > 0 ? ($category->total_sales / $totalCatSalesSum) * 100 : 0;
                            @endphp
                            <div>
                                <div class="d-flex justify-content-between align-items-center mb-1">
                                    <span class="fw-semibold text-dark" style="font-size: 0.85rem;">{{ $category->category_name }}</span>
                                    <div class="d-flex align-items-center gap-2">
                                        <span class="text-muted" style="font-size: 0.85rem;">Rp{{ number_format($category->total_sales, 0, ',', '.') }}</span>
                                        <span class="badge bg-label-primary text-primary" style="font-size: 0.725rem; font-weight: bold;">{{ number_format($percent, 1) }}%</span>
                                    </div>
                                </div>
                                <div class="progress" style="height: 8px; border-radius: 10px; background-color: #F3F4F6;">
                                    <div class="progress-bar rounded-pill" role="progressbar" style="width: {{ $percent }}%; background-color: #6366F1;" aria-valuenow="{{ $percent }}" aria-valuemin="0" aria-valuemax="100"></div>
                                </div>
                            </div>
                        @empty
                            <div class="py-5 text-center text-muted">
                                <i class="ti ti-category d-block mb-2 text-muted-light" style="font-size: 2rem;"></i>
                                Belum ada data kategori.
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>

    @push('myscript')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // Chart Data Initialization
            const chartData = @json($chartData);
            const dates = chartData.map(item => item.date_formatted);
            const revenues = chartData.map(item => item.revenue);
            const transactions = chartData.map(item => item.transactions);

            const isDark = document.documentElement.classList.contains('dark-style');
            const gridBorderColor = isDark ? '#374151' : '#E5E7EB';
            const labelColor = isDark ? '#9CA3AF' : '#6B7280';

            const chartEl = document.getElementById('dailySalesChart');
            if (chartEl) {
                const options = {
                    series: [
                        {
                            name: 'Omset Penjualan',
                            type: 'area',
                            data: revenues
                        },
                        {
                            name: 'Jumlah Transaksi',
                            type: 'line',
                            data: transactions
                        }
                    ],
                    chart: {
                        height: 350,
                        type: 'line',
                        stacked: false,
                        toolbar: {
                            show: false
                        },
                        parentHeightOffset: 0
                    },
                    colors: ['#6366F1', '#10B981'],
                    stroke: {
                        width: [3, 3],
                        curve: 'smooth'
                    },
                    fill: {
                        opacity: [0.15, 1],
                        type: ['gradient', 'solid'],
                        gradient: {
                            shade: 'light',
                            type: 'vertical',
                            shadeIntensity: 0.5,
                            gradientToColors: undefined,
                            inverseColors: true,
                            opacityFrom: 0.45,
                            opacityTo: 0.05,
                            stops: [0, 80, 100]
                        }
                    },
                    dataLabels: {
                        enabled: false
                    },
                    legend: {
                        show: true,
                        position: 'top',
                        horizontalAlign: 'right',
                        fontFamily: 'Public Sans, sans-serif',
                        fontSize: '13px',
                        labels: {
                            colors: labelColor
                        },
                        markers: {
                            radius: 12
                        }
                    },
                    xaxis: {
                        categories: dates,
                        axisBorder: {
                            show: false
                        },
                        axisTicks: {
                            show: false
                        },
                        labels: {
                            style: {
                                colors: labelColor,
                                fontSize: '11px',
                                fontFamily: 'Public Sans, sans-serif'
                            }
                        }
                    },
                    yaxis: [
                        {
                            seriesName: 'Omset Penjualan',
                            axisTicks: {
                                show: false
                            },
                            axisBorder: {
                                show: false
                            },
                            labels: {
                                style: {
                                    colors: labelColor,
                                    fontSize: '11px',
                                    fontFamily: 'Public Sans, sans-serif'
                                },
                                formatter: function (val) {
                                    return 'Rp ' + val.toLocaleString('id-ID');
                                }
                            }
                        },
                        {
                            opposite: true,
                            seriesName: 'Jumlah Transaksi',
                            axisTicks: {
                                show: false
                            },
                            axisBorder: {
                                show: false
                            },
                            labels: {
                                style: {
                                    colors: labelColor,
                                    fontSize: '11px',
                                    fontFamily: 'Public Sans, sans-serif'
                                },
                                formatter: function (val) {
                                    return val + ' Tx';
                                }
                            }
                        }
                    ],
                    tooltip: {
                        shared: true,
                        intersect: false,
                        y: {
                            formatter: function (val, opts) {
                                if (opts.seriesIndex === 0) {
                                    return 'Rp ' + val.toLocaleString('id-ID');
                                }
                                return val + ' Transaksi';
                            }
                        }
                    },
                    grid: {
                        borderColor: gridBorderColor,
                        strokeDashArray: 5,
                        xaxis: {
                            lines: {
                                show: false
                            }
                        },
                        yaxis: {
                            lines: {
                                show: true
                            }
                        },
                        padding: {
                            top: 0,
                            right: 0,
                            bottom: 0,
                            left: 10
                        }
                    }
                };

                const chart = new ApexCharts(chartEl, options);
                chart.render();
            }
        });
    </script>
    @endpush
</x-app-layout>
