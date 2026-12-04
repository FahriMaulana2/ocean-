<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class SettingsController extends Controller
{
    private $dataFile = 'settings.json';

    private function getSettings()
    {
        $filePath = storage_path('app/' . $this->dataFile);
        
        if (!file_exists($filePath)) {
            $defaultSettings = [
                // Hero Section
                'hero_title' => 'Buku Yasin & Tahlil Eksklusif',
                'hero_subtitle' => 'Spesial Mengenang 40, 100, 1000 Hari & Haul Almarhum/Almarhumah',
                'hero_badge' => 'PERCETAKAN YASIN & TAHLIL',
                
                // Features
                'features' => [
                    'Gratis Foto & Nama',
                    'Kualitas Cetak Jernih',
                    'Kirim Se-Indonesia'
                ],
                
                // Section Titles
                'section_design_title' => '1. Contoh Pilihan Desain Cover',
                'section_design_subtitle' => 'Pilihan motif islami eksklusif, bisa custom foto almarhum & tulisan keluarga',
                'section_pricing_title' => '2. Pilihan Paket Halaman & Harga Cetak',
                'section_pricing_subtitle' => 'Bisa pesan Softcover atau Hardcover dengan minimal pemesanan 30 pcs',
                
                // Pricing Packages
                'packages' => [
                    [
                        'name' => '64 Halaman',
                        'subtitle' => 'Pria Arab Saja',
                        'price' => '5.000',
                        'features' => [
                            'Surat Yasin Teks Arab',
                            'Tahlil & Doa Tahlil Ringkas',
                            'Kertas HVS Putih 70gr',
                            'Gratis Sisipan 2 Hal Foto',
                            'Min. Order 30 pcs'
                        ],
                        'popular' => false
                    ],
                    [
                        'name' => '128 Halaman',
                        'subtitle' => 'Arab Latin Arab/ID',
                        'price' => '7.000',
                        'features' => [
                            'Arab + Latin + Terjemahan',
                            'Tahlil, Doa 3, 7, 40, 100, Haul',
                            'Doa Selamat & Khusus Mayit',
                            'Gratis Sisipan 3-4 Hal Foto',
                            'Senandur Acara 40/100 Hari'
                        ],
                        'popular' => true
                    ],
                    [
                        'name' => '176 Halaman',
                        'subtitle' => 'Arab + Indinesia + Doa Lengkap',
                        'price' => '10.000',
                        'features' => [
                            'Arab + Latin + Terjemahan',
                            'Surat 78 + Al Waqi\'ah + Lain',
                            'Asmau Husna & Sholawat',
                            'Kumpulan Doa-Doa Lengkap',
                            'Gratis Sisipan Foto Lengkap'
                        ],
                        'popular' => false
                    ]
                ],
                
                // About Section
                'about_description' => 'Percetakan Yasin & Tahlil adalah layanan percetakan spesialis buku Yasin dan Tahlil dengan pengalaman lebih dari 10 tahun melayani keluarga di seluruh Indonesia.',
                'about_description_2' => 'Kami memahami bahwa setiap kenangan almarhum/almarhumah adalah berharga. Oleh karena itu, kami berkomitmen memberikan kualitas terbaik dengan harga terjangkau untuk menghormati kenangan orang tercinta Anda.',
                'about_stats' => [
                    ['label' => 'Tahun Pengalaman', 'value' => '10+'],
                    ['label' => 'Pesanan Selesai', 'value' => '5000+'],
                    ['label' => 'Kepuasan Pelanggan', 'value' => '100%']
                ],
                'about_advantages' => [
                    'Desain custom sesuai keinginan keluarga',
                    'Kualitas cetak tajam dan warna tidak mudah pudar',
                    'Proses cepat 3-5 hari kerja',
                    'Preview draf sebelum cetak untuk koreksi',
                    'Pengiriman ke seluruh Indonesia'
                ],
                
                // Contact Section
                'contact_whatsapp' => '081234567890',
                'contact_email' => 'info@yasintahlil.com',
                'contact_address' => 'Jl. Contoh No. 123, Jakarta Selatan',
                'contact_hours_weekday' => 'Senin - Sabtu: 08.00 - 20.00 WIB',
                'contact_hours_weekend' => 'Minggu: 09.00 - 17.00 WIB',
            ];
            
            file_put_contents($filePath, json_encode($defaultSettings, JSON_PRETTY_PRINT));
            return $defaultSettings;
        }

        $content = file_get_contents($filePath);
        return json_decode($content, true) ?: [];
    }

    private function saveSettings($settings)
    {
        $filePath = storage_path('app/' . $this->dataFile);
        file_put_contents($filePath, json_encode($settings, JSON_PRETTY_PRINT));
    }

    public function index()
    {
        if (!session('admin_logged_in')) {
            return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu.');
        }

        $settings = $this->getSettings();
        return view('admin.settings.index', compact('settings'));
    }

    public function update(Request $request)
    {
        if (!session('admin_logged_in')) {
            return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu.');
        }

        $settings = [
            // Hero Section
            'hero_title' => $request->hero_title,
            'hero_subtitle' => $request->hero_subtitle,
            'hero_badge' => $request->hero_badge,
            
            // Features
            'features' => array_filter($request->features ?? []),
            
            // Section Titles
            'section_design_title' => $request->section_design_title,
            'section_design_subtitle' => $request->section_design_subtitle,
            'section_pricing_title' => $request->section_pricing_title,
            'section_pricing_subtitle' => $request->section_pricing_subtitle,
            
            // Package 1 - 64 Halaman
            'package1_name' => $request->package1_name,
            'package1_subtitle' => $request->package1_subtitle,
            'package1_price' => $request->package1_price,
            'package1_features' => array_values(array_filter(array_map('trim', explode("\n", $request->package1_features_text ?? '')))),
            'package1_badge_text' => $request->package1_badge_text,
            'package1_button_text' => $request->package1_button_text,
            
            // Package 2 - 128 Halaman
            'package2_name' => $request->package2_name,
            'package2_subtitle' => $request->package2_subtitle,
            'package2_price' => $request->package2_price,
            'package2_features' => array_values(array_filter(array_map('trim', explode("\n", $request->package2_features_text ?? '')))),
            'package2_badge_text' => $request->package2_badge_text,
            'package2_button_text' => $request->package2_button_text,
            
            // Pricing Packages (legacy, keeping for compatibility)
            'packages' => $request->packages ?? [],
            
            // About Section
            'about_description' => $request->about_description,
            'about_description_2' => $request->about_description_2,
            'about_stats' => $request->about_stats ?? [],
            'about_advantages' => array_filter($request->about_advantages ?? []),
            
            // Social Media
            'social_instagram' => $request->social_instagram,
            
            // CTA Text
            'cta_instagram_text1' => $request->cta_instagram_text1,
            'cta_instagram_text2' => $request->cta_instagram_text2,
            'cta_whatsapp_text1' => $request->cta_whatsapp_text1,
            'cta_whatsapp_text2' => $request->cta_whatsapp_text2,
            
            // Contact Section
            'contact_whatsapp' => $request->contact_whatsapp,
            'contact_email' => $request->contact_email,
            'contact_address' => $request->contact_address,
            'contact_hours_weekday' => $request->contact_hours_weekday,
        ];

        $this->saveSettings($settings);

        return redirect()->route('admin.settings')->with('success', 'Pengaturan berhasil disimpan!');
    }

    public function getPublicSettings()
    {
        return $this->getSettings();
    }
}
