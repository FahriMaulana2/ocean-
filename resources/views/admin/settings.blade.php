@extends('admin.layout')

@section('title', 'Pengaturan')
@section('page-title', 'Pengaturan')
@section('page-subtitle', 'Kelola konfigurasi sistem dan preferensi')

@section('content')
<div class="space-y-6">
    
    <!-- Settings Tabs -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-200">
        <div class="border-b border-gray-200">
            <nav class="flex gap-8 px-6" aria-label="Tabs">
                <button class="py-4 px-1 border-b-2 border-teal-600 font-medium text-sm text-teal-600">
                    Umum
                </button>
                <button class="py-4 px-1 border-b-2 border-transparent font-medium text-sm text-gray-500 hover:text-gray-700 hover:border-gray-300">
                    Pembayaran
                </button>
                <button class="py-4 px-1 border-b-2 border-transparent font-medium text-sm text-gray-500 hover:text-gray-700 hover:border-gray-300">
                    Pengiriman
                </button>
                <button class="py-4 px-1 border-b-2 border-transparent font-medium text-sm text-gray-500 hover:text-gray-700 hover:border-gray-300">
                    Notifikasi
                </button>
                <button class="py-4 px-1 border-b-2 border-transparent font-medium text-sm text-gray-500 hover:text-gray-700 hover:border-gray-300">
                    Keamanan
                </button>
            </nav>
        </div>
    </div>

    <form class="space-y-6">
        
        <!-- Store Information -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
            <h3 class="text-lg font-bold text-gray-800 mb-6">Informasi Toko</h3>
            
            <div class="space-y-5">
                <div class="grid grid-cols-2 gap-5">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Nama Toko</label>
                        <input type="text" value="Percetakan Yasin & Tahlil" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-teal-500 focus:border-transparent outline-none">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Email Toko</label>
                        <input type="email" value="info@yasintahlil.com" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-teal-500 focus:border-transparent outline-none">
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-5">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Nomor Telepon</label>
                        <input type="tel" value="0812-3456-7890" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-teal-500 focus:border-transparent outline-none">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">WhatsApp</label>
                        <input type="tel" value="6281234567890" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-teal-500 focus:border-transparent outline-none">
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Alamat</label>
                    <textarea rows="3" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-teal-500 focus:border-transparent outline-none">Jl. Percetakan No. 123, Surabaya, Jawa Timur 60123</textarea>
                </div>
            </div>
        </div>

        <!-- Business Hours -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
            <h3 class="text-lg font-bold text-gray-800 mb-6">Jam Operasional</h3>
            
            <div class="space-y-4">
                <div class="grid grid-cols-3 gap-4 items-center">
                    <div class="flex items-center gap-2">
                        <input type="checkbox" checked class="rounded border-gray-300 text-teal-600 focus:ring-teal-500">
                        <label class="text-sm font-medium text-gray-700">Senin - Jumat</label>
                    </div>
                    <input type="time" value="08:00" class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-teal-500 focus:border-transparent outline-none">
                    <input type="time" value="17:00" class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-teal-500 focus:border-transparent outline-none">
                </div>

                <div class="grid grid-cols-3 gap-4 items-center">
                    <div class="flex items-center gap-2">
                        <input type="checkbox" checked class="rounded border-gray-300 text-teal-600 focus:ring-teal-500">
                        <label class="text-sm font-medium text-gray-700">Sabtu</label>
                    </div>
                    <input type="time" value="08:00" class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-teal-500 focus:border-transparent outline-none">
                    <input type="time" value="13:00" class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-teal-500 focus:border-transparent outline-none">
                </div>

                <div class="grid grid-cols-3 gap-4 items-center">
                    <div class="flex items-center gap-2">
                        <input type="checkbox" class="rounded border-gray-300 text-teal-600 focus:ring-teal-500">
                        <label class="text-sm font-medium text-gray-700">Minggu</label>
                    </div>
                    <input type="time" value="08:00" disabled class="px-4 py-2 border border-gray-300 rounded-lg bg-gray-50 outline-none">
                    <input type="time" value="17:00" disabled class="px-4 py-2 border border-gray-300 rounded-lg bg-gray-50 outline-none">
                </div>
            </div>
        </div>

        <!-- Order Settings -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
            <h3 class="text-lg font-bold text-gray-800 mb-6">Pengaturan Pesanan</h3>
            
            <div class="space-y-5">
                <div class="grid grid-cols-2 gap-5">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Minimum Order (pcs)</label>
                        <input type="number" value="30" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-teal-500 focus:border-transparent outline-none">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Waktu Produksi (hari)</label>
                        <input type="number" value="5" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-teal-500 focus:border-transparent outline-none">
                    </div>
                </div>

                <div>
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="checkbox" checked class="rounded border-gray-300 text-teal-600 focus:ring-teal-500">
                        <span class="text-sm font-medium text-gray-700">Aktifkan auto-approve pesanan</span>
                    </label>
                    <p class="text-xs text-gray-500 mt-1 ml-6">Pesanan akan otomatis disetujui setelah pembayaran dikonfirmasi</p>
                </div>

                <div>
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="checkbox" checked class="rounded border-gray-300 text-teal-600 focus:ring-teal-500">
                        <span class="text-sm font-medium text-gray-700">Kirim notifikasi ke pelanggan</span>
                    </label>
                    <p class="text-xs text-gray-500 mt-1 ml-6">Email dan WhatsApp otomatis untuk update status pesanan</p>
                </div>
            </div>
        </div>

        <!-- Currency & Pricing -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
            <h3 class="text-lg font-bold text-gray-800 mb-6">Mata Uang & Harga</h3>
            
            <div class="space-y-5">
                <div class="grid grid-cols-2 gap-5">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Mata Uang</label>
                        <select class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-teal-500 focus:border-transparent outline-none">
                            <option value="IDR">IDR - Rupiah Indonesia</option>
                            <option value="USD">USD - US Dollar</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Format Harga</label>
                        <select class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-teal-500 focus:border-transparent outline-none">
                            <option>Rp 1.000.000</option>
                            <option>Rp 1,000,000</option>
                            <option>IDR 1.000.000</option>
                        </select>
                    </div>
                </div>

                <div>
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="checkbox" class="rounded border-gray-300 text-teal-600 focus:ring-teal-500">
                        <span class="text-sm font-medium text-gray-700">Tampilkan harga dengan pajak</span>
                    </label>
                </div>
            </div>
        </div>

        <!-- Social Media -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
            <h3 class="text-lg font-bold text-gray-800 mb-6">Media Sosial</h3>
            
            <div class="space-y-4">
                <div class="grid grid-cols-2 gap-5">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Facebook</label>
                        <input type="url" placeholder="https://facebook.com/yasintahlil" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-teal-500 focus:border-transparent outline-none">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Instagram</label>
                        <input type="url" placeholder="https://instagram.com/yasintahlil" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-teal-500 focus:border-transparent outline-none">
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-5">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Twitter</label>
                        <input type="url" placeholder="https://twitter.com/yasintahlil" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-teal-500 focus:border-transparent outline-none">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">TikTok</label>
                        <input type="url" placeholder="https://tiktok.com/@yasintahlil" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-teal-500 focus:border-transparent outline-none">
                    </div>
                </div>
            </div>
        </div>

        <!-- Save Button -->
        <div class="flex items-center justify-end gap-3 bg-white rounded-xl shadow-sm border border-gray-200 p-6">
            <button type="button" class="px-6 py-2 border border-gray-300 rounded-lg font-medium text-gray-700 hover:bg-gray-50 transition-colors">
                Reset
            </button>
            <button type="submit" class="px-6 py-2 bg-teal-600 hover:bg-teal-700 text-white rounded-lg font-medium transition-colors">
                Simpan Perubahan
            </button>
        </div>

    </form>

</div>
@endsection
