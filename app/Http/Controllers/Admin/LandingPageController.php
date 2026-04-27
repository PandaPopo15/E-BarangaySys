<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\LandingPage;
use Illuminate\Http\Request;

class LandingPageController extends Controller
{
    public function edit()
    {
        $page = LandingPage::settings();
        return view('admin.landing.edit', compact('page'));
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'barangay_name'  => 'required|string|max:200',
            'municipality'   => 'required|string|max:200',
            'province'       => 'required|string|max:200',
            'region'         => 'nullable|string|max:100',
            'tagline'        => 'nullable|string|max:300',
            'about'          => 'nullable|string',
            'contact_email'  => 'nullable|email|max:150',
            'contact_phone'  => 'nullable|string|max:50',
            'address'        => 'nullable|string|max:400',
            'facebook_url'   => 'nullable|url|max:300',
            'hero_title'     => 'required|string|max:200',
            'hero_subtitle'  => 'nullable|string|max:500',
            'hero_bg_color'  => 'nullable|string|max:20',
            'logo'           => 'nullable|image|max:2048',
            'favicon'        => 'nullable|image|max:512',
            'hero_image'     => 'nullable|image|max:5120',
            'theme_primary'  => 'nullable|string|max:20',
            'theme_accent'   => 'nullable|string|max:20',
            'stat_residents'  => 'nullable|integer|min:0',
            'stat_households' => 'nullable|integer|min:0',
            'stat_years'      => 'nullable|integer|min:0',
            'stat_officials'  => 'nullable|integer|min:0',
            // Highlights
            'highlights.*.icon'        => 'nullable|string|max:60',
            'highlights.*.title'       => 'nullable|string|max:100',
            'highlights.*.description' => 'nullable|string|max:300',
            // Officials
            'officials.*.name'     => 'nullable|string|max:150',
            'officials.*.position' => 'nullable|string|max:150',
            // Gallery
            'gallery.*.caption' => 'nullable|string|max:200',
        ]);

        // Handle logo upload
        if ($request->hasFile('logo')) {
            $data['logo'] = $request->file('logo')->store('landing', 'public');
        }

        // Handle favicon upload
        if ($request->hasFile('favicon')) {
            $data['favicon'] = $request->file('favicon')->store('landing', 'public');
        }

        // Handle hero image upload
        if ($request->hasFile('hero_image')) {
            $data['hero_image'] = $request->file('hero_image')->store('landing', 'public');
        }

        // Handle official photo uploads
        $officials = $request->input('officials', []);
        foreach ($officials as $i => $official) {
            if ($request->hasFile("official_photos.$i")) {
                $officials[$i]['photo'] = $request->file("official_photos.$i")->store('officials', 'public');
            } else {
                $officials[$i]['photo'] = $official['photo'] ?? null;
            }
        }
        $data['officials'] = array_values(array_filter($officials, fn($o) => !empty($o['name'])));

        // Handle gallery image uploads
        $gallery = $request->input('gallery', []);
        foreach ($gallery as $i => $item) {
            if ($request->hasFile("gallery_images.$i")) {
                $gallery[$i]['image'] = $request->file("gallery_images.$i")->store('gallery', 'public');
            } else {
                $gallery[$i]['image'] = $item['image'] ?? null;
            }
        }
        $data['gallery'] = array_values(array_filter($gallery, fn($g) => !empty($g['image'])));

        // Clean highlights
        $data['highlights'] = array_values(array_filter(
            $request->input('highlights', []),
            fn($h) => !empty($h['title'])
        ));

        LandingPage::settings()->update($data);

        activity()->causedBy(auth()->user())->log('Updated landing page content');

        return back()->with('success', 'Landing page updated successfully.');
    }
}
