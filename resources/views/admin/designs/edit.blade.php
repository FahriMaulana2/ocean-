@extends('admin.layout')

@section('title', 'Edit Desain Cover')
@section('page-title', 'Edit Desain Cover')
@section('page-subtitle', 'Ubah informasi desain cover buku Yasin & Tahlil')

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

    <form action="/admin/designs/{{ $design['id'] }}" method="POST" enctype="multipart/form-data" class="space-y-6">
        @csrf
        @method('PUT')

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
                        value="{{ $design['name'] }}"
                        class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:border-teal-500 focus:ring-2 focus:ring-teal-200 outline-none transition-all"
                        placeholder="Contoh: Kubah Emas">
                </div>

                <!-- Category -->
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        Kategori <span class="text-red-500">*</span>
                    </label>
                    <select name="category" required 
                        class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:border-teal-500 focus:ring-2 focus:ring-teal-200 outline-none transition-all">
                        <option value="kubah" {{ $design['category'] == 'kubah' ? 'selected' : '' }}>Kubah Emas</option>
                        <option value="floral" {{ $design['category'] == 'floral' ? 'selected' : '' }}>Floral Islami</option>
                        <option value="batik" {{ $design['category'] == 'batik' ? 'selected' : '' }}>Batik Klasik</option>
                        <option value="navy" {{ $design['category'] == 'navy' ? 'selected' : '' }}>Navy Modern</option>
                        <option value="custom" {{ $design['category'] == 'custom' ? 'selected' : '' }}>Custom Design</option>
                    </select>
                </div>

                <!-- Cover Type -->
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        Jenis Cover <span class="text-red-500">*</span>
                    </label>
                    <select name="cover_type" required 
                        class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:border-teal-500 focus:ring-2 focus:ring-teal-200 outline-none transition-all">
                        <option value="soft" {{ $design['cover_type'] == 'soft' ? 'selected' : '' }}>Soft Cover</option>
                        <option value="hard" {{ $design['cover_type'] == 'hard' ? 'selected' : '' }}>Hard Cover (Beludru)</option>
                        <option value="both" {{ $design['cover_type'] == 'both' ? 'selected' : '' }}>Soft & Hard Cover</option>
                    </select>
                </div>

                <!-- Description -->
                <div class="md:col-span-2">
                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        Deskripsi
                    </label>
                    <textarea name="description" rows="3"
                        class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:border-teal-500 focus:ring-2 focus:ring-teal-200 outline-none transition-all resize-none"
                        placeholder="Deskripsi singkat tentang desain ini">{{ $design['description'] }}</textarea>
                </div>

                <!-- Status -->
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        Status <span class="text-red-500">*</span>
                    </label>
                    <select name="status" required 
                        class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:border-teal-500 focus:ring-2 focus:ring-teal-200 outline-none transition-all">
                        <option value="active" {{ $design['status'] == 'active' ? 'selected' : '' }}>Aktif</option>
                        <option value="inactive" {{ $design['status'] == 'inactive' ? 'selected' : '' }}>Nonaktif</option>
                    </select>
                </div>

                <!-- Usage Count (Read Only) -->
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        Digunakan
                    </label>
                    <input type="text" readonly 
                        value="{{ $design['usage_count'] ?? 0 }} kali"
                        class="w-full px-4 py-3 bg-gray-100 border-2 border-gray-300 rounded-lg text-gray-600 cursor-not-allowed">
                </div>
            </div>
        </div>

        <!-- Design Preview Card -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
            <h2 class="text-lg font-bold text-gray-800 mb-6 flex items-center gap-2">
                <svg class="w-5 h-5 text-teal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                </svg>
                Preview Desain
            </h2>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Current Preview -->
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-3">
                        Preview Saat Ini
                    </label>
                    @if($design['image'])
                    <div class="rounded-xl overflow-hidden">
                        <img src="{{ asset('storage/' . $design['image']) }}" alt="{{ $design['name'] }}" class="w-full h-auto">
                    </div>
                    @else
                    <div class="bg-gradient-to-br from-blue-900 to-blue-950 rounded-xl p-8 aspect-[3/4] flex items-center justify-center relative">
                        <div class="text-6xl opacity-30">{{ strtoupper(substr($design['name'], 0, 1)) }}</div>
                        <div class="absolute bottom-6 left-6 right-6">
                            <div class="bg-yellow-600/80 rounded-full h-12 w-12 mx-auto mb-2 flex items-center justify-center text-2xl">📖</div>
                        </div>
                    </div>
                    @endif
                </div>

                <!-- Upload New -->
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-3">
                        Upload Gambar Baru (Opsional)
                    </label>
                    <div class="border-2 border-dashed border-gray-300 rounded-xl p-6 text-center hover:border-teal-500 transition-all cursor-pointer" id="upload-area" onclick="document.getElementById('design-upload').click()">
                        <input type="file" name="design_image" accept="image/*" class="hidden" id="design-upload">
                        <div id="upload-placeholder">
                            <svg class="w-16 h-16 mx-auto text-gray-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                            </svg>
                            <p class="text-gray-600 font-medium mb-2">Klik untuk upload gambar</p>
                            <p class="text-xs text-gray-500">PNG, JPG hingga 10MB</p>
                            <p class="text-xs text-gray-500 mt-2">Rekomendasi: 800x1200px (3:4)</p>
                        </div>
                        <div id="upload-preview" class="hidden">
                            <img id="preview-img" class="max-h-48 mx-auto rounded-lg mb-3" />
                            <p id="file-name" class="text-sm text-gray-600 font-medium"></p>
                            <button type="button" onclick="event.stopPropagation(); clearUpload()" class="mt-3 text-red-600 hover:text-red-800 text-sm font-medium">
                                Hapus Gambar
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Color Scheme Card -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
            <h2 class="text-lg font-bold text-gray-800 mb-6 flex items-center gap-2">
                <svg class="w-5 h-5 text-teal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21a4 4 0 01-4-4V5a2 2 0 012-2h4a2 2 0 012 2v12a4 4 0 01-4 4zm0 0h12a2 2 0 002-2v-4a2 2 0 00-2-2h-2.343M11 7.343l1.657-1.657a2 2 0 012.828 0l2.829 2.829a2 2 0 010 2.828l-8.486 8.485M7 17h.01"></path>
                </svg>
                Skema Warna
            </h2>

            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                <!-- Primary Color -->
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        Warna Primer
                    </label>
                    <div class="flex gap-2">
                        <input type="color" name="primary_color" value="{{ $design['primary_color'] ?? '#1e3a8a' }}" 
                            class="w-12 h-12 rounded-lg border-2 border-gray-300 cursor-pointer">
                        <input type="text" value="{{ $design['primary_color'] ?? '#1e3a8a' }}" readonly
                            class="flex-1 px-3 py-2 bg-gray-100 border-2 border-gray-300 rounded-lg text-sm">
                    </div>
                </div>

                <!-- Secondary Color -->
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        Warna Sekunder
                    </label>
                    <div class="flex gap-2">
                        <input type="color" name="secondary_color" value="{{ $design['secondary_color'] ?? '#ca8a04' }}" 
                            class="w-12 h-12 rounded-lg border-2 border-gray-300 cursor-pointer">
                        <input type="text" value="{{ $design['secondary_color'] ?? '#ca8a04' }}" readonly
                            class="flex-1 px-3 py-2 bg-gray-100 border-2 border-gray-300 rounded-lg text-sm">
                    </div>
                </div>

                <!-- Accent Color -->
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        Warna Aksen
                    </label>
                    <div class="flex gap-2">
                        <input type="color" name="accent_color" value="{{ $design['accent_color'] ?? '#ffffff' }}" 
                            class="w-12 h-12 rounded-lg border-2 border-gray-300 cursor-pointer">
                        <input type="text" value="{{ $design['accent_color'] ?? '#ffffff' }}" readonly
                            class="flex-1 px-3 py-2 bg-gray-100 border-2 border-gray-300 rounded-lg text-sm">
                    </div>
                </div>

                <!-- Background Color -->
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        Warna Latar
                    </label>
                    <div class="flex gap-2">
                        <input type="color" name="background_color" value="{{ $design['background_color'] ?? '#172554' }}" 
                            class="w-12 h-12 rounded-lg border-2 border-gray-300 cursor-pointer">
                        <input type="text" value="{{ $design['background_color'] ?? '#172554' }}" readonly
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
                <button type="button" onclick="alert('Preview akan ditampilkan dalam modal')" 
                    class="px-6 py-3 bg-blue-600 hover:bg-blue-700 text-white font-semibold rounded-lg transition-colors flex items-center gap-2 justify-center">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                    </svg>
                    Preview
                </button>
                <button type="submit" 
                    class="px-6 py-3 bg-teal-600 hover:bg-teal-700 text-white font-semibold rounded-lg transition-colors flex items-center gap-2 justify-center">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                    </svg>
                    Simpan Perubahan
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
                    fileName.textContent = file.name;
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
