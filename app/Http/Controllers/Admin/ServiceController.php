<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ServiceController extends Controller
{
    public function index()
    {
        $services = Service::orderBy('sort_order')->get();
        return view('admin.services.index', compact('services'));
    }

    public function create()
    {
        return view('admin.services.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title'             => 'required|string|max:255',
            'short_description' => 'required|string',
            'full_description'  => 'nullable|string',
            'features'          => 'nullable|string',
            'image'             => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'price_from'        => 'nullable|string|max:100',
            'moq'               => 'nullable|string|max:100',
            'sort_order'        => 'nullable|integer',
            'is_active'         => 'boolean',
        ]);

        $data = $validated;
        $data['slug'] = Str::slug($validated['title']);

        // Parse features as JSON array
        if (!empty($validated['features'])) {
            $data['features'] = array_filter(array_map('trim', explode("\n", $validated['features'])));
        }

        if ($request->hasFile('image')) {
            $data['image_path'] = $request->file('image')->store('services', 'public');
        }

        $data['is_active'] = $request->boolean('is_active');

        Service::create($data);

        return redirect()->route('admin.services.index')->with('success', 'Service created successfully.');
    }

    public function edit(Service $service)
    {
        return view('admin.services.edit', compact('service'));
    }

    public function update(Request $request, Service $service)
    {
        $validated = $request->validate([
            'title'             => 'required|string|max:255',
            'short_description' => 'required|string',
            'full_description'  => 'nullable|string',
            'features'          => 'nullable|string',
            'image'             => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'price_from'        => 'nullable|string|max:100',
            'moq'               => 'nullable|string|max:100',
            'sort_order'        => 'nullable|integer',
            'is_active'         => 'boolean',
        ]);

        $data = $validated;
        $data['slug'] = Str::slug($validated['title']);

        if (!empty($validated['features'])) {
            $data['features'] = array_filter(array_map('trim', explode("\n", $validated['features'])));
        }

        if ($request->hasFile('image')) {
            if ($service->image_path) {
                Storage::disk('public')->delete($service->image_path);
            }
            $data['image_path'] = $request->file('image')->store('services', 'public');
        }

        $data['is_active'] = $request->boolean('is_active');

        $service->update($data);

        return redirect()->route('admin.services.index')->with('success', 'Service updated successfully.');
    }

    public function destroy(Service $service)
    {
        if ($service->image_path) {
            Storage::disk('public')->delete($service->image_path);
        }
        $service->delete();

        return back()->with('success', 'Service deleted.');
    }
}
