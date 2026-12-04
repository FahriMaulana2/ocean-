@extends('admin.layout')

@section('title', 'Detail Pesanan #342')
@section('page-title', 'Detail Pesanan #342')
@section('page-subtitle', 'Informasi lengkap pesanan')

@section('content')
<div class="space-y-6">
    
    <!-- Back Button & Actions -->
    <div class="flex items-center justify-between">
        <a href="/admin/orders" class="inline-flex items-center gap-2 text-gray-600 hover:text-gray-900 font-medium">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
            </svg>
            Kembali ke Daftar Pesanan
        </a>
        <div class="flex gap-2">
            <button class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg font-medium transition-colors flex items-center gap-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path>
                </svg>
                Cetak Invoice
            </button>
            <button class="px-4 py-2 bg-teal-600 hover:bg-teal-700 text-white rounded-lg font-medium transition-colors flex items-center gap-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                </svg>
                Update Status
            </button>
        </div>
    </div>

    <!-- Main Content Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        
        <!-- Left Column -->
        <div class="lg:col-span-2 space-y-6">
            
            <!-- Order Items -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-200">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h3 class="text-lg font-bold text-gray-800">Item Pesanan</h3>
                </div>
                <div class="p-6 space-y-4">
                    <!-- Item -->
                    <div class="flex items-start gap-4 pb-4 border-b border-gray-200">
                        <div class="w-20 h-28 bg-gradient-to-br from-teal-100 to-teal-200 rounded-lg flex items-center justify-center flex-shrink-0">
                            <svg class="w-10 h-10 text-teal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                            </svg>
                        </div>
                        <div class="flex-1">
                            <h4 class="font-semibold text-gray-800 mb-1">Buku Yasin & Tahlil 128 Halaman</h4>
                            <div class="space-y-1 text-sm text-gray-600 mb-3">
                                <p>• Desain Cover: Floral Islami</p>
                                <p>• Jenis: Hardcover</p>
                                <p>• Kertas: HVS 70gr</p>
                                <p>• Include: Arab + Latin + Terjemahan</p>
                            </div>
                            <div class="flex items-center gap-4">
                                <span class="text-sm text-gray-600">Jumlah: <span class="font-semibold">50 pcs</span></span>
                                <span class="text-sm text-gray-600">Harga: <span class="font-semibold">Rp 7.000/pcs</span></span>
                            </div>
                        </div>
                        <div class="text-right">
                            <p class="font-bold text-gray-800">Rp 350.000</p>
                        </div>
                    </div>

                    <!-- Customization Details -->
                    <div class="bg-blue-50 rounded-lg p-4">
                        <h5 class="font-semibold text-gray-800 mb-3 flex items-center gap-2">
                            <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                            </svg>
                            Kustomisasi
                        </h5>
                        <div class="grid grid-cols-2 gap-4 text-sm">
                            <div>
                                <p class="text-gray-600 mb-1">Nama Almarhum/ah:</p>
                                <p class="font-semibold text-gray-800">H. Abdullah bin Muhammad</p>
                            </div>
                            <div>
                                <p class="text-gray-600 mb-1">Tanggal Lahir/Wafat:</p>
                                <p class="font-semibold text-gray-800">1 Jan 1950 - 15 Nov 2026</p>
                            </div>
                            <div>
                                <p class="text-gray-600 mb-1">Acara:</p>
                                <p class="font-semibold text-gray-800">Haul 40 Hari</p>
                            </div>
                            <div>
                                <p class="text-gray-600 mb-1">Foto:</p>
                                <a href="#" class="text-teal-600 hover:text-teal-700 font-semibold">Lihat Foto →</a>
                            </div>
                        </div>
                    </div>

                    <!-- Pricing Breakdown -->
                    <div class="border-t border-gray-200 pt-4 space-y-2">
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-600">Subtotal:</span>
                            <span class="font-semibold text-gray-800">Rp 350.000</span>
                        </div>
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-600">Biaya Design:</span>
                            <span class="font-semibold text-gray-800">Gratis</span>
                        </div>
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-600">Ongkir (JNE REG):</span>
                            <span class="font-semibold text-gray-800">Rp 25.000</span>
                        </div>
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-600">Diskon:</span>
                            <span class="font-semibold text-red-600">- Rp 15.000</span>
                        </div>
                        <div class="flex justify-between text-lg font-bold border-t border-gray-200 pt-2">
                            <span class="text-gray-800">Total:</span>
                            <span class="text-teal-600">Rp 360.000</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Order Timeline -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-200">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h3 class="text-lg font-bold text-gray-800">Riwayat Pesanan</h3>
                </div>
                <div class="p-6">
                    <div class="relative space-y-6">
                        <!-- Timeline Line -->
                        <div class="absolute left-4 top-6 bottom-0 w-0.5 bg-gray-200"></div>

                        <!-- Timeline Item -->
                        <div class="relative flex gap-4">
                            <div class="w-8 h-8 bg-green-500 rounded-full flex items-center justify-center flex-shrink-0 z-10">
                                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                </svg>
                            </div>
                            <div class="flex-1 pb-6">
                                <div class="flex items-center justify-between mb-1">
                                    <h4 class="font-semibold text-gray-800">Pesanan Sedang Diproses</h4>
                                    <span class="text-xs text-gray-500">2 jam lalu</span>
                                </div>
                                <p class="text-sm text-gray-600">Pesanan Anda sedang dikerjakan oleh tim produksi</p>
                                <p class="text-xs text-gray-500 mt-1">02 Des 2026, 14:30 WIB</p>
                            </div>
                        </div>

                        <!-- Timeline Item -->
                        <div class="relative flex gap-4">
                            <div class="w-8 h-8 bg-green-500 rounded-full flex items-center justify-center flex-shrink-0 z-10">
                                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                </svg>
                            </div>
                            <div class="flex-1 pb-6">
                                <div class="flex items-center justify-between mb-1">
                                    <h4 class="font-semibold text-gray-800">Desain Disetujui</h4>
                                    <span class="text-xs text-gray-500">5 jam lalu</span>
                                </div>
                                <p class="text-sm text-gray-600">Pelanggan menyetujui desain cover</p>
                                <p class="text-xs text-gray-500 mt-1">02 Des 2026, 11:00 WIB</p>
                            </div>
                        </div>

                        <!-- Timeline Item -->
                        <div class="relative flex gap-4">
                            <div class="w-8 h-8 bg-green-500 rounded-full flex items-center justify-center flex-shrink-0 z-10">
                                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                </svg>
                            </div>
                            <div class="flex-1 pb-6">
                                <div class="flex items-center justify-between mb-1">
                                    <h4 class="font-semibold text-gray-800">Pembayaran Diterima</h4>
                                    <span class="text-xs text-gray-500">6 jam lalu</span>
                                </div>
                                <p class="text-sm text-gray-600">Transfer Bank BCA - Rp 360.000</p>
                                <p class="text-xs text-gray-500 mt-1">02 Des 2026, 10:00 WIB</p>
                            </div>
                        </div>

                        <!-- Timeline Item -->
                        <div class="relative flex gap-4">
                            <div class="w-8 h-8 bg-green-500 rounded-full flex items-center justify-center flex-shrink-0 z-10">
                                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                </svg>
                            </div>
                            <div class="flex-1">
                                <div class="flex items-center justify-between mb-1">
                                    <h4 class="font-semibold text-gray-800">Pesanan Dibuat</h4>
                                    <span class="text-xs text-gray-500">7 jam lalu</span>
                                </div>
                                <p class="text-sm text-gray-600">Pesanan #342 telah dibuat</p>
                                <p class="text-xs text-gray-500 mt-1">02 Des 2026, 09:00 WIB</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>

        <!-- Right Column -->
        <div class="space-y-6">
            
            <!-- Order Status -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                <h3 class="text-lg font-bold text-gray-800 mb-4">Status Pesanan</h3>
                <div class="mb-4">
                    <select class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-teal-500 focus:border-transparent outline-none">
                        <option>Pending</option>
                        <option selected>Diproses</option>
                        <option>Dikirim</option>
                        <option>Selesai</option>
                        <option>Dibatalkan</option>
                    </select>
                </div>
                <button class="w-full px-4 py-2 bg-teal-600 hover:bg-teal-700 text-white rounded-lg font-medium transition-colors">
                    Update Status
                </button>
            </div>

            <!-- Customer Info -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                <h3 class="text-lg font-bold text-gray-800 mb-4">Informasi Pelanggan</h3>
                <div class="flex items-center gap-3 mb-4">
                    <div class="w-12 h-12 bg-gradient-to-br from-blue-500 to-blue-700 rounded-full flex items-center justify-center text-white font-bold">
                        AB
                    </div>
                    <div>
                        <p class="font-semibold text-gray-800">Ahmad Budiman</p>
                        <p class="text-sm text-gray-500">Pelanggan Baru</p>
                    </div>
                </div>
                <div class="space-y-3 text-sm">
                    <div class="flex items-start gap-2">
                        <svg class="w-5 h-5 text-gray-400 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                        </svg>
                        <span class="text-gray-700">ahmad.budiman@email.com</span>
                    </div>
                    <div class="flex items-start gap-2">
                        <svg class="w-5 h-5 text-gray-400 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path>
                        </svg>
                        <span class="text-gray-700">081234567890</span>
                    </div>
                    <div class="flex items-start gap-2">
                        <svg class="w-5 h-5 text-gray-400 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                        </svg>
                        <span class="text-gray-700">Jl. Merdeka No. 123, Surabaya, Jawa Timur 60123</span>
                    </div>
                </div>
                <div class="mt-4 pt-4 border-t border-gray-200">
                    <a href="/admin/customers/1" class="text-sm text-teal-600 hover:text-teal-700 font-medium">
                        Lihat Profil Lengkap →
                    </a>
                </div>
            </div>

            <!-- Payment Info -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                <h3 class="text-lg font-bold text-gray-800 mb-4">Informasi Pembayaran</h3>
                <div class="space-y-3 text-sm">
                    <div class="flex justify-between">
                        <span class="text-gray-600">Metode:</span>
                        <span class="font-semibold text-gray-800">Transfer Bank</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-600">Bank:</span>
                        <span class="font-semibold text-gray-800">BCA</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-600">Status:</span>
                        <span class="inline-flex items-center gap-1 px-2 py-1 bg-green-100 text-green-700 text-xs font-medium rounded">
                            <span class="w-2 h-2 bg-green-500 rounded-full"></span>
                            Lunas
                        </span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-600">Tanggal:</span>
                        <span class="font-semibold text-gray-800">02 Des 2026</span>
                    </div>
                </div>
            </div>

            <!-- Shipping Info -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                <h3 class="text-lg font-bold text-gray-800 mb-4">Informasi Pengiriman</h3>
                <div class="space-y-3 text-sm">
                    <div class="flex justify-between">
                        <span class="text-gray-600">Kurir:</span>
                        <span class="font-semibold text-gray-800">JNE REG</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-600">Resi:</span>
                        <span class="font-semibold text-teal-600">-</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-600">Estimasi:</span>
                        <span class="font-semibold text-gray-800">3-5 hari</span>
                    </div>
                </div>
                <button class="w-full mt-4 px-4 py-2 bg-blue-50 hover:bg-blue-100 text-blue-700 rounded-lg font-medium transition-colors text-sm">
                    Input Nomor Resi
                </button>
            </div>

            <!-- Notes -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                <h3 class="text-lg font-bold text-gray-800 mb-4">Catatan Pesanan</h3>
                <textarea rows="4" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-teal-500 focus:border-transparent outline-none text-sm" placeholder="Tambahkan catatan internal..."></textarea>
                <button class="w-full mt-3 px-4 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-lg font-medium transition-colors text-sm">
                    Simpan Catatan
                </button>
            </div>

        </div>

    </div>

</div>
@endsection
