<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Percetakan Yasin & Tahlil - Buku Yasin & Tahlil Eksklusif</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gradient-to-br from-teal-900 via-teal-800 to-teal-900 min-h-screen text-white">
    
    <!-- Sticky Navbar -->
    <nav class="sticky top-0 z-50 bg-teal-900/95 backdrop-blur-sm border-b border-teal-700/50 shadow-lg">
        <div class="container mx-auto px-4">
            <div class="flex items-center justify-between h-16">
                <!-- Logo -->
                <div class="flex items-center gap-2">
                    <div class="bg-yellow-500 rounded-lg p-2">
                        <svg class="w-6 h-6 text-teal-900" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                        </svg>
                    </div>
                    <span class="font-bold text-lg">Yasin Tahlil</span>
                </div>

                <!-- Desktop Menu -->
                <div class="hidden md:flex items-center gap-8">
                    <a href="#home" class="text-white hover:text-yellow-400 transition-colors font-medium">Home</a>
                    <a href="#produk" class="text-white hover:text-yellow-400 transition-colors font-medium">Produk</a>
                    <a href="#tentang" class="text-white hover:text-yellow-400 transition-colors font-medium">Tentang Kami</a>
                    <a href="#kontak" class="text-white hover:text-yellow-400 transition-colors font-medium">Kontak</a>
                    <a href="/login" class="bg-yellow-500 hover:bg-yellow-400 text-teal-900 font-bold px-6 py-2 rounded-lg transition-all shadow-lg flex items-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"></path>
                        </svg>
                        <span>Masuk</span>
                    </a>
                </div>

                <!-- Mobile Menu Button -->
                <button id="mobile-menu-btn" class="md:hidden text-white p-2">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                    </svg>
                </button>
            </div>

            <!-- Mobile Menu -->
            <div id="mobile-menu" class="hidden md:hidden pb-4">
                <div class="flex flex-col gap-2">
                    <a href="#home" class="text-white hover:bg-teal-800 px-4 py-2 rounded-lg transition-colors">Home</a>
                    <a href="#produk" class="text-white hover:bg-teal-800 px-4 py-2 rounded-lg transition-colors">Produk</a>
                    <a href="#tentang" class="text-white hover:bg-teal-800 px-4 py-2 rounded-lg transition-colors">Tentang Kami</a>
                    <a href="#kontak" class="text-white hover:bg-teal-800 px-4 py-2 rounded-lg transition-colors">Kontak</a>
                    <a href="/login" class="bg-yellow-500 hover:bg-yellow-400 text-teal-900 font-bold px-4 py-2 rounded-lg transition-all text-center mt-2">
                        Masuk
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <div class="container mx-auto px-4 py-8 max-w-2xl">
        
        <!-- Home Section -->
        <section id="home">
        <div class="bg-teal-900/50 rounded-3xl border-2 border-teal-700/50 p-8 mb-8 backdrop-blur-sm">
            <div class="text-center mb-6">
                <div class="inline-block bg-teal-800/50 px-6 py-2 rounded-full border border-yellow-500/50 mb-4">
                    <span class="text-yellow-400 text-sm font-medium tracking-wider">{{ $settings['hero_badge'] ?? 'PERCETAKAN YASIN & TAHLIL' }}</span>
                </div>
                <h1 class="text-3xl font-bold mb-3">{{ $settings['hero_title'] ?? 'Buku Yasin & Tahlil Eksklusif' }}</h1>
                <p class="text-teal-200 text-sm">{{ $settings['hero_subtitle'] ?? 'Spesial Mengenang 40, 100, 1000 Hari & Haul Almarhum/Almarhumah' }}</p>
            </div>

            <!-- Features -->
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                @foreach(($settings['features'] ?? ['Gratis Foto & Nama', 'Kualitas Cetak Jernih', 'Kirim Se-Indonesia']) as $feature)
                <div class="bg-teal-800/30 rounded-lg p-3 flex items-center gap-2 border border-teal-700/30">
                    <div class="bg-green-500 rounded-full p-1">
                        <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                        </svg>
                    </div>
                    <span class="text-sm font-medium">{{ $feature }}</span>
                </div>
                @endforeach
            </div>
        </div>
        </section>

        <!-- Produk Section -->
        <section id="produk">
        <!-- Design Cover Examples -->
        <div class="mb-8">
            <h2 class="text-xl font-bold mb-2">{{ $settings['section_design_title'] ?? '1. Contoh Pilihan Desain Cover' }}</h2>
            <p class="text-teal-200 text-sm mb-6">{{ $settings['section_design_subtitle'] ?? 'Pilihan motif islami eksklusif, bisa custom foto almarhum & tulisan keluarga' }}</p>
            
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 mb-6">
                @foreach($designs as $design)
                <!-- {{ $design['name'] }} -->
                <div class="bg-gradient-to-b from-slate-800 to-slate-900 rounded-xl p-4 border-2 border-teal-700/50 hover:border-teal-500/70 transition-all cursor-pointer">
                    @if($design['image'])
                    <div class="aspect-[3/4] rounded-lg mb-3 overflow-hidden">
                        <img src="{{ asset('storage/' . $design['image']) }}" alt="{{ $design['name'] }}" class="w-full h-full object-cover">
                    </div>
                    @else
                    <div class="aspect-[3/4] bg-gradient-to-br {{ $loop->index % 4 == 0 ? 'from-blue-900 to-blue-950' : ($loop->index % 4 == 1 ? 'from-slate-800 to-slate-950' : ($loop->index % 4 == 2 ? 'from-green-900 to-green-950' : 'from-slate-700 to-slate-800')) }} rounded-lg mb-3 flex items-center justify-center relative overflow-hidden">
                        <div class="absolute inset-0 flex items-center justify-center">
                            <div class="text-6xl opacity-30">{{ strtoupper(substr($design['name'], 0, 1)) }}</div>
                        </div>
                    </div>
                    @endif
                    <h3 class="font-semibold text-sm mb-1">{{ $design['name'] }}</h3>
                    <p class="text-teal-300 text-xs">{{ $design['cover_type'] == 'hard' ? 'Hard Cover' : ($design['cover_type'] == 'soft' ? 'Soft Cover' : 'Soft & Hard Cover') }}</p>
                </div>
                @endforeach
            </div>

            <!-- Instagram CTA -->
            <div class="text-center">
                <a href="{{ $settings['social_instagram'] ?? 'https://instagram.com' }}" target="_blank" class="inline-flex items-center gap-3 bg-gradient-to-r from-purple-600 to-pink-600 hover:from-purple-500 hover:to-pink-500 text-white font-bold px-8 py-4 rounded-xl transition-all shadow-lg hover:shadow-purple-500/50 transform hover:scale-105">
                    <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/>
                    </svg>
                    <div class="text-left">
                        <div class="text-sm font-semibold">{{ $settings['cta_instagram_text1'] ?? 'Lihat Lebih Banyak Desain' }}</div>
                        <div class="text-xs text-purple-100">{{ $settings['cta_instagram_text2'] ?? 'Follow Instagram Kami' }}</div>
                    </div>
                </a>
            </div>
        </div>

        <!-- Pricing Packages -->
        <div class="mb-8">
            <h2 class="text-xl font-bold mb-2">{{ $settings['section_pricing_title'] ?? '2. Pilihan Paket Halaman & Harga Cetak' }}</h2>
            <p class="text-teal-200 text-sm mb-6">{{ $settings['section_pricing_subtitle'] ?? 'Bisa pesan Softcover atau Hardcover dengan minimal pemesanan 30 pcs' }}</p>
            
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                @php
                    $package1HasBadge = !empty($settings['package1_badge_text']);
                    $package2HasBadge = !empty($settings['package2_badge_text']);
                    $package1Features = $settings['package1_features'] ?? [
                        'Surat Yasin Teks Arab',
                        'Tahlil & Doa Tahlil Ringkas',
                        'Kertas HVS Putih 70gr',
                        'Gratis Sisipan 2 Hal Foto',
                        'Min. Order 30 pcs'
                    ];
                    $package2Features = $settings['package2_features'] ?? [
                        'Arab + Latin + Terjemahan',
                        'Tahlil, Doa 3, 7, 40, 100, Haul',
                        'Doa Selamat & Khusus Mayit',
                        'Gratis Sisipan 3-4 Hal Foto',
                        'Senandur Acara 40/100 Hari'
                    ];
                @endphp
                
                <!-- Package 1 -->
                <div class="relative bg-gradient-to-b {{ $package1HasBadge ? 'from-green-900/40 to-green-950/40 border-green-500/70 shadow-lg shadow-green-500/20' : 'from-slate-800 to-slate-900 border-teal-700/50' }} rounded-2xl p-6 border-2 hover:border-{{ $package1HasBadge ? 'green-400' : 'teal-500/70' }} transition-all">
                    
                    @if($package1HasBadge)
                    <div class="absolute top-4 right-4 bg-green-500 text-white px-3 py-1 rounded-full text-xs font-bold shadow-lg">
                        {{ $settings['package1_badge_text'] }}
                    </div>
                    @endif
                    
                    <h3 class="font-bold text-lg mb-1 {{ $package1HasBadge ? 'pr-24' : '' }}">{{ $settings['package1_name'] ?? '64 Halaman' }}</h3>
                    <p class="text-teal-300 text-xs mb-4">{{ $settings['package1_subtitle'] ?? 'Pria Arab Saja' }}</p>
                    <div class="mb-4">
                        <span class="text-green-400 text-3xl font-bold">Rp {{ $settings['package1_price'] ?? '5.000' }}</span>
                        <span class="text-teal-300 text-sm"> / pcs</span>
                    </div>
                    
                    <div class="mb-6">
                        <ul id="features-pkg1" class="space-y-2 text-sm">
                            @foreach($package1Features as $index => $feature)
                            <li class="flex items-start gap-2 {{ $index >= 5 ? 'hidden feature-extra-pkg1' : '' }}">
                                <span class="text-green-400 mt-0.5">•</span>
                                <span>{{ $feature }}</span>
                            </li>
                            @endforeach
                        </ul>
                        
                        @if(count($package1Features) > 5)
                        <button type="button" onclick="toggleFeatures('pkg1')" 
                            class="mt-3 text-yellow-400 hover:text-yellow-300 text-sm font-semibold flex items-center gap-1 transition-colors">
                            <span id="toggle-text-pkg1">Lihat Selengkapnya ({{ count($package1Features) - 5 }} lainnya)</span>
                            <svg id="toggle-icon-pkg1" class="w-4 h-4 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                            </svg>
                        </button>
                        @endif
                    </div>
                    
                    <a href="https://wa.me/62{{ $settings['contact_whatsapp'] ?? '81234567890' }}?text=Halo%2C%20saya%20ingin%20memesan%20Buku%20Yasin%20Tahlil%20{{ urlencode($settings['package1_name'] ?? '64 Halaman') }}{{ !empty($settings['package1_button_text']) ? '%20' . urlencode($settings['package1_button_text']) : '' }}" 
                        class="block w-full bg-{{ $package1HasBadge ? 'green-600 hover:bg-green-500 font-bold shadow-lg' : 'teal-700 hover:bg-teal-600 font-semibold' }} text-white py-3 rounded-lg transition-colors text-center">
                        Pesan Sekarang{{ !empty($settings['package1_button_text']) ? ' ' . $settings['package1_button_text'] : '' }}
                    </a>
                </div>

                <!-- Package 2 -->
                <div class="relative bg-gradient-to-b {{ $package2HasBadge ? 'from-green-900/40 to-green-950/40 border-green-500/70 shadow-lg shadow-green-500/20' : 'from-slate-800 to-slate-900 border-teal-700/50' }} rounded-2xl p-6 border-2 hover:border-{{ $package2HasBadge ? 'green-400' : 'teal-500/70' }} transition-all">
                    
                    @if($package2HasBadge)
                    <div class="absolute top-4 right-4 bg-green-500 text-white px-3 py-1 rounded-full text-xs font-bold shadow-lg">
                        {{ $settings['package2_badge_text'] }}
                    </div>
                    @endif
                    
                    <h3 class="font-bold text-lg mb-1 {{ $package2HasBadge ? 'pr-24' : '' }}">{{ $settings['package2_name'] ?? '128 Halaman' }}</h3>
                    <p class="text-teal-300 text-xs mb-4">{{ $settings['package2_subtitle'] ?? 'Arab Latin Arab/ID' }}</p>
                    <div class="mb-4">
                        <span class="text-green-400 text-3xl font-bold">Rp {{ $settings['package2_price'] ?? '7.000' }}</span>
                        <span class="text-teal-300 text-sm"> / pcs</span>
                    </div>
                    
                    <div class="mb-6">
                        <ul id="features-pkg2" class="space-y-2 text-sm">
                            @foreach($package2Features as $index => $feature)
                            <li class="flex items-start gap-2 {{ $index >= 5 ? 'hidden feature-extra-pkg2' : '' }}">
                                <span class="text-green-400 mt-0.5">•</span>
                                <span>{{ $feature }}</span>
                            </li>
                            @endforeach
                        </ul>
                        
                        @if(count($package2Features) > 5)
                        <button type="button" onclick="toggleFeatures('pkg2')" 
                            class="mt-3 text-yellow-400 hover:text-yellow-300 text-sm font-semibold flex items-center gap-1 transition-colors">
                            <span id="toggle-text-pkg2">Lihat Selengkapnya ({{ count($package2Features) - 5 }} lainnya)</span>
                            <svg id="toggle-icon-pkg2" class="w-4 h-4 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                            </svg>
                        </button>
                        @endif
                    </div>
                    
                    <a href="https://wa.me/62{{ $settings['contact_whatsapp'] ?? '81234567890' }}?text=Halo%2C%20saya%20ingin%20memesan%20Buku%20Yasin%20Tahlil%20{{ urlencode($settings['package2_name'] ?? '128 Halaman') }}{{ !empty($settings['package2_button_text']) ? '%20' . urlencode($settings['package2_button_text']) : '' }}" 
                        class="block w-full bg-{{ $package2HasBadge ? 'green-600 hover:bg-green-500 font-bold shadow-lg' : 'teal-700 hover:bg-teal-600 font-semibold' }} text-white py-3 rounded-lg transition-colors text-center">
                        Pesan Sekarang{{ !empty($settings['package2_button_text']) ? ' ' . $settings['package2_button_text'] : '' }}
                    </a>
                </div>
            </div>
        </div>

        <script>
        function toggleFeatures(packageId) {
            const extraFeatures = document.querySelectorAll('.feature-extra-' + packageId);
            const toggleText = document.getElementById('toggle-text-' + packageId);
            const toggleIcon = document.getElementById('toggle-icon-' + packageId);
            
            const isHidden = extraFeatures[0].classList.contains('hidden');
            
            extraFeatures.forEach(feature => {
                if (isHidden) {
                    feature.classList.remove('hidden');
                } else {
                    feature.classList.add('hidden');
                }
            });
            
            if (isHidden) {
                toggleText.textContent = 'Sembunyikan';
                toggleIcon.style.transform = 'rotate(180deg)';
            } else {
                const count = extraFeatures.length;
                toggleText.textContent = 'Lihat Selengkapnya (' + count + ' lainnya)';
                toggleIcon.style.transform = 'rotate(0deg)';
            }
        }
        </script>

        <!-- Order CTA Button -->
        <div class="mb-6">
            <a href="https://wa.me/62{{ $settings['contact_whatsapp'] ?? '81234567890' }}?text=Halo%2C%20saya%20ingin%20memesan%20Buku%20Yasin%20Tahlil" class="block w-full bg-gradient-to-r from-yellow-500 to-yellow-600 hover:from-yellow-400 hover:to-yellow-500 text-teal-900 font-bold py-5 rounded-2xl transition-all text-center shadow-2xl hover:shadow-yellow-500/50 transform hover:scale-105">
                <div class="flex items-center justify-center gap-3">
                    <svg class="w-7 h-7" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/>
                    </svg>
                    <span class="text-xl">{{ $settings['cta_whatsapp_text1'] ?? 'Pesan Sekarang via WhatsApp' }}</span>
                </div>
                <p class="text-teal-800 text-sm mt-2">{{ $settings['cta_whatsapp_text2'] ?? 'Hubungi Admin • Proses Cepat & Mudah' }}</p>
            </a>
        </div>

        <!-- Order Process -->
        <div class="bg-gradient-to-b from-slate-800/50 to-slate-900/50 rounded-2xl p-6 border-2 border-teal-700/50 mb-6 backdrop-blur-sm">
            <h2 class="text-xl font-bold mb-3 text-center">Pemesanan & Konsultasi Desain</h2>
            <p class="text-teal-200 text-sm text-center mb-6">Kirim data naskah, foto almarhum/ah, dan susunan keluarga langsung ke WhatsApp kami</p>
            
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">
                <div class="bg-teal-800/30 rounded-lg p-4 border border-teal-700/30">
                    <div class="text-green-400 font-bold mb-1">1. Pilih Paket & Cover</div>
                    <p class="text-teal-200 text-xs">Tentukan jumlah & halaman</p>
                </div>
                <div class="bg-teal-800/30 rounded-lg p-4 border border-teal-700/30">
                    <div class="text-green-400 font-bold mb-1">2. Kirim Foto & Data</div>
                    <p class="text-teal-200 text-xs">Via WhatsApp Admin</p>
                </div>
                <div class="bg-teal-800/30 rounded-lg p-4 border border-teal-700/30">
                    <div class="text-green-400 font-bold mb-1">3. Preview & Cetak</div>
                    <p class="text-teal-200 text-xs">Koreksi sebelum cetak</p>
                </div>
            </div>

            <!-- WhatsApp Button -->
            <a href="https://wa.me/6281234567890" target="_blank" class="block w-full bg-green-600 hover:bg-green-500 text-white font-bold py-4 rounded-xl transition-colors text-center shadow-lg">
                <div class="flex items-center justify-center gap-2">
                    <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/>
                    </svg>
                    <span>Hubungi via WhatsApp : 0812-3456-7890</span>
                </div>
            </a>

            <p class="text-center text-teal-300 text-xs mt-4">Fast Response • Desain Draf Dikirim Sebelum Naik Cetak • Amanah & Terpercaya</p>
        </div>
        </section>

        <!-- Tentang Kami Section -->
        <section id="tentang" class="mb-8">
            <div class="bg-gradient-to-b from-slate-800/50 to-slate-900/50 rounded-2xl p-6 border-2 border-teal-700/50 backdrop-blur-sm">
                <h2 class="text-2xl font-bold mb-4 text-center">Tentang Kami</h2>
                <div class="space-y-4 text-teal-100">
                    <p class="text-sm leading-relaxed">
                        {{ $settings['about_description'] ?? 'Percetakan Yasin & Tahlil adalah layanan percetakan spesialis buku Yasin dan Tahlil dengan pengalaman lebih dari 10 tahun melayani keluarga di seluruh Indonesia.' }}
                    </p>
                    <p class="text-sm leading-relaxed">
                        {{ $settings['about_description_2'] ?? 'Kami memahami bahwa setiap kenangan almarhum/almarhumah adalah berharga. Oleh karena itu, kami berkomitmen memberikan kualitas terbaik dengan harga terjangkau untuk menghormati kenangan orang tercinta Anda.' }}
                    </p>
                    
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mt-6">
                        <div class="bg-teal-800/30 rounded-lg p-4 border border-teal-700/30 text-center">
                            <div class="text-yellow-400 text-3xl font-bold mb-1">10+</div>
                            <div class="text-xs text-teal-300">Tahun Pengalaman</div>
                        </div>
                        <div class="bg-teal-800/30 rounded-lg p-4 border border-teal-700/30 text-center">
                            <div class="text-yellow-400 text-3xl font-bold mb-1">5000+</div>
                            <div class="text-xs text-teal-300">Pesanan Selesai</div>
                        </div>
                        <div class="bg-teal-800/30 rounded-lg p-4 border border-teal-700/30 text-center">
                            <div class="text-yellow-400 text-3xl font-bold mb-1">100%</div>
                            <div class="text-xs text-teal-300">Kepuasan Pelanggan</div>
                        </div>
                    </div>

                    <div class="mt-6 bg-teal-800/30 rounded-lg p-4 border border-teal-700/30">
                        <h3 class="font-bold text-yellow-400 mb-3">Keunggulan Kami:</h3>
                        <ul class="space-y-2 text-sm">
                            <li class="flex items-start gap-2">
                                <svg class="w-5 h-5 text-green-400 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                </svg>
                                <span>Desain custom sesuai keinginan keluarga</span>
                            </li>
                            <li class="flex items-start gap-2">
                                <svg class="w-5 h-5 text-green-400 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                </svg>
                                <span>Kualitas cetak tajam dan warna tidak mudah pudar</span>
                            </li>
                            <li class="flex items-start gap-2">
                                <svg class="w-5 h-5 text-green-400 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                </svg>
                                <span>Proses cepat 3-5 hari kerja</span>
                            </li>
                            <li class="flex items-start gap-2">
                                <svg class="w-5 h-5 text-green-400 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                </svg>
                                <span>Preview draf sebelum cetak untuk koreksi</span>
                            </li>
                            <li class="flex items-start gap-2">
                                <svg class="w-5 h-5 text-green-400 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                </svg>
                                <span>Pengiriman ke seluruh Indonesia</span>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </section>

        <!-- Kontak Section -->
        <section id="kontak" class="mb-8">
            <div class="bg-gradient-to-b from-slate-800/50 to-slate-900/50 rounded-2xl p-6 border-2 border-teal-700/50 backdrop-blur-sm">
                <h2 class="text-2xl font-bold mb-4 text-center">Hubungi Kami</h2>
                <p class="text-teal-200 text-sm text-center mb-6">Siap melayani konsultasi dan pemesanan Anda</p>
                
                <div class="space-y-4">
                    <!-- WhatsApp -->
                    <div class="bg-teal-800/30 rounded-lg p-4 border border-teal-700/30 flex items-center gap-4">
                        <div class="bg-green-600 rounded-full p-3 flex-shrink-0">
                            <svg class="w-6 h-6 text-white" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/>
                            </svg>
                        </div>
                        <div class="flex-1">
                            <div class="font-semibold text-white mb-1">WhatsApp</div>
                            <a href="https://wa.me/62{{ $settings['contact_whatsapp'] ?? '81234567890' }}" target="_blank" class="text-green-400 hover:text-green-300 text-sm">{{ $settings['contact_whatsapp'] ?? '0812-3456-7890' }}</a>
                        </div>
                        <a href="https://wa.me/62{{ $settings['contact_whatsapp'] ?? '81234567890' }}" target="_blank" class="bg-green-600 hover:bg-green-500 text-white px-4 py-2 rounded-lg text-sm font-semibold transition-colors">
                            Chat
                        </a>
                    </div>

                    <!-- Email -->
                    <div class="bg-teal-800/30 rounded-lg p-4 border border-teal-700/30 flex items-center gap-4">
                        <div class="bg-blue-600 rounded-full p-3 flex-shrink-0">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                            </svg>
                        </div>
                        <div class="flex-1">
                            <div class="font-semibold text-white mb-1">Email</div>
                            <a href="mailto:{{ $settings['contact_email'] ?? 'info@yasintahlil.com' }}" class="text-blue-400 hover:text-blue-300 text-sm">{{ $settings['contact_email'] ?? 'info@yasintahlil.com' }}</a>
                        </div>
                    </div>

                    <!-- Jam Operasional -->
                    <div class="bg-teal-800/30 rounded-lg p-4 border border-teal-700/30 flex items-center gap-4">
                        <div class="bg-yellow-600 rounded-full p-3 flex-shrink-0">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </div>
                        <div class="flex-1">
                            <div class="font-semibold text-white mb-1">Jam Operasional</div>
                            <div class="text-teal-200 text-sm">{{ $settings['contact_hours_weekday'] ?? 'Senin - Sabtu: 08.00 - 20.00 WIB' }}</div>
                        </div>
                    </div>

                    <!-- Lokasi -->
                    <div class="bg-teal-800/30 rounded-lg p-4 border border-teal-700/30 flex items-center gap-4">
                        <div class="bg-red-600 rounded-full p-3 flex-shrink-0">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                            </svg>
                        </div>
                        <div class="flex-1">
                            <div class="font-semibold text-white mb-1">Alamat</div>
                            <div class="text-teal-200 text-sm">{{ $settings['contact_address'] ?? 'Jl. Contoh No. 123, Jakarta Selatan' }}</div>
                        </div>
                    </div>
                </div>

                <!-- CTA Button -->
                <div class="mt-6">
                    <a href="https://wa.me/62{{ $settings['contact_whatsapp'] ?? '81234567890' }}?text=Halo%2C%20saya%20ingin%20memesan%20Buku%20Yasin%20Tahlil" class="block w-full bg-gradient-to-r from-yellow-500 to-yellow-600 hover:from-yellow-400 hover:to-yellow-500 text-teal-900 font-bold py-4 rounded-xl transition-all text-center shadow-lg">
                        Pesan Sekarang via WhatsApp
                    </a>
                </div>
            </div>
        </section>

    </div>

    <!-- Mobile Menu Toggle Script -->
    <script>
        document.getElementById('mobile-menu-btn').addEventListener('click', function() {
            const mobileMenu = document.getElementById('mobile-menu');
            mobileMenu.classList.toggle('hidden');
        });

        // Close mobile menu when clicking a link
        document.querySelectorAll('#mobile-menu a').forEach(link => {
            link.addEventListener('click', function() {
                document.getElementById('mobile-menu').classList.add('hidden');
            });
        });

        // Smooth scroll for anchor links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });
    </script>
</body>
</html>
