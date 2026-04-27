<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BarangayOfficial;
use Illuminate\Http\Request;

class OfficialsController extends Controller
{
    public function index()
    {
        $officials = BarangayOfficial::orderBy('sort_order')->orderBy('id')->get();
        return view('admin.officials.index', compact('officials'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'prefix'     => 'required|string|max:50',
            'name'       => 'required|string|max:255',
            'position'   => 'required|string|max:255',
            'photo'      => 'nullable|image|max:2048',
            'is_captain' => 'boolean',
            'sort_order' => 'integer|min:0',
        ]);

        if ($request->hasFile('photo')) {
            $data['photo'] = $request->file('photo')->store('officials', 'public');
        }

        if (!empty($data['is_captain'])) {
            BarangayOfficial::where('is_captain', true)->update(['is_captain' => false]);
        }

        BarangayOfficial::create($data);

        return back()->with('success', 'Official added successfully.');
    }

    public function update(Request $request, BarangayOfficial $official)
    {
        $data = $request->validate([
            'prefix'     => 'required|string|max:50',
            'name'       => 'required|string|max:255',
            'position'   => 'required|string|max:255',
            'photo'      => 'nullable|image|max:2048',
            'is_captain' => 'boolean',
            'sort_order' => 'integer|min:0',
        ]);

        if ($request->hasFile('photo')) {
            if ($official->photo) \Storage::disk('public')->delete($official->photo);
            $data['photo'] = $request->file('photo')->store('officials', 'public');
        }

        if (!empty($data['is_captain'])) {
            BarangayOfficial::where('is_captain', true)->where('id', '!=', $official->id)->update(['is_captain' => false]);
        }

        $official->update($data);

        return back()->with('success', 'Official updated successfully.');
    }

    public function destroy(BarangayOfficial $official)
    {
        if ($official->photo) \Storage::disk('public')->delete($official->photo);
        $official->delete();
        return back()->with('success', 'Official removed.');
    }
}
