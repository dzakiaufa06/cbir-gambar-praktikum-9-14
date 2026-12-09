<?php

namespace App\Http\Controllers;

use App\Models\Image;
use App\Services\CbirService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Throwable;

class ImageController extends Controller
{
    public function index(): View
    {
        return view('images.index', ['images' => Image::latest()->get()]);
    }

    public function create(): View
    {
        return view('images.create');
    }

    public function store(Request $request, CbirService $cbir): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:2000'],
            'image' => ['required', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
        ]);

        try {
            $features = $cbir->extractUploadedFile($request->file('image'));
        } catch (Throwable $exception) {
            return back()->withInput()->withErrors(['image' => 'Gagal mengekstrak fitur. Pastikan server Python aktif. '.$exception->getMessage()]);
        }

        $path = $request->file('image')->store('images', 'public');
        Image::create([
            'name' => $data['name'],
            'description' => $data['description'] ?? null,
            'image_path' => $path,
            'features' => $features,
        ]);

        return redirect()->route('images.index')->with('success', 'Gambar dan fiturnya berhasil disimpan.');
    }

    public function show(Image $image): View
    {
        return view('images.show', compact('image'));
    }

    public function edit(Image $image): View
    {
        return view('images.edit', compact('image'));
    }

    public function update(Request $request, Image $image, CbirService $cbir): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:2000'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
        ]);

        $oldPath = null;
        if ($request->hasFile('image')) {
            try {
                $features = $cbir->extractUploadedFile($request->file('image'));
            } catch (Throwable $exception) {
                return back()->withInput()->withErrors(['image' => 'Gagal mengekstrak fitur. Data lama tetap disimpan. '.$exception->getMessage()]);
            }

            $oldPath = $image->image_path;
            $data['image_path'] = $request->file('image')->store('images', 'public');
            $data['features'] = $features;
        }

        $image->update($data);
        if ($oldPath) {
            Storage::disk('public')->delete($oldPath);
        }

        return redirect()->route('images.index')->with('success', 'Gambar berhasil diperbarui.');
    }

    public function destroy(Image $image): RedirectResponse
    {
        Storage::disk('public')->delete($image->image_path);
        $image->delete();
        return redirect()->route('images.index')->with('success', 'Gambar berhasil dihapus.');
    }

    public function reindex(CbirService $cbir): RedirectResponse
    {
        $images = Image::whereNull('features')->get();
        $success = 0;
        foreach ($images as $image) {
            try {
                $path = Storage::disk('public')->path($image->image_path);
                $image->update(['features' => $cbir->extractFile($path)]);
                $success++;
            } catch (Throwable) {
                // Lewati file yang gagal diproses agar gambar lain tetap diperiksa.
            }
        }

        return redirect()->route('images.index')->with('success', "Reindex selesai: {$success} dari {$images->count()} gambar berhasil diproses.");
    }

    public function searchForm(): View
    {
        return view('images.search');
    }

    public function search(Request $request, CbirService $cbir): View|RedirectResponse
    {
        $request->validate([
            'query_image' => ['required', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
        ]);

        try {
            $queryFeatures = $cbir->extractUploadedFile($request->file('query_image'));
        } catch (Throwable $exception) {
            return back()->withInput()->withErrors(['query_image' => 'Gagal mengekstrak fitur gambar query. '.$exception->getMessage()]);
        }

        $results = Image::whereNotNull('features')->get()->map(function (Image $image) use ($queryFeatures, $cbir) {
            $score = $cbir->cosineSimilarity($queryFeatures, $image->features ?? []);
            $image->similarity_score = $score;
            $image->similarity_percent = round($score * 100, 2);
            $image->similarity_label = $cbir->similarityLabel($score);
            return $image;
        })->sortByDesc('similarity_score')->take(10)->values();

        return view('images.results', [
            'results' => $results,
            'queryPreview' => 'data:'.$request->file('query_image')->getMimeType().';base64,'.base64_encode(file_get_contents($request->file('query_image')->getRealPath())),
            'queryName' => $request->file('query_image')->getClientOriginalName(),
        ]);
    }
}
