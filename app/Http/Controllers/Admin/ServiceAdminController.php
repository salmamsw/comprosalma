<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Service;

class ServiceAdminController extends Controller
{
    public function index()
    {
        $services = Service::all();
        return view('admin.services', compact('services'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'icon' => 'nullable|string|max:255',
            'price' => 'nullable|integer|min:0',
        ]);

        Service::create($validated);

        return redirect()->route('admin.services.index')->with('success', 'Service added successfully!');
    }

    // ✅ Tambahkan method update
    public function update(Request $request, Service $service)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'icon' => 'required|string|max:255', // pastikan sesuai form
        ]);

        $service->update($validated);

        // Karena frontend pakai AJAX, kembalikan JSON
        return response()->json([
            'success' => true,
            'message' => 'Service updated successfully!'
        ]);
    }

    // ✅ Tambahkan method destroy
    public function destroy(Service $service)
    {
        $service->delete();

        return response()->json([
            'success' => true,
            'message' => 'Service deleted successfully!'
        ]);
    }
}