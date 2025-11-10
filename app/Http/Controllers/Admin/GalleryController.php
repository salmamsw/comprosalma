<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Gallery;
use Illuminate\Support\Facades\Log; // ✅ Tambahkan untuk logging

class GalleryController extends Controller
{
    public function index()
    {
        $galleries = Gallery::all();
        return view('admin.gallery.index', compact('galleries'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'image' => 'required|url',
            'image_alt' => 'required|string|max:255',
            'description' => 'required|string'
        ]);

        $gallery = Gallery::create([
            'image' => $request->image,
            'image_alt' => $request->image_alt,
            'description' => $request->description
        ]);

        Log::info('Gallery created:', $gallery->toArray()); // ✅ Log data yang disimpan

        return response()->json(['success' => true, 'data' => $gallery]);
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'image' => 'required|url',
            'image_alt' => 'required|string|max:255',
            'description' => 'required|string'
        ]);

        Log::info('Update request received:', $request->all()); // ✅ Log request masuk

        $gallery = Gallery::findOrFail($id);
        $gallery->update([
            'image' => $request->image,
            'image_alt' => $request->image_alt,
            'description' => $request->description
        ]);

        Log::info('Gallery updated:', $gallery->toArray()); // ✅ Log hasil update

        return response()->json(['success' => true, 'data' => $gallery]);
    }

    public function destroy($id)
    {
        $deleted = Gallery::destroy($id);

        Log::info('Gallery deleted with ID:', ['id' => $id]); // ✅ Log penghapusan

        return response()->json(['success' => $deleted ? true : false]);
    }
}
