<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Faq; 

class FaqController extends Controller
{
    public function index()
    {
        
        $faqs = Faq::latest()->get();

        
        if (request()->ajax()) {
            return response()->json($faqs);
        }

        return view('admin.faq', compact('faqs'));
    }

    public function store(Request $request)
    {
        // Validasi input
        $request->validate([
            'question' => 'required|string|max:255',
            'answer' => 'required|string',
        ]);

        // Simpan ke DATABASE
        $faq = Faq::create($request->only('question', 'answer'));

        // Return data yang baru disimpan
        return response()->json($faq);
    }

    public function update(Request $request, $id)
    {
        //  Validasi input
        $request->validate([
            'question' => 'required|string|max:255',
            'answer' => 'required|string',
        ]);

        // update di DATABASE
        $faq = Faq::findOrFail($id);
        $faq->update($request->only('question', 'answer'));

        // Return data yang diupdate
        return response()->json($faq);
    }

    public function destroy($id)
    {
        //  Hapus dari DATABASE
        $faq = Faq::findOrFail($id);
        $faq->delete();

        // Return success
        return response()->json(['success' => true]);
    }
}