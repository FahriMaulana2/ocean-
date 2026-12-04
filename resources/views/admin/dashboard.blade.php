@extends('admin.layout')

@section('title', 'Dashboard Admin')
@section('page-title', 'Dashboard')
@section('page-subtitle', 'Ringkasan dan statistik bisnis Anda')

@section('content')
<div class="space-y-6">
    
    @php
    // Empty data - start from zero
    $totalOrders = 0;
    $totalRevenue = '0.0';
    $activeCustomers = 0;
    $productsSold = 0;
    $newOrdersToday = 0;
    
    // Zero growth
    $orderGrowth = 0;
    $revenueGrowth = 0;
    $customerGrowth = 0;
    $productGrowth = 0;
    @endphp
    
    <!-- Statistics Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <!-- Total Pesanan -->
        <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-200 hover:shadow-md transition-shadow">
            <div class="flex items-center justify-between mb-4">
                <div class="bg-blue-100 rounded-lg p-3">
                    <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path>
                    </svg>
                </div>
                <span class="text-sm font-medium text-green-600 bg-green-50 px-2 py-1 rounded">+{{ $orderGrowth }}%</span>
            </div>
            <h3 class="text-2xl font-bold text-gray-800">{{ $totalOrders }}</h3>
            <p class="text-sm text-gray-500 mt-1">Total Pesanan</p>
            <div class="mt-4 flex items-center text-xs text-gray-500">
                <span class="text-gray-600 font-medium mr-1">↑ 0</span> dari bulan lalu
            </div>
        </div>

        <!-- Total Pendapatan -->
        <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-200 hover:shadow-md transition-shadow">
            <div class="flex items-center justify-between mb-4">
                <div class="bg-green-100 rounded-lg p-3">
                    <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
                <span class="text-sm font-medium text-green-600 bg-green-50 px-2 py-1 rounded">+{{ $revenueGrowth }}%</span>
            </div>
            <h3 class="text-2xl font-bold text-gray-800">Rp {{ $totalRevenue }}M</h3>
            <p class="text-sm text-gray-500 mt-1">Total Pendapatan</p>
            <div class="mt-4 flex items-center text-xs text-gray-500">
                <span class="text-gray-600 font-medium mr-1">↑ Rp 0M</span> dari bulan lalu
            </div>
        </div>

        <!-- Pelanggan Aktif -->
        <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-200 hover:shadow-md transition-shadow">
            <div class="flex items-center justify-between mb-4">
                <div class="bg-purple-100 rounded-lg p-3">
                    <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                    </svg>
                </div>
                <span class="text-sm font-medium text-green-600 bg-green-50 px-2 py-1 rounded">+{{ $customerGrowth }}%</span>
            </div>
            <h3 class="text-2xl font-bold text-gray-800">{{ number_format($activeCustomers) }}</h3>
            <p class="text-sm text-gray-500 mt-1">Pelanggan Aktif</p>
            <div class="mt-4 flex items-center text-xs text-gray-500">
                <span class="text-gray-600 font-medium mr-1">↑ 0</span> dari bulan lalu
            </div>
        </div>

        <!-- Produk Terjual -->
        <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-200 hover:shadow-md transition-shadow">
            <div class="flex items-center justify-between mb-4">
                <div class="bg-orange-100 rounded-lg p-3">
                    <svg class="w-6 h-6 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                    </svg>
                </div>
                <span class="text-sm font-medium text-green-600 bg-green-50 px-2 py-1 rounded">+{{ $productGrowth }}%</span>
            </div>
            <h3 class="text-2xl font-bold text-gray-800">{{ number_format($productsSold) }}</h3>
            <p class="text-sm text-gray-500 mt-1">Buku Terjual</p>
            <div class="mt-4 flex items-center text-xs text-gray-500">
                <span class="text-gray-600 font-medium mr-1">↑ 0</span> dari bulan lalu
            </div>
        </div>
    </div>

    @php
    // Empty chart data
    $chartHeights = [0, 0, 0, 0, 0, 0, 0];
    $days = ['Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab', 'Min'];
    
    // Empty order status data
    $pendingOrders = 0;
    $processingOrders = 0;
    $shippingOrders = 0;
    $completedOrders = 0;
    $totalStatusOrders = 1; // prevent division by zero
    
    $pendingPercent = 0;
    $processingPercent = 0;
    $shippingPercent = 0;
    $completedPercent = 0;
    @endphp

    <!-- Charts Row -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Grafik Penjualan -->
        <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-200">
            <div class="flex items-center justify-between mb-6">
                <div>
                    <h3 class="text-lg font-bold text-gray-800">Grafik Penjualan</h3>
                    <p class="text-sm text-gray-500">Penjualan 7 hari terakhir</p>
                </div>
                <select class="text-sm border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-teal-500 focus:border-transparent outline-none">
                    <option>7 Hari</option>
                    <option>30 Hari</option>
                    <option>3 Bulan</option>
                    <option>1 Tahun</option>
                </select>
            </div>
            
            <!-- Simple Bar Chart -->
            <div class="flex items-end justify-between h-48 gap-2">
                @foreach($chartHeights as $index => $height)
                <div class="flex flex-col items-center flex-1">
                    <div class="w-full bg-gradient-to-t from-teal-600 to-teal-400 rounded-t-lg hover:from-teal-700 hover:to-teal-500 transition-all cursor-pointer" style="height: {{ $height }}%"></div>
                    <span class="text-xs text-gray-500 mt-2">{{ $days[$index] }}</span>
                </div>
                @endforeach
            </div>
        </div>

        <!-- Status Pesanan -->
        <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-200">
            <div class="flex items-center justify-between mb-6">
                <div>
                    <h3 class="text-lg font-bold text-gray-800">Status Pesanan</h3>
                    <p class="text-sm text-gray-500">Distribusi pesanan saat ini</p>
                </div>
            </div>

            <div class="space-y-4">
                <!-- Pending -->
                <div>
                    <div class="flex items-center justify-between mb-2">
                        <span class="text-sm font-medium text-gray-700">Menunggu Konfirmasi</span>
                        <span class="text-sm font-bold text-gray-800">{{ $pendingOrders }}</span>
                    </div>
                    <div class="w-full bg-gray-200 rounded-full h-2">
                        <div class="bg-yellow-500 h-2 rounded-full" style="width: {{ $pendingPercent }}%"></div>
                    </div>
                </div>

                <!-- Processing -->
                <div>
                    <div class="flex items-center justify-between mb-2">
                        <span class="text-sm font-medium text-gray-700">Sedang Diproses</span>
                        <span class="text-sm font-bold text-gray-800">{{ $processingOrders }}</span>
                    </div>
                    <div class="w-full bg-gray-200 rounded-full h-2">
                        <div class="bg-blue-500 h-2 rounded-full" style="width: {{ $processingPercent }}%"></div>
                    </div>
                </div>

                <!-- Shipping -->
                <div>
                    <div class="flex items-center justify-between mb-2">
                        <span class="text-sm font-medium text-gray-700">Dalam Pengiriman</span>
                        <span class="text-sm font-bold text-gray-800">{{ $shippingOrders }}</span>
                    </div>
                    <div class="w-full bg-gray-200 rounded-full h-2">
                        <div class="bg-purple-500 h-2 rounded-full" style="width: {{ $shippingPercent }}%"></div>
                    </div>
                </div>

                <!-- Completed -->
                <div>
                    <div class="flex items-center justify-between mb-2">
                        <span class="text-sm font-medium text-gray-700">Selesai</span>
                        <span class="text-sm font-bold text-gray-800">{{ $completedOrders }}</span>
                    </div>
                    <div class="w-full bg-gray-200 rounded-full h-2">
                        <div class="bg-green-500 h-2 rounded-full" style="width: {{ $completedPercent }}%"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @php
    // Empty data - no orders
    $recentOrders = [];
    
    // Empty top products
    $topProducts = [];
    @endphp

    <!-- Recent Orders & Top Products -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Pesanan Terbaru -->
        <div class="lg:col-span-2 bg-white rounded-xl shadow-sm border border-gray-200">
            <div class="p-6 border-b border-gray-200">
                <div class="flex items-center justify-between">
                    <div>
                        <h3 class="text-lg font-bold text-gray-800">Pesanan Terbaru</h3>
                        <p class="text-sm text-gray-500">{{ $newOrdersToday }} pesanan baru hari ini</p>
                    </div>
                    <a href="/admin/orders" class="text-sm text-teal-600 hover:text-teal-700 font-medium">Lihat Semua →</a>
                </div>
            </div>
            
            <!-- Empty State -->
            <div class="p-12 text-center">
                <div class="inline-flex items-center justify-center w-16 h-16 bg-gray-100 rounded-full mb-4">
                    <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path>
                    </svg>
                </div>
                <h3 class="text-lg font-semibold text-gray-800 mb-2">Belum Ada Pesanan</h3>
                <p class="text-sm text-gray-500 mb-6">Pesanan baru akan muncul di sini</p>
                <button class="px-4 py-2 bg-teal-600 hover:bg-teal-700 text-white rounded-lg font-medium transition-colors">
                    Tambah Pesanan
                </button>
            </div>
        </div>

        <!-- Top Products -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200">
            <div class="p-6 border-b border-gray-200">
                <h3 class="text-lg font-bold text-gray-800">Produk Terlaris</h3>
                <p class="text-sm text-gray-500">Bulan ini</p>
            </div>
            
            <!-- Empty State -->
            <div class="p-12 text-center">
                <div class="inline-flex items-center justify-center w-16 h-16 bg-gray-100 rounded-full mb-4">
                    <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                    </svg>
                </div>
                <h3 class="text-sm font-semibold text-gray-800 mb-1">Belum Ada Data</h3>
                <p class="text-xs text-gray-500">Produk terlaris akan muncul di sini</p>
            </div>
        </div>
    </div>

</div>
@endsection
