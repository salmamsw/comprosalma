<?php

namespace App\Http\Controllers;

use App\Models\Profile;
use Illuminate\Http\Request;

class ProfileController extends Controller
{
    /**
     * Menampilkan halaman profil untuk FRONTEND (website publik)
     */
    public function index()
    {
        $profile = Profile::first();

        

        // Update data jika diperlukan (opsional, bisa dipindah ke admin)
        // $profile->update([
        //     'about' => 'DigiSparks adalah perusahaan digital agency yang berfokus pada layanan SEO, Social Media, Content Creation, dan Email Marketing...',
        //     'phone' => '+62 811-222-500',
        //     'email' => 'digispraks@gmail.com',
        // ]);

        

        // Data dummy untuk gallery dan testimonial
        $galleries = [
            ['title' => 'SEO Optimization', 'image' => 'seo-optimization.jpg'],
            ['title' => 'Social Media Marketing', 'image' => 'social-media-marketing.jpg'],
            ['title' => 'Content Creation', 'image' => 'content-creation.jpg'],
            ['title' => 'Email Marketing', 'image' => 'email-marketing.png'],
        ];

        $testimonials = [
            ['name' => 'Andi Pratama', 'position' => 'CEO Startup', 'message' => 'Layanan DigiSparks membantu scale bisnis kami!', 'photo' => 'andi.jpg'],
            ['name' => 'Vania', 'position' => 'Marketing Manager', 'message' => 'Tim responsif & hasil memuaskan.', 'photo' => 'vania.jpeg'],
            ['name' => 'Bambang Santoso', 'position' => 'Owner UMKM', 'message' => 'Penjualan naik setelah kampanye.', 'photo' => 'bambang.jpg'],
            ['name' => 'Vio', 'position' => 'Head of Brand', 'message' => 'Konten kreatif & strategi rapi.', 'photo' => 'vio.jpg'],
        ];

        return view('profile.index', compact('profile', 'galleries', 'testimonials'));
    }

    /**
     * Menampilkan form edit profil untuk ADMIN
     */
    public function adminIndex()
    {
        $profile = Profile::first();
        return view('admin.profile.index', compact('profile'));
    }

    /**
     * Menyimpan data profil baru (CREATE)
     */
    public function store(Request $request)
    {
        $request->validate([
            'company_name' => 'required|string|max:255',
            'tagline' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'address' => 'nullable|string',
            'email' => 'nullable|email',
            'phone' => 'nullable|string',
        ]);

        $data = $request->except('logo');

        if ($request->hasFile('logo')) {
            $data['logo'] = $request->file('logo')->store('logos', 'public');
        }

        Profile::create($data);

        return redirect()->route('profile.adminIndex')->with('success', 'Profile berhasil dibuat.');
    }

    /**
     * Menampilkan form edit (READ)
     */
    public function edit(Profile $profile)
    {
        return view('admin.profile.edit', compact('profile'));
    }

    /**
     * Memperbarui data profil (UPDATE)
     */
    public function update(Request $request, Profile $profile)
    {
        $request->validate([
            'company_name' => 'required|string|max:255',
            'tagline' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'address' => 'nullable|string',
            'email' => 'nullable|email',
            'phone' => 'nullable|string',
        ]);

        $data = $request->except('logo');

        if ($request->hasFile('logo')) {
            // Hapus logo lama jika ada
            if ($profile->logo && \Storage::disk('public')->exists($profile->logo)) {
                \Storage::disk('public')->delete($profile->logo);
            }
            $data['logo'] = $request->file('logo')->store('logos', 'public');
        }

        $profile->update($data);

        return redirect()->route('profile.adminIndex')->with('success', 'Profile berhasil diperbarui.');
    }

    /**
     * Menghapus profil (DELETE)
     */
    public function destroy(Profile $profile)
    {
        // Hapus file logo jika ada
        if ($profile->logo && \Storage::disk('public')->exists($profile->logo)) {
            \Storage::disk('public')->delete($profile->logo);
        }

        $profile->delete();
        return redirect()->route('profile.adminIndex')->with('success', 'Profile dihapus.');
    }
}