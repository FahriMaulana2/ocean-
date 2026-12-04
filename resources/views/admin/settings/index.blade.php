@extends('admin.layout')

@section('title', 'Pengaturan Website')
@section('page-title', 'Pengaturan Website')
@section('page-subtitle', 'Kelola konten landing page')

@section('content')
<div class="max-w-5xl">
    
    <!-- Success/Error Messages -->
    @if(session('success'))
    <div class="mb-6 bg-green-50 border-l-4 border-green-500 p-4 rounded-lg flex items-start gap-3">
        <svg class="w-6 h-6 text-green-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
        </svg>
        <div>
            <h3 class="font-semibold text-green-800">Berhasil!</h3>
            <p class="text-green-700 text-sm">{{ session('success') }}</p>
        </div>
    </div>
    @endif

    <form action="{{ route('admin.settings.update') }}" method="POST" class="space-y-6">
        @csrf

        <!-- Hero Section Settings -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
            <h2 class="text-lg font-bold text-gray-800 mb-6 flex items-center gap-2">
                <svg class="w-5 h-5 text-teal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
                </svg>
                Hero Section (Bagian Atas)
            </h2>

            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Badge Text</label>
                    <input type="text" name="hero_badge" value="{{ $settings['hero_badge'] ?? '' }}" 
                        class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:border-teal-500 focus:ring-2 focus:ring-teal-200 outline-none"
                        placeholder="PERCETAKAN YASIN & TAHLIL">
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Judul Utama</label>
                    <input type="text" name="hero_title" value="{{ $settings['hero_title'] ?? '' }}" 
                        class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:border-teal-500 focus:ring-2 focus:ring-teal-200 outline-none"
                        placeholder="Buku Yasin & Tahlil Eksklusif">
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Subtitle</label>
                    <input type="text" name="hero_subtitle" value="{{ $settings['hero_subtitle'] ?? '' }}" 
                        class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:border-teal-500 focus:ring-2 focus:ring-teal-200 outline-none"
                        placeholder="Spesial Mengenang 40, 100, 1000 Hari...">
                </div>
            </div>
        </div>

        <!-- Features Section -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
            <h2 class="text-lg font-bold text-gray-800 mb-6 flex items-center gap-2">
                <svg class="w-5 h-5 text-teal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                Fitur Unggulan (3 Item)
            </h2>

            <div class="space-y-3">
                @foreach(['features' => $settings['features'] ?? ['', '', '']] as $key => $features)
                    @foreach($features as $index => $feature)
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Fitur {{ $index + 1 }}</label>
                        <input type="text" name="features[]" value="{{ $feature }}" 
                            class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:border-teal-500 focus:ring-2 focus:ring-teal-200 outline-none"
                            placeholder="Contoh: Gratis Foto & Nama">
                    </div>
                    @endforeach
                @endforeach
            </div>
        </div>

        <!-- Section Titles -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
            <h2 class="text-lg font-bold text-gray-800 mb-6 flex items-center gap-2">
                <svg class="w-5 h-5 text-teal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 8h10M7 12h4m1 8l-4-4H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-3l-4 4z"></path>
                </svg>
                Judul Section (Nomor 1 & 2)
            </h2>

            <div class="space-y-4">
                <div class="border-b border-gray-200 pb-4">
                    <h3 class="font-semibold text-gray-700 mb-3">Section 1 - Desain Cover</h3>
                    <div class="space-y-3">
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Judul Section 1</label>
                            <input type="text" name="section_design_title" value="{{ $settings['section_design_title'] ?? '1. Contoh Pilihan Desain Cover' }}" 
                                class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:border-teal-500 focus:ring-2 focus:ring-teal-200 outline-none"
                                placeholder="1. Contoh Pilihan Desain Cover">
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Subtitle Section 1</label>
                            <input type="text" name="section_design_subtitle" value="{{ $settings['section_design_subtitle'] ?? 'Pilihan motif islami eksklusif, bisa custom foto almarhum & tulisan keluarga' }}" 
                                class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:border-teal-500 focus:ring-2 focus:ring-teal-200 outline-none"
                                placeholder="Pilihan motif islami eksklusif...">
                        </div>
                    </div>
                </div>

                <div>
                    <h3 class="font-semibold text-gray-700 mb-3">Section 2 - Pricing/Harga</h3>
                    <div class="space-y-3">
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Judul Section 2</label>
                            <input type="text" name="section_pricing_title" value="{{ $settings['section_pricing_title'] ?? '2. Pilihan Paket Halaman & Harga Cetak' }}" 
                                class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:border-teal-500 focus:ring-2 focus:ring-teal-200 outline-none"
                                placeholder="2. Pilihan Paket Halaman & Harga Cetak">
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Subtitle Section 2</label>
                            <input type="text" name="section_pricing_subtitle" value="{{ $settings['section_pricing_subtitle'] ?? 'Bisa pesan Softcover atau Hardcover dengan minimal pemesanan 30 pcs' }}" 
                                class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:border-teal-500 focus:ring-2 focus:ring-teal-200 outline-none"
                                placeholder="Bisa pesan Softcover atau Hardcover...">
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Pricing Packages -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
            <h2 class="text-lg font-bold text-gray-800 mb-6 flex items-center gap-2">
                <svg class="w-5 h-5 text-teal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                Paket Harga (2 Paket)
            </h2>

            <!-- Package 1 - 64 Halaman -->
            <div class="border-2 border-gray-200 rounded-xl p-6 mb-6">
                <h3 class="font-bold text-gray-800 mb-4 flex items-center gap-2">
                    <span class="bg-teal-100 text-teal-700 px-3 py-1 rounded-full text-sm">Paket 1</span>
                    64 Halaman
                </h3>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Nama Paket</label>
                        <input type="text" name="package1_name" value="{{ $settings['package1_name'] ?? '64 Halaman' }}" 
                            class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:border-teal-500 focus:ring-2 focus:ring-teal-200 outline-none"
                            placeholder="64 Halaman">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Subtitle</label>
                        <input type="text" name="package1_subtitle" value="{{ $settings['package1_subtitle'] ?? 'Pria Arab Saja' }}" 
                            class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:border-teal-500 focus:ring-2 focus:ring-teal-200 outline-none"
                            placeholder="Pria Arab Saja">
                    </div>
                </div>

                <div class="mb-4">
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Harga (tanpa Rp dan titik)</label>
                    <input type="text" name="package1_price" value="{{ $settings['package1_price'] ?? '5.000' }}" 
                        class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:border-teal-500 focus:ring-2 focus:ring-teal-200 outline-none"
                        placeholder="5.000">
                    <p class="text-xs text-gray-500 mt-1">Contoh: 5.000 (akan ditampilkan sebagai "Rp 5.000 / pcs")</p>
                </div>

                <div class="mb-4">
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Teks Badge & Tombol Populer (opsional)</label>
                    <div class="space-y-3">
                        <div>
                            <label class="block text-xs text-gray-600 mb-1">Teks Badge (pojok kanan atas)</label>
                            <input type="text" name="package1_badge_text" value="{{ $settings['package1_badge_text'] ?? '' }}" 
                                class="w-full px-4 py-2 border-2 border-gray-300 rounded-lg focus:border-teal-500 focus:ring-2 focus:ring-teal-200 outline-none text-sm"
                                placeholder="Contoh: PALING LARIS, BEST SELLER, PROMO">
                            <p class="text-xs text-gray-500 mt-1">Kosongkan jika tidak ingin menampilkan badge</p>
                        </div>
                        <div>
                            <label class="block text-xs text-gray-600 mb-1">Teks Tambahan di Tombol</label>
                            <input type="text" name="package1_button_text" value="{{ $settings['package1_button_text'] ?? '' }}" 
                                class="w-full px-4 py-2 border-2 border-gray-300 rounded-lg focus:border-teal-500 focus:ring-2 focus:ring-teal-200 outline-none text-sm"
                                placeholder="Contoh: (Populer), (Best Seller), (Hemat)">
                            <p class="text-xs text-gray-500 mt-1">Akan muncul sebagai "Pesan Sekarang (Populer)". Kosongkan untuk "Pesan Sekarang" saja</p>
                        </div>
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        Fitur-fitur (satu fitur per baris)
                    </label>
                    <textarea name="package1_features_text" rows="8"
                        class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:border-teal-500 focus:ring-2 focus:ring-teal-200 outline-none resize-none font-mono text-sm"
                        placeholder="Tulis satu fitur per baris, contoh:&#10;Surat Yasin Teks Arab&#10;Tahlil & Doa Tahlil Ringkas&#10;Kertas HVS Putih 70gr&#10;Gratis Sisipan 2 Hal Foto&#10;Min. Order 30 pcs">{{ implode("\n", $settings['package1_features'] ?? [
'Surat Yasin Teks Arab',
'Tahlil & Doa Tahlil Ringkas',
'Kertas HVS Putih 70gr',
'Gratis Sisipan 2 Hal Foto',
'Min. Order 30 pcs'
]) }}</textarea>
                    <p class="text-xs text-gray-500 mt-1">Ketik satu fitur per baris. Tekan Enter untuk baris baru.</p>
                </div>
            </div>

            <!-- Package 2 - 128 Halaman -->
            <div class="border-2 border-green-200 bg-green-50/30 rounded-xl p-6">
                <h3 class="font-bold text-gray-800 mb-4 flex items-center gap-2">
                    <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-sm">Paket 2</span>
                    128 Halaman
                </h3>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Nama Paket</label>
                        <input type="text" name="package2_name" value="{{ $settings['package2_name'] ?? '128 Halaman' }}" 
                            class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:border-teal-500 focus:ring-2 focus:ring-teal-200 outline-none"
                            placeholder="128 Halaman">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Subtitle</label>
                        <input type="text" name="package2_subtitle" value="{{ $settings['package2_subtitle'] ?? 'Arab Latin Arab/ID' }}" 
                            class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:border-teal-500 focus:ring-2 focus:ring-teal-200 outline-none"
                            placeholder="Arab Latin Arab/ID">
                    </div>
                </div>

                <div class="mb-4">
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Harga (tanpa Rp dan titik)</label>
                    <input type="text" name="package2_price" value="{{ $settings['package2_price'] ?? '7.000' }}" 
                        class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:border-teal-500 focus:ring-2 focus:ring-teal-200 outline-none"
                        placeholder="7.000">
                    <p class="text-xs text-gray-500 mt-1">Contoh: 7.000 (akan ditampilkan sebagai "Rp 7.000 / pcs")</p>
                </div>

                <div class="mb-4">
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Teks Badge & Tombol Populer (opsional)</label>
                    <div class="space-y-3">
                        <div>
                            <label class="block text-xs text-gray-600 mb-1">Teks Badge (pojok kanan atas)</label>
                            <input type="text" name="package2_badge_text" value="{{ $settings['package2_badge_text'] ?? 'PALING LARIS' }}" 
                                class="w-full px-4 py-2 border-2 border-gray-300 rounded-lg focus:border-teal-500 focus:ring-2 focus:ring-teal-200 outline-none text-sm"
                                placeholder="Contoh: PALING LARIS, BEST SELLER, PROMO">
                            <p class="text-xs text-gray-500 mt-1">Kosongkan jika tidak ingin menampilkan badge</p>
                        </div>
                        <div>
                            <label class="block text-xs text-gray-600 mb-1">Teks Tambahan di Tombol</label>
                            <input type="text" name="package2_button_text" value="{{ $settings['package2_button_text'] ?? '(Populer)' }}" 
                                class="w-full px-4 py-2 border-2 border-gray-300 rounded-lg focus:border-teal-500 focus:ring-2 focus:ring-teal-200 outline-none text-sm"
                                placeholder="Contoh: (Populer), (Best Seller), (Hemat)">
                            <p class="text-xs text-gray-500 mt-1">Akan muncul sebagai "Pesan Sekarang (Populer)". Kosongkan untuk "Pesan Sekarang" saja</p>
                        </div>
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        Fitur-fitur (satu fitur per baris)
                    </label>
                    <textarea name="package2_features_text" rows="8"
                        class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:border-teal-500 focus:ring-2 focus:ring-teal-200 outline-none resize-none font-mono text-sm"
                        placeholder="Tulis satu fitur per baris, contoh:&#10;Arab + Latin + Terjemahan&#10;Tahlil, Doa 3, 7, 40, 100, Haul&#10;Doa Selamat & Khusus Mayit&#10;Gratis Sisipan 3-4 Hal Foto&#10;Senandur Acara 40/100 Hari">{{ implode("\n", $settings['package2_features'] ?? [
'Arab + Latin + Terjemahan',
'Tahlil, Doa 3, 7, 40, 100, Haul',
'Doa Selamat & Khusus Mayit',
'Gratis Sisipan 3-4 Hal Foto',
'Senandur Acara 40/100 Hari'
]) }}</textarea>
                    <p class="text-xs text-gray-500 mt-1">Ketik satu fitur per baris. Tekan Enter untuk baris baru.</p>
                </div>
            </div>
        </div>

        <!-- Contact Section -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
            <h2 class="text-lg font-bold text-gray-800 mb-6 flex items-center gap-2">
                <svg class="w-5 h-5 text-teal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                </svg>
                Informasi Kontak & Media Sosial
            </h2>

            <!-- Kontak Utama -->
            <div class="mb-6 p-4 bg-teal-50 rounded-lg border border-teal-200">
                <h3 class="font-semibold text-gray-800 mb-3 flex items-center gap-2">
                    <svg class="w-5 h-5 text-teal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path>
                    </svg>
                    Nomor WhatsApp & Link Instagram
                </h3>
                <p class="text-sm text-gray-600 mb-4">Nomor dan link ini akan digunakan di semua tombol CTA (Pesan Sekarang, Follow Instagram, dll)</p>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2">📱 Nomor WhatsApp (08xxx)</label>
                        <input type="text" name="contact_whatsapp" value="{{ $settings['contact_whatsapp'] ?? '' }}" 
                            class="w-full px-4 py-3 border-2 border-teal-300 rounded-lg focus:border-teal-500 focus:ring-2 focus:ring-teal-200 outline-none font-mono"
                            placeholder="081234567890">
                        <p class="text-xs text-gray-500 mt-1">Tanpa +62, contoh: 081234567890</p>
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2">📷 Link Instagram</label>
                        <input type="url" name="social_instagram" value="{{ $settings['social_instagram'] ?? '' }}" 
                            class="w-full px-4 py-3 border-2 border-purple-300 rounded-lg focus:border-purple-500 focus:ring-2 focus:ring-purple-200 outline-none"
                            placeholder="https://instagram.com/yasintahlil">
                        <p class="text-xs text-gray-500 mt-1">URL lengkap dengan https://</p>
                    </div>
                </div>
            </div>

            <div class="border-t border-gray-200 pt-4 mb-4">
                <h3 class="font-semibold text-gray-700 mb-3">Teks Tombol CTA (Call To Action)</h3>
                <p class="text-sm text-gray-600 mb-4">Atur teks yang muncul di tombol-tombol besar (CTA)</p>
            </div>

            <div class="grid grid-cols-1 gap-6">
                <!-- CTA Instagram -->
                <div class="p-4 bg-gradient-to-r from-purple-50 to-pink-50 rounded-lg border border-purple-200">
                    <div class="flex items-center gap-2 mb-3">
                        <div class="bg-gradient-to-r from-purple-600 to-pink-600 text-white p-2 rounded-lg">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073z"/>
                            </svg>
                        </div>
                        <span class="font-semibold text-gray-800">Tombol Instagram (Ungu-Pink)</span>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-semibold text-gray-700 mb-1">Baris 1 (Bold)</label>
                            <input type="text" name="cta_instagram_text1" value="{{ $settings['cta_instagram_text1'] ?? 'Lihat Lebih Banyak Desain' }}" 
                                class="w-full px-4 py-2 border-2 border-gray-300 rounded-lg focus:border-purple-500 focus:ring-2 focus:ring-purple-200 outline-none text-sm"
                                placeholder="Lihat Lebih Banyak Desain">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-gray-700 mb-1">Baris 2 (Small)</label>
                            <input type="text" name="cta_instagram_text2" value="{{ $settings['cta_instagram_text2'] ?? 'Follow Instagram Kami' }}" 
                                class="w-full px-4 py-2 border-2 border-gray-300 rounded-lg focus:border-purple-500 focus:ring-2 focus:ring-purple-200 outline-none text-sm"
                                placeholder="Follow Instagram Kami">
                        </div>
                    </div>
                    <p class="text-xs text-gray-600 mt-2">📍 Lokasi: Tombol ungu-pink di bawah katalog cover</p>
                </div>

                <!-- CTA WhatsApp -->
                <div class="p-4 bg-yellow-50 rounded-lg border border-yellow-200">
                    <div class="flex items-center gap-2 mb-3">
                        <div class="bg-yellow-500 text-teal-900 p-2 rounded-lg">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347z"/>
                            </svg>
                        </div>
                        <span class="font-semibold text-gray-800">Tombol WhatsApp Besar (Kuning)</span>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-semibold text-gray-700 mb-1">Baris 1 (Bold/Besar)</label>
                            <input type="text" name="cta_whatsapp_text1" value="{{ $settings['cta_whatsapp_text1'] ?? 'Pesan Sekarang via WhatsApp' }}" 
                                class="w-full px-4 py-2 border-2 border-gray-300 rounded-lg focus:border-yellow-500 focus:ring-2 focus:ring-yellow-200 outline-none text-sm"
                                placeholder="Pesan Sekarang via WhatsApp">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-gray-700 mb-1">Baris 2 (Small)</label>
                            <input type="text" name="cta_whatsapp_text2" value="{{ $settings['cta_whatsapp_text2'] ?? 'Hubungi Admin • Proses Cepat & Mudah' }}" 
                                class="w-full px-4 py-2 border-2 border-gray-300 rounded-lg focus:border-yellow-500 focus:ring-2 focus:ring-yellow-200 outline-none text-sm"
                                placeholder="Hubungi Admin • Proses Cepat & Mudah">
                        </div>
                    </div>
                    <p class="text-xs text-gray-600 mt-2">📍 Lokasi: Tombol kuning besar di bawah paket harga</p>
                </div>
            </div>

            <div class="border-t border-gray-200 pt-4 mt-6">
                <h3 class="font-semibold text-gray-700 mb-3">Kontak Lainnya</h3>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Email</label>
                    <input type="email" name="contact_email" value="{{ $settings['contact_email'] ?? '' }}" 
                        class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:border-teal-500 focus:ring-2 focus:ring-teal-200 outline-none"
                        placeholder="info@yasintahlil.com">
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Jam Operasional</label>
                    <input type="text" name="contact_hours_weekday" value="{{ $settings['contact_hours_weekday'] ?? '' }}" 
                        class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:border-teal-500 focus:ring-2 focus:ring-teal-200 outline-none"
                        placeholder="Senin - Sabtu: 08.00 - 20.00 WIB">
                </div>

                <div class="md:col-span-2">
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Alamat</label>
                    <input type="text" name="contact_address" value="{{ $settings['contact_address'] ?? '' }}" 
                        class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:border-teal-500 focus:ring-2 focus:ring-teal-200 outline-none"
                        placeholder="Jl. Contoh No. 123, Jakarta">
                </div>
            </div>
        </div>

        <!-- About Section -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
            <h2 class="text-lg font-bold text-gray-800 mb-6 flex items-center gap-2">
                <svg class="w-5 h-5 text-teal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                Tentang Kami
            </h2>

            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Deskripsi Paragraf 1</label>
                    <textarea name="about_description" rows="3"
                        class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:border-teal-500 focus:ring-2 focus:ring-teal-200 outline-none resize-none">{{ $settings['about_description'] ?? '' }}</textarea>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Deskripsi Paragraf 2</label>
                    <textarea name="about_description_2" rows="3"
                        class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:border-teal-500 focus:ring-2 focus:ring-teal-200 outline-none resize-none">{{ $settings['about_description_2'] ?? '' }}</textarea>
                </div>
            </div>
        </div>

        <!-- Save Button -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
            <div class="flex flex-col sm:flex-row gap-3 justify-end">
                <a href="/" target="_blank" class="px-6 py-3 bg-gray-100 hover:bg-gray-200 text-gray-700 font-semibold rounded-lg transition-colors text-center">
                    Preview Website
                </a>
                <button type="submit" 
                    class="px-6 py-3 bg-teal-600 hover:bg-teal-700 text-white font-semibold rounded-lg transition-colors flex items-center gap-2 justify-center">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                    </svg>
                    Simpan Semua Perubahan
                </button>
            </div>
        </div>

    </form>

</div>
@endsection
