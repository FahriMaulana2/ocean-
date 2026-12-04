<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class DesignController extends Controller
{
    private $dataFile = 'designs.json';

    private function getDesigns()
    {
        $filePath = storage_path('app/' . $this->dataFile);
        
        if (!file_exists($filePath) || filesize($filePath) == 0) {
            // Initial default designs
            $defaultDesigns = [
                [
                    'id' => 1,
                    'name' => 'Kubah Emas',
                    'category' => 'kubah',
                    'cover_type' => 'hard',
                    'description' => 'Hardcover Beludru eksklusif dengan motif kubah emas',
                    'status' => 'active',
                    'image' => null,
                    'primary_color' => '#1e3a8a',
                    'secondary_color' => '#ca8a04',
                    'accent_color' => '#ffffff',
                    'background_color' => '#172554',
                    'usage_count' => 245,
                ],
                [
                    'id' => 2,
                    'name' => 'Floral Islami',
                    'category' => 'floral',
                    'cover_type' => 'both',
                    'description' => 'Desain motif bunga islami elegan',
                    'status' => 'active',
                    'image' => null,
                    'primary_color' => '#1e293b',
                    'secondary_color' => '#ca8a04',
                    'accent_color' => '#eab308',
                    'background_color' => '#020617',
                    'usage_count' => 189,
                ],
                [
                    'id' => 3,
                    'name' => 'Batik Klasik',
                    'category' => 'batik',
                    'cover_type' => 'both',
                    'description' => 'Desain batik tradisional Indonesia',
                    'status' => 'active',
                    'image' => null,
                    'primary_color' => '#14532d',
                    'secondary_color' => '#ca8a04',
                    'accent_color' => '#ffffff',
                    'background_color' => '#052e16',
                    'usage_count' => 156,
                ],
                [
                    'id' => 4,
                    'name' => 'Navy Modern',
                    'category' => 'navy',
                    'cover_type' => 'both',
                    'description' => 'Desain minimalis modern dengan warna navy',
                    'status' => 'active',
                    'image' => null,
                    'primary_color' => '#334155',
                    'secondary_color' => '#eab308',
                    'accent_color' => '#ffffff',
                    'background_color' => '#1e293b',
                    'usage_count' => 203,
                ],
            ];
            file_put_contents($filePath, json_encode($defaultDesigns, JSON_PRETTY_PRINT));
            return $defaultDesigns;
        }

        $content = file_get_contents($filePath);
        return json_decode($content, true) ?: [];
    }

    private function saveDesigns($designs)
    {
        $filePath = storage_path('app/' . $this->dataFile);
        file_put_contents($filePath, json_encode($designs, JSON_PRETTY_PRINT));
    }

    public function index()
    {
        if (!session('admin_logged_in')) {
            return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu.');
        }

        $designs = $this->getDesigns();
        return view('admin.designs.index', compact('designs'));
    }

    public function create()
    {
        if (!session('admin_logged_in')) {
            return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu.');
        }

        return view('admin.designs.create');
    }

    public function store(Request $request)
    {
        if (!session('admin_logged_in')) {
            return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu.');
        }

        $request->validate([
            'design_name' => 'required|string|max:255',
            'category' => 'required|string',
            'cover_type' => 'required|string',
            'design_image' => 'required|image|mimes:jpeg,png,jpg,gif|max:10240',
        ]);

        $designs = $this->getDesigns();
        $newId = count($designs) > 0 ? max(array_column($designs, 'id')) + 1 : 1;

        // Upload image
        $imagePath = null;
        if ($request->hasFile('design_image')) {
            $file = $request->file('design_image');
            $filename = 'design_' . $newId . '_' . time() . '.' . $file->getClientOriginalExtension();
            
            // Manual move file to public storage
            $destinationPath = storage_path('app/public/designs');
            if (!file_exists($destinationPath)) {
                mkdir($destinationPath, 0755, true);
            }
            
            $file->move($destinationPath, $filename);
            $imagePath = 'designs/' . $filename;
        }

        $newDesign = [
            'id' => $newId,
            'name' => $request->design_name,
            'category' => $request->category,
            'cover_type' => $request->cover_type,
            'description' => $request->description ?? '',
            'status' => $request->status ?? 'active',
            'image' => $imagePath,
            'primary_color' => $request->primary_color ?? '#0d9488',
            'secondary_color' => $request->secondary_color ?? '#eab308',
            'accent_color' => $request->accent_color ?? '#ffffff',
            'background_color' => $request->background_color ?? '#134e4a',
            'usage_count' => 0,
        ];

        $designs[] = $newDesign;
        $this->saveDesigns($designs);

        return redirect()->route('admin.designs.index')->with('success', 'Desain berhasil ditambahkan!');
    }

    public function edit($id)
    {
        if (!session('admin_logged_in')) {
            return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu.');
        }

        $designs = $this->getDesigns();
        $design = collect($designs)->firstWhere('id', (int)$id);

        if (!$design) {
            return redirect()->route('admin.designs.index')->with('error', 'Desain tidak ditemukan.');
        }

        return view('admin.designs.edit', compact('design'));
    }

    public function update(Request $request, $id)
    {
        if (!session('admin_logged_in')) {
            return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu.');
        }

        $request->validate([
            'design_name' => 'required|string|max:255',
            'category' => 'required|string',
            'cover_type' => 'required|string',
            'design_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:10240',
        ]);

        $designs = $this->getDesigns();
        $index = array_search((int)$id, array_column($designs, 'id'));

        if ($index === false) {
            return redirect()->route('admin.designs.index')->with('error', 'Desain tidak ditemukan.');
        }

        // Upload new image if provided
        $imagePath = $designs[$index]['image'];
        if ($request->hasFile('design_image')) {
            \Log::info('File uploaded: ' . $request->file('design_image')->getClientOriginalName());
            
            // Delete old image if exists
            if ($imagePath) {
                $oldFile = storage_path('app/public/' . $imagePath);
                if (file_exists($oldFile)) {
                    unlink($oldFile);
                }
            }

            $file = $request->file('design_image');
            $filename = 'design_' . $id . '_' . time() . '.' . $file->getClientOriginalExtension();
            
            // Manual move file to public storage
            $destinationPath = storage_path('app/public/designs');
            if (!file_exists($destinationPath)) {
                mkdir($destinationPath, 0755, true);
            }
            
            $file->move($destinationPath, $filename);
            $imagePath = 'designs/' . $filename;
            
            \Log::info('File saved to: ' . $destinationPath . '/' . $filename);
        } else {
            \Log::info('No file uploaded in request');
        }

        $designs[$index] = [
            'id' => (int)$id,
            'name' => $request->design_name,
            'category' => $request->category,
            'cover_type' => $request->cover_type,
            'description' => $request->description ?? '',
            'status' => $request->status ?? 'active',
            'image' => $imagePath,
            'primary_color' => $request->primary_color ?? $designs[$index]['primary_color'],
            'secondary_color' => $request->secondary_color ?? $designs[$index]['secondary_color'],
            'accent_color' => $request->accent_color ?? $designs[$index]['accent_color'],
            'background_color' => $request->background_color ?? $designs[$index]['background_color'],
            'usage_count' => $designs[$index]['usage_count'] ?? 0,
        ];

        $this->saveDesigns($designs);

        return redirect()->route('admin.designs.index')->with('success', 'Desain berhasil diperbarui!');
    }

    public function destroy($id)
    {
        if (!session('admin_logged_in')) {
            return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu.');
        }

        $designs = $this->getDesigns();
        $index = array_search((int)$id, array_column($designs, 'id'));

        if ($index === false) {
            return redirect()->route('admin.designs.index')->with('error', 'Desain tidak ditemukan.');
        }

        // Delete image if exists
        if ($designs[$index]['image'] && Storage::disk('public')->exists($designs[$index]['image'])) {
            Storage::disk('public')->delete($designs[$index]['image']);
        }

        array_splice($designs, $index, 1);
        $this->saveDesigns($designs);

        return redirect()->route('admin.designs.index')->with('success', 'Desain berhasil dihapus!');
    }

    public function getPublicDesigns()
    {
        $designs = $this->getDesigns();
        // Only return active designs
        return array_filter($designs, function($design) {
            return $design['status'] === 'active';
        });
    }
}
