<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SiteSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SettingsController extends Controller
{
    public function index()
    {
        $settings = SiteSetting::orderBy('group')->get()->groupBy('group');
        return view('admin.settings.index', compact('settings'));
    }

    public function update(Request $request)
    {
        $imageFields = ['logo', 'favicon'];
        $mediaFields = ['hero_bg_image', 'hero_bg_video'];

        // Plain text settings
        foreach ($request->settings ?? [] as $key => $value) {
            SiteSetting::set($key, $value);
        }

        // Image uploads (logo, favicon)
        foreach ($imageFields as $field) {
            if ($request->hasFile($field)) {
                $oldPath = SiteSetting::get($field);
                if ($oldPath) Storage::disk('public')->delete($oldPath);
                $path = $request->file($field)->store('settings', 'public');
                SiteSetting::set($field, $path);
            }
        }

        // Hero bg image upload
        if ($request->hasFile('hero_bg_image')) {
            $oldPath = SiteSetting::get('hero_bg_image');
            if ($oldPath) Storage::disk('public')->delete($oldPath);
            $path = $request->file('hero_bg_image')->store('settings', 'public');
            SiteSetting::set('hero_bg_image', $path);
        }

        // Hero bg video upload
        if ($request->hasFile('hero_bg_video')) {
            $oldPath = SiteSetting::get('hero_bg_video');
            if ($oldPath) Storage::disk('public')->delete($oldPath);
            $path = $request->file('hero_bg_video')->store('settings', 'public');
            SiteSetting::set('hero_bg_video', $path);
        }

        // Why Choose Us cards (array → JSON)
        if ($request->has('why_title')) {
            $titles = $request->input('why_title', []);
            $descs  = $request->input('why_desc', []);
            $items  = [];
            foreach ($titles as $i => $title) {
                if (trim($title)) {
                    $items[] = ['title' => trim($title), 'desc' => trim($descs[$i] ?? '')];
                }
            }
            SiteSetting::set('why_items', json_encode($items));
        }

        // Handle delete flags
        if ($request->input('delete_hero_bg_image')) {
            $oldPath = SiteSetting::get('hero_bg_image');
            if ($oldPath) Storage::disk('public')->delete($oldPath);
            SiteSetting::set('hero_bg_image', null);
        }

        if ($request->input('delete_hero_bg_video')) {
            $oldPath = SiteSetting::get('hero_bg_video');
            if ($oldPath) Storage::disk('public')->delete($oldPath);
            SiteSetting::set('hero_bg_video', null);
        }

        return back()->with('success', 'Settings updated successfully.');
    }
}
