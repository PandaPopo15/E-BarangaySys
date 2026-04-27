<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BarangayOfficial extends Model
{
    protected $fillable = ['prefix', 'name', 'position', 'photo', 'is_captain', 'sort_order'];

    protected $casts = ['is_captain' => 'boolean'];

    public function getFullNameAttribute(): string
    {
        return trim($this->prefix . ' ' . $this->name);
    }

    public static function captain(): ?self
    {
        return self::where('is_captain', true)->first()
            ?? self::whereRaw('LOWER(position) LIKE ?', ['%captain%'])->first()
            ?? self::whereRaw('LOWER(position) LIKE ?', ['%punong%'])->first()
            ?? self::orderBy('sort_order')->first();
    }
}
