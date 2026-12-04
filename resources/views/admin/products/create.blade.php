@extends('admin.layout')

@section('title', 'Tambah Produk Baru')
@section('page-title', 'Tambah Produk Baru')
@section('page-subtitle', 'Tambahkan produk buku Yasin & Tahlil baru')

@section('content')
<form action="/admin/products" method="POST" enctype="multipart/form-data" class="space-y-6">
    @csrf
    
    <!-- Back Button -->
    <div>
        <a href="/admin/products" class="inline-flex items-center gap-2 text-gray-600 hover:text-gray-900 font-medium">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
            </svg>
            Kembali ke Daftar Produk
        </a>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        
        <!-- Left Column - Main Info -->
        <div class="lg:col-span-2 space-y-6">
            
            <!-- Basic Information -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                <h3 class="text-lg font-bold text-gray-800 mb-6">Informasi Dasar</h3>
                
                <div class="space-y-5">
                    <!-- Product Name -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Nama Produk <span class="text-red-500">*</span></label>
                        <input type="text" name="name" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-teal-500 focus:border-transparent outline-none" placeholder="Contoh: Paket Populer 128 Halaman">
                    </div>

                    <!-- Description -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Deskripsi</label>
                        <textarea name="description" rows="4" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-teal-500 focus:border-transparent outline-none" placeholder="Deskripsikan produk Anda..."></textarea>
                        <p class="mt-1 text-sm text-gray-500">Jelaskan detail produk, fitur, dan keunggulannya</p>
                    </div>

                    <!-- Category -->
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Kategori <span class="text-red-500">*</span></label>
                            <select name="category" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-teal-500 focus:border-transparent outline-none">
                                <option value="">Pilih Kategori</option>
                                <option value="64">64 Halaman</option>
                                <option value="128">128 Halaman</option>
                                <option value="176">176 Halaman</option>
                                <option value="custom">Custom</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Jenis Cover <span class="text-red-500">*</span></label>
                            <select name="cover_type" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-teal-500 focus:border-transparent outline-none">
                                <option value="">Pilih Jenis</option>
                                <option value="softcover">Softcover</option>
                                <option value="hardcover">Hardcover</option>
                                <option value="hardcover_premium">Hardcover Premium</option>
                            </select>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Pricing -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                <h3 class="text-lg font-bold text-gray-800 mb-6">Harga & Stok</h3>
                
                <div class="space-y-5">
                    <div class="grid grid-cols-2 gap-4">
                        <!-- Price -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Harga per Pcs <span class="text-red-500">*</span></label>
                            <div class="relative">
                                <span class="absolute left-3 top-2.5 text-gray-500">Rp</span>
                                <input type="number" name="price" required class="w-full pl-12 pr-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-teal-500 focus:border-transparent outline-none" placeholder="7000">
                            </div>
                        </div>

                        <!-- Compare Price -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Harga Coret (Opsional)</label>
                            <div class="relative">
                                <span class="absolute left-3 top-2.5 text-gray-500">Rp</span>
                                <input type="number" name="compare_price" class="w-full pl-12 pr-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-teal-500 focus:border-transparent outline-none" placeholder="10000">
                            </div>
                        </div>
                    </div>

                    <!-- Stock Management -->
                    <div>
                        <label class="flex items-center gap-2 cursor-pointer">
                            <input type="checkbox" name="unlimited_stock" class="rounded border-gray-300 text-teal-600 focus:ring-teal-500">
                            <span class="text-sm font-medium text-gray-700">Stok Unlimited</span>
                        </label>
                    </div>

                    <div id="stock-field" class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Jumlah Stok</label>
                            <input type="number" name="stock" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-teal-500 focus:border-transparent outline-none" placeholder="1000">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Minimum Order</label>
                            <input type="number" name="min_order" value="30" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-teal-500 focus:border-transparent outline-none" placeholder="30">
                        </div>
                    </div>
                </div>
            </div>

            <!-- Product Features -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                <h3 class="text-lg font-bold text-gray-800 mb-6">Fitur Produk</h3>
                
                <div class="space-y-4">
                    <div class="flex items-center gap-2">
                        <input type="checkbox" name="features[]" value="arab" checked class="rounded border-gray-300 text-teal-600 focus:ring-teal-500">
                        <label class="text-sm text-gray-700">Teks Arab</label>
                    </div>
                    <div class="flex items-center gap-2">
                        <input type="checkbox" name="features[]" value="latin" class="rounded border-gray-300 text-teal-600 focus:ring-teal-500">
                        <label class="text-sm text-gray-700">Latin/Transliterasi</label>
                    </div>
                    <div class="flex items-center gap-2">
                        <input type="checkbox" name="features[]" value="translation" class="rounded border-gray-300 text-teal-600 focus:ring-teal-500">
                        <label class="text-sm text-gray-700">Terjemahan Indonesia</label>
                    </div>
                    <div class="flex items-center gap-2">
                        <input type="checkbox" name="features[]" value="tahlil" checked class="rounded border-gray-300 text-teal-600 focus:ring-teal-500">
                        <label class="text-sm text-gray-700">Tahlil & Doa</label>
                    </div>
                    <div class="flex items-center gap-2">
                        <input type="checkbox" name="features[]" value="photo" checked class="rounded border-gray-300 text-teal-600 focus:ring-teal-500">
                        <label class="text-sm text-gray-700">Gratis Sisipan Foto</label>
                    </div>
                    <div class="flex items-center gap-2">
                        <input type="checkbox" name="features[]" value="custom_name" checked class="rounded border-gray-300 text-teal-600 focus:ring-teal-500">
                        <label class="text-sm text-gray-700">Kustomisasi Nama</label>
                    </div>
                </div>

                <div class="mt-5">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Fitur Tambahan (Satu per Baris)</label>
                    <textarea name="additional_features" rows="4" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-teal-500 focus:border-transparent outline-none" placeholder="Surat 78 Al-Naba&#10;Al-Waqi'ah&#10;Asmau Husna&#10;..."></textarea>
                </div>
            </div>

        </div>

        <!-- Right Column - Media & Status -->
        <div class="space-y-6">
            
            <!-- Product Image -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                <h3 class="text-lg font-bold text-gray-800 mb-4">Gambar Produk</h3>
                
                <div class="space-y-4">
                    <div class="border-2 border-dashed border-gray-300 rounded-lg p-6 text-center hover:border-teal-500 transition-colors">
                        <div class="flex flex-col items-center">
                            <svg class="w-12 h-12 text-gray-400 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                            </svg>
                            <label class="cursor-pointer">
                                <span class="text-teal-600 hover:text-teal-700 font-medium">Upload gambar</span>
                                <input type="file" name="image" accept="image/*" class="hidden">
                            </label>
                            <p class="text-xs text-gray-500 mt-2">PNG, JPG, GIF hingga 5MB</p>
                        </div>
                    </div>

                    <div id="image-preview" class="hidden">
                        <img src="" alt="Preview" class="w-full rounded-lg">
                    </div>
                </div>
            </div>

            <!-- Status -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                <h3 class="text-lg font-bold text-gray-800 mb-4">Status Produk</h3>
                
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Status</label>
                        <select name="status" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-teal-500 focus:border-transparent outline-none">
                            <option value="active">Aktif</option>
                            <option value="inactive">Tidak Aktif</option>
                        </select>
                    </div>

                    <div class="flex items-center gap-2">
                        <input type="checkbox" name="featured" class="rounded border-gray-300 text-teal-600 focus:ring-teal-500">
                        <label class="text-sm text-gray-700">Tampilkan di Beranda</label>
                    </div>

                    <div class="flex items-center gap-2">
                        <input type="checkbox" name="popular" class="rounded border-gray-300 text-teal-600 focus:ring-teal-500">
                        <label class="text-sm text-gray-700">Tandai sebagai Populer</label>
                    </div>
                </div>
            </div>

            <!-- SEO -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                <h3 class="text-lg font-bold text-gray-800 mb-4">SEO (Opsional)</h3>
                
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Meta Title</label>
                        <input type="text" name="meta_title" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-teal-500 focus:border-transparent outline-none" placeholder="Judul untuk SEO">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Meta Description</label>
                        <textarea name="meta_description" rows="3" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-teal-500 focus:border-transparent outline-none" placeholder="Deskripsi untuk mesin pencari..."></textarea>
                    </div>
                </div>
            </div>

        </div>

    </div>

    <!-- Action Buttons -->
    <div class="flex items-center justify-end gap-3 bg-white rounded-xl shadow-sm border border-gray-200 p-6">
        <a href="/admin/products" class="px-6 py-2 border border-gray-300 rounded-lg font-medium text-gray-700 hover:bg-gray-50 transition-colors">
            Batal
        </a>
        <button type="submit" name="action" value="draft" class="px-6 py-2 border border-gray-300 rounded-lg font-medium text-gray-700 hover:bg-gray-50 transition-colors">
            Simpan sebagai Draft
        </button>
        <button type="submit" name="action" value="publish" class="px-6 py-2 bg-teal-600 hover:bg-teal-700 text-white rounded-lg font-medium transition-colors">
            Publish Produk
        </button>
    </div>

</form>

<script>
// Image Preview
document.querySelector('input[name="image"]').addEventListener('change', function(e) {
    const file = e.target.files[0];
    if (file) {
        const reader = new FileReader();
        reader.onload = function(e) {
            const preview = document.getElementById('image-preview');
            preview.querySelector('img').src = e.target.result;
            preview.classList.remove('hidden');
        }
        reader.readAsDataURL(file);
    }
});

// Toggle Stock Field
document.querySelector('input[name="unlimited_stock"]').addEventListener('change', function(e) {
    const stockField = document.getElementById('stock-field');
    if (e.target.checked) {
        stockField.style.display = 'none';
    } else {
        stockField.style.display = 'grid';
    }
});
</script>
@endsection
