<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Testimonial;

class TestimonialController extends Controller
{
    public function index()
    {
        $testimonials = Testimonial::all();
        return view('admin.testimonials', compact('testimonials'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'title' => 'required|string|max:255',
            'quote' => 'required|string',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
            'rating' => 'nullable|integer|min:1|max:5',
        ]);

        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $imageName = time() . '_' . $image->getClientOriginalName();
            $image->move(public_path('adminlte/images'), $imageName);
            $validated['image'] = $imageName;
        }

        Testimonial::create($validated);
        return redirect()->route('admin.testimonials.index')->with('success', 'Testimonial added successfully!');
    }

    // ✅ TAMBAHKAN METHOD INI
    public function update(Request $request, Testimonial $testimonial)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'title' => 'required|string|max:255',
            'quote' => 'required|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'rating' => 'nullable|integer|min:1|max:5',
        ]);

        // Handle image upload (opsional)
        if ($request->hasFile('image')) {
            // Hapus gambar lama jika ada
            if ($testimonial->image && file_exists(public_path('adminlte/images/' . $testimonial->image))) {
                unlink(public_path('adminlte/images/' . $testimonial->image));
            }

            $image = $request->file('image');
            $imageName = time() . '_' . $image->getClientOriginalName();
            $image->move(public_path('adminlte/images'), $imageName);
            $validated['image'] = $imageName;
        }

        $testimonial->update($validated);

        // Karena frontend pakai AJAX, kembalikan JSON
        return response()->json([
            'success' => true,
            'message' => 'Testimonial updated successfully!'
        ]);
    }

    // ✅ TAMBAHKAN METHOD INI
    public function destroy(Testimonial $testimonial)
    {
        // Hapus file gambar
        if ($testimonial->image && file_exists(public_path('adminlte/images/' . $testimonial->image))) {
            unlink(public_path('adminlte/images/' . $testimonial->image));
        }

        $testimonial->delete();

        return response()->json([
            'success' => true,
            'message' => 'Testimonial deleted successfully!'
        ]);
    }
}