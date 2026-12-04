@extends('admin.layout')

@section('title', 'Manajemen Desain Cover')
@section('page-title', 'Desain Cover')
@section('page-subtitle', 'Kelola desain cover buku Yasin & Tahlil')

@section('content')
<div class="space-y-6">
    
    <!-- Success/Error Messages -->
    @if(session('success'))
    <div class="bg-green-50 border-l-4 border-green-500 p-4 rounded-lg flex items-start gap-3">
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
    <div class="bg-red-50 border-l-4 border-red-500 p-4 rounded-lg flex items-start gap-3">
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
    <div class="bg-red-50 border-l-4 border-red-500 p-4 rounded-lg">
        <h3 class="font-semibold text-red-800 mb-2">Terdapat kesalahan:</h3>
        <ul class="list-disc list-inside text-red-700 text-sm">
            @foreach($errors->all() as $error)
            <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif
    
    <!-- Action Bar -->
    <div class="flex flex-col sm:flex-row gap-4 items-start sm:items-center justify-between">
        <div class="flex gap-2">
            <button onclick="window.location.href='/admin/designs/create'" class="px-4 py-2 bg-teal-600 hover:bg-teal-700 text-white rounded-lg font-medium transition-colors flex items-center gap-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                </svg>
                Tambah Desain
            </button>
        </div>
        <div class="flex gap-2">
            <input type="text" placeholder="Cari..." class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-teal-500 focus:border-transparent outline-none">
            <select class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-teal-500 focus:border-transparent outline-none">
                <option>Semua Kategori</option>
                <option>Kubah Emas</option>
                <option>Floral Islami</option>
                <option>Batik Klasik</option>
                <option>Navy Modern</option>
                <option>Custom</option>
            </select>
        </div>
    </div>

    <!-- Designs Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        
        @forelse($designs as $design)
        <!-- Design Card: {{ $design['name'] }} -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 hover:shadow-lg transition-all overflow-hidden group">
            <div class="relative">
                @if($design['image'])
                <div class="aspect-[3/4] bg-gray-100">
                    <img src="{{ asset('storage/' . $design['image']) }}" alt="{{ $design['name'] }}" class="w-full h-full object-cover">
                </div>
                @else
                <div class="aspect-[3/4] bg-gradient-to-br {{ $loop->index % 4 == 0 ? 'from-blue-900 to-blue-950' : ($loop->index % 4 == 1 ? 'from-slate-800 to-slate-950' : ($loop->index % 4 == 2 ? 'from-green-900 to-green-950' : 'from-slate-700 to-slate-800')) }} flex items-center justify-center">
                    <div class="text-white text-2xl font-bold text-center">{{ strtoupper(substr($design['name'], 0, 1)) }}</div>
                </div>
                @endif
                <div class="absolute top-3 right-3">
                    <span class="px-2 py-1 {{ $design['status'] === 'active' ? 'bg-green-500' : 'bg-gray-500' }} text-white text-xs font-semibold rounded">
                        {{ $design['status'] === 'active' ? 'Aktif' : 'Nonaktif' }}
                    </span>
                </div>
                <div class="absolute inset-0 bg-black bg-opacity-0 group-hover:bg-opacity-40 transition-all flex items-center justify-center gap-2 opacity-0 group-hover:opacity-100">
                    <button onclick="alert('Preview: {{ $design['name'] }} - {{ $design['description'] }}')" class="p-2 bg-white rounded-lg hover:bg-gray-100 transition-colors" title="Lihat Detail">
                        <svg class="w-5 h-5 text-gray-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                        </svg>
                    </button>
                    <button onclick="window.location.href='/admin/designs/{{ $design['id'] }}/edit'" class="p-2 bg-white rounded-lg hover:bg-gray-100 transition-colors" title="Edit Desain">
                        <svg class="w-5 h-5 text-gray-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                        </svg>
                    </button>
                    <form action="/admin/designs/{{ $design['id'] }}" method="POST" style="display: inline;" onsubmit="return confirm('Apakah Anda yakin ingin menghapus desain {{ $design['name'] }}?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="p-2 bg-white rounded-lg hover:bg-red-50 transition-colors" title="Hapus Desain">
                            <svg class="w-5 h-5 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                            </svg>
                        </button>
                    </form>
                </div>
            </div>
            <div class="p-4">
                <h3 class="font-bold text-gray-800 mb-1">{{ $design['name'] }}</h3>
                <p class="text-sm text-gray-600 mb-3">{{ ucfirst($design['cover_type']) == 'Hard' ? 'Hard Cover' : ($design['cover_type'] == 'soft' ? 'Soft Cover' : 'Soft & Hard Cover') }}</p>
                <div class="flex items-center justify-between text-sm">
                    <span class="text-gray-500">Digunakan:</span>
                    <span class="font-semibold text-gray-800">{{ $design['usage_count'] ?? 0 }} kali</span>
                </div>
            </div>
        </div>
        @empty
        <!-- Empty State -->
        <div class="col-span-full text-center py-12">
            <svg class="w-24 h-24 mx-auto text-gray-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
            </svg>
            <h3 class="text-xl font-bold text-gray-700 mb-2">Belum Ada Desain</h3>
            <p class="text-gray-500 mb-4">Mulai tambahkan desain cover baru untuk produk Anda</p>
            <button onclick="window.location.href='/admin/designs/create'" class="px-6 py-3 bg-teal-600 hover:bg-teal-700 text-white rounded-lg font-medium transition-colors">
                Tambah Desain Pertama
            </button>
        </div>
        @endforelse

    </div>

</div>
@endsection
