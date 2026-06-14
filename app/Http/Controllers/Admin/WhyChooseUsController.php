<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\WhyChooseUs;
use Illuminate\Http\Request;

class WhyChooseUsController extends Controller
{
    public function index()
    {
        $items    = WhyChooseUs::orderBy('sort_order')->get();
        $icons    = WhyChooseUs::iconOptions();
        return view('admin.why.index', compact('items', 'icons'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'required|string|max:500',
            'icon_key'    => 'required|string',
            'sort_order'  => 'nullable|integer',
            'is_active'   => 'boolean',
        ]);

        $validated['is_active']   = $request->boolean('is_active');
        $validated['sort_order']  = $request->input('sort_order', WhyChooseUs::max('sort_order') + 1);

        WhyChooseUs::create($validated);

        return back()->with('success', 'Card added successfully.');
    }

    public function update(Request $request, WhyChooseUs $why)
    {
        $validated = $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'required|string|max:500',
            'icon_key'    => 'required|string',
            'sort_order'  => 'nullable|integer',
            'is_active'   => 'boolean',
        ]);

        $validated['is_active'] = $request->boolean('is_active');
        $why->update($validated);

        return back()->with('success', 'Card updated.');
    }

    public function destroy(WhyChooseUs $why)
    {
        $why->delete();
        return back()->with('success', 'Card deleted.');
    }
}
