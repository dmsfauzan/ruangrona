<x-filament-panels::page>
    @php
        $totalOrders = $totalOrders ?? \App\Models\Order::count();
        $recentOrders = $recentOrders ?? \App\Models\Order::query()->with('product')->latest()->limit(6)->get();
        $pending = (int) ($statusCounts[\App\Models\Order::STATUS_PENDING] ?? 0);
        $confirmed = (int) ($statusCounts[\App\Models\Order::STATUS_CONFIRMED] ?? 0);
        $completedCount = (int) ($statusCounts[\App\Models\Order::STATUS_COMPLETED] ?? 0);
        $cancelled = (int) ($statusCounts[\App\Models\Order::STATUS_CANCELLED] ?? 0);
        $average = count($months) ? round(collect($months)->avg('orders'), 1) : 0;
        $maxProductOrders = max(1, (int) ($bestProducts->max('orders_count') ?? 1));
    @endphp

    <div class="rr-dashboard">
        <section class="rr-top-grid">
            <article class="rr-hero-card">
                <div class="rr-hero-orb rr-hero-orb-one"></div>
                <div class="rr-hero-orb rr-hero-orb-two"></div>
                <div class="rr-hero-copy">
                    <span class="rr-eyebrow">Ruang Rona Analytics</span>
                    <h2>Performa Studio</h2>
                    <p>Total {{ $totalOrders }} pesanan tercatat</p>
                    <div class="rr-hero-stats">
                        <div><strong>{{ $pending }}</strong><span>Menunggu</span></div>
                        <div><strong>{{ $confirmed }}</strong><span>Dikonfirmasi</span></div>
                        <div><strong>{{ $completedCount }}</strong><span>Selesai</span></div>
                        <div><strong>{{ $cancelled }}</strong><span>Dibatalkan</span></div>
                    </div>
                    <a href="{{ \App\Filament\Resources\Orders\OrderResource::getUrl('index') }}" class="rr-hero-link">Kelola pesanan <span>→</span></a>
                </div>
                <div class="rr-camera-mark" aria-hidden="true">
                    <span class="rr-camera-lens"></span>
                </div>
            </article>

            <article class="rr-card rr-average-card">
                <header><div><h3>Rata-rata Pesanan</h3><p>Per bulan, 6 bulan terakhir</p></div><span class="rr-menu-dot">•••</span></header>
                <div class="rr-average-value">{{ $average }}</div>
                <span class="rr-trend {{ $trend < 0 ? 'rr-trend-down' : '' }}">{{ $trend >= 0 ? '+' : '' }}{{ $trend }}%</span>
                <div id="rr-average-chart" class="rr-small-chart"></div>
            </article>

            <article class="rr-card rr-sales-card">
                <header><div><h3>Pendapatan</h3><p>Dari pesanan selesai</p></div><span class="rr-trend {{ $trend < 0 ? 'rr-trend-down' : '' }}">{{ $trend >= 0 ? '+' : '' }}{{ $trend }}%</span></header>
                <div class="rr-money">Rp {{ number_format($revenue, 0, ',', '.') }}</div>
                <div class="rr-sales-split">
                    <div><span class="rr-icon-box rr-cyan">✓</span><small>Selesai</small><strong>{{ $completedCount }}</strong></div>
                    <span class="rr-vs">VS</span>
                    <div><span class="rr-icon-box rr-purple">◌</span><small>Menunggu</small><strong>{{ $pending }}</strong></div>
                </div>
                <div class="rr-progress"><i style="width: {{ $totalOrders ? round(($completedCount / $totalOrders) * 100) : 0 }}%"></i><b></b></div>
            </article>
        </section>

        <section class="rr-middle-grid">
            <article class="rr-card rr-chart-card">
                <header><div><h3>Laporan Pesanan</h3><p>Ringkasan 6 bulan terakhir</p></div><span class="rr-menu-dot">•••</span></header>
                <div class="rr-report-summary">
                    <div><strong>{{ $totalOrders }}</strong><span>Total pesanan</span></div>
                    <span class="rr-trend {{ $trend < 0 ? 'rr-trend-down' : '' }}">{{ $trend >= 0 ? '+' : '' }}{{ $trend }}%</span>
                </div>
                <div id="rr-orders-chart" class="rr-main-chart"></div>
                <div class="rr-metrics-row">
                    <div><span class="rr-icon-box rr-purple">▣</span><p><small>Total</small><strong>{{ $totalOrders }}</strong></p></div>
                    <div><span class="rr-icon-box rr-cyan">✓</span><p><small>Selesai</small><strong>{{ $completedCount }}</strong></p></div>
                    <div><span class="rr-icon-box rr-orange">◷</span><p><small>Menunggu</small><strong>{{ $pending }}</strong></p></div>
                </div>
            </article>

            <article class="rr-card rr-status-card">
                <header><div><h3>Status Pesanan</h3><p>Distribusi seluruh pesanan</p></div><span class="rr-menu-dot">•••</span></header>
                <div class="rr-status-body">
                    <div class="rr-status-list">
                        <div><span class="rr-icon-box rr-orange">◷</span><p><strong>{{ $pending }}</strong><small>Menunggu</small></p></div>
                        <div><span class="rr-icon-box rr-cyan">✓</span><p><strong>{{ $confirmed }}</strong><small>Dikonfirmasi</small></p></div>
                        <div><span class="rr-icon-box rr-green">★</span><p><strong>{{ $completedCount }}</strong><small>Selesai</small></p></div>
                        <div><span class="rr-icon-box rr-red">×</span><p><strong>{{ $cancelled }}</strong><small>Dibatalkan</small></p></div>
                    </div>
                    <div id="rr-status-chart" class="rr-status-chart"></div>
                </div>
            </article>
        </section>

        <section class="rr-bottom-grid">
            <article class="rr-card rr-table-card">
                <header><div><h3>Pesanan Terbaru</h3><p>Aktivitas pelanggan terakhir</p></div><a href="{{ \App\Filament\Resources\Orders\OrderResource::getUrl('index') }}">Lihat semua</a></header>
                <div class="rr-table-wrap">
                    <table class="rr-table">
                        <thead><tr><th>Pelanggan</th><th>Paket</th><th>Tanggal</th><th>Status</th></tr></thead>
                        <tbody>
                            @forelse($recentOrders as $order)
                                <tr>
                                    <td><div class="rr-customer"><span>{{ strtoupper(substr($order->nama_pelanggan, 0, 1)) }}</span><p><strong>{{ $order->nama_pelanggan }}</strong><small>{{ $order->email }}</small></p></div></td>
                                    <td>{{ $order->product?->nama_produk ?? 'Tidak tersedia' }}</td>
                                    <td>{{ $order->tanggal_booking?->format('d M Y') }}</td>
                                    <td><span class="rr-status rr-status-{{ $order->status }}">{{ $order->status_label }}</span></td>
                                </tr>
                            @empty
                                <tr><td colspan="4" class="rr-empty">Belum ada pesanan.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </article>

            <article class="rr-card rr-products-card">
                <header><div><h3>Paket Terlaris</h3><p>Berdasarkan jumlah pesanan</p></div><span class="rr-menu-dot">•••</span></header>
                <div class="rr-product-list">
                    @forelse($bestProducts as $index => $product)
                        <div class="rr-product-row">
                            <span class="rr-product-rank">{{ $index + 1 }}</span>
                            <div><strong>{{ $product->nama_produk }}</strong><small>Rp {{ number_format($product->harga_produk, 0, ',', '.') }}</small></div>
                            <p><strong>{{ $product->orders_count }}</strong><small>order</small></p>
                            <i><b style="width: {{ round(($product->orders_count / $maxProductOrders) * 100) }}%"></b></i>
                        </div>
                    @empty
                        <p class="rr-empty">Belum ada data paket.</p>
                    @endforelse
                </div>
            </article>
        </section>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/apexcharts@3.54.1/dist/apexcharts.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            (() => {
                const months = @json($monthLabels);
                const orders = @json($monthOrders);
                const revenue = @json($monthRevenue);
                const statuses = @json($statusSeries);
                const font = 'Public Sans, sans-serif';
                const text = '#6f6b7d';
                const grid = '#ebe9f1';

                new ApexCharts(document.querySelector('#rr-average-chart'), {
                    series: [{ data: orders }], chart: { type: 'area', height: 115, sparkline: { enabled: true }, toolbar: { show: false } },
                    colors: ['#5c7a45'], stroke: { width: 3, curve: 'smooth' }, fill: { type: 'gradient', gradient: { opacityFrom: .35, opacityTo: .02 } }, tooltip: { theme: 'light' }
                }).render();

                new ApexCharts(document.querySelector('#rr-orders-chart'), {
                    series: [{ name: 'Pesanan', type: 'column', data: orders }, { name: 'Pendapatan', type: 'line', data: revenue }],
                    chart: { height: 285, type: 'line', toolbar: { show: false }, fontFamily: font }, colors: ['#9bb586', '#be6949'],
                    stroke: { width: [0, 3], curve: 'smooth' }, plotOptions: { bar: { columnWidth: '42%', borderRadius: 5 } },
                    dataLabels: { enabled: false }, xaxis: { categories: months, labels: { style: { colors: text } }, axisBorder: { show: false }, axisTicks: { show: false } },
                    yaxis: [{ labels: { style: { colors: text } } }, { opposite: true, labels: { formatter: v => 'Rp ' + Math.round(v / 1000) + 'k', style: { colors: text } } }],
                    grid: { borderColor: grid, strokeDashArray: 5 }, legend: { position: 'top', horizontalAlign: 'right' }, tooltip: { shared: true }
                }).render();

                new ApexCharts(document.querySelector('#rr-status-chart'), {
                    series: statuses, labels: ['Menunggu', 'Dikonfirmasi', 'Selesai', 'Dibatalkan'], chart: { type: 'donut', height: 270, fontFamily: font },
                    colors: ['#f1b059', '#39c7d6', '#5c7a45', '#ea5455'], stroke: { width: 5, colors: ['#fff'] }, dataLabels: { enabled: false }, legend: { show: false },
                    plotOptions: { pie: { donut: { size: '72%', labels: { show: true, name: { show: true, color: text }, value: { show: true, fontSize: '30px', fontWeight: 600, color: '#4b465c' }, total: { show: true, label: 'Total', color: text, formatter: () => '{{ $totalOrders }}' } } } } }
                }).render();
            })();
        });
    </script>
</x-filament-panels::page>
