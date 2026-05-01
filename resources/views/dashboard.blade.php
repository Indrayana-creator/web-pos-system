<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div>
                <h1 class="text-3xl font-bold text-white tracking-tight">Dashboard Overview</h1>
                <p class="text-gray-300 mt-1 text-sm">Ringkasan Performa Bisnis & Inventaris</p>
            </div>
            <div class="text-right">
                <div class="inline-flex items-center px-3 py-1 rounded-full bg-gray-800 border border-gray-700">
                    <div class="w-2 h-2 rounded-full bg-green-500 mr-2 animate-pulse"></div>
                    <p class="text-xs text-gray-300">Data per: {{ now()->translatedFormat('d F Y H:i') }}</p>
                </div>
            </div>
        </div>
    </x-slot>

    <div class="space-y-6">
        
        <!-- FILTER SECTION -->
        <div class="bg-gradient-to-r from-gray-800 to-gray-900 rounded-2xl shadow-xl border border-gray-700/50 p-1">
            <div class="bg-gray-900/50 rounded-xl p-5">
                <form method="GET" action="{{ route('dashboard') }}" class="flex flex-wrap items-end gap-4">
                    <div class="flex-1 min-w-[200px]">
                        <label for="period" class="block text-xs font-medium text-gray-300 uppercase tracking-wider mb-2">Filter Periode</label>
                        <div class="relative">
                            <select name="period" id="period" class="w-full pl-4 pr-10 py-2.5 border border-gray-600 bg-gray-800 text-white rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 appearance-none transition-colors cursor-pointer" onchange="toggleCustomDate()">
                                <option value="today" {{ request('period', 'today') == 'today' ? 'selected' : '' }}>Hari Ini</option>
                                <option value="this_week" {{ request('period') == 'this_week' ? 'selected' : '' }}>Minggu Ini</option>
                                <option value="this_month" {{ request('period') == 'this_month' ? 'selected' : '' }}>Bulan Ini</option>
                                <option value="last_month" {{ request('period') == 'last_month' ? 'selected' : '' }}>Bulan Lalu</option>
                                <option value="this_year" {{ request('period') == 'this_year' ? 'selected' : '' }}>Tahun Ini</option>
                                <option value="custom" {{ request('period') == 'custom' ? 'selected' : '' }}>Periode Kustom</option>
                            </select>
                            <div class="absolute inset-y-0 right-0 flex items-center px-2 pointer-events-none">
                                <i class="bi bi-chevron-down text-gray-300"></i>
                            </div>
                        </div>
                    </div>
                    
                    <div id="customDateRange" class="flex gap-3" style="{{ request('period') == 'custom' ? '' : 'display: none;' }}">
                        <div>
                            <label class="block text-xs font-medium text-gray-300 uppercase tracking-wider mb-2">Dari</label>
                            <input type="date" name="start_date" value="{{ request('start_date') }}" class="px-3 py-2.5 border border-gray-600 bg-gray-800 text-white rounded-lg focus:ring-blue-500 focus:border-blue-500">
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-gray-300 uppercase tracking-wider mb-2">Sampai</label>
                            <input type="date" name="end_date" value="{{ request('end_date') }}" class="px-3 py-2.5 border border-gray-600 bg-gray-800 text-white rounded-lg focus:ring-blue-500 focus:border-blue-500">
                        </div>
                    </div>
                    
                    <button type="submit" class="px-6 py-2.5 bg-blue-600 hover:bg-blue-500 text-white rounded-lg transition-all shadow-lg shadow-blue-900/20 font-medium flex items-center">
                        <i class="bi bi-funnel-fill mr-2 text-sm"></i>Terapkan
                    </button>
                </form>
            </div>
        </div>

        <!-- KEY METRICS GRID -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            <!-- Sales Card -->
            <div class="bg-gradient-to-br from-gray-800 to-gray-900 p-6 rounded-2xl border border-gray-700/50 shadow-lg relative overflow-hidden group hover:border-blue-500/30 transition-all">
                <div class="absolute top-0 right-0 -mt-4 -mr-4 w-24 h-24 bg-blue-500/10 rounded-full blur-2xl group-hover:bg-blue-500/20 transition-all"></div>
                <div class="absolute top-0 right-0 p-4 opacity-10 group-hover:opacity-20 transition-opacity">
                    <i class="bi bi-currency-dollar text-6xl text-blue-400"></i>
                </div>
                <p class="text-gray-300 text-xs uppercase tracking-wider font-medium relative z-10">Total Penjualan</p>
                <p class="text-2xl font-bold text-white mt-2 relative z-10">Rp {{ number_format($stats['salesToday'], 0, ',', '.') }}</p>
                <div class="mt-2 flex items-center text-xs text-blue-300 relative z-10">
                    <i class="bi bi-graph-up mr-1"></i> Gross Revenue
                </div>
            </div>

            <!-- Profit Card -->
            <div class="bg-gradient-to-br from-gray-800 to-gray-900 p-6 rounded-2xl border border-gray-700/50 shadow-lg relative overflow-hidden group hover:border-emerald-500/30 transition-all">
                <div class="absolute top-0 right-0 -mt-4 -mr-4 w-24 h-24 bg-emerald-500/10 rounded-full blur-2xl group-hover:bg-emerald-500/20 transition-all"></div>
                <div class="absolute top-0 right-0 p-4 opacity-10 group-hover:opacity-20 transition-opacity">
                    <i class="bi bi-wallet2 text-6xl text-emerald-400"></i>
                </div>
                <p class="text-gray-300 text-xs uppercase tracking-wider font-medium relative z-10">Total Profit</p>
                <p class="text-2xl font-bold text-white mt-2 relative z-10">Rp {{ number_format($stats['profitToday'], 0, ',', '.') }}</p>
                <div class="mt-2 flex items-center text-xs text-emerald-300 relative z-10">
                    <i class="bi bi-check-circle mr-1"></i> Net Profit
                </div>
            </div>

            <!-- Transactions Card -->
            <div class="bg-gradient-to-br from-gray-800 to-gray-900 p-6 rounded-2xl border border-gray-700/50 shadow-lg relative overflow-hidden group hover:border-purple-500/30 transition-all">
                <div class="absolute top-0 right-0 -mt-4 -mr-4 w-24 h-24 bg-purple-500/10 rounded-full blur-2xl group-hover:bg-purple-500/20 transition-all"></div>
                <div class="absolute top-0 right-0 p-4 opacity-10 group-hover:opacity-20 transition-opacity">
                    <i class="bi bi-receipt text-6xl text-purple-400"></i>
                </div>
                <p class="text-gray-300 text-xs uppercase tracking-wider font-medium relative z-10">Transaksi</p>
                <p class="text-2xl font-bold text-white mt-2 relative z-10">{{ $stats['transactionsTodayCount'] }}</p>
                <div class="mt-2 flex items-center text-xs text-purple-300 relative z-10">
                    <i class="bi bi-ticket-perforated mr-1"></i> Struk Tercetak
                </div>
            </div>

            <!-- Inventory Card -->
            <div class="bg-gradient-to-br from-gray-800 to-gray-900 p-6 rounded-2xl border border-gray-700/50 shadow-lg relative overflow-hidden group hover:border-red-500/30 transition-all">
                <div class="absolute top-0 right-0 -mt-4 -mr-4 w-24 h-24 bg-red-500/10 rounded-full blur-2xl group-hover:bg-red-500/20 transition-all"></div>
                <div class="absolute top-0 right-0 p-4 opacity-10 group-hover:opacity-20 transition-opacity">
                    <i class="bi bi-box-seam text-6xl text-red-400"></i>
                </div>
                <p class="text-gray-300 text-xs uppercase tracking-wider font-medium relative z-10">Stok Menipis</p>
                <p class="text-2xl font-bold text-white mt-2 relative z-10">{{ $stats['lowStockProductsCount'] }} <span class="text-sm font-normal text-gray-400">/ {{ $stats['totalProducts'] }} SKU</span></p>
                <div class="mt-2 flex items-center text-xs text-red-300 relative z-10">
                    <i class="bi bi-exclamation-triangle mr-1"></i> Perlu Restock
                </div>
            </div>
        </div>

        <!-- MAIN CHARTS SECTION -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Sales Trend Chart -->
            <div class="lg:col-span-2 bg-gradient-to-br from-gray-800 to-gray-900 p-6 rounded-2xl border border-gray-700/50 shadow-lg">
                <div class="flex items-center justify-between mb-6">
                    <h3 class="text-white font-bold text-lg">Tren Penjualan</h3>
                    <span class="text-xs text-gray-200 bg-gray-700 px-3 py-1 rounded-full">Grafik Harian</span>
                </div>
                <div class="h-64 w-full">
                    <canvas id="salesChart"></canvas>
                </div>
            </div>

            <!-- Top Products List -->
            <div class="bg-gradient-to-br from-gray-800 to-gray-900 p-6 rounded-2xl border border-gray-700/50 shadow-lg flex flex-col">
                <div class="flex items-center justify-between mb-6">
                    <h3 class="text-white font-bold text-lg">Top 5 Produk</h3>
                    <span class="text-xs text-gray-200 bg-gray-700 px-3 py-1 rounded-full">By Revenue</span>
                </div>
                <div class="flex-1 overflow-y-auto">
                    <div class="space-y-3">
                        @forelse($stats['topSellingProducts'] as $index => $item)
                            <div class="flex items-center justify-between p-3 bg-gray-700/30 rounded-xl hover:bg-gray-700/50 transition-colors group">
                                <div class="flex items-center gap-3">
                                    <div class="w-6 h-6 flex items-center justify-center rounded-full text-xs font-bold text-white shadow-lg {{ $index == 0 ? 'bg-gradient-to-br from-yellow-400 to-yellow-600' : ($index == 1 ? 'bg-gradient-to-br from-gray-300 to-gray-500' : ($index == 2 ? 'bg-gradient-to-br from-orange-400 to-orange-600' : 'bg-gray-700 text-gray-400')) }}">
                                        {{ $index + 1 }}
                                    </div>
                                    <div class="min-w-0">
                                        <p class="text-white text-sm font-medium truncate max-w-[150px] group-hover:text-blue-400 transition-colors" title="{{ $item->product->name ?? 'Unknown' }}">
                                            {{ $item->product->name ?? 'Unknown' }}
                                        </p>
                                        <p class="text-gray-300 text-xs mt-0.5">
                                            {{ number_format($item->total_sold ?? 0, 0, ',', '.') }} Terjual
                                        </p>
                                    </div>
                                </div>
                                <p class="text-emerald-300 font-bold text-sm whitespace-nowrap">
                                    Rp {{ number_format($item->total_sales, 0, ',', '.') }}
                                </p>
                            </div>
                        @empty
                            <div class="text-center py-8 text-gray-400 text-sm">
                                Belum ada data penjualan
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>

        <!-- INVENTORY & ALERTS SECTION -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Inventory Status -->
            <div class="bg-gradient-to-br from-gray-800 to-gray-900 p-6 rounded-2xl border border-gray-700/50 shadow-lg">
                <h3 class="text-white font-bold text-lg mb-6">Status Inventaris</h3>
                <div class="flex items-center justify-center h-48 relative">
                    <canvas id="inventoryChart"></canvas>
                </div>
                <div class="mt-6 grid grid-cols-2 gap-4 text-center">
                    <div class="p-3 bg-gray-700/30 rounded-xl border border-gray-700/50">
                        <p class="text-xs text-gray-300">Stok Aman</p>
                        <p class="text-lg font-bold text-green-400">{{ $stats['totalProducts'] - $stats['lowStockProductsCount'] }}</p>
                    </div>
                    <div class="p-3 bg-gray-700/30 rounded-xl border border-gray-700/50">
                        <p class="text-xs text-gray-300">Stok Menipis</p>
                        <p class="text-lg font-bold text-red-400">{{ $stats['lowStockProductsCount'] }}</p>
                    </div>
                </div>
            </div>

            <!-- Low Stock List -->
            <div class="lg:col-span-2 bg-gradient-to-br from-gray-800 to-gray-900 rounded-2xl border border-gray-700/50 shadow-lg overflow-hidden flex flex-col">
                <div class="p-6 border-b border-gray-700 flex justify-between items-center">
                    <h3 class="text-white font-bold text-lg">Peringatan Stok Menipis</h3>
                    <span class="text-xs bg-red-500/20 text-red-200 px-3 py-1 rounded-full border border-red-500/30 animate-pulse">Segera Restock</span>
                </div>
                <div class="flex-1 overflow-y-auto max-h-[300px]">
                    <table class="w-full text-left">
                        <thead class="bg-gray-900/50 text-gray-300 text-xs uppercase">
                            <tr>
                                <th class="px-6 py-3 font-medium">Produk</th>
                                <th class="px-6 py-3 font-medium">Sisa Stok</th>
                                <th class="px-6 py-3 font-medium">Status</th>
                                <th class="px-6 py-3 font-medium text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-700/50">
                            @forelse($stats['lowStockProductsList'] as $product)
                                <tr class="hover:bg-gray-700/30 transition-colors">
                                    <td class="px-6 py-4">
                                        <p class="text-white text-sm font-medium">{{ $product->name }}</p>
                                        <p class="text-gray-500 text-xs">ID: {{ $product->id }}</p>
                                    </td>
                                    <td class="px-6 py-4">
                                        <span class="text-red-400 font-bold text-sm">{{ $product->stock }} Unit</span>
                                    </td>
                                    <td class="px-6 py-4">
                                        <div class="w-24 h-1.5 bg-gray-700 rounded-full overflow-hidden">
                                            <div class="h-full bg-red-500" style="width: {{ min(($product->stock / 10) * 100, 100) }}%"></div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 text-right">
                                        <button onclick="showRestockModal('{{ $product->id }}', '{{ $product->name }}')" class="text-xs bg-gray-700 hover:bg-gray-600 text-white px-3 py-1.5 rounded-lg transition-colors border border-gray-600">
                                            Restock
                                        </button>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="px-6 py-8 text-center text-gray-400 text-sm">
                                        <i class="bi bi-check-circle text-2xl mb-2 block text-green-500/50"></i>
                                        Semua stok aman terkendali
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        function toggleCustomDate() {
            const period = document.getElementById('period').value;
            const customDateRange = document.getElementById('customDateRange');
            if (period === 'custom') {
                customDateRange.style.display = 'flex';
            } else {
                customDateRange.style.display = 'none';
            }
        }

        // --- 1. SALES CHART (Line) ---
        const ctxSales = document.getElementById('salesChart').getContext('2d');
        const salesData = {!! $stats['salesChartData'] !!};
        
        const gradientSales = ctxSales.createLinearGradient(0, 0, 0, 400);
        gradientSales.addColorStop(0, 'rgba(59, 130, 246, 0.5)');
        gradientSales.addColorStop(1, 'rgba(59, 130, 246, 0.0)');

        new Chart(ctxSales, {
            type: 'line',
            data: {
                labels: salesData.labels,
                datasets: [{
                    label: 'Penjualan',
                    data: salesData.values,
                    borderColor: '#3b82f6',
                    backgroundColor: gradientSales,
                    borderWidth: 2,
                    tension: 0.4,
                    fill: true,
                    pointRadius: 0,
                    pointHoverRadius: 6,
                    pointBackgroundColor: '#3b82f6',
                    pointBorderColor: '#fff',
                    pointBorderWidth: 2
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        mode: 'index',
                        intersect: false,
                        backgroundColor: 'rgba(17, 24, 39, 0.9)',
                        titleColor: '#9ca3af',
                        bodyColor: '#fff',
                        borderColor: 'rgba(75, 85, 99, 0.5)',
                        borderWidth: 1,
                        callbacks: {
                            label: function(context) {
                                return 'Rp ' + new Intl.NumberFormat('id-ID').format(context.raw);
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: { color: 'rgba(255, 255, 255, 0.05)', drawBorder: false },
                        ticks: { color: '#d1d5db', font: { size: 10 }, callback: function(value) {
                            if(value >= 1000000) return (value/1000000) + 'jt';
                            if(value >= 1000) return (value/1000) + 'rb';
                            return value;
                        }}
                    },
                    x: {
                        grid: { display: false },
                        ticks: { color: '#d1d5db', font: { size: 10 }, maxRotation: 0 }
                    }
                },
                interaction: { mode: 'nearest', axis: 'x', intersect: false }
            }
        });

        // --- 2. PERFORMANCE CHART (Bar) ---
        // Chart removed as per request, replaced with list.
        /*
        const ctxPerf = document.getElementById('performanceChart').getContext('2d');
        const topProducts = {!! json_encode($stats['topSellingProducts']) !!};
        const productLabels = topProducts.map(item => item.product ? item.product.name.substring(0, 15) + '...' : 'Unknown');
        const productRevenue = topProducts.map(item => item.total_sales);

        new Chart(ctxPerf, {
            type: 'bar',
            data: {
                labels: productLabels,
                datasets: [{
                    label: 'Revenue',
                    data: productRevenue,
                    backgroundColor: '#10b981',
                    borderRadius: 4,
                    barThickness: 20
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        backgroundColor: 'rgba(17, 24, 39, 0.9)',
                        callbacks: {
                            label: function(context) {
                                return 'Rp ' + new Intl.NumberFormat('id-ID').format(context.raw);
                            }
                        }
                    }
                },
                scales: {
                    y: { display: false },
                    x: { 
                        grid: { display: false },
                        ticks: { color: '#9ca3af', font: { size: 9 } }
                    }
                }
            }
        });
        */

        // --- 3. INVENTORY CHART (Doughnut) ---
        const ctxInv = document.getElementById('inventoryChart').getContext('2d');
        const totalProducts = {{ $stats['totalProducts'] }};
        const lowStock = {{ $stats['lowStockProductsCount'] }};
        const safeStock = totalProducts - lowStock;

        new Chart(ctxInv, {
            type: 'doughnut',
            data: {
                labels: ['Aman', 'Menipis'],
                datasets: [{
                    data: [safeStock, lowStock],
                    backgroundColor: ['#22c55e', '#ef4444'],
                    borderWidth: 0,
                    hoverOffset: 4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '70%',
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        backgroundColor: 'rgba(17, 24, 39, 0.9)',
                        callbacks: {
                            label: function(context) {
                                return context.label + ': ' + context.raw + ' Item';
                            }
                        }
                    }
                }
            }
        });

        function showRestockModal(id, name) {
            alert('Fitur Restock untuk ' + name + ' (ID: ' + id + ') akan diarahkan ke modul Pembelian.');
        }
    </script>
</x-app-layout>
