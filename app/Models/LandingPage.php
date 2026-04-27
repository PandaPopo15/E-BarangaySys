<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LandingPage extends Model
{
    protected $table = 'landing_page';

    protected $fillable = [
        'barangay_name', 'municipality', 'province', 'region', 'tagline', 'about',
        'contact_email', 'contact_phone', 'address', 'facebook_url',
        'hero_title', 'hero_subtitle', 'hero_bg_color', 'hero_image',
        'stat_residents', 'stat_households', 'stat_years', 'stat_officials',
        'highlights', 'officials', 'gallery', 'logo', 'favicon',
        'theme_primary', 'theme_accent',
    ];

    protected $casts = [
        'highlights' => 'array',
        'officials'  => 'array',
        'gallery'    => 'array',
    ];

    /** Always return the single settings row, creating it if missing. */
    public static function settings(): self
    {
        return self::firstOrCreate(['id' => 1], [
            'barangay_name' => 'Barangay Sample',
            'municipality'  => 'Municipality of Sample',
            'province'      => 'Province of Sample',
            'theme_primary'  => '#166534',
            'theme_accent'   => '#ca8a04',
            'hero_title'    => 'Your Barangay, Now Digital',
            'hero_subtitle' => 'Request documents, book appointments, and access government services online.',
            'highlights'    => [
                ['icon' => 'bi-file-earmark-text', 'title' => 'Online Documents',   'description' => 'Request clearances and certificates without leaving home.'],
                ['icon' => 'bi-calendar-check',    'title' => 'Book Appointments',  'description' => 'Schedule your visit at a time that works for you.'],
                ['icon' => 'bi-shield-check',      'title' => 'Secure & Verified',  'description' => 'QR-verified documents you can trust.'],
                ['icon' => 'bi-people',            'title' => 'Community First',    'description' => 'Dedicated to serving every resident with care.'],
            ],
            'officials' => [],
            'gallery'   => [],
            'stat_residents'  => 0,
            'stat_households' => 0,
            'stat_years'      => 0,
            'stat_officials'  => 0,
        ]);
    }
}
