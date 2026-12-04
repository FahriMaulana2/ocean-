@extends('admin.layout')

@section('title', 'Tambah Desain Cover')
@section('page-title', 'Tambah Desain Cover')
@section('page-subtitle', 'Buat desain cover baru untuk buku Yasin & Tahlil')

@section('content')
<div class="max-w-4xl">
    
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

    @if(session('error'))
    <div class="mb-6 bg-red-50 border-l-4 border-red-500 p-4 rounded-lg flex items-start gap-3">
        <svg class="w-6 h-6 text-red-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
        </svg>
        <div>
            <h3 class="font-semibold text-red-800">Error!</h3>
            <p class="text-red-700 text-sm">{{ session('error') }}</p>
        </div>
    </div>
    @endif

    @if($errors->any())
    <div class="mb-6 bg-red-50 border-l-4 border-red-500 p-4 rounded-lg">
        <h3 class="font-semibold text-red-800 mb-2">Terdapat kesalahan:</h3>
        <ul class="list-disc list-inside text-red-700 text-sm space-y-1">
            @foreach($errors->all() as $error)
            <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif
    
    <!-- Back Button -->
    <div class="mb-6">
        <button onclick="window.location.href='/admin/designs'" class="flex items-center gap-2 text-gray-600 hover:text-gray-800 transition-colors">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
            </svg>
            <span class="font-medium">Kembali ke Daftar Desain</span>
        </button>
    </div>

    <form action="/admin/designs" method="POST" enctype="multipart/form-data" class="space-y-6">
        @csrf

        <!-- Basic Information Card -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
            <h2 class="text-lg font-bold text-gray-800 mb-6 flex items-center gap-2">
                <svg class="w-5 h-5 text-teal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                Informasi Dasar
            </h2>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Design Name -->
                <div class="md:col-span-2">
                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        Nama Desain <span class="text-red-500">*</span>
                    </label>
                    <input type="text" name="design_name" required 
                        class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:border-teal-500 focus:ring-2 focus:ring-teal-200 outline-none transition-all"
                        placeholder="Contoh: Marmer Gold">
                </div>

                <!-- Category -->
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        Kategori <span class="text-red-500">*</span>
                    </label>
                    <select name="category" required 
                        class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:border-teal-500 focus:ring-2 focus:ring-teal-200 outline-none transition-all">
                        <option value="">Pilih Kategori</option>
                        <option value="kubah">Kubah Emas</option>
                        <option value="floral">Floral Islami</option>
                        <option value="batik">Batik Klasik</option>
                        <option value="navy">Navy Modern</option>
                        <option value="custom">Custom Design</option>
                    </select>
                </div>

                <!-- Cover Type -->
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        Jenis Cover <span class="text-red-500">*</span>
                    </label>
                    <select name="cover_type" required 
                        class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:border-teal-500 focus:ring-2 focus:ring-teal-200 outline-none transition-all">
                        <option value="">Pilih Jenis Cover</option>
                        <option value="soft">Soft Cover</option>
                        <option value="hard">Hard Cover (Beludru)</option>
                        <option value="both">Soft & Hard Cover</option>
                    </select>
                </div>

                <!-- Description -->
                <div class="md:col-span-2">
                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        Deskripsi
                    </label>
                    <textarea name="description" rows="3"
                        class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:border-teal-500 focus:ring-2 focus:ring-teal-200 outline-none transition-all resize-none"
                        placeholder="Deskripsi singkat tentang desain ini"></textarea>
                </div>

                <!-- Status -->
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        Status <span class="text-red-500">*</span>
                    </label>
                    <select name="status" required 
                        class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:border-teal-500 focus:ring-2 focus:ring-teal-200 outline-none transition-all">
                        <option value="active" selected>Aktif</option>
                        <option value="inactive">Nonaktif</option>
                    </select>
                </div>
            </div>
        </div>

        <!-- Design Upload Card -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
            <h2 class="text-lg font-bold text-gray-800 mb-6 flex items-center gap-2">
                <svg class="w-5 h-5 text-teal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                </svg>
                Upload Gambar Desain <span class="text-red-500 text-sm">*</span>
            </h2>

            <div class="border-2 border-dashed border-gray-300 rounded-xl p-8 text-center hover:border-teal-500 transition-all cursor-pointer" id="upload-area" onclick="document.getElementById('design-upload').click()">
                <input type="file" name="design_image" accept="image/*" required class="hidden" id="design-upload">
                <div id="upload-placeholder">
                    <svg class="w-20 h-20 mx-auto text-gray-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                    </svg>
                    <p class="text-gray-600 font-medium mb-2 text-lg">Klik untuk upload gambar desain</p>
                    <p class="text-sm text-gray-500 mb-1">PNG, JPG hingga 10MB</p>
                    <p class="text-sm text-gray-500">Rekomendasi: 800x1200px (Rasio 3:4)</p>
                </div>
                <div id="upload-preview" class="hidden">
                    <img id="preview-img" class="max-h-64 mx-auto rounded-lg shadow-lg mb-4" />
                    <p id="file-name" class="text-sm text-gray-600 font-medium mb-3"></p>
                    <button type="button" onclick="event.stopPropagation(); clearUpload()" class="px-4 py-2 bg-red-100 hover:bg-red-200 text-red-700 rounded-lg text-sm font-medium transition-colors">
                        Hapus & Pilih Ulang
                    </button>
                </div>
            </div>
        </div>

        <!-- Color Scheme Card -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
            <h2 class="text-lg font-bold text-gray-800 mb-6 flex items-center gap-2">
                <svg class="w-5 h-5 text-teal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21a4 4 0 01-4-4V5a2 2 0 012-2h4a2 2 0 012 2v12a4 4 0 01-4 4zm0 0h12a2 2 0 002-2v-4a2 2 0 00-2-2h-2.343M11 7.343l1.657-1.657a2 2 0 012.828 0l2.829 2.829a2 2 0 010 2.828l-8.486 8.485M7 17h.01"></path>
                </svg>
                Skema Warna (Opsional)
            </h2>

            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                <!-- Primary Color -->
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        Warna Primer
                    </label>
                    <div class="flex gap-2">
                        <input type="color" name="primary_color" value="#0d9488" 
                            class="w-12 h-12 rounded-lg border-2 border-gray-300 cursor-pointer">
                        <input type="text" value="#0d9488" readonly
                            class="flex-1 px-3 py-2 bg-gray-100 border-2 border-gray-300 rounded-lg text-sm">
                    </div>
                </div>

                <!-- Secondary Color -->
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        Warna Sekunder
                    </label>
                    <div class="flex gap-2">
                        <input type="color" name="secondary_color" value="#eab308" 
                            class="w-12 h-12 rounded-lg border-2 border-gray-300 cursor-pointer">
                        <input type="text" value="#eab308" readonly
                            class="flex-1 px-3 py-2 bg-gray-100 border-2 border-gray-300 rounded-lg text-sm">
                    </div>
                </div>

                <!-- Accent Color -->
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        Warna Aksen
                    </label>
                    <div class="flex gap-2">
                        <input type="color" name="accent_color" value="#ffffff" 
                            class="w-12 h-12 rounded-lg border-2 border-gray-300 cursor-pointer">
                        <input type="text" value="#ffffff" readonly
                            class="flex-1 px-3 py-2 bg-gray-100 border-2 border-gray-300 rounded-lg text-sm">
                    </div>
                </div>

                <!-- Background Color -->
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        Warna Latar
                    </label>
                    <div class="flex gap-2">
                        <input type="color" name="background_color" value="#134e4a" 
                            class="w-12 h-12 rounded-lg border-2 border-gray-300 cursor-pointer">
                        <input type="text" value="#134e4a" readonly
                            class="flex-1 px-3 py-2 bg-gray-100 border-2 border-gray-300 rounded-lg text-sm">
                    </div>
                </div>
            </div>
        </div>

        <!-- Action Buttons -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
            <div class="flex flex-col sm:flex-row gap-3 justify-end">
                <button type="button" onclick="window.location.href='/admin/designs'" 
                    class="px-6 py-3 bg-gray-100 hover:bg-gray-200 text-gray-700 font-semibold rounded-lg transition-colors">
                    Batal
                </button>
                <button type="submit" 
                    class="px-6 py-3 bg-teal-600 hover:bg-teal-700 text-white font-semibold rounded-lg transition-colors flex items-center gap-2 justify-center">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                    </svg>
                    Simpan Desain
                </button>
            </div>
        </div>

    </form>

</div>

<script>
// Auto-update hex value when color picker changes
document.querySelectorAll('input[type="color"]').forEach(colorInput => {
    colorInput.addEventListener('input', function() {
        const hexInput = this.parentElement.querySelector('input[type="text"]');
        if (hexInput) {
            hexInput.value = this.value;
        }
    });
});

// Preview image before upload
const uploadInput = document.getElementById('design-upload');
if (uploadInput) {
    uploadInput.addEventListener('change', function(e) {
        if (e.target.files && e.target.files[0]) {
            const file = e.target.files[0];
            
            // Validate file size (10MB)
            if (file.size > 10 * 1024 * 1024) {
                alert('Ukuran file terlalu besar. Maksimal 10MB');
                this.value = '';
                return;
            }
            
            // Validate file type
            if (!file.type.match('image.*')) {
                alert('File harus berupa gambar (PNG, JPG, dll)');
                this.value = '';
                return;
            }
            
            const reader = new FileReader();
            
            reader.onload = function(event) {
                const placeholder = document.getElementById('upload-placeholder');
                const preview = document.getElementById('upload-preview');
                const img = document.getElementById('preview-img');
                const fileName = document.getElementById('file-name');
                
                if (placeholder && preview && img && fileName) {
                    placeholder.classList.add('hidden');
                    preview.classList.remove('hidden');
                    img.src = event.target.result;
                    fileName.textContent = file.name + ' (' + (file.size / 1024 / 1024).toFixed(2) + ' MB)';
                }
            };
            
            reader.readAsDataURL(file);
        }
    });
}

// Clear upload
function clearUpload() {
    const uploadInput = document.getElementById('design-upload');
    const placeholder = document.getElementById('upload-placeholder');
    const preview = document.getElementById('upload-preview');
    
    if (uploadInput) uploadInput.value = '';
    if (placeholder) placeholder.classList.remove('hidden');
    if (preview) preview.classList.add('hidden');
}
</script>
@endsection
