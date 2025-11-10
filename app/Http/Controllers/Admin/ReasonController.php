<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Reason;

class ReasonController extends Controller
{
    public function index()
    {
        $reasons = Reason::all();
        return view('admin.reasons', compact('reasons'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'icon' => 'required|string',
        ]);

        Reason::create($validated);

        return redirect()->route('admin.reasons.index')->with('success', 'Reason added successfully!');
    }

    public function update(Request $request, Reason $reason)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'icon' => 'required|string',
        ]);

        $reason->update($validated);

        return response()->json(['success' => true, 'message' => 'Reason updated successfully!']);
    }

    public function destroy(Reason $reason)
    {
        $reason->delete();

        return response()->json(['success' => true, 'message' => 'Reason deleted successfully!']);
    }
}