<?php

namespace App\Http\Controllers;

use App\Models\Reason;
use Illuminate\Http\Request;

class ReasonController extends Controller
{
    public function index()
    {
        $reasons = Reason::latest()->get();
        return view('admin.reasons.index', compact('reasons'));
    }

    public function create()
    {
        return view('admin.reasons.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'icon' => 'nullable|string|max:255',
        ]);

        Reason::create($request->only(['title', 'description', 'icon']));

        return redirect()->route('admin.reasons.index')->with('success', 'Reason berhasil ditambahkan.');
    }

    public function edit(Reason $reason)
    {
        return view('admin.reasons.edit', compact('reason'));
    }

    public function update(Request $request, Reason $reason)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'icon' => 'nullable|string|max:255',
        ]);

        $reason->update($request->only(['title', 'description', 'icon']));

        return redirect()->route('admin.reasons.index')->with('success', 'Reason berhasil diperbarui.');
    }

    public function destroy(Reason $reason)
    {
        $reason->delete();
        return redirect()->route('admin.reasons.index')->with('success', 'Reason dihapus.');
    }
}
