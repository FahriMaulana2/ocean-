<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Pemesanan - Yasin & Tahlil</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gradient-to-br from-teal-900 via-teal-800 to-teal-900 min-h-screen">
    <div class="container mx-auto px-4 py-8 max-w-4xl">
        
        <!-- Header -->
        <div class="flex justify-between items-center mb-8">
            <a href="/" class="flex items-center gap-2 text-white hover:text-yellow-400 transition-colors">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                </svg>
                <span class="font-medium">Kembali</span>
            </a>
            <div class="flex items-center gap-2 text-white">
                <div class="bg-yellow-500 rounded-lg p-2">
                    <svg class="w-5 h-5 text-teal-900" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                    </svg>
                </div>
                <span class="font-bold text-lg">Yasin Tahlil</span>
            </div>
        </div>

        <!-- Page Title -->
        <div class="bg-teal-900/50 rounded-2xl border-2 border-teal-700/50 p-6 mb-8 backdrop-blur-sm">
            <h1 class="text-2xl font-bold text-white mb-2">Form Pemesanan Buku Yasin & Tahlil</h1>
            <p class="text-teal-200 text-sm">Lengkapi form di bawah ini untuk melakukan pemesanan</p>
        </div>

        <form action="/order/submit" method="POST" class="space-y-6">
            @csrf

            <!-- Informasi Pemesan -->
            <div class="bg-white rounded-2xl shadow-xl p-6">
                <h2 class="text-xl font-bold text-gray-800 mb-4 flex items-center gap-2">
                    <div class="bg-teal-100 rounded-lg p-2">
                        <svg class="w-5 h-5 text-teal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                        </svg>
                    </div>
                    <span>1. Informasi Pemesan</span>
                </h2>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            Nama Lengkap <span class="text-red-500">*</span>
                        </label>
                        <input type="text" name="customer_name" required 
                            class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:border-teal-500 focus:ring-2 focus:ring-teal-200 outline-none transition-all"
                            placeholder="Contoh: Ahmad Budiman">
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            Nomor WhatsApp <span class="text-red-500">*</span>
                        </label>
                        <input type="tel" name="customer_phone" required 
                            class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:border-teal-500 focus:ring-2 focus:ring-teal-200 outline-none transition-all"
                            placeholder="Contoh: 081234567890">
                    </div>

                    <div class="md:col-span-2">
                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            Email (Opsional)
                        </label>
                        <input type="email" name="customer_email" 
                            class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:border-teal-500 focus:ring-2 focus:ring-teal-200 outline-none transition-all"
                            placeholder="Contoh: ahmad@email.com">
                    </div>

                    <div class="md:col-span-2">
                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            Alamat Lengkap <span class="text-red-500">*</span>
                        </label>
                        <textarea name="customer_address" required rows="3"
                            class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:border-teal-500 focus:ring-2 focus:ring-teal-200 outline-none transition-all resize-none"
                            placeholder="Contoh: Jl. Merdeka No. 123, Kelurahan Sukamaju, Kecamatan Cikarang, Bekasi, Jawa Barat 17530"></textarea>
                    </div>
                </div>
            </div>

            <!-- Detail Produk -->
            <div class="bg-white rounded-2xl shadow-xl p-6">
                <h2 class="text-xl font-bold text-gray-800 mb-4 flex items-center gap-2">
                    <div class="bg-purple-100 rounded-lg p-2">
                        <svg class="w-5 h-5 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                        </svg>
                    </div>
                    <span>2. Detail Produk</span>
                </h2>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <!-- Jumlah Halaman -->
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            Jumlah Halaman <span class="text-red-500">*</span>
                        </label>
                        <select name="page_count" required 
                            class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:border-teal-500 focus:ring-2 focus:ring-teal-200 outline-none transition-all">
                            <option value="">Pilih Jumlah Halaman</option>
                            <option value="64">64 Halaman</option>
                            <option value="128">128 Halaman</option>
                            <option value="176">176 Halaman</option>
                        </select>
                    </div>

                    <!-- Jenis Cover -->
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            Jenis Cover <span class="text-red-500">*</span>
                        </label>
                        <select name="cover_type" required 
                            class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:border-teal-500 focus:ring-2 focus:ring-teal-200 outline-none transition-all">
                            <option value="">Pilih Jenis Cover</option>
                            <option value="soft">Soft Cover</option>
                            <option value="hard">Hard Cover (Beludru)</option>
                        </select>
                    </div>

                    <!-- Desain Cover -->
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            Desain Cover <span class="text-red-500">*</span>
                        </label>
                        <select name="cover_design" required 
                            class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:border-teal-500 focus:ring-2 focus:ring-teal-200 outline-none transition-all">
                            <option value="">Pilih Desain</option>
                            <option value="kubah">Kubah Emas</option>
                            <option value="floral">Floral Islami</option>
                            <option value="batik">Batik Klasik</option>
                            <option value="navy">Navy Modern</option>
                            <option value="custom">Custom Design</option>
                        </select>
                    </div>

                    <!-- Jumlah Pesanan -->
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            Jumlah Pesanan (pcs) <span class="text-red-500">*</span>
                        </label>
                        <input type="number" name="quantity" required min="20" 
                            class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:border-teal-500 focus:ring-2 focus:ring-teal-200 outline-none transition-all"
                            placeholder="Min. 20 pcs">
                        <p class="text-xs text-gray-500 mt-1">Minimal order 20 pcs</p>
                    </div>
                </div>
            </div>

            <!-- Kustomisasi -->
            <div class="bg-white rounded-2xl shadow-xl p-6">
                <h2 class="text-xl font-bold text-gray-800 mb-4 flex items-center gap-2">
                    <div class="bg-yellow-100 rounded-lg p-2">
                        <svg class="w-5 h-5 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                        </svg>
                    </div>
                    <span>3. Kustomisasi (Opsional)</span>
                </h2>

                <div class="space-y-4">
                    <!-- Nama Almarhum -->
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            Nama Almarhum/Almarhumah
                        </label>
                        <input type="text" name="almarhum_name" 
                            class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:border-teal-500 focus:ring-2 focus:ring-teal-200 outline-none transition-all"
                            placeholder="Contoh: H. Muhammad Yusuf">
                    </div>

                    <!-- Tanggal Lahir & Wafat -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">
                                Tanggal Lahir
                            </label>
                            <input type="date" name="birth_date" 
                                class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:border-teal-500 focus:ring-2 focus:ring-teal-200 outline-none transition-all">
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">
                                Tanggal Wafat
                            </label>
                            <input type="date" name="death_date" 
                                class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:border-teal-500 focus:ring-2 focus:ring-teal-200 outline-none transition-all">
                        </div>
                    </div>

                    <!-- Upload Foto -->
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            Upload Foto Almarhum/Almarhumah
                        </label>
                        <div class="border-2 border-dashed border-gray-300 rounded-lg p-6 text-center hover:border-teal-500 transition-all">
                            <input type="file" name="almarhum_photo" accept="image/*" class="hidden" id="photo-upload">
                            <label for="photo-upload" class="cursor-pointer">
                                <svg class="w-12 h-12 mx-auto text-gray-400 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                </svg>
                                <p class="text-gray-600 font-medium mb-1">Klik untuk upload foto</p>
                                <p class="text-xs text-gray-500">PNG, JPG hingga 10MB</p>
                            </label>
                        </div>
                    </div>

                    <!-- Tulisan Tambahan -->
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            Tulisan Tambahan / Nama Keluarga
                        </label>
                        <textarea name="additional_text" rows="3"
                            class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:border-teal-500 focus:ring-2 focus:ring-teal-200 outline-none transition-all resize-none"
                            placeholder="Contoh: Keluarga Besar Ahmad Budiman"></textarea>
                    </div>
                </div>
            </div>

            <!-- Catatan Tambahan -->
            <div class="bg-white rounded-2xl shadow-xl p-6">
                <h2 class="text-xl font-bold text-gray-800 mb-4 flex items-center gap-2">
                    <div class="bg-blue-100 rounded-lg p-2">
                        <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                        </svg>
                    </div>
                    <span>4. Catatan Tambahan</span>
                </h2>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        Catatan Khusus Untuk Pesanan
                    </label>
                    <textarea name="notes" rows="4"
                        class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:border-teal-500 focus:ring-2 focus:ring-teal-200 outline-none transition-all resize-none"
                        placeholder="Contoh: Mohon proses cepat, dibutuhkan tanggal 15 Desember 2026"></textarea>
                </div>
            </div>

            <!-- Summary & Submit -->
            <div class="bg-gradient-to-r from-teal-600 to-teal-700 rounded-2xl shadow-xl p-6 text-white">
                <div class="flex items-start gap-3 mb-6">
                    <svg class="w-6 h-6 text-yellow-400 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    <div class="text-sm">
                        <p class="font-semibold mb-2">Informasi Penting:</p>
                        <ul class="space-y-1 text-teal-100">
                            <li>• Harga akan dikalkulasi setelah form dikirim</li>
                            <li>• Tim kami akan menghubungi via WhatsApp untuk konfirmasi</li>
                            <li>• Waktu pengerjaan 3-7 hari kerja setelah desain disetujui</li>
                            <li>• Pembayaran 50% DP setelah konfirmasi desain</li>
                        </ul>
                    </div>
                </div>

                <div class="flex flex-col sm:flex-row gap-3">
                    <button type="submit" 
                        class="flex-1 bg-yellow-500 hover:bg-yellow-400 text-teal-900 font-bold py-4 px-6 rounded-xl transition-all shadow-lg hover:shadow-xl flex items-center justify-center gap-2">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        <span>Kirim Pesanan</span>
                    </button>
                    <a href="/" 
                        class="sm:w-auto bg-white/10 hover:bg-white/20 text-white font-semibold py-4 px-6 rounded-xl transition-all border-2 border-white/30 text-center">
                        Batal
                    </a>
                </div>
            </div>

        </form>

        <!-- Footer Info -->
        <div class="mt-8 text-center text-teal-300 text-sm">
            <p>Butuh bantuan? Hubungi kami di <a href="https://wa.me/6281234567890" class="text-yellow-400 hover:text-yellow-300 font-semibold">WhatsApp</a></p>
        </div>

    </div>
</body>
</html>
